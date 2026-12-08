<?php

namespace Database\Seeders;

use App\Models\JadwalDokter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DokterJadwalSeeder extends Seeder
{
    public function run(): void
    {
        $polis = array_keys(RapikanNamaDokterSeeder::pools());

        foreach ($polis as $poli) {
            $count = User::where('role', 'dokter')->where('poli', $poli)->count();
            $pool = RapikanNamaDokterSeeder::namesFor($poli);

            while ($count < 3) {
                $slug = Str::slug(str_replace('Poli ', '', $poli));
                $usedNames = User::where('role', 'dokter')
                    ->where('poli', $poli)
                    ->pluck('name')
                    ->filter()
                    ->all();

                $nama = collect($pool)->first(fn (string $candidate) => ! in_array($candidate, $usedNames, true));
                $urutan = $count + 1;

                if (! $nama) {
                    $nama = 'dr. ' . str_replace('Poli ', '', $poli) . ' ' . $urutan;
                }

                $email = 'dokter.' . $slug . '.' . $urutan . '@simrs.com';

                User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $nama,
                        'password' => Hash::make('password'),
                        'role' => 'dokter',
                        'poli' => $poli,
                        'kuota_harian' => 10,
                    ]
                );

                $count = User::where('role', 'dokter')->where('poli', $poli)->count();
            }
        }

        // Jika ada poli tambahan di database, tetap lengkapi minimal 3 dokter dengan nama dummy yang rapi.
        $semuaPoli = User::where('role', 'dokter')
            ->whereNotNull('poli')
            ->where('poli', '!=', '')
            ->select('poli')
            ->distinct()
            ->pluck('poli');

        foreach ($semuaPoli as $poli) {
            $count = User::where('role', 'dokter')->where('poli', $poli)->count();
            $pool = RapikanNamaDokterSeeder::namesFor($poli);

            while ($count < 3) {
                $slug = Str::slug(str_replace('Poli ', '', $poli));
                $usedNames = User::where('role', 'dokter')
                    ->where('poli', $poli)
                    ->pluck('name')
                    ->filter()
                    ->all();

                $nama = collect($pool)->first(fn (string $candidate) => ! in_array($candidate, $usedNames, true));
                $urutan = $count + 1;
                $nama ??= 'dr. ' . str_replace('Poli ', '', $poli) . ' ' . $urutan;
                $email = 'dokter.' . $slug . '.' . $urutan . '@simrs.com';

                User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $nama,
                        'password' => Hash::make('password'),
                        'role' => 'dokter',
                        'poli' => $poli,
                        'kuota_harian' => 10,
                    ]
                );

                $count = User::where('role', 'dokter')->where('poli', $poli)->count();
            }
        }

        // Rapikan dokter dummy yang sudah terlanjur dibuat oleh versi seeder sebelumnya.
        $this->call(RapikanNamaDokterSeeder::class);

        $pola = [
            0 => [
                'hari' => ['Senin', 'Selasa', 'Rabu'],
                'jam_mulai' => '08:00',
                'jam_selesai' => '14:00',
            ],
            1 => [
                'hari' => ['Kamis', 'Jumat'],
                'jam_mulai' => '12:00',
                'jam_selesai' => '19:00',
            ],
            2 => [
                'hari' => ['Sabtu', 'Minggu'],
                'jam_mulai' => '13:00',
                'jam_selesai' => '20:00',
            ],
            3 => [
                'hari' => ['Selasa', 'Kamis', 'Sabtu'],
                'jam_mulai' => '14:00',
                'jam_selesai' => '20:00',
            ],
        ];

        foreach ($semuaPoli as $poli) {
            $dokters = User::where('role', 'dokter')
                ->where('poli', $poli)
                ->orderBy('id')
                ->get();

            foreach ($dokters as $index => $dokter) {
                $jadwal = $pola[$index % count($pola)];

                foreach ($jadwal['hari'] as $hari) {
                    JadwalDokter::firstOrCreate(
                        ['dokter_id' => $dokter->id, 'hari' => $hari],
                        [
                            'jam_mulai' => $jadwal['jam_mulai'],
                            'jam_selesai' => $jadwal['jam_selesai'],
                            'aktif' => true,
                        ]
                    );
                }

                // Sinkronkan kolom lama agar halaman lama yang belum memakai tabel jadwal tetap aman.
                $dokter->update([
                    'hari_praktik' => implode(',', $jadwal['hari']),
                    'jam_mulai' => $jadwal['jam_mulai'] . ':00',
                    'jam_selesai' => $jadwal['jam_selesai'] . ':00',
                ]);
            }
        }
    }
}
