<?php

namespace Database\Seeders;

use App\Models\Obat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SimrsFeatureSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'farmasi@simrs.com'],
            [
                'name' => 'Petugas Farmasi',
                'password' => Hash::make('password'),
                'role' => 'apoteker',
            ]
        );

        User::firstOrCreate(
            ['email' => 'kasir@simrs.com'],
            [
                'name' => 'Petugas Kasir',
                'password' => Hash::make('password'),
                'role' => 'kasir',
            ]
        );

        User::firstOrCreate(
            ['email' => 'kepala@simrs.com'],
            [
                'name' => 'Kepala RS Cipta Medika Duby',
                'password' => Hash::make('password'),
                'role' => 'kepala_rs',
            ]
        );

        $obats = [
            ['kode_obat' => 'PCM-TAB-500', 'nama_obat' => 'Paracetamol 500 mg Tablet', 'kategori' => 'Analgesik', 'kandungan' => 'Paracetamol 500 mg', 'satuan' => 'tablet', 'stok' => 120, 'stok_minimum' => 20, 'harga_beli' => 900, 'harga_jual' => 1500, 'tanggal_kedaluwarsa' => now()->addYear()->toDateString()],
            ['kode_obat' => 'PCM-KAP-500', 'nama_obat' => 'Paracetamol 500 mg Kaplet', 'kategori' => 'Analgesik', 'kandungan' => 'Paracetamol 500 mg', 'satuan' => 'kaplet', 'stok' => 80, 'stok_minimum' => 20, 'harga_beli' => 1000, 'harga_jual' => 1700, 'tanggal_kedaluwarsa' => now()->addYear()->toDateString()],
            ['kode_obat' => 'AMX-CAP-500', 'nama_obat' => 'Amoxicillin 500 mg Kapsul', 'kategori' => 'Antibiotik', 'kandungan' => 'Amoxicillin 500 mg', 'satuan' => 'kapsul', 'stok' => 50, 'stok_minimum' => 15, 'harga_beli' => 2200, 'harga_jual' => 3500, 'tanggal_kedaluwarsa' => now()->addMonths(10)->toDateString()],
            ['kode_obat' => 'AMX-TAB-500', 'nama_obat' => 'Amoxicillin 500 mg Tablet', 'kategori' => 'Antibiotik', 'kandungan' => 'Amoxicillin 500 mg', 'satuan' => 'tablet', 'stok' => 25, 'stok_minimum' => 15, 'harga_beli' => 2100, 'harga_jual' => 3400, 'tanggal_kedaluwarsa' => now()->addMonths(9)->toDateString()],
            ['kode_obat' => 'OME-CAP-20', 'nama_obat' => 'Omeprazole 20 mg Kapsul', 'kategori' => 'Lambung', 'kandungan' => 'Omeprazole 20 mg', 'satuan' => 'kapsul', 'stok' => 70, 'stok_minimum' => 15, 'harga_beli' => 1800, 'harga_jual' => 3000, 'tanggal_kedaluwarsa' => now()->addYear()->toDateString()],
            ['kode_obat' => 'OME-TAB-20', 'nama_obat' => 'Omeprazole 20 mg Tablet', 'kategori' => 'Lambung', 'kandungan' => 'Omeprazole 20 mg', 'satuan' => 'tablet', 'stok' => 10, 'stok_minimum' => 15, 'harga_beli' => 1750, 'harga_jual' => 2900, 'tanggal_kedaluwarsa' => now()->addMonths(8)->toDateString()],
            ['kode_obat' => 'VITC-TAB-500', 'nama_obat' => 'Vitamin C 500 mg Tablet', 'kategori' => 'Vitamin', 'kandungan' => 'Ascorbic Acid 500 mg', 'satuan' => 'tablet', 'stok' => 100, 'stok_minimum' => 20, 'harga_beli' => 700, 'harga_jual' => 1200, 'tanggal_kedaluwarsa' => now()->addYear()->toDateString()],
            ['kode_obat' => 'VITC-KAP-500', 'nama_obat' => 'Vitamin C 500 mg Kaplet', 'kategori' => 'Vitamin', 'kandungan' => 'Ascorbic Acid 500 mg', 'satuan' => 'kaplet', 'stok' => 0, 'stok_minimum' => 20, 'harga_beli' => 800, 'harga_jual' => 1300, 'tanggal_kedaluwarsa' => now()->addYear()->toDateString()],
            ['kode_obat' => 'CTZ-TAB-10', 'nama_obat' => 'Cetirizine 10 mg Tablet', 'kategori' => 'Antihistamin', 'kandungan' => 'Cetirizine 10 mg', 'satuan' => 'tablet', 'stok' => 60, 'stok_minimum' => 15, 'harga_beli' => 1100, 'harga_jual' => 2000, 'tanggal_kedaluwarsa' => now()->addMonths(11)->toDateString()],
            ['kode_obat' => 'IBU-TAB-400', 'nama_obat' => 'Ibuprofen 400 mg Tablet', 'kategori' => 'Analgesik', 'kandungan' => 'Ibuprofen 400 mg', 'satuan' => 'tablet', 'stok' => 45, 'stok_minimum' => 15, 'harga_beli' => 1300, 'harga_jual' => 2300, 'tanggal_kedaluwarsa' => now()->addMonths(10)->toDateString()],
        ];

        foreach ($obats as $data) {
            Obat::firstOrCreate(['kode_obat' => $data['kode_obat']], $data);
        }

        $pairs = [
            ['PCM-TAB-500', 'PCM-KAP-500'],
            ['AMX-CAP-500', 'AMX-TAB-500'],
            ['OME-CAP-20', 'OME-TAB-20'],
            ['VITC-TAB-500', 'VITC-KAP-500'],
        ];

        foreach ($pairs as [$a, $b]) {
            $obatA = Obat::where('kode_obat', $a)->first();
            $obatB = Obat::where('kode_obat', $b)->first();

            if ($obatA && $obatB) {
                $obatA->alternatifObats()->syncWithoutDetaching([$obatB->id]);
                $obatB->alternatifObats()->syncWithoutDetaching([$obatA->id]);
            }
        }
    }
}
