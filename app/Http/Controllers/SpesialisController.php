<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Support\JadwalDokterService;

class SpesialisController extends Controller
{
    public function show($slug)
    {
        // Bersihkan slug
        $namaPoliBersih = ucwords(str_replace('-', ' ', $slug));
        
        // Ekstrak kata kunci (abaikan kata 'dan' / 'pembuluh' jika terlalu panjang)
        $keywords = explode('-', $slug);

        $dokters = User::where('role', 'dokter')
            ->where(function ($query) use ($keywords, $slug) {
                foreach ($keywords as $kw) {
                    if (strlen($kw) > 2 && $kw !== 'dan') {
                        $query->orWhere('poli', 'LIKE', '%' . $kw . '%');
                    }
                }
            })
            ->with(['jadwalDokters' => fn ($query) => $query->where('aktif', true)])
            ->orderBy('name')
            ->get();

        // Samakan ringkasan jadwal pada halaman spesialis dengan halaman jadwal
        // dan validasi slot pendaftaran online.
        $dokters->each(function ($dokter) {
            $dokter->setAttribute('jadwal_tampil', JadwalDokterService::ringkasan($dokter));
        });

        $namaPoli = 'Poli ' . $namaPoliBersih;

        return view('spesialis.show', compact('namaPoli', 'dokters', 'slug'));
    }
}