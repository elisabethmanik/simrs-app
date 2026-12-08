<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\StokObatMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ObatController extends Controller
{
    private function ensureCanView(): void
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, ['admin', 'dokter', 'apoteker', 'farmasi', 'kepala_rs'], true),
            403,
            'Anda tidak memiliki akses ke data obat.'
        );
    }

    private function ensurePharmacy(): void
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, ['apoteker', 'farmasi'], true),
            403,
            'Hanya petugas farmasi yang dapat mengelola obat dan stok.'
        );
    }

    public function index(Request $request)
    {
        $this->ensureCanView();

        // Kepala RS hanya melihat ringkasan per perusahaan, tanpa nama obat, kategori, atau harga.
        if (auth()->user()->role === 'kepala_rs') {
            return $this->ringkasanPerusahaan();
        }

        $search = trim((string) $request->get('search', ''));
        $filter = (string) $request->get('filter', 'semua');

        $obats = Obat::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_obat', 'like', "%{$search}%")
                        ->orWhere('nama_obat', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('kandungan', 'like', "%{$search}%");
                });
            })
            ->when($filter === 'habis', fn ($query) => $query->where('stok', 0))
            ->when($filter === 'menipis', fn ($query) => $query->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0))
            ->when($filter === 'kedaluwarsa', fn ($query) => $query->whereNotNull('tanggal_kedaluwarsa')->whereDate('tanggal_kedaluwarsa', '<', today()))
            ->orderBy('nama_obat')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Obat::count(),
            'tersedia' => Obat::whereColumn('stok', '>', 'stok_minimum')->count(),
            'menipis' => Obat::whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0)->count(),
            'habis' => Obat::where('stok', 0)->count(),
        ];

        return view('obats.index', compact('obats', 'search', 'filter', 'stats'));
    }

    private function ringkasanPerusahaan()
    {
        // Dikelompokkan di PHP (bukan GROUP BY SQL) supaya aman di mode MySQL apa pun.
        $ringkasan = Obat::query()
            ->get(['id', 'perusahaan', 'stok'])
            ->groupBy(fn ($obat) => trim((string) $obat->perusahaan) !== '' ? trim((string) $obat->perusahaan) : 'Belum diisi')
            ->map(fn ($grup, $nama) => (object) [
                'perusahaan' => $nama,
                'jenis_obat' => $grup->count(),
                'total_stok' => (int) $grup->sum('stok'),
            ])
            ->sortByDesc('total_stok')
            ->values();

        $stats = [
            'perusahaan' => $ringkasan->where('perusahaan', '!=', 'Belum diisi')->count(),
            'jenis_obat' => Obat::count(),
            'total_stok' => (int) Obat::sum('stok'),
        ];

        return view('obats.perusahaan', compact('ringkasan', 'stats'));
    }

    public function create()
    {
        $this->ensurePharmacy();
        $alternatifs = Obat::orderBy('nama_obat')->get();

        return view('obats.create', compact('alternatifs'));
    }

    public function store(Request $request)
    {
        $this->ensurePharmacy();

        $validated = $request->validate($this->rules(), $this->messages());

        DB::transaction(function () use ($validated) {
            $alternatifIds = $validated['alternatif_ids'] ?? [];
            unset($validated['alternatif_ids']);

            $obat = Obat::create($validated);

            if ((int) $obat->stok > 0) {
                StokObatMovement::create([
                    'obat_id' => $obat->id,
                    'user_id' => auth()->id(),
                    'tipe' => 'masuk',
                    'jumlah' => $obat->stok,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $obat->stok,
                    'keterangan' => 'Stok awal obat',
                ]);
            }

            $this->syncAlternatives($obat, $alternatifIds);
        });

        return redirect()->route('obats.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        $this->ensurePharmacy();
        $obat->load('alternatifObats');
        $alternatifs = Obat::whereKeyNot($obat->id)->orderBy('nama_obat')->get();

        return view('obats.edit', compact('obat', 'alternatifs'));
    }

    public function update(Request $request, Obat $obat)
    {
        $this->ensurePharmacy();

        $rules = $this->rules($obat);
        unset($rules['stok']);

        $validated = $request->validate($rules, $this->messages());

        DB::transaction(function () use ($validated, $obat) {
            $alternatifIds = $validated['alternatif_ids'] ?? [];
            unset($validated['alternatif_ids']);

            $obat->update($validated);
            $this->syncAlternatives($obat, $alternatifIds);
        });

        return redirect()->route('obats.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function show(Obat $obat)
    {
        abort_if(auth()->user()->role === 'kepala_rs', 403, 'Kepala RS tidak dapat melihat detail obat.');

        $this->ensureCanView();

        $obat->load(['alternatifObats', 'movements.user']);
        $movements = $obat->movements()->with('user')->latest()->paginate(20);

        return view('obats.show', compact('obat', 'movements'));
    }

    public function tambahStok(Request $request, Obat $obat)
    {
        $this->ensurePharmacy();

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000000'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'jumlah.required' => 'Jumlah stok masuk wajib diisi.',
            'jumlah.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah stok minimal 1.',
        ]);

        DB::transaction(function () use ($obat, $validated) {
            $locked = Obat::whereKey($obat->id)->lockForUpdate()->firstOrFail();
            $before = (int) $locked->stok;
            $after = $before + (int) $validated['jumlah'];

            $locked->update(['stok' => $after]);

            StokObatMovement::create([
                'obat_id' => $locked->id,
                'user_id' => auth()->id(),
                'tipe' => 'masuk',
                'jumlah' => (int) $validated['jumlah'],
                'stok_sebelum' => $before,
                'stok_sesudah' => $after,
                'keterangan' => trim((string) ($validated['keterangan'] ?? '')) ?: 'Penambahan stok farmasi',
            ]);
        });

        return back()->with('success', 'Stok obat berhasil ditambahkan.');
    }

    public function keluarkanStok(Request $request, Obat $obat)
    {
        $this->ensurePharmacy();

        $validated = $request->validate([
            'jumlah_keluar' => ['required', 'integer', 'min:1', 'max:1000000'],
            'keterangan_keluar' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'jumlah_keluar.required' => 'Jumlah stok keluar wajib diisi.',
            'jumlah_keluar.min' => 'Jumlah stok keluar minimal 1.',
            'keterangan_keluar.required' => 'Alasan stok keluar wajib diisi.',
        ]);

        DB::transaction(function () use ($obat, $validated) {
            $locked = Obat::whereKey($obat->id)->lockForUpdate()->firstOrFail();
            $jumlah = (int) $validated['jumlah_keluar'];

            abort_if($jumlah > (int) $locked->stok, 422, 'Jumlah stok keluar melebihi stok yang tersedia.');

            $before = (int) $locked->stok;
            $after = $before - $jumlah;
            $locked->update(['stok' => $after]);

            StokObatMovement::create([
                'obat_id' => $locked->id,
                'user_id' => auth()->id(),
                'tipe' => 'keluar_manual',
                'jumlah' => $jumlah,
                'stok_sebelum' => $before,
                'stok_sesudah' => $after,
                'keterangan' => trim($validated['keterangan_keluar']),
            ]);
        });

        return back()->with('success', 'Stok keluar berhasil dicatat.');
    }

    private function rules(?Obat $obat = null): array
    {
        return [
            'kode_obat' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9\-]+$/', Rule::unique('obats', 'kode_obat')->ignore($obat?->id)],
            'nama_obat' => ['required', 'string', 'min:3', 'max:255'],
            'perusahaan' => ['nullable', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'kandungan' => ['nullable', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0', 'max:1000000'],
            'stok_minimum' => ['required', 'integer', 'min:0', 'max:1000000'],
            'harga_beli' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'harga_jual' => ['required', 'numeric', 'min:0', 'gte:harga_beli', 'max:999999999999'],
            'tanggal_kedaluwarsa' => ['nullable', 'date'],
            'alternatif_ids' => ['nullable', 'array', 'max:20'],
            'alternatif_ids.*' => ['integer', 'distinct', Rule::exists('obats', 'id')->where(fn ($q) => $obat ? $q->where('id', '!=', $obat->id) : $q)],
        ];
    }

    private function messages(): array
    {
        return [
            'kode_obat.required' => 'Kode obat wajib diisi.',
            'kode_obat.regex' => 'Kode obat hanya boleh berisi huruf, angka, dan tanda hubung.',
            'kode_obat.unique' => 'Kode obat sudah digunakan.',
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'stok.required' => 'Stok awal wajib diisi.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_beli.min' => 'Harga beli tidak boleh negatif.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.gte' => 'Harga jual tidak boleh lebih kecil dari harga beli.',
            'harga_jual.min' => 'Harga jual tidak boleh negatif.',
            'tanggal_kedaluwarsa.date' => 'Tanggal kedaluwarsa tidak valid.',
            'alternatif_ids.*.distinct' => 'Obat alternatif tidak boleh dipilih dua kali.',
            'alternatif_ids.*.exists' => 'Pilihan obat alternatif tidak valid.',
        ];
    }

    private function syncAlternatives(Obat $obat, array $alternatifIds): void
    {
        $alternatifIds = collect($alternatifIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0 && $id !== $obat->id)
            ->unique()
            ->values()
            ->all();

        DB::table('obat_alternatifs')
            ->where('obat_id', $obat->id)
            ->orWhere('alternatif_obat_id', $obat->id)
            ->delete();

        foreach ($alternatifIds as $alternatifId) {
            DB::table('obat_alternatifs')->insertOrIgnore([
                [
                    'obat_id' => $obat->id,
                    'alternatif_obat_id' => $alternatifId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'obat_id' => $alternatifId,
                    'alternatif_obat_id' => $obat->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
