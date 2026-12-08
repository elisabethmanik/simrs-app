<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\RawatInap;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'dokter') {
            return redirect()->route('dokter.dashboard');
        }

        if (in_array($user->role, ['apoteker', 'farmasi'], true)) {
            return redirect()->route('apotek.index');
        }

        if ($user->role === 'pasien') {
            return redirect()->route('pasien.dashboard');
        }

        if ($user->role === 'kepala_rs') {
            return redirect()->route('kepala-rs.dashboard');
        }

        if ($user->role === 'kasir') {
            return redirect()->route('kasir.index');
        }

        abort_unless($user->role === 'admin', 403, 'Anda tidak memiliki akses ke dashboard admin.');

        $hari = now();
        $kemarin = now()->subDay();

        // Pendaftaran pasien (rawat jalan) hari ini dan kemarin.
        $pasienHariIni = Pendaftaran::whereDate('tanggal_daftar', $hari->toDateString())->count();
        $pasienKemarin = Pendaftaran::whereDate('tanggal_daftar', $kemarin->toDateString())->count();

        // Pemeriksaan (rekam medis) yang dicatat hari ini dan kemarin.
        $jalanHariIni = RekamMedis::whereDate('created_at', $hari->toDateString())->count();
        $jalanKemarin = RekamMedis::whereDate('created_at', $kemarin->toDateString())->count();

        // Resep yang dibuat hari ini dan kemarin.
        $resepHariIni = Resep::whereDate('created_at', $hari->toDateString())->count();
        $resepKemarin = Resep::whereDate('created_at', $kemarin->toDateString())->count();

        // Pasien yang sedang dirawat saat ini (tidak dibandingkan dengan kemarin karena tidak ada riwayat per hari).
        $sedangDirawat = RawatInap::where('status', 'dirawat')->count();

        $kartuStatistik = [
            [
                'label' => 'Pasien hari ini',
                'nilai' => $pasienHariIni,
                'delta' => $this->persenPerubahan($pasienHariIni, $pasienKemarin),
                'keterangan' => 'Pendaftaran rawat jalan',
                'warna' => 'bg-blue-50 text-blue-700',
                'ikon' => 'users',
            ],
            [
                'label' => 'Rawat jalan',
                'nilai' => $jalanHariIni,
                'delta' => $this->persenPerubahan($jalanHariIni, $jalanKemarin),
                'keterangan' => 'Pemeriksaan tercatat hari ini',
                'warna' => 'bg-emerald-50 text-emerald-700',
                'ikon' => 'stethoscope',
            ],
            [
                'label' => 'Rawat inap',
                'nilai' => $sedangDirawat,
                'delta' => null,
                'keterangan' => 'Pasien sedang dirawat',
                'warna' => 'bg-violet-50 text-violet-700',
                'ikon' => 'bed',
            ],
            [
                'label' => 'Resep obat',
                'nilai' => $resepHariIni,
                'delta' => $this->persenPerubahan($resepHariIni, $resepKemarin),
                'keterangan' => 'Resep dibuat hari ini',
                'warna' => 'bg-orange-50 text-orange-700',
                'ikon' => 'pill',
            ],
        ];

        // Grafik 7 hari: rawat jalan (pendaftaran) dan rawat inap (masuk ke rawat inap).
        $grafikKunjungan = collect(range(6, 0))->map(function ($selisih) {
            $tanggal = now()->subDays($selisih);
            $jalan = Pendaftaran::whereDate('tanggal_daftar', $tanggal->toDateString())->count();
            $inap = RawatInap::whereDate('tanggal_masuk', $tanggal->toDateString())->count();

            return [
                'label' => $tanggal->translatedFormat('d M'),
                'tanggal' => $tanggal->translatedFormat('d M'),
                'jalan' => $jalan,
                'inap' => $inap,
                'total' => $jalan + $inap,
            ];
        });
        // Skala sumbu Y dibulatkan ke kelipatan 10 supaya rapi (0, 50, 100, ...).
        $maksData = max(1, (int) $grafikKunjungan->max('total'));
        $langkahSumbu = max(10, (int) (ceil($maksData / 4 / 10) * 10));
        $sumbuMaks = $langkahSumbu * 4;
        $labelSumbu = [0, $langkahSumbu, $langkahSumbu * 2, $langkahSumbu * 3, $sumbuMaks];
        $totalMingguIni = (int) $grafikKunjungan->sum('total');

        // Aktivitas terbaru dari data asli.
        $aktivitas = collect();

        Pendaftaran::with('pasien')->latest()->take(5)->get()->each(function ($item) use ($aktivitas) {
            $aktivitas->push([
                'judul' => 'Pasien baru terdaftar',
                'detail' => ($item->pasien?->nama ?? 'Pasien') . ' · ' . $item->no_antrean,
                'waktu' => $item->created_at,
                'ikon' => 'users',
                'warna' => 'bg-blue-50 text-blue-700',
            ]);
        });

        RekamMedis::with(['pasien', 'dokter'])->latest()->take(5)->get()->each(function ($item) use ($aktivitas) {
            $aktivitas->push([
                'judul' => 'Pemeriksaan selesai',
                'detail' => ($item->dokter?->name ?? 'Dokter') . ' · ' . ($item->pasien?->nama ?? 'Pasien'),
                'waktu' => $item->created_at,
                'ikon' => 'stethoscope',
                'warna' => 'bg-emerald-50 text-emerald-700',
            ]);
        });

        RawatInap::with(['pasien'])->whereNotNull('tanggal_masuk')->latest('tanggal_masuk')->take(5)->get()->each(function ($item) use ($aktivitas) {
            $aktivitas->push([
                'judul' => 'Pasien rawat inap masuk',
                'detail' => ($item->pasien?->nama ?? 'Pasien') . ' · Kelas ' . $item->kelas_diminta,
                'waktu' => $item->tanggal_masuk,
                'ikon' => 'bed',
                'warna' => 'bg-violet-50 text-violet-700',
            ]);
        });

        Resep::with('pasien')->whereNotNull('diserahkan_at')->latest('diserahkan_at')->take(5)->get()->each(function ($item) use ($aktivitas) {
            $aktivitas->push([
                'judul' => 'Resep telah diserahkan',
                'detail' => $item->pasien?->nama ?? 'Pasien',
                'waktu' => $item->diserahkan_at,
                'ikon' => 'pill',
                'warna' => 'bg-orange-50 text-orange-700',
            ]);
        });

        $aktivitasTerbaru = $aktivitas
            ->filter(fn ($item) => $item['waktu'] instanceof Carbon)
            ->sortByDesc(fn ($item) => $item['waktu']->timestamp)
            ->take(6)
            ->values();

        $antreanTerbaru = Pendaftaran::with(['pasien', 'dokter'])
            ->whereDate('tanggal_daftar', $hari->toDateString())
            ->latest()
            ->take(5)
            ->get();

        // Foto banner: foto dokter yang sama dengan halaman jadwal dokter.
        $dokterBanner = User::where('role', 'dokter')->orderBy('id')->first();
        $fotoBanner = $dokterBanner?->foto_dokter_url ?? asset('images/doctor-portrait.webp');

        return view('dashboard', compact(
            'kartuStatistik',
            'grafikKunjungan',
            'sumbuMaks',
            'labelSumbu',
            'totalMingguIni',
            'aktivitasTerbaru',
            'antreanTerbaru',
            'fotoBanner'
        ));
    }

    private function persenPerubahan(int $sekarang, int $sebelumnya): ?int
    {
        if ($sebelumnya === 0) {
            return $sekarang > 0 ? 100 : null;
        }

        return (int) round(($sekarang - $sebelumnya) / $sebelumnya * 100);
    }
}
