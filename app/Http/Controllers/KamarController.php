<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TempatTidur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KamarController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Hanya admin yang dapat mengelola kamar dan tempat tidur.'
        );
    }

    public function index()
    {
        $this->ensureAdmin();

        $kamars = Kamar::with('tempatTidurs')
            ->orderBy('kelas')
            ->orderBy('kode')
            ->get();

        return view('kamars.index', compact('kamars'));
    }

    public function create()
    {
        $this->ensureAdmin();

        $kelasOptions = Kamar::query()->distinct()->orderBy('kelas')->pluck('kelas');

        return view('kamars.create', compact('kelasOptions'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', 'alpha_dash', Rule::unique('kamars', 'kode')],
            'nama' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:50'],
            'tarif_per_hari' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'jumlah_tempat_tidur' => ['required', 'integer', 'min:1', 'max:50'],
            'fasilitas' => ['nullable', 'string', 'max:1000'],
        ], [
            'kode.unique' => 'Kode kamar sudah dipakai.',
            'kode.alpha_dash' => 'Kode kamar hanya boleh huruf, angka, strip, dan garis bawah.',
            'tarif_per_hari.required' => 'Tarif per hari wajib diisi.',
            'jumlah_tempat_tidur.required' => 'Jumlah tempat tidur wajib diisi.',
        ]);

        DB::transaction(function () use ($validated) {
            $kamar = Kamar::create([
                'kode' => strtoupper(trim($validated['kode'])),
                'nama' => trim($validated['nama']),
                'kelas' => trim($validated['kelas']),
                'tarif_per_hari' => $validated['tarif_per_hari'],
                'fasilitas' => isset($validated['fasilitas']) ? trim($validated['fasilitas']) : null,
            ]);

            for ($i = 1; $i <= (int) $validated['jumlah_tempat_tidur']; $i++) {
                TempatTidur::create([
                    'kamar_id' => $kamar->id,
                    'nomor' => $kamar->kode . '-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                    'status' => 'tersedia',
                ]);
            }
        });

        return redirect()->route('kamars.index')->with('success', 'Kamar dan tempat tidur berhasil ditambahkan.');
    }

    public function tandaiTersedia(TempatTidur $tempatTidur)
    {
        $this->ensureAdmin();

        if ($tempatTidur->status !== 'dibersihkan') {
            return back()->with('error', 'Hanya tempat tidur yang sudah dibersihkan yang bisa dibuka kembali.');
        }

        $tempatTidur->update(['status' => 'tersedia']);

        return back()->with('success', "Tempat tidur {$tempatTidur->nomor} sekarang tersedia.");
    }
}
