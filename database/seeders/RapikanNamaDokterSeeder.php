<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class RapikanNamaDokterSeeder extends Seeder
{
    public static function pools(): array
    {
        return [
            'Poli Umum' => [
                'dr. Rizky Mahendra',
                'dr. Alya Permata',
                'dr. Dimas Prakoso',
                'dr. Naufal Pratama',
            ],
            'Poli Anak' => [
                'dr. Nadia Putri, Sp.A',
                'dr. Kevin Santoso, Sp.A',
                'dr. Maya Lestari, Sp.A',
                'dr. Farhan Ramadhan, Sp.A',
            ],
            'Poli Anestesi' => [
                'dr. Fajar Nugraha, Sp.An',
                'dr. Intan Prameswari, Sp.An',
                'dr. Reza Adiwibowo, Sp.An',
                'dr. Larasati Dewi, Sp.An',
            ],
            'Poli Bedah' => [
                'dr. Arga Saputra, Sp.B',
                'dr. Naufal Hidayat, Sp.B',
                'dr. Celine Maharani, Sp.B',
                'dr. Bayu Wicaksono, Sp.B',
            ],
            'Poli Bedah Plastik & Estetika' => [
                'dr. Shinta Maharani, Sp.BP-RE',
                'dr. Evan Kurniawan, Sp.BP-RE',
                'dr. Laras Ayuningtyas, Sp.BP-RE',
                'dr. Kevin Mahardika, Sp.BP-RE',
            ],
            'Poli Bedah Saraf' => [
                'dr. Yoga Prabowo, Sp.BS',
                'dr. Alif Ramadhan, Sp.BS',
                'dr. Kirana Dewi, Sp.BS',
                'dr. Rangga Mahesa, Sp.BS',
            ],
            'Poli Dry Needling Fungsional' => [
                'dr. Nadia Kusuma, Sp.KFR',
                'dr. Galang Wibisono, Sp.KFR',
                'dr. Tania Adelia, Sp.KFR',
                'dr. Ardiansyah Putra, Sp.KFR',
            ],
            'Poli Gigi' => [
                'drg. Nabila Putri',
                'drg. Faris Akbar',
                'drg. Monica Wijaya',
                'drg. Raka Mahendra',
            ],
            'Poli Gizi Klinik' => [
                'dr. Rafi Aditya, Sp.GK',
                'dr. Putri Anindya, Sp.GK',
                'dr. Aditya Surya, Sp.GK',
                'dr. Salsabila Rahma, Sp.GK',
            ],
            'Poli Jantung & Pembuluh Darah' => [
                'dr. Bima Aditya, Sp.JP',
                'dr. Rania Kusuma, Sp.JP',
                'dr. Farhan Akbar, Sp.JP',
                'dr. Vania Prameswari, Sp.JP',
            ],
            'Poli Kedokteran Fisik & Rehabilitasi' => [
                'dr. Melati Wulandari, Sp.KFR',
                'dr. Hafiz Ramadhan, Sp.KFR',
                'dr. Clara Devina, Sp.KFR',
                'dr. Bagas Nugroho, Sp.KFR',
            ],
            'Poli Kedokteran Jiwa' => [
                'dr. Arif Kurnia, Sp.KJ',
                'dr. Salma Nadhira, Sp.KJ',
                'dr. Jonathan Prasetyo, Sp.KJ',
                'dr. Alyssa Maharani, Sp.KJ',
            ],
            'Poli Kedokteran Olahraga' => [
                'dr. Bagas Prasetya, Sp.KO',
                'dr. Vito Mahardika, Sp.KO',
                'dr. Amalia Fitri, Sp.KO',
                'dr. Denny Kurniawan, Sp.KO',
            ],
            'Poli Konsultan Gastroenterologi' => [
                'dr. Rendra Mahesa, Sp.PD-KGEH',
                'dr. Tegar Firmansyah, Sp.PD-KGEH',
                'dr. Siska Amelia, Sp.PD-KGEH',
                'dr. Alvin Pratama, Sp.PD-KGEH',
            ],
            'Poli Konsultan Ginjal & Hipertensi' => [
                'dr. Vina Kartika, Sp.PD-KGH',
                'dr. Daffa Nugroho, Sp.PD-KGH',
                'dr. Ratih Puspita, Sp.PD-KGH',
                'dr. Irfan Mahendra, Sp.PD-KGH',
            ],
            'Poli Kulit & Kelamin' => [
                'dr. Citra Ayu, Sp.DV',
                'dr. Reza Maulana, Sp.DV',
                'dr. Felicia Hartono, Sp.DV',
                'dr. Niken Larasati, Sp.DV',
            ],
            'Poli Mata' => [
                'dr. Nanda Pratama, Sp.M',
                'dr. Evelyn Wijaya, Sp.M',
                'dr. Fikri Ramadhan, Sp.M',
                'dr. Tasya Maharani, Sp.M',
            ],
            'Poli Obstetri & Ginekologi' => [
                'dr. Aulia Rahman, Sp.OG',
                'dr. Devi Kurniasari, Sp.OG',
                'dr. Michelle Tan, Sp.OG',
                'dr. Rahma Putri, Sp.OG',
            ],
            'Poli Ortopedi & Traumatologi' => [
                'dr. Raka Pradana, Sp.OT',
                'dr. Samuel Wijaya, Sp.OT',
                'dr. Indra Kurniawan, Sp.OT',
                'dr. Gilang Saputra, Sp.OT',
            ],
        ];
    }

    public static function namesFor(string $poli): array
    {
        return static::pools()[$poli] ?? [
            'dr. Aditya Pratama',
            'dr. Nabila Maharani',
            'dr. Reza Kurniawan',
            'dr. Alya Ramadhani',
        ];
    }

    public function run(): void
    {
        foreach (static::pools() as $poli => $pool) {
            $dummyDoctors = User::where('role', 'dokter')
                ->where('poli', $poli)
                ->where('name', 'like', 'dr. Dokter Tambahan%')
                ->orderBy('id')
                ->get();

            if ($dummyDoctors->isEmpty()) {
                continue;
            }

            $usedNames = User::where('role', 'dokter')
                ->where('poli', $poli)
                ->whereNotIn('id', $dummyDoctors->pluck('id'))
                ->pluck('name')
                ->filter()
                ->values()
                ->all();

            $availableNames = array_values(array_filter(
                $pool,
                fn (string $name) => ! in_array($name, $usedNames, true)
            ));

            foreach ($dummyDoctors as $index => $dokter) {
                $nama = $availableNames[$index]
                    ?? ('dr. ' . str_replace('Poli ', '', $poli) . ' ' . ($index + 1));

                $dokter->update(['name' => $nama]);
            }
        }
    }
}
