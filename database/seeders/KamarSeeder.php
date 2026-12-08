<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\TempatTidur;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $kamars = [
            ['kode' => 'VVIP-01', 'nama' => 'Kamar VVIP Anggrek', 'kelas' => 'VVIP', 'tarif_per_hari' => 3500000, 'jumlah_bed' => 1, 'fasilitas' => 'AC, TV, kulkas, sofa tamu, kamar mandi dengan air panas'],
            ['kode' => 'VIP-01', 'nama' => 'Kamar VIP Melati', 'kelas' => 'VIP', 'tarif_per_hari' => 1800000, 'jumlah_bed' => 3, 'fasilitas' => 'AC, TV, kamar mandi dengan air panas'],
            ['kode' => 'KL1-01', 'nama' => 'Kamar Kelas 1 Mawar', 'kelas' => '1', 'tarif_per_hari' => 900000, 'jumlah_bed' => 2, 'fasilitas' => 'AC, TV'],
            ['kode' => 'KL2-01', 'nama' => 'Kamar Kelas 2 Dahlia', 'kelas' => '2', 'tarif_per_hari' => 500000, 'jumlah_bed' => 4, 'fasilitas' => 'Kipas angin, kamar mandi dalam'],
            ['kode' => 'KL3-01', 'nama' => 'Kamar Kelas 3 Tulip', 'kelas' => '3', 'tarif_per_hari' => 300000, 'jumlah_bed' => 6, 'fasilitas' => 'Kipas angin, kamar mandi bersama'],
            ['kode' => 'ICU-01', 'nama' => 'Ruang ICU', 'kelas' => 'ICU', 'tarif_per_hari' => 2500000, 'jumlah_bed' => 2, 'fasilitas' => 'Monitor vital sign, ventilator, perawat 24 jam'],
        ];

        foreach ($kamars as $data) {
            $jumlahBed = $data['jumlah_bed'];
            unset($data['jumlah_bed']);

            $kamar = Kamar::firstOrCreate(['kode' => $data['kode']], $data);

            if ($kamar->tempatTidurs()->count() === 0) {
                for ($i = 1; $i <= $jumlahBed; $i++) {
                    TempatTidur::create([
                        'kamar_id' => $kamar->id,
                        'nomor' => $kamar->kode . '-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                        'status' => 'tersedia',
                    ]);
                }
            }
        }
    }
}
