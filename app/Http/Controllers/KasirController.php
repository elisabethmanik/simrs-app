<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\RawatInap;
use App\Models\Resep;
use App\Models\TransaksiPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KasirController extends Controller
{
    private function ensureCanAccess(): void
    {
        $role = auth()->user()?->role;

        abort_unless(
            in_array($role, ['kasir', 'admin'], true),
            403
        );
    }

    public function index()
    {
        $this->ensureCanAccess();

        $pendaftarans = Pendaftaran::with([
            'pasien',
            'dokter',
            'resep',
            'transaksiPembayaran',
        ])
            ->where(function ($query) {
                $query->where('status', 'selesai')
                    ->orWhere(function ($pending) {
                        $pending->whereIn('status', ['menunggu_apotek', 'menunggu_obat'])
                            ->whereHas('resep', fn ($resep) => $resep->where('status', 'diverifikasi'));
                    });
            })
            ->orderByDesc('tanggal_daftar')
            ->orderByDesc('id')
            ->get();

        $pendapatanHariIni = TransaksiPembayaran::where('status', 'lunas')
            ->whereDate('dibayar_at', today())
            ->sum('total_tagihan');

        $pendapatanBulanIni = TransaksiPembayaran::where('status', 'lunas')
            ->whereYear('dibayar_at', now()->year)
            ->whereMonth('dibayar_at', now()->month)
            ->sum('total_tagihan');

        // Pendapatan gabungan: rawat jalan (transaksi lunas) + rawat inap (biaya kamar lunas)
        $pendapatanHariIni += (float) RawatInap::where('status_bayar', 'lunas')
            ->whereDate('dibayar_at', today())
            ->sum('biaya_kamar');

        $pendapatanBulanIni += (float) RawatInap::where('status_bayar', 'lunas')
            ->whereYear('dibayar_at', now()->year)
            ->whereMonth('dibayar_at', now()->month)
            ->sum('biaya_kamar');

        $tagihanRawatInap = RawatInap::with('pasien')
            ->where('status', 'pulang')
            ->where('status_bayar', 'belum_bayar')
            ->orderByDesc('tanggal_keluar')
            ->get();

        return view('kasir.index', compact(
            'pendaftarans',
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'tagihanRawatInap'
        ));
    }

    public function create(Pendaftaran $pendaftaran)
    {
        $this->ensureCanAccess();

        $pendaftaran->load([
            'pasien',
            'dokter',
            'resep',
            'rekamMedis',
            'transaksiPembayaran',
        ]);

        $resepSiapDitagihkan = in_array($pendaftaran->status, ['menunggu_apotek', 'menunggu_obat'], true)
            && $pendaftaran->resep?->status === 'diverifikasi';

        if ($pendaftaran->status !== 'selesai' && !$resepSiapDitagihkan) {
            return redirect()
                ->route('kasir.index')
                ->with('error', 'Tagihan hanya dapat dibuat setelah resep diverifikasi farmasi atau pelayanan selesai.');
        }

        if ($pendaftaran->transaksiPembayaran) {
            return redirect()->route(
                'kasir.transaksi.show',
                $pendaftaran->transaksiPembayaran
            );
        }

        if (
            $pendaftaran->resep &&
            !in_array($pendaftaran->resep->status, ['diverifikasi', 'selesai'], true)
        ) {
            return redirect()
                ->route('kasir.index')
                ->with('error', 'Resep harus diverifikasi farmasi sebelum ditagihkan.');
        }

        $resepTerstruktur = (bool) $pendaftaran->resep;

        $resepLegacy = !$resepTerstruktur &&
            trim((string) ($pendaftaran->rekamMedis?->resep_obat ?? '')) !== '';

        $biayaObat = $resepTerstruktur
            ? (float) $pendaftaran->resep->total_harga
            : 0;

        return view('kasir.create', compact(
            'pendaftaran',
            'biayaObat',
            'resepTerstruktur',
            'resepLegacy'
        ));
    }

    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        $this->ensureCanAccess();

        $data = $request->validate([
            'biaya_konsultasi' => 'required|numeric|min:0|max:9999999999.99',
            'biaya_tindakan' => 'required|numeric|min:0|max:9999999999.99',
            'biaya_obat_manual' => 'nullable|numeric|min:0|max:9999999999.99',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $transaksi = DB::transaction(function () use ($pendaftaran, $data) {
            $p = Pendaftaran::whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            $resep = Resep::where('pendaftaran_id', $p->id)->lockForUpdate()->first();
            $resepSiapDitagihkan = in_array($p->status, ['menunggu_apotek', 'menunggu_obat'], true)
                && $resep?->status === 'diverifikasi';

            if ($p->status !== 'selesai' && !$resepSiapDitagihkan) {
                throw ValidationException::withMessages([
                    'pendaftaran' => 'Tagihan hanya dapat dibuat setelah resep diverifikasi farmasi atau pelayanan selesai.',
                ]);
            }

            $existing = TransaksiPembayaran::where(
                'pendaftaran_id',
                $p->id
            )->first();

            if ($existing) {
                throw ValidationException::withMessages([
                    'pendaftaran' => 'Tagihan untuk pendaftaran ini sudah dibuat.',
                ]);
            }

            if ($resep && !in_array($resep->status, ['diverifikasi', 'selesai'], true)) {
                throw ValidationException::withMessages([
                    'pendaftaran' => 'Resep harus diverifikasi farmasi sebelum dibuatkan tagihan.',
                ]);
            }

            $rekamMedis = $p->rekamMedis()->first();

            $resepLegacy = trim(
                (string) ($rekamMedis?->resep_obat ?? '')
            ) !== '';

            if ($resep) {
                // Harga resep terstruktur dihitung dari data resep,
                // bukan dari nilai yang dikirim melalui formulir.
                $biayaObat = (float) $resep->total_harga;
            } elseif ($resepLegacy) {
                // Resep lama tidak memiliki rincian harga terstruktur.
                $biayaObat = (float) ($data['biaya_obat_manual'] ?? 0);
            } else {
                $biayaObat = 0;
            }

            $biayaKonsultasi = (float) $data['biaya_konsultasi'];
            $biayaTindakan = (float) $data['biaya_tindakan'];

            $totalTagihan = round(
                $biayaKonsultasi + $biayaTindakan + $biayaObat,
                2
            );

            return TransaksiPembayaran::create([
                'kode_transaksi' => 'TRX-' .
                    now()->format('YmdHis') . '-' .
                    $p->id . '-' .
                    Str::upper(Str::random(4)),

                'pendaftaran_id' => $p->id,
                'pasien_id' => $p->pasien_id,
                'biaya_konsultasi' => $biayaKonsultasi,
                'biaya_tindakan' => $biayaTindakan,
                'biaya_obat' => $biayaObat,
                'total_tagihan' => $totalTagihan,
                'status' => 'belum_bayar',
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('kasir.transaksi.show', $transaksi)
            ->with('success', 'Tagihan berhasil dibuat.');
    }

    public function show(TransaksiPembayaran $transaksiPembayaran)
    {
        $this->ensureCanAccess();

        $transaksiPembayaran->load([
            'pendaftaran.pasien',
            'pendaftaran.dokter',
            'diprosesOleh',
        ]);

        return view('kasir.show', compact('transaksiPembayaran'));
    }

    public function bayar(
        Request $request,
        TransaksiPembayaran $transaksiPembayaran
    ) {
        $this->ensureCanAccess();

        $data = $request->validate([
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
        ]);

        DB::transaction(function () use ($transaksiPembayaran, $data) {
            $transaksi = TransaksiPembayaran::whereKey(
                $transaksiPembayaran->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaksi->status === 'lunas') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Transaksi ini sudah lunas dan tidak bisa dibayar ulang.',
                ]);
            }

            $transaksi->update([
                'metode_pembayaran' => $data['metode_pembayaran'],
                'status' => 'lunas',
                'dibayar_at' => now(),
                'diproses_oleh' => auth()->id(),
            ]);
        });

        return redirect()
            ->route(
                'kasir.transaksi.kuitansi',
                $transaksiPembayaran
            )
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function kuitansi(TransaksiPembayaran $transaksiPembayaran)
    {
        $this->ensureCanAccess();

        $transaksiPembayaran->load([
            'pendaftaran.pasien',
            'pendaftaran.dokter',
            'diprosesOleh',
        ]);

        if ($transaksiPembayaran->status !== 'lunas') {
            return redirect()
                ->route('kasir.transaksi.show', $transaksiPembayaran)
                ->with('error', 'Kuitansi hanya tersedia setelah pembayaran lunas.');
        }

        return view('kasir.kuitansi', compact('transaksiPembayaran'));
    }
}
