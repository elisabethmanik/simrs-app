<?php

namespace App\Http\Controllers;

use App\Models\CatatanRawatInap;
use App\Models\Kamar;
use App\Models\Pendaftaran;
use App\Models\RawatInap;
use App\Models\TempatTidur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RawatInapController extends Controller
{
    private const STATUS_AKTIF = ['permintaan', 'dirawat', 'siap_pulang'];

    private const TABS = [
        'permintaan' => ['label' => 'Permintaan Baru', 'status' => 'permintaan'],
        'dirawat' => ['label' => 'Sedang Dirawat', 'status' => 'dirawat'],
        'siap_pulang' => ['label' => 'Siap Pulang', 'status' => 'siap_pulang'],
        'riwayat' => ['label' => 'Riwayat', 'status' => 'pulang'],
    ];

    private function ensureTenagaMedis(): void
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, ['admin', 'dokter'], true),
            403,
            'Anda tidak memiliki akses ke rawat inap.'
        );
    }

    private function ensureDokter(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'dokter',
            403,
            'Hanya dokter yang dapat mengelola instruksi rawat inap.'
        );
    }

    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Hanya admin yang dapat memproses rawat inap.'
        );
    }

    private function ensureOwnerDokter(RawatInap $rawatInap): void
    {
        abort_unless(
            $rawatInap->dokter_id === auth()->id(),
            403,
            'Anda tidak dapat mengelola pasien dokter lain.'
        );
    }

    public function index(Request $request)
    {
        $this->ensureTenagaMedis();

        $user = auth()->user();
        $tab = array_key_exists($request->get('tab'), self::TABS) ? $request->get('tab') : 'permintaan';

        $base = RawatInap::query()
            ->when($user->role === 'dokter', fn ($q) => $q->where('dokter_id', $user->id));

        $counts = (clone $base)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $items = (clone $base)
            ->with(['pasien', 'dokter', 'tempatTidur.kamar'])
            ->where('status', self::TABS[$tab]['status'])
            ->latest()
            ->get();

        $pendaftaranUntukDiajukan = collect();

        if ($user->role === 'dokter') {
            $pendaftaranUntukDiajukan = Pendaftaran::with('pasien')
                ->where('dokter_id', $user->id)
                ->whereDate('tanggal_daftar', today())
                ->whereIn('status', ['diperiksa', 'menunggu_apotek', 'menunggu_obat', 'selesai'])
                ->whereDoesntHave('rawatInaps')
                ->get();
        }

        return view('rawat_inap.index', [
            'tabs' => self::TABS,
            'tab' => $tab,
            'counts' => $counts,
            'items' => $items,
            'pendaftaranUntukDiajukan' => $pendaftaranUntukDiajukan,
        ]);
    }

    public function create(Pendaftaran $pendaftaran)
    {
        $this->ensureDokter();
        abort_unless($pendaftaran->dokter_id === auth()->id(), 403, 'Anda tidak dapat mengajukan rawat inap untuk pasien dokter lain.');

        $sudahAda = $pendaftaran->rawatInaps()->exists();

        if ($sudahAda) {
            return redirect()->route('rawat-inap.index')->with('error', 'Pasien ini sudah pernah diajukan untuk rawat inap pada pendaftaran ini.');
        }

        $pendaftaran->load('pasien');

        $kelasOptions = Kamar::query()->distinct()->orderBy('kelas')->pluck('kelas');

        return view('rawat_inap.create', compact('pendaftaran', 'kelasOptions'));
    }

    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        $this->ensureDokter();
        abort_unless($pendaftaran->dokter_id === auth()->id(), 403, 'Anda tidak dapat mengajukan rawat inap untuk pasien dokter lain.');

        $validated = $request->validate([
            'kelas_diminta' => ['required', 'string', 'max:50', Rule::exists('kamars', 'kelas')],
            'diagnosa_awal' => ['required', 'string', 'max:2000'],
            'catatan_instruksi' => ['nullable', 'string', 'max:2000'],
        ], [
            'kelas_diminta.required' => 'Kelas perawatan wajib dipilih.',
            'kelas_diminta.exists' => 'Kelas perawatan tidak tersedia.',
            'diagnosa_awal.required' => 'Diagnosa awal wajib diisi.',
        ]);

        $sudahAda = $pendaftaran->rawatInaps()->exists();

        if ($sudahAda) {
            return back()->with('error', 'Pasien ini sudah pernah diajukan untuk rawat inap pada pendaftaran ini.');
        }

        RawatInap::create([
            'pasien_id' => $pendaftaran->pasien_id,
            'dokter_id' => auth()->id(),
            'pendaftaran_id' => $pendaftaran->id,
            'kelas_diminta' => $validated['kelas_diminta'],
            'diagnosa_awal' => trim($validated['diagnosa_awal']),
            'catatan_instruksi' => isset($validated['catatan_instruksi']) ? trim($validated['catatan_instruksi']) : null,
            'status' => 'permintaan',
        ]);

        return redirect()->route('rawat-inap.index')->with('success', 'Instruksi rawat inap berhasil dikirim ke admin.');
    }

    public function show(RawatInap $rawatInap)
    {
        $this->ensureTenagaMedis();

        if (auth()->user()->role === 'dokter') {
            $this->ensureOwnerDokter($rawatInap);
        }

        $rawatInap->load(['pasien', 'dokter', 'tempatTidur.kamar', 'catatans.user', 'diprosesOleh']);

        return view('rawat_inap.show', compact('rawatInap'));
    }

    public function daftarkan(RawatInap $rawatInap)
    {
        $this->ensureAdmin();

        if ($rawatInap->status !== 'permintaan') {
            return redirect()->route('rawat-inap.show', $rawatInap)->with('error', 'Permintaan ini sudah diproses.');
        }

        $rawatInap->load(['pasien', 'dokter']);

        $kamars = Kamar::with('tempatTidurs')
            ->orderBy('kelas')
            ->orderBy('kode')
            ->get();

        return view('rawat_inap.daftarkan', compact('rawatInap', 'kamars'));
    }

    public function simpanPendaftaran(Request $request, RawatInap $rawatInap)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'tempat_tidur_id' => ['required', 'integer', Rule::exists('tempat_tidurs', 'id')->where('status', 'tersedia')],
        ], [
            'tempat_tidur_id.required' => 'Pilih tempat tidur terlebih dahulu.',
            'tempat_tidur_id.exists' => 'Tempat tidur yang dipilih tidak tersedia.',
        ]);

        try {
            DB::transaction(function () use ($validated, $rawatInap) {
                $permintaan = RawatInap::whereKey($rawatInap->id)->lockForUpdate()->firstOrFail();

                if ($permintaan->status !== 'permintaan') {
                    throw ValidationException::withMessages([
                        'tempat_tidur_id' => 'Permintaan ini sudah diproses sebelumnya.',
                    ]);
                }

                $bed = TempatTidur::whereKey($validated['tempat_tidur_id'])->lockForUpdate()->firstOrFail();

                if ($bed->status !== 'tersedia') {
                    throw ValidationException::withMessages([
                        'tempat_tidur_id' => 'Tempat tidur sudah terisi, silakan pilih yang lain.',
                    ]);
                }

                $bed->update(['status' => 'terisi']);

                $permintaan->update([
                    'tempat_tidur_id' => $bed->id,
                    'status' => 'dirawat',
                    'tanggal_masuk' => now(),
                    'diproses_oleh' => auth()->id(),
                ]);
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()->route('rawat-inap.index', ['tab' => 'dirawat'])
            ->with('success', 'Pasien berhasil didaftarkan ke rawat inap. Tempat tidur sudah berstatus terisi.');
    }

    public function tambahCatatan(Request $request, RawatInap $rawatInap)
    {
        $this->ensureDokter();
        $this->ensureOwnerDokter($rawatInap);

        abort_unless($rawatInap->status === 'dirawat', 422, 'Catatan hanya dapat ditambahkan saat pasien sedang dirawat.');

        $validated = $request->validate([
            'catatan' => ['required', 'string', 'max:3000'],
        ], [
            'catatan.required' => 'Catatan tidak boleh kosong.',
        ]);

        CatatanRawatInap::create([
            'rawat_inap_id' => $rawatInap->id,
            'user_id' => auth()->id(),
            'catatan' => trim($validated['catatan']),
        ]);

        return back()->with('success', 'Catatan perawatan berhasil ditambahkan.');
    }

    public function tandaiBolehPulang(RawatInap $rawatInap)
    {
        $this->ensureDokter();
        $this->ensureOwnerDokter($rawatInap);

        abort_unless($rawatInap->status === 'dirawat', 422, 'Pasien tidak sedang dirawat.');

        // Sebelum pasien boleh pulang, dokter wajib sudah menginput resep obat.
        $adaResep = $rawatInap->pendaftaran_id
            && \App\Models\Resep::where('pendaftaran_id', $rawatInap->pendaftaran_id)->exists();

        if (! $adaResep) {
            return back()->with('error', 'Input resep obat terlebih dahulu sebelum menandai pasien boleh pulang.');
        }

        $rawatInap->update(['status' => 'siap_pulang']);

        return redirect()->route('rawat-inap.index', ['tab' => 'siap_pulang'])
            ->with('success', 'Pasien ditandai boleh pulang. Admin dapat memproses kepulangan.');
    }

    public function prosesPulang(RawatInap $rawatInap)
    {
        $this->ensureAdmin();

        try {
            DB::transaction(function () use ($rawatInap) {
                $inap = RawatInap::whereKey($rawatInap->id)->lockForUpdate()->firstOrFail();

                if ($inap->status !== 'siap_pulang') {
                    throw ValidationException::withMessages([
                        'status' => 'Pasien belum ditandai boleh pulang oleh dokter.',
                    ]);
                }

                $bed = TempatTidur::with('kamar')->whereKey($inap->tempat_tidur_id)->lockForUpdate()->firstOrFail();

                $keluar = now();
                $detik = $inap->tanggal_masuk->diffInSeconds($keluar);
                $jumlahHari = max(1, (int) ceil($detik / 86400));
                $biaya = $jumlahHari * (float) $bed->kamar->tarif_per_hari;

                $inap->update([
                    'status' => 'pulang',
                    'tanggal_keluar' => $keluar,
                    'jumlah_hari' => $jumlahHari,
                    'biaya_kamar' => $biaya,
                    'diproses_oleh' => auth()->id(),
                ]);

                $bed->update(['status' => 'dibersihkan']);
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('rawat-inap.show', $rawatInap)
            ->with('success', 'Kepulangan pasien berhasil diproses. Tempat tidur menunggu dibersihkan.');
    }
}
