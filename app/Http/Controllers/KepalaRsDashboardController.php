<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\RawatInap;
use App\Models\TransaksiPembayaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KepalaRsDashboardController extends Controller
{
    private function tanggalValid(string $tanggal): bool
    {
        if ($tanggal === '') {
            return false;
        }

        $objek = \DateTime::createFromFormat('Y-m-d', $tanggal);

        return $objek !== false && $objek->format('Y-m-d') === $tanggal;
    }

    public function index(Request $request)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'kepala_rs',
            403,
            'Halaman ini hanya untuk Kepala RS.'
        );

        $validated = $request->validate([
            'periode' => 'nullable|in:hari_ini,mingguan,bulanan,tahunan,custom',
            'tanggal_mulai' => 'required_if:periode,custom|nullable|date_format:Y-m-d',
            'tanggal_akhir' => 'required_if:periode,custom|nullable|date_format:Y-m-d|after_or_equal:tanggal_mulai',
        ]);

        $timezone = 'Asia/Jakarta';
        $today = Carbon::today($timezone);
        $periode = $validated['periode'] ?? 'bulanan';

        switch ($periode) {
            case 'hari_ini':
                $start = $today->copy()->startOfDay();
                $end = $today->copy()->endOfDay();
                $labelPeriode = 'Hari Ini';
                break;

            case 'mingguan':
                $start = $today->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
                $end = $today->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();
                $labelPeriode = 'Minggu Ini';
                break;

            case 'tahunan':
                $start = $today->copy()->startOfYear()->startOfDay();
                $end = $today->copy()->endOfYear()->endOfDay();
                $labelPeriode = 'Tahun ' . $today->format('Y');
                break;

            case 'custom':
                $start = Carbon::createFromFormat('Y-m-d', $validated['tanggal_mulai'], $timezone)->startOfDay();
                $end = Carbon::createFromFormat('Y-m-d', $validated['tanggal_akhir'], $timezone)->endOfDay();
                $labelPeriode = $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y');
                break;

            default:
                $start = $today->copy()->startOfMonth()->startOfDay();
                $end = $today->copy()->endOfMonth()->endOfDay();
                $labelPeriode = $today->translatedFormat('F Y');
                break;
        }

        // Grafik harian untuk rentang sampai 31 hari, dan bulanan untuk rentang lebih panjang.
        $grafikBulanan = $periode === 'tahunan'
            || ($periode === 'custom' && $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()) > 30);

        $formatBucket = $grafikBulanan ? '%Y-%m' : '%Y-%m-%d';

        $bucketTransaksi = TransaksiPembayaran::query()
            ->where('status', 'lunas')
            ->whereBetween('dibayar_at', [$start, $end])
            ->selectRaw("DATE_FORMAT(dibayar_at, '{$formatBucket}') as periode, SUM(total_tagihan) as total")
            ->groupBy('periode')
            ->pluck('total', 'periode');

        $bucketRawatInap = RawatInap::query()
            ->where('status_bayar', 'lunas')
            ->whereBetween('dibayar_at', [$start, $end])
            ->selectRaw("DATE_FORMAT(dibayar_at, '{$formatBucket}') as periode, SUM(biaya_kamar) as total")
            ->groupBy('periode')
            ->pluck('total', 'periode');

        // Pendapatan gabungan per periode: rawat jalan (termasuk obat) + rawat inap (biaya kamar).
        $pendapatanPerBucket = collect($bucketTransaksi->all());
        foreach ($bucketRawatInap as $key => $nilai) {
            $pendapatanPerBucket[$key] = (float) ($pendapatanPerBucket[$key] ?? 0) + (float) $nilai;
        }

        $kunjunganPerBucket = Pendaftaran::query()
            ->whereBetween('tanggal_daftar', [$start->toDateString(), $end->toDateString()])
            ->selectRaw("DATE_FORMAT(tanggal_daftar, '{$formatBucket}') as periode, COUNT(*) as total")
            ->groupBy('periode')
            ->pluck('total', 'periode');

        $grafikPendapatan = collect();
        $grafikKunjungan = collect();

        if ($grafikBulanan) {
            $cursor = $start->copy()->startOfMonth();
            $last = $end->copy()->startOfMonth();

            while ($cursor->lte($last)) {
                $key = $cursor->format('Y-m');
                $label = $cursor->translatedFormat('M Y');

                $grafikPendapatan->push([
                    'label' => $label,
                    'nilai' => (float) ($pendapatanPerBucket[$key] ?? 0),
                ]);

                $grafikKunjungan->push([
                    'label' => $label,
                    'nilai' => (int) ($kunjunganPerBucket[$key] ?? 0),
                ]);

                $cursor->addMonth();
            }
        } else {
            $cursor = $start->copy()->startOfDay();
            $last = $end->copy()->startOfDay();

            while ($cursor->lte($last)) {
                $key = $cursor->format('Y-m-d');

                $grafikPendapatan->push([
                    'label' => $cursor->format('d/m'),
                    'nilai' => (float) ($pendapatanPerBucket[$key] ?? 0),
                ]);

                $grafikKunjungan->push([
                    'label' => $cursor->format('d/m'),
                    'nilai' => (int) ($kunjunganPerBucket[$key] ?? 0),
                ]);

                $cursor->addDay();
            }
        }

        // Rincian pendapatan. Obat rawat jalan diambil dari biaya_obat agar tidak dihitung dua kali.
        $rekapTransaksi = TransaksiPembayaran::query()
            ->where('status', 'lunas')
            ->whereBetween('dibayar_at', [$start, $end])
            ->selectRaw('COALESCE(SUM(biaya_konsultasi + biaya_tindakan), 0) as jasa, COALESCE(SUM(biaya_obat), 0) as obat')
            ->first();

        $pendapatanRawatJalan = (float) $rekapTransaksi->jasa;
        $pendapatanObat = (float) $rekapTransaksi->obat;

        $pendapatanRawatInap = (float) RawatInap::query()
            ->where('status_bayar', 'lunas')
            ->whereBetween('dibayar_at', [$start, $end])
            ->sum('biaya_kamar');

        $pendapatanPeriode = $pendapatanRawatJalan + $pendapatanObat + $pendapatanRawatInap;

        $kunjunganPeriode = Pendaftaran::query()
            ->whereBetween('tanggal_daftar', [$start->toDateString(), $end->toDateString()])
            ->count();

        $pelayananSelesaiPeriode = Pendaftaran::query()
            ->whereBetween('tanggal_daftar', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'selesai')
            ->count();

        // Total pasien merupakan jumlah pasien terdaftar sepanjang waktu, bukan dibatasi periode.
        $totalPasien = Pasien::count();

        $maxPendapatan = max(1, (float) $grafikPendapatan->max('nilai'));
        $maxKunjungan = max(1, (int) $grafikKunjungan->max('nilai'));

        $kunjunganPerPoli = Pendaftaran::query()
            ->select('poli', DB::raw('COUNT(*) as total'))
            ->whereBetween('tanggal_daftar', [$start->toDateString(), $end->toDateString()])
            ->groupBy('poli')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        $dokterTeratas = Pendaftaran::query()
            ->join('users', 'users.id', '=', 'pendaftarans.dokter_id')
            ->select(
                'users.name',
                'users.poli',
                DB::raw('COUNT(pendaftarans.id) as total')
            )
            ->whereBetween('pendaftarans.tanggal_daftar', [$start->toDateString(), $end->toDateString()])
            ->groupBy('users.id', 'users.name', 'users.poli')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Pendapatan per poli punya filter periode sendiri (terpisah dari filter periode utama).
        $periodePoli = (string) $request->get('periode_poli', 'bulanan');
        $tanggalMulaiPoli = (string) $request->get('tanggal_mulai_poli', '');
        $tanggalAkhirPoli = (string) $request->get('tanggal_akhir_poli', '');

        if (!in_array($periodePoli, ['hari_ini', 'mingguan', 'bulanan', 'tahunan', 'custom'], true)) {
            $periodePoli = 'bulanan';
        }

        if ($periodePoli === 'custom' && !(
            $this->tanggalValid($tanggalMulaiPoli) && $this->tanggalValid($tanggalAkhirPoli)
            && $tanggalAkhirPoli >= $tanggalMulaiPoli
        )) {
            $periodePoli = 'bulanan';
        }

        switch ($periodePoli) {
            case 'hari_ini':
                $startPoli = $today->copy()->startOfDay();
                $endPoli = $today->copy()->endOfDay();
                $labelPeriodePoli = 'Hari Ini';
                break;
            case 'mingguan':
                $startPoli = $today->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
                $endPoli = $today->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();
                $labelPeriodePoli = 'Minggu Ini';
                break;
            case 'tahunan':
                $startPoli = $today->copy()->startOfYear()->startOfDay();
                $endPoli = $today->copy()->endOfYear()->endOfDay();
                $labelPeriodePoli = 'Tahun ' . $today->format('Y');
                break;
            case 'custom':
                $startPoli = Carbon::createFromFormat('Y-m-d', $tanggalMulaiPoli, $timezone)->startOfDay();
                $endPoli = Carbon::createFromFormat('Y-m-d', $tanggalAkhirPoli, $timezone)->endOfDay();
                $labelPeriodePoli = $startPoli->format('d/m/Y') . ' - ' . $endPoli->format('d/m/Y');
                break;
            default:
                $startPoli = $today->copy()->startOfMonth()->startOfDay();
                $endPoli = $today->copy()->endOfMonth()->endOfDay();
                $labelPeriodePoli = $today->translatedFormat('F Y');
        }

        // Daftar poli diambil dari semua dokter dan semua pendaftaran, supaya poli yang belum punya kunjungan tetap muncul.
        $polisDokter = \App\Models\User::query()
            ->where('role', 'dokter')
            ->whereNotNull('poli')
            ->where('poli', '!=', '')
            ->distinct()
            ->pluck('poli');

        $polisPendaftaran = Pendaftaran::query()
            ->whereNotNull('poli')
            ->where('poli', '!=', '')
            ->distinct()
            ->pluck('poli');

        $polis = $polisDokter->merge($polisPendaftaran)->unique()->sort()->values();

        $jalanPerPoli = DB::table('transaksi_pembayarans')
            ->join('pendaftarans', 'pendaftarans.id', '=', 'transaksi_pembayarans.pendaftaran_id')
            ->where('transaksi_pembayarans.status', 'lunas')
            ->whereBetween('transaksi_pembayarans.dibayar_at', [$startPoli, $endPoli])
            ->groupBy('pendaftarans.poli')
            ->select(
                'pendaftarans.poli',
                DB::raw('SUM(transaksi_pembayarans.total_tagihan) as total'),
                DB::raw('COUNT(transaksi_pembayarans.id) as jumlah')
            )
            ->get()
            ->keyBy('poli');

        $inapPerPoli = DB::table('rawat_inaps')
            ->join('pendaftarans', 'pendaftarans.id', '=', 'rawat_inaps.pendaftaran_id')
            ->where('rawat_inaps.status_bayar', 'lunas')
            ->whereBetween('rawat_inaps.dibayar_at', [$startPoli, $endPoli])
            ->groupBy('pendaftarans.poli')
            ->select('pendaftarans.poli', DB::raw('SUM(rawat_inaps.biaya_kamar) as total'))
            ->get()
            ->keyBy('poli');

        $rincianPoli = $polis->map(function ($poli) use ($jalanPerPoli, $inapPerPoli) {
            $jalan = (float) ($jalanPerPoli[$poli]->total ?? 0);
            $inap = (float) ($inapPerPoli[$poli]->total ?? 0);

            return [
                'poli' => $poli,
                'jumlah_transaksi' => (int) ($jalanPerPoli[$poli]->jumlah ?? 0),
                'rawat_jalan' => $jalan,
                'rawat_inap' => $inap,
                'total' => $jalan + $inap,
            ];
        });

        // Pilihan poli: kosong = perbandingan semua poli, dipilih = detail satu poli.
        $poliDipilih = (string) $request->get('poli', '');
        if ($poliDipilih !== '' && !$polis->contains($poliDipilih)) {
            $poliDipilih = '';
        }

        $totalSemuaPoli = (float) $rincianPoli->sum('total');
        $rincianPoli = $rincianPoli->map(function ($baris) use ($totalSemuaPoli) {
            $baris['persen'] = $totalSemuaPoli > 0 ? round($baris['total'] / $totalSemuaPoli * 100, 1) : 0;

            return $baris;
        });

        $rincianPoli = $rincianPoli->sortByDesc('total')->values();

        $rincianPoliTampil = $poliDipilih === ''
            ? $rincianPoli
            : $rincianPoli->where('poli', $poliDipilih)->values();

        // Perusahaan obat terbanyak: dihitung dari jumlah unit obat yang diserahkan pada periode.
        // Nama obat sengaja tidak ditampilkan, hanya nama perusahaan.
        $perusahaanTerbanyak = DB::table('resep_details')
            ->join('reseps', 'reseps.id', '=', 'resep_details.resep_id')
            ->join('obats', 'obats.id', '=', 'resep_details.obat_id')
            ->where('reseps.status', 'selesai')
            ->whereBetween('reseps.diserahkan_at', [$start, $end])
            ->whereNotNull('obats.perusahaan')
            ->where('obats.perusahaan', '!=', '')
            ->selectRaw('TRIM(obats.perusahaan) as perusahaan, SUM(resep_details.jumlah) as total, COUNT(DISTINCT obats.id) as jenis_obat')
            ->groupByRaw('TRIM(obats.perusahaan)')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return view('kepala_rs.dashboard', compact(
            'periode',
            'start',
            'end',
            'labelPeriode',
            'grafikBulanan',
            'pendapatanPeriode',
            'pendapatanRawatJalan',
            'pendapatanObat',
            'pendapatanRawatInap',
            'kunjunganPeriode',
            'pelayananSelesaiPeriode',
            'totalPasien',
            'grafikPendapatan',
            'grafikKunjungan',
            'maxPendapatan',
            'maxKunjungan',
            'kunjunganPerPoli',
            'dokterTeratas',
            'rincianPoli',
            'rincianPoliTampil',
            'poliDipilih',
            'polis',
            'totalSemuaPoli',
            'periodePoli',
            'tanggalMulaiPoli',
            'tanggalAkhirPoli',
            'labelPeriodePoli',
            'perusahaanTerbanyak'
        ));
    }
}
