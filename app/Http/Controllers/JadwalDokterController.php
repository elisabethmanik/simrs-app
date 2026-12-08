<?php

namespace App\Http\Controllers;

use App\Models\JadwalDokter;
use App\Models\User;
use App\Support\JadwalDokterService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JadwalDokterController extends Controller
{
    private const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    private const BATAS_TUTUP = '20:00';

    public function index(Request $request)
    {
        $poli = trim((string) $request->get('poli', ''));

        $polis = User::where('role', 'dokter')
            ->whereNotNull('poli')
            ->where('poli', '!=', '')
            ->select('poli')
            ->distinct()
            ->orderBy('poli')
            ->pluck('poli');

        $dokters = User::where('role', 'dokter')
            ->whereNotNull('poli')
            ->where('poli', '!=', '')
            ->when($poli !== '', fn ($query) => $query->where('poli', $poli))
            ->with(['jadwalDokters' => fn ($query) => $query->where('aktif', true)])
            ->orderBy('poli')
            ->orderBy('name')
            ->get();

        // Gunakan ringkasan jadwal yang sama dengan proses booking online,
        // termasuk fallback data jadwal lama bila belum ada jadwal aktif di tabel baru.
        $dokters->each(function ($dokter) {
            $dokter->setAttribute('jadwal_tampil', JadwalDokterService::ringkasan($dokter));
        });

        $kelompokDokter = $dokters->groupBy('poli');

        // Pasien yang sudah login melihat jadwal di dalam layout aplikasi (sama seperti admin).
        if (auth()->check() && auth()->user()->role === 'pasien') {
            return view('jadwal_dokter.pasien', compact('polis', 'poli', 'kelompokDokter'));
        }

        return view('jadwal_dokter.index', compact('polis', 'poli', 'kelompokDokter'));
    }

    public function manage(Request $request)
    {
        $this->ensureAdmin();

        $poli = trim((string) $request->get('poli', ''));

        $polis = User::where('role', 'dokter')
            ->whereNotNull('poli')
            ->where('poli', '!=', '')
            ->select('poli')
            ->distinct()
            ->orderBy('poli')
            ->pluck('poli');

        $dokters = User::where('role', 'dokter')
            ->whereNotNull('poli')
            ->where('poli', '!=', '')
            ->when($poli !== '', fn ($query) => $query->where('poli', $poli))
            ->with(['jadwalDokters' => fn ($query) => $query->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")])
            ->orderBy('poli')
            ->orderBy('name')
            ->get();

        return view('jadwal_dokter.manage', [
            'dokters' => $dokters,
            'polis' => $polis,
            'poli' => $poli,
            'hariList' => self::HARI,
            'batasTutup' => self::BATAS_TUTUP,
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $this->validateSchedule($request);

        $exists = JadwalDokter::where('dokter_id', $validated['dokter_id'])
            ->where('hari', $validated['hari'])
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'hari' => 'Dokter tersebut sudah memiliki jadwal pada hari yang dipilih. Edit jadwal yang sudah ada.',
            ]);
        }

        JadwalDokter::create($validated);

        return back()->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }

    public function update(Request $request, JadwalDokter $jadwalDokter)
    {
        $this->ensureAdmin();

        $validated = $this->validateSchedule($request, $jadwalDokter->id);
        $jadwalDokter->update($validated);

        return back()->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    public function destroy(JadwalDokter $jadwalDokter)
    {
        $this->ensureAdmin();
        $jadwalDokter->delete();

        return back()->with('success', 'Jadwal dokter berhasil dihapus.');
    }

    private function validateSchedule(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'dokter_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'dokter')),
            ],
            'hari' => ['required', Rule::in(self::HARI)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'dokter_id.required' => 'Dokter wajib dipilih.',
            'dokter_id.exists' => 'Dokter tidak valid.',
            'hari.required' => 'Hari praktik wajib dipilih.',
            'hari.in' => 'Hari praktik tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai harus HH:MM.',
            'jam_selesai.date_format' => 'Format jam selesai harus HH:MM.',
        ]);

        if ($validated['jam_mulai'] >= $validated['jam_selesai']) {
            throw ValidationException::withMessages([
                'jam_selesai' => 'Jam selesai harus lebih besar dari jam mulai.',
            ]);
        }

        if ($validated['jam_selesai'] > self::BATAS_TUTUP) {
            throw ValidationException::withMessages([
                'jam_selesai' => 'Jam praktik maksimal sampai pukul 20:00 WIB.',
            ]);
        }

        $duplicate = JadwalDokter::where('dokter_id', $validated['dokter_id'])
            ->where('hari', $validated['hari'])
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'hari' => 'Dokter tersebut sudah memiliki jadwal pada hari yang dipilih.',
            ]);
        }

        $validated['aktif'] = $request->boolean('aktif', true);

        return $validated;
    }

    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Hanya admin yang dapat mengelola jadwal dokter.'
        );
    }
}
