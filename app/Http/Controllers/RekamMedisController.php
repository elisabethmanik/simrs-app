<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Pendaftaran;
use App\Models\RekamMedis;
use App\Models\Resep;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RekamMedisController extends Controller
{
    private function ensureCanView(): void
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, ['admin', 'dokter'], true),
            403,
            'Anda tidak memiliki akses ke rekam medis.'
        );
    }

    private function ensureDoctor(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'dokter',
            403,
            'Hanya dokter yang dapat memeriksa pasien dan mengisi rekam medis.'
        );
    }

    public function index(Request $request)
    {
        $this->ensureCanView();

        $user = auth()->user();
        $search = trim((string) $request->get('search', ''));
        $normalizedRm = preg_replace('/[^A-Za-z0-9]/', '', $search);

        $historyMedis = RekamMedis::with(['pasien', 'dokter', 'pendaftaran', 'resep.details.obat'])
            ->when($user->role === 'dokter', fn ($query) => $query->where('dokter_id', $user->id))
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
                    ->orWhere('diagnosa', 'like', "%{$search}%")
                    ->orWhere('keluhan_utama', 'like', "%{$search}%")
                    ->orWhere('resep_obat', 'like', "%{$search}%")
                    ->orWhereHas('dokter', fn ($dokter) => $dokter->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('resep.details.obat', fn ($obat) => $obat->where('nama_obat', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->take(100)
            ->get();

        return view('rekam_medis.index', compact('historyMedis', 'search'));
    }

    public function panggilPasien($pendaftaran_id)
    {
        $this->ensureDoctor();

        try {
            $pendaftaran = Pendaftaran::with('pasien')->findOrFail($pendaftaran_id);

            abort_unless($pendaftaran->dokter_id === auth()->id(), 403, 'Pasien ini bukan antrean Anda.');
            abort_unless(in_array($pendaftaran->status, ['menunggu', 'diperiksa'], true), 422, 'Status pasien sudah tidak dapat diperiksa.');

            $pendaftaran->update(['status' => 'diperiksa']);

            return redirect()->route('rekam-medis.create', $pendaftaran->id)
                ->with('success', 'Pasien ' . ($pendaftaran->pasien->nama ?? '') . ' berhasil dipanggil!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memanggil pasien: ' . $e->getMessage());
        }
    }

    public function create($pendaftaran_id)
    {
        $this->ensureDoctor();

        $pendaftaran = Pendaftaran::with(['pasien', 'dokter'])->findOrFail($pendaftaran_id);

        abort_unless($pendaftaran->dokter_id === auth()->id(), 403, 'Pasien ini bukan antrean Anda.');
        abort_if(RekamMedis::where('pendaftaran_id', $pendaftaran->id)->exists(), 422, 'Rekam medis untuk pendaftaran ini sudah tersimpan.');

        if ($pendaftaran->status === 'menunggu') {
            $pendaftaran->update(['status' => 'diperiksa']);
        }

        abort_unless($pendaftaran->status === 'diperiksa', 422, 'Status pendaftaran tidak dapat diperiksa.');

        $obats = Obat::with(['alternatifObats' => function ($query) {
            $query->orderBy('nama_obat');
        }])->orderBy('nama_obat')->get();

        return view('rekam_medis.create', compact('pendaftaran', 'obats'));
    }

    public function store(Request $request)
    {
        $this->ensureDoctor();

        $items = collect($request->input('resep', []))
            ->filter(function ($row) {
                if (!is_array($row)) {
                    return false;
                }

                return collect($row)->contains(fn ($value) => filled($value));
            })
            ->values()
            ->all();

        $request->merge(['resep' => $items === [] ? null : $items]);

        $validated = $request->validate([
            'pendaftaran_id' => ['required', 'exists:pendaftarans,id', 'unique:rekam_medis,pendaftaran_id'],
            'keluhan_utama' => ['required', 'string', 'min:3', 'max:2000'],
            'diagnosa' => ['required', 'string', 'min:2', 'max:2000'],
            'tensi_darah' => ['nullable', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'suhu_tubuh' => ['nullable', 'numeric', 'between:30,45'],
            'tindakan' => ['nullable', 'string', 'max:2000'],
            'resep' => ['nullable', 'array', 'max:10'],
            'resep.*.obat_id' => ['required', 'integer', 'distinct', 'exists:obats,id'],
            'resep.*.jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
            'resep.*.dosis' => ['required', 'string', 'min:2', 'max:100'],
            'resep.*.aturan_pakai' => ['required', 'string', 'min:3', 'max:255'],
        ], [
            'pendaftaran_id.unique' => 'Rekam medis untuk pendaftaran ini sudah pernah disimpan.',
            'keluhan_utama.required' => 'Keluhan utama wajib diisi.',
            'keluhan_utama.min' => 'Keluhan utama minimal 3 karakter.',
            'diagnosa.required' => 'Diagnosa wajib diisi.',
            'diagnosa.min' => 'Diagnosa minimal 2 karakter.',
            'tensi_darah.regex' => 'Tekanan darah harus memakai format seperti 120/80.',
            'suhu_tubuh.numeric' => 'Suhu tubuh harus berupa angka.',
            'suhu_tubuh.between' => 'Suhu tubuh harus berada antara 30 sampai 45 °C.',
            'tindakan.max' => 'Catatan tindakan terlalu panjang.',
            'resep.max' => 'Maksimal 10 jenis obat dalam satu resep.',
            'resep.*.obat_id.required' => 'Obat pada setiap baris resep wajib dipilih.',
            'resep.*.obat_id.distinct' => 'Obat yang sama tidak boleh ditambahkan dua kali pada satu resep.',
            'resep.*.jumlah.required' => 'Jumlah obat wajib diisi.',
            'resep.*.jumlah.min' => 'Jumlah obat minimal 1.',
            'resep.*.dosis.required' => 'Dosis obat wajib diisi.',
            'resep.*.aturan_pakai.required' => 'Aturan pakai obat wajib diisi.',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($validated['pendaftaran_id']);
        abort_unless($pendaftaran->dokter_id === auth()->id(), 403, 'Anda tidak dapat mengisi rekam medis pasien dokter lain.');
        abort_unless($pendaftaran->status === 'diperiksa', 422, 'Pasien belum berada pada status pemeriksaan.');

        $resepItems = $validated['resep'] ?? [];
        $obatMap = Obat::whereIn('id', collect($resepItems)->pluck('obat_id'))->get()->keyBy('id');

        foreach ($resepItems as $index => $item) {
            $obat = $obatMap->get((int) $item['obat_id']);
            if (!$obat) {
                throw ValidationException::withMessages(["resep.{$index}.obat_id" => 'Obat tidak ditemukan.']);
            }

            if ($obat->kedaluwarsa) {
                throw ValidationException::withMessages(["resep.{$index}.obat_id" => "{$obat->nama_obat} sudah kedaluwarsa dan tidak boleh diresepkan."]);
            }

            if ((int) $obat->stok < (int) $item['jumlah']) {
                throw ValidationException::withMessages([
                    "resep.{$index}.jumlah" => "Stok {$obat->nama_obat} tidak mencukupi. Tersedia {$obat->stok} {$obat->satuan}. Pilih alternatif yang tersedia.",
                ]);
            }
        }

        try {
            $punyaResep = count($resepItems) > 0;

            DB::transaction(function () use ($validated, $pendaftaran, $resepItems, $obatMap, $punyaResep) {
                $legacyLines = [];

                foreach ($resepItems as $item) {
                    $obat = $obatMap->get((int) $item['obat_id']);
                    $legacyLines[] = sprintf(
                        '%s — %d %s — %s — %s',
                        $obat->nama_obat,
                        (int) $item['jumlah'],
                        $obat->satuan,
                        trim($item['dosis']),
                        trim($item['aturan_pakai'])
                    );
                }

                $rekamMedis = RekamMedis::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'pasien_id' => $pendaftaran->pasien_id,
                    'dokter_id' => auth()->id(),
                    'keluhan_utama' => trim($validated['keluhan_utama']),
                    'tensi_darah' => $validated['tensi_darah'] ?? null,
                    'suhu_tubuh' => $validated['suhu_tubuh'] ?? null,
                    'diagnosa' => trim($validated['diagnosa']),
                    'tindakan' => isset($validated['tindakan']) ? trim($validated['tindakan']) : null,
                    'resep_obat' => $punyaResep ? implode("\n", $legacyLines) : null,
                ]);

                if ($punyaResep) {
                    $total = 0;
                    $resep = Resep::create([
                        'rekam_medis_id' => $rekamMedis->id,
                        'pendaftaran_id' => $pendaftaran->id,
                        'pasien_id' => $pendaftaran->pasien_id,
                        'dokter_id' => auth()->id(),
                        'status' => 'menunggu',
                        'total_harga' => 0,
                    ]);

                    foreach ($resepItems as $item) {
                        $obat = $obatMap->get((int) $item['obat_id']);
                        $jumlah = (int) $item['jumlah'];
                        $harga = (float) $obat->harga_jual;
                        $subtotal = $jumlah * $harga;
                        $total += $subtotal;

                        $resep->details()->create([
                            'obat_id' => $obat->id,
                            'jumlah' => $jumlah,
                            'dosis' => trim($item['dosis']),
                            'aturan_pakai' => trim($item['aturan_pakai']),
                            'harga_satuan' => $harga,
                            'subtotal' => $subtotal,
                        ]);
                    }

                    $resep->update(['total_harga' => $total]);
                }

                $pendaftaran->update([
                    'status' => $punyaResep ? 'menunggu_apotek' : 'selesai',
                ]);
            });

            $message = $punyaResep
                ? 'Rekam medis berhasil disimpan. Resep terstruktur otomatis dikirim ke Farmasi.'
                : 'Rekam medis berhasil disimpan. Pelayanan pasien selesai karena tidak ada resep.';

            return redirect()->route('rekam-medis.index')->with('success', $message);
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyimpan rekam medis: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $this->ensureCanView();

        $rekamMedis = RekamMedis::with(['pasien', 'dokter', 'pendaftaran', 'resep.details.obat'])->findOrFail($id);

        if (auth()->user()->role === 'dokter') {
            abort_unless($rekamMedis->dokter_id === auth()->id(), 403, 'Anda tidak dapat melihat rekam medis dokter lain.');
        }

        return view('rekam_medis.show', compact('rekamMedis'));
    }
}
