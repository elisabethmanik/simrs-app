<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class EmailDokterSeeder extends Seeder
{
    public function run(): void
    {
        $dokters = User::where('role', 'dokter')->orderBy('id')->get();

        foreach ($dokters as $dokter) {
            $nama = preg_replace('/^(drg?\.?\s+)+/i', '', trim((string) $dokter->name));
            $kata = preg_split('/[\s,]+/', trim($nama));
            $depan = strtolower(preg_replace('/[^a-z]/i', '', $kata[0] ?? ''));

            if ($depan === '' || $depan === 'dokter') {
                $this->command->warn("LEWATI id {$dokter->id}: '{$dokter->name}' (ganti namanya dulu)");
                continue;
            }

            $terpakai = User::where('id', '!=', $dokter->id)
                ->pluck('email')
                ->map(fn ($e) => strtolower((string) $e))
                ->all();

            $email = $depan . '@simrs.com';
            $n = 2;
            while (in_array($email, $terpakai, true)) {
                $email = $depan . $n . '@simrs.com';
                $n++;
            }

            User::where('id', $dokter->id)->update(['email' => $email]);
            $this->command->line("{$dokter->name} -> {$email}");
        }
    }
}