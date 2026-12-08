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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class OnlinePendaftaranController extends Controller
{
    public function index()
    {
        if (auth()->check() && auth()->user()->role === 'pasien') {
            return redirect()->route('pasien.booking');
        }

        $polis = User::where('role', 'dokter')
            ->whereNotNull('poli')
            ->where('poli', '!=', '')
            ->select('poli')
            ->distinct()
            ->orderBy('poli')
            ->pluck('poli');

        return view('pendaftaran-online.index', compact('polis'));
    }

    /**
     * Dipertahankan untuk kompatibilitas fitur lama/status pasien.
     * Pasien lama tidak lagi booking dari form publik; mereka login ke portal pasien.
     */
    public function checkPasien(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Pasien lama melakukan booking melalui Login Pasien dan Dashboard Pasien.',
        ], 410);
    }

    public function checkStatus($keyword)
    {
        try {
            $keyword = trim(urldecode($keyword));
            $normalizedRm = preg_replace('/[^A-Za-z0-9]/', '', $keyword);

            $pasien = Pasien::where(function ($query) use ($keyword, $normalizedRm) {
                $query->where('nik', $keyword)->orWhere('no_rm', $keyword);
                if ($normalizedRm !== '') {
                    $query->orWhereRaw("REPLACE(REPLACE(no_rm, '-', ''), ' ', '') = ?", [$normalizedRm]);
                }
            })->first();

            if (!$pasien) {
                return response()->json(['success' => false, 'message' => 'Data pasien tidak ditemukan.'], 200);
            }

            $pendaftaran = Pendaftaran::with(['pasien', 'dokter'])
                ->where('pasien_id', $pasien->id)
                ->latest()
                ->first();

            if (!$pendaftaran) {
                return response()->json(['success' => false, 'message' => 'Pasien belum memiliki pendaftaran.'], 200);
            }

            $kodeBookingFormat = 'REG-' . date('Ymd', strtotime($pendaftaran->tanggal_daftar)) . '-' . preg_replace('/\D/', '', (string) $pendaftaran->no_antrean);

            return response()->json([
                'success' => true,
                'data' => [
                    'kode_booking' => $pendaftaran->kode_booking ?? $kodeBookingFormat,
                    'nomor_antrean' => $pendaftaran->no_antrean,
                    'nama_pasien' => $pendaftaran->pasien->nama ?? '-',
                    'poli' => $pendaftaran->poli,
                    'tanggal_daftar' => Carbon::parse($pendaftaran->tanggal_daftar)->translatedFormat('d F Y'),
                    'jam_daftar' => $pendaftaran->jam_daftar ? substr((string) $pendaftaran->jam_daftar, 0, 5) : '-',
                    'status' => $pendaftaran->status,
                    'nama_dokter' => $pendaftaran->dokter->name ?? '-',
                ],
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan sistem.'], 200);
        }
    }

    public function getDokterByPoli(Request $request, $poli)
    {
        $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
        ], [
            'tanggal.required' => 'Pilih tanggal kunjungan terlebih dahulu.',
            'tanggal.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
        ]);

        $poliName = trim(urldecode($poli));
        $tanggal = Carbon::parse($request->tanggal, 'Asia/Jakarta');
        $hari = JadwalDokterService::hariIndonesia($tanggal);

        $dokters = User::where('role', 'dokter')
            ->where('poli', $poliName)
            ->with('jadwalDokters')
            ->orderBy('name')
            ->get()
            ->map(function (User $dokter) use ($tanggal) {
                $jadwal = JadwalDokterService::jadwalPada($dokter, $tanggal);
                if (!$jadwal) {
                    return null;
                }

                $jumlahBooking = Pendaftaran::where('dokter_id', $dokter->id)
                    ->whereDate('tanggal_daftar', $tanggal->toDateString())
                    ->where('status', '!=', 'batal')
                    ->count();
                $kuotaPenuh = $jumlahBooking >= max(1, (int) ($dokter->kuota_harian ?? 10));
                $slots = $kuotaPenuh ? [] : JadwalDokterService::buildSlots($dokter, $tanggal, $jadwal);

                if ($kuotaPenuh || count($slots) === 0) {
                    return null;
                }

                return [
                    'id' => $dokter->id,
                    'name' => $dokter->name,
                    'poli' => $dokter->poli,
                    'jadwal_mingguan' => JadwalDokterService::ringkasan($dokter),
                    'hari_praktik' => array_column(JadwalDokterService::ringkasan($dokter), 'hari'),
                    'jam_mulai' => $jadwal['jam_mulai'],
                    'jam_selesai' => $jadwal['jam_selesai'],
                    'tersedia' => true,
                    'slots' => $slots,
                    'keterangan' => 'Tersedia',
                ];
            })
            ->filter()
            ->values();

        return response()->json([
            'success' => true,
            'hari' => $hari,
            'dokters' => $dokters,
        ]);
    }

    /**
     * Pasien baru: sekali submit membuat akun pasien + data pasien + booking.
     * Pasien lama: login, lalu booking dari dashboard pasien.
     */
    public function store(Request $request)
    {
        if (auth()->check()) {
            if (auth()->user()->role === 'pasien') {
                return redirect()->route('pasien.booking');
            }

            return back()->with('error', 'Pendaftaran Online pasien baru hanya digunakan oleh pengunjung yang belum memiliki akun.');
        }

        $validatedPasien = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'nik' => ['required', 'digits:16'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'no_hp' => ['required', 'regex:/^[0-9]{10,13}$/'],
            'alamat' => ['required', 'string', 'min:5', 'max:1000'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],
        ], [
            'nama.required' => 'Nama pasien wajib diisi.',
            'nama.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, atau tanda hubung.',
            'nik.digits' => 'NIK harus tepat 16 digit angka.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'no_hp.regex' => 'Nomor HP harus 10 sampai 13 digit angka.',
            'email.required' => 'Email wajib diisi untuk membuat akun pasien.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain. Silakan login jika itu akun Anda.',
            'password.required' => 'Password wajib dibuat untuk akun pasien.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $validatedBooking = $request->validate([
            'poli' => ['required', 'string', Rule::exists('users', 'poli')->where(fn ($query) => $query->where('role', 'dokter'))],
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

        $tanggal = Carbon::parse($validatedBooking['tanggal_daftar'], 'Asia/Jakarta');

        try {
            [$pendaftaran, $user] = DB::transaction(function () use ($validatedPasien, $validatedBooking, $tanggal) {
                if (User::where('email', Str::lower(trim($validatedPasien['email'])))->exists()) {
                    throw ValidationException::withMessages([
                        'email' => 'Email sudah digunakan akun lain. Silakan login jika itu akun Anda.',
                    ]);
                }

                $pasienLama = Pasien::where('nik', $validatedPasien['nik'])->lockForUpdate()->first();
                if ($pasienLama) {
                    $pesan = $pasienLama->user_id
                        ? 'NIK sudah terdaftar. Silakan login menggunakan akun pasien untuk membuat booking baru.'
                        : 'NIK sudah terdaftar sebagai pasien lama tetapi belum memiliki akun login. Hubungi admin rumah sakit untuk aktivasi akun.';

                    throw ValidationException::withMessages([
                        'nik' => $pesan,
                    ]);
                }

                $dokter = User::where('id', $validatedBooking['dokter_id'])
                    ->where('role', 'dokter')
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($dokter->poli !== $validatedBooking['poli']) {
                    throw new Exception('Dokter yang dipilih tidak sesuai dengan poliklinik.');
                }

                $dokter->load('jadwalDokters');
                $jadwal = JadwalDokterService::jadwalPada($dokter, $tanggal);
                if (!$jadwal) {
                    $hari = JadwalDokterService::hariIndonesia($tanggal);
                    throw new Exception("{$dokter->name} tidak praktik pada hari {$hari}.");
                }

                $availableSlots = JadwalDokterService::buildSlots($dokter, $tanggal, $jadwal);
                if (!in_array($validatedBooking['jam_daftar'], $availableSlots, true)) {
                    throw new Exception('Jam kunjungan sudah tidak tersedia atau berada di luar jadwal dokter (maksimal pukul 20:00 WIB).');
                }

                $jumlahBooking = Pendaftaran::where('dokter_id', $dokter->id)
                    ->whereDate('tanggal_daftar', $tanggal->toDateString())
                    ->where('status', '!=', 'batal')
                    ->count();

                if ($jumlahBooking >= max(1, (int) ($dokter->kuota_harian ?? 10))) {
                    throw new Exception('Kuota harian dokter sudah penuh. Silakan pilih dokter atau tanggal lain.');
                }

                $slotTerpakai = Pendaftaran::where('dokter_id', $dokter->id)
                    ->whereDate('tanggal_daftar', $tanggal->toDateString())
                    ->where('jam_daftar', $validatedBooking['jam_daftar'] . ':00')
                    ->where('status', '!=', 'batal')
                    ->lockForUpdate()
                    ->exists();

                if ($slotTerpakai) {
                    throw new Exception('Jam kunjungan baru saja dipilih pasien lain. Silakan pilih jam lain.');
                }

                $user = User::create([
                    'name' => trim($validatedPasien['nama']),
                    'email' => Str::lower(trim($validatedPasien['email'])),
                    'password' => Hash::make($validatedPasien['password']),
                    'role' => 'pasien',
                ]);

                $lastPasien = Pasien::orderByDesc('id')->lockForUpdate()->first();
                $nextNumber = ($lastPasien?->id ?? 0) + 1;
                $noRm = 'RM-' . now('Asia/Jakarta')->format('Y') . '-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

                while (Pasien::where('no_rm', $noRm)->exists()) {
                    $nextNumber++;
                    $noRm = 'RM-' . now('Asia/Jakarta')->format('Y') . '-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
                }

                $pasien = Pasien::create([
                    'user_id' => $user->id,
                    'no_rm' => $noRm,
                    'nama' => trim($validatedPasien['nama']),
                    'nik' => $validatedPasien['nik'],
                    'jenis_kelamin' => $validatedPasien['jenis_kelamin'],
                    'tanggal_lahir' => $validatedPasien['tanggal_lahir'],
                    'no_hp' => trim($validatedPasien['no_hp']),
                    'alamat' => trim($validatedPasien['alamat']),
                ]);

                $lastNumber = Pendaftaran::whereDate('tanggal_daftar', $tanggal->toDateString())
                    ->where('poli', $validatedBooking['poli'])
                    ->get()
                    ->map(fn ($item) => (int) preg_replace('/\D/', '', (string) $item->no_antrean))
                    ->max() ?? 0;

                $pendaftaran = Pendaftaran::create([
                    'pasien_id' => $pasien->id,
                    'poli' => $validatedBooking['poli'],
                    'dokter_id' => $dokter->id,
                    'tanggal_daftar' => $tanggal->toDateString(),
                    'jam_daftar' => $validatedBooking['jam_daftar'] . ':00',
                    'no_antrean' => Pendaftaran::nomorAntreanBaru($validatedBooking['poli'], $tanggal->toDateString()),
                    'status' => 'menunggu',
                ]);

                $pendaftaran->update([
                    'kode_booking' => 'REG-' . $tanggal->format('Ymd') . '-' . str_pad((string) $pendaftaran->id, 5, '0', STR_PAD_LEFT),
                ]);

                return [$pendaftaran, $user];
            });

            return redirect()->route('pendaftaran-online.sukses', $pendaftaran->id)
                ->with('success', 'Pendaftaran online berhasil. Akun pasien juga sudah dibuat.')
                ->with('akun_pasien_baru', true)
                ->with('email_pasien', $user->email);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function sukses($id)
    {
        $pendaftaran = Pendaftaran::with(['pasien', 'dokter'])->findOrFail($id);
        $estimasiJam = $pendaftaran->jam_daftar
            ? substr((string) $pendaftaran->jam_daftar, 0, 5)
            : '08:00';

        return view('pendaftaran-online.sukses', compact('pendaftaran', 'estimasiJam'));
    }

    public function lihatTiket(Request $request)
    {
        $request->validate(['keyword' => ['required', 'string']]);

        $keyword = trim((string) $request->keyword);
        $normalizedRm = preg_replace('/[^A-Za-z0-9]/', '', $keyword);

        $pasien = Pasien::where(function ($query) use ($keyword, $normalizedRm) {
            $query->where('nik', $keyword)->orWhere('no_rm', $keyword);
            if ($normalizedRm !== '') {
                $query->orWhereRaw("REPLACE(REPLACE(no_rm, '-', ''), ' ', '') = ?", [$normalizedRm]);
            }
        })->first();

        if (!$pasien) {
            return back()->with('error', 'Data pasien tidak ditemukan.');
        }

        $pendaftaran = Pendaftaran::where('pasien_id', $pasien->id)->latest()->first();

        if (!$pendaftaran) {
            return back()->with('error', 'Pasien belum memiliki riwayat pendaftaran.');
        }

        return redirect()->route('pendaftaran-online.sukses', $pendaftaran->id);
    }
}
