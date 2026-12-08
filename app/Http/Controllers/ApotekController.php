<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Pendaftaran;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\StokObatMovement;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApotekController extends Controller
{
    private function ensureCanView(): void
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, ['admin', 'dokter', 'apoteker', 'farmasi'], true),
            403,
            'Anda tidak memiliki akses ke data resep farmasi.'
        );
    }

    private function ensurePharmacy(): void
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, ['apoteker', 'farmasi'], true),
            403,
            'Hanya petugas farmasi yang dapat memproses resep.'
        );
    }

    public function index(Request $request)
    {
        $this->ensureCanView();

        $search = trim((string) $request->get('search', ''));
        $normalizedRm = preg_replace('/[^A-Za-z0-9]/', '', $search);

        $reseps = Resep::with(['pasien', 'dokter', 'pendaftaran', 'details.obat', 'diprosesOleh'])
            ->whereHas('pendaftaran', fn ($query) => $query->whereDate('tanggal_daftar', now()->toDateString()))
            ->when($search !== '', function ($query) use ($search, $normalizedRm) {
                $query->where(function ($q) use ($search, $normalizedRm) {
                    $q->whereHas('pasien', function ($pasien) use ($search, $normalizedRm) {
                        $pasien->where('nama', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhere('no_rm', 'like', "%{$search}%");

                        if ($normalizedRm !== '') {
                            $pasien->orWhereRaw("REPLACE(REPLACE(no_rm, '-', ''), ' ', '') LIKE ?", ["%{$normalizedRm}%"]);
                        }
                    })
                    ->orWhereHas('dokter', fn ($dokter) => $dokter->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('details.obat', fn ($obat) => $obat->where('nama_obat', 'like', "%{$search}%"));
                });
            })
            ->orderByRaw("FIELD(status, 'menunggu', 'diverifikasi', 'selesai', 'dibatalkan')")
            ->latest()
            ->get();

        // Tetap tampilkan resep lama yang dibuat sebelum fitur resep terstruktur ditambahkan.
        $legacyReseps = RekamMedis::with(['pasien', 'dokter', 'pendaftaran'])
            ->whereDoesntHave('resep')
            ->whereHas('pendaftaran', function ($query) {
                $query->whereDate('tanggal_daftar', now()->toDateString())
                    ->whereIn('status', ['menunggu_apotek', 'menunggu_obat', 'selesai']);
            })
            ->whereNotNull('resep_obat')
            ->where('resep_obat', '!=', '')
            ->when($search !== '', function ($query) use ($search, $normalizedRm) {
                $query->where(function ($q) use ($search, $normalizedRm) {
                    $q->whereHas('pasien', function ($pasien) use ($search, $normalizedRm) {
                        $pasien->where('nama', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhere('no_rm', 'like', "%{$search}%");

                        if ($normalizedRm !== '') {
                            $pasien->orWhereRaw("REPLACE(REPLACE(no_rm, '-', ''), ' ', '') LIKE ?", ["%{$normalizedRm}%"]);
                        }
                    })
                    ->orWhereHas('dokter', fn ($dokter) => $dokter->where('name', 'like', "%{$search}%"))
                    ->orWhere('resep_obat', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('apotek.index', compact('reseps', 'legacyReseps', 'search'));
    }

    public function verifikasiResep(Resep $resep)
    {
        $this->ensurePharmacy();

        try {
            DB::transaction(function () use ($resep) {
                $lockedResep = Resep::with('details.obat')->whereKey($resep->id)->lockForUpdate()->firstOrFail();
                abort_unless($lockedResep->status === 'menunggu', 422, 'Resep sudah diverifikasi atau sudah selesai.');

                foreach ($lockedResep->details->sortBy('obat_id') as $detail) {
                    $obat = Obat::whereKey($detail->obat_id)->lockForUpdate()->firstOrFail();

                    abort_if($obat->kedaluwarsa, 422, "{$obat->nama_obat} sudah kedaluwarsa. Hubungi dokter untuk penggantian obat.");
                    abort_if(
                        (int) $obat->stok < (int) $detail->jumlah,
                        422,
                        "Stok {$obat->nama_obat} tidak cukup. Dibutuhkan {$detail->jumlah}, tersedia {$obat->stok}. Hubungi dokter untuk memilih alternatif."
                    );
                }

                $lockedResep->update([
                    'status' => 'diverifikasi',
                    'diproses_oleh' => auth()->id(),
                    'diverifikasi_at' => now(),
                ]);
            });

            return back()->with('success', 'Resep berhasil diverifikasi. Farmasi dapat menerbitkan tagihan; obat diserahkan setelah pembayaran dikonfirmasi kasir.');
        } catch (Exception $e) {
            return back()->with('error', 'Verifikasi resep gagal: ' . $e->getMessage());
        }
    }

    public function serahkanObat($pendaftaran_id)
    {
        $this->ensurePharmacy();

        try {
            DB::transaction(function () use ($pendaftaran_id) {
                $pendaftaran = Pendaftaran::whereKey($pendaftaran_id)->lockForUpdate()->firstOrFail();

                abort_unless(
                    in_array($pendaftaran->status, ['menunggu_apotek', 'menunggu_obat'], true),
                    422,
                    'Resep ini sudah diproses atau status pelayanan tidak valid.'
                );

                $resep = Resep::with('details')->where('pendaftaran_id', $pendaftaran->id)->lockForUpdate()->first();

                if ($resep) {
                    abort_unless($resep->status === 'diverifikasi', 422, 'Resep harus diverifikasi terlebih dahulu sebelum obat diserahkan.');

                    $transaksi = $pendaftaran->transaksiPembayaran()->lockForUpdate()->first();
                    abort_unless($transaksi && $transaksi->status === 'lunas', 422, 'Obat belum boleh diserahkan. Pastikan pasien sudah membayar tagihan di kasir.');

                    foreach ($resep->details->sortBy('obat_id') as $detail) {
                        $obat = Obat::whereKey($detail->obat_id)->lockForUpdate()->firstOrFail();
                        $jumlah = (int) $detail->jumlah;

                        abort_if($obat->kedaluwarsa, 422, "{$obat->nama_obat} sudah kedaluwarsa dan tidak boleh diserahkan.");
                        abort_if((int) $obat->stok < $jumlah, 422, "Stok {$obat->nama_obat} berubah dan sekarang tidak mencukupi.");

                        $before = (int) $obat->stok;
                        $after = $before - $jumlah;
                        $obat->update(['stok' => $after]);

                        StokObatMovement::create([
                            'obat_id' => $obat->id,
                            'user_id' => auth()->id(),
                            'pendaftaran_id' => $pendaftaran->id,
                            'tipe' => 'keluar_resep',
                            'jumlah' => $jumlah,
                            'stok_sebelum' => $before,
                            'stok_sesudah' => $after,
                            'keterangan' => 'Penyerahan resep pasien ' . ($pendaftaran->pasien?->nama ?? ('ID ' . $pendaftaran->pasien_id)),
                        ]);
                    }

                    $resep->update([
                        'status' => 'selesai',
                        'diproses_oleh' => auth()->id(),
                        'diserahkan_at' => now(),
                    ]);
                }

                // Resep lama tetap bisa diselesaikan, tetapi tidak mengubah stok karena detail obatnya belum terstruktur.
                $pendaftaran->update(['status' => 'selesai']);
            });

            return redirect()->route('apotek.index')
                ->with('success', 'Pembayaran telah terkonfirmasi. Obat berhasil diserahkan, stok diperbarui, dan pelayanan selesai.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memproses penyerahan obat: ' . $e->getMessage());
        }
    }

    public function cetak($id)
    {
        $this->ensureCanView();

        $rekamMedis = RekamMedis::with(['pasien', 'dokter', 'pendaftaran'])->findOrFail($id);

        return view('apotek.cetak', compact('rekamMedis'));
    }

    public function cetakResep(Resep $resep)
    {
        $this->ensureCanView();

        $resep->load(['pasien', 'dokter', 'pendaftaran', 'details.obat', 'diprosesOleh']);

        return view('apotek.cetak-terstruktur', compact('resep'));
    }
}
