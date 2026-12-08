<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder aman: tidak menghapus dokter/data lama.
        $this->call([
            SimrsFeatureSeeder::class,
            DokterJadwalSeeder::class,
        ]);
    }
}
