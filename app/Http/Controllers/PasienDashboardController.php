<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Support\JadwalDokterService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PasienDashboardController extends Controller
{
    private function pasien(): Pasien
    {
        abort_unless(auth()->check() && auth()->user()->role === 'pasien', 403, 'Halaman ini hanya untuk pasien.');

        $pasien = Pasien::where('user_id', auth()->id())->first();
        abort_unless($pasien, 422, 'Akun pasien belum terhubung dengan data pasien. Hubungi admin rumah sakit.');

        return $pasien;
    }

    public function index()
    {
        $pasien = $this->pasien();

        $pendaftarans = Pendaftaran::with([
            'dokter',
            'rekamMedis',
            'resep.details.obat',
        ])
            ->where('pasien_id', $pasien->id)
            ->orderByDesc('tanggal_daftar')
            ->orderByDesc('id')
            ->take(20)
            ->get();

        $pendaftaranAktif = $pendaftarans->first(fn ($item) => in_array($item->status, [
            'menunggu', 'diperiksa', 'menunggu_apotek', 'menunggu_obat'
        ], true));

        $totalKunjungan = Pendaftaran::where('pasien_id', $pasien->id)->count();
        $totalSelesai = Pendaftaran::where('pasien_id', $pasien->id)->where('status', 'selesai')->count();
        $totalResep = $pasien->reseps()->count();

        return view('pasien.dashboard', compact(
            'pasien',
            'pendaftarans',
            'pendaftaranAktif',
            'totalKunjungan',
            'totalSelesai',
            'totalResep'
        ));
    }

    public function booking()
    {
        $pasien = $this->pasien();

        $polis = User::where('role', 'dokter')
            ->whereNotNull('poli')
            ->where('poli', '!=', '')
            ->select('poli')
            ->distinct()
            ->orderBy('poli')
            ->pluck('poli');

        return view('pasien.booking', compact('pasien', 'polis'));
    }

    public function getDokterByPoli(Request $request, string $poli)
    {
        $this->pasien();

        $validated = $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
        ], [
            'tanggal.required' => 'Pilih tanggal kunjungan terlebih dahulu.',
            'tanggal.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
        ]);

        $poliName = trim(urldecode($poli));
        $tanggal = Carbon::parse($validated['tanggal'], 'Asia/Jakarta');
        $hari = JadwalDokterService::hariIndonesia($tanggal);

        $dokters = User::where('role', 'dokter')
            ->where('poli', $poliName)
            ->with('jadwalDokters')
            ->orderBy('name')
            ->get()
            ->map(function (User $dokter) use ($tanggal, $hari) {
                $jadwal = JadwalDokterService::jadwalPada($dokter, $tanggal);
                $jumlahBooking = Pendaftaran::where('dokter_id', $dokter->id)
                    ->whereDate('tanggal_daftar', $tanggal->toDateString())
                    ->where('status', '!=', 'batal')
                    ->count();
                $kuotaPenuh = $jumlahBooking >= max(1, (int) ($dokter->kuota_harian ?? 10));
                $slots = ($jadwal && !$kuotaPenuh)
                    ? JadwalDokterService::buildSlots($dokter, $tanggal, $jadwal)
                    : [];

                return [
                    'id' => $dokter->id,
                    'name' => $dokter->name,
                    'poli' => $dokter->poli,
                    'jadwal_mingguan' => JadwalDokterService::ringkasan($dokter),
                    'hari_praktik' => array_column(JadwalDokterService::ringkasan($dokter), 'hari'),
                    'jam_mulai' => $jadwal['jam_mulai'] ?? null,
                    'jam_selesai' => $jadwal['jam_selesai'] ?? null,
                    'tersedia' => $jadwal !== null && !$kuotaPenuh && count($slots) > 0,
                    'slots' => $slots,
                    'keterangan' => $jadwal === null
                        ? "Tidak praktik hari {$hari}"
                        : ($kuotaPenuh ? 'Kuota harian penuh' : (count($slots) === 0 ? 'Tidak ada jam yang masih tersedia' : 'Tersedia')),
                ];
            })
            ->filter(fn (array $dokter) => $dokter['tersedia'])
            ->values();

        return response()->json([
            'success' => true,
            'hari' => $hari,
            'dokters' => $dokters,
        ]);
    }

    public function storeBooking(Request $request)
    {
        $pasien = $this->pasien();

        $validated = $request->validate([
            'poli' => ['required', 'string', 'max:255', Rule::exists('users', 'poli')->where(fn ($query) => $query->where('role', 'dokter'))],
            'dokter_id' => ['required', 'integer', Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'dokter'))],
            'tanggal_daftar' => ['required', 'date', 'after_or_equal:today'],
            'jam_daftar' => ['required', 'date_format:H:i'],
        ], [
            'poli.required' => 'Poliklinik wajib dipilih.',
            'poli.exists' => 'Poliklinik tidak valid.',
            'dokter_id.required' => 'Dokter wajib dipilih.',
            'dokter_id.exists' => 'Dokter tidak valid.',
            'tanggal_daftar.required' => 'Tanggal kunjungan wajib dipilih.',
            'tanggal_daftar.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'jam_daftar.required' => 'Jam kunjungan wajib dipilih.',
            'jam_daftar.date_format' => 'Format jam kunjungan tidak valid.',
        ]);

        $tanggal = Carbon::parse($validated['tanggal_daftar'], 'Asia/Jakarta');

        try {
            $pendaftaran = DB::transaction(function () use ($validated, $pasien, $tanggal) {
                $dokter = User::where('id', $validated['dokter_id'])
                    ->where('role', 'dokter')
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($dokter->poli !== $validated['poli']) {
                    throw new Exception('Dokter yang dipilih tidak sesuai dengan poliklinik.');
                }

                $dokter->load('jadwalDokters');
                $jadwal = JadwalDokterService::jadwalPada($dokter, $tanggal);
                if (!$jadwal) {
                    $hari = JadwalDokterService::hariIndonesia($tanggal);
                    throw new Exception("{$dokter->name} tidak praktik pada hari {$hari}.");
                }

                $availableSlots = JadwalDokterService::buildSlots($dokter, $tanggal, $jadwal);
                if (!in_array($validated['jam_daftar'], $availableSlots, true)) {
                    throw new Exception('Jam kunjungan sudah tidak tersedia atau berada di luar jadwal dokter (maksimal pukul 20:00 WIB).');
                }

                $jumlahBooking = Pendaftaran::where('dokter_id', $dokter->id)
                    ->whereDate('tanggal_daftar', $tanggal->toDateString())
                    ->where('status', '!=', 'batal')
                    ->count();

                if ($jumlahBooking >= max(1, (int) ($dokter->kuota_harian ?? 10))) {
                    throw new Exception('Kuota harian dokter sudah penuh. Silakan pilih dokter atau tanggal lain.');
                }

                $duplikat = Pendaftaran::where('pasien_id', $pasien->id)
                    ->whereDate('tanggal_daftar', $tanggal->toDateString())
                    ->whereIn('status', ['menunggu', 'diperiksa', 'menunggu_apotek', 'menunggu_obat'])
                    ->exists();

                if ($duplikat) {
                    throw new Exception('Anda masih memiliki pendaftaran aktif pada tanggal tersebut.');
                }

                $slotTerpakai = Pendaftaran::where('dokter_id', $dokter->id)
                    ->whereDate('tanggal_daftar', $tanggal->toDateString())
                    ->where('jam_daftar', $validated['jam_daftar'] . ':00')
                    ->where('status', '!=', 'batal')
                    ->exists();

                if ($slotTerpakai) {
                    throw new Exception('Jam kunjungan baru saja dipilih pasien lain. Silakan pilih jam lain.');
                }

                $lastNumber = Pendaftaran::whereDate('tanggal_daftar', $tanggal->toDateString())
                    ->where('poli', $validated['poli'])
                    ->get()
                    ->map(fn ($item) => (int) preg_replace('/\D/', '', (string) $item->no_antrean))
                    ->max() ?? 0;

                $pendaftaran = Pendaftaran::create([
                    'pasien_id' => $pasien->id,
                    'poli' => $validated['poli'],
                    'dokter_id' => $dokter->id,
                    'tanggal_daftar' => $tanggal->toDateString(),
                    'jam_daftar' => $validated['jam_daftar'] . ':00',
                    'no_antrean' => 'A-' . str_pad((string) ($lastNumber + 1), 3, '0', STR_PAD_LEFT),
                    'status' => 'menunggu',
                ]);

                $pendaftaran->update([
                    'kode_booking' => 'REG-' . $tanggal->format('Ymd') . '-' . str_pad((string) $pendaftaran->id, 5, '0', STR_PAD_LEFT),
                ]);

                return $pendaftaran;
            });

            return redirect()->route('pasien.dashboard')
                ->with('success', 'Booking berhasil. Nomor antrean Anda: ' . $pendaftaran->no_antrean);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

}
