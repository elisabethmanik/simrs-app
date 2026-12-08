<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function rekamMedis()
    {
        return $this->hasOne(RekamMedis::class);
    }

    public function rawatInaps()
    {
        return $this->hasMany(RawatInap::class);
    }

    public function resep()
    {
        return $this->hasOne(Resep::class);
    }
    public function transaksiPembayaran()
    {
    return $this->hasOne(TransaksiPembayaran::class);
    }


    /** Kode singkat poli untuk nomor antrean, contoh: Poli Jiwa -> KJ, Poli Penyakit Dalam -> PD. */
    public static function prefixAntrean(string $poli): string
    {
        $peta = [
            'Poli Umum' => 'UM',
            'Poli Anak' => 'AN',
            'Poli Gigi' => 'GG',
            'Poli Ortopedi & Traumatologi' => 'OT',
            'Poli Penyakit Dalam' => 'PD',
            'Poli Jiwa' => 'KJ',
            'Poli Mata' => 'MT',
            'Poli Kandungan' => 'OG',
            'Poli THT' => 'TH',
            'Poli Kulit' => 'KU',
            'Poli Saraf' => 'SA',
            'Poli Jantung' => 'JT',
        ];

        if (isset($peta[$poli])) {
            return $peta[$poli];
        }

        $kata = preg_split('/\s+/', preg_replace('/^Poli\s+/i', '', trim($poli)));
        $huruf = collect($kata)->filter()->map(fn ($k) => strtoupper(mb_substr($k, 0, 1)))->implode('');

        return substr($huruf !== '' ? $huruf : 'XX', 0, 2);
    }

    /** Nomor antrean berikutnya untuk poli dan tanggal tertentu, dihitung per poli. */
    public static function nomorAntreanBaru(string $poli, string $tanggal): string
    {
        $terakhir = static::whereDate('tanggal_daftar', $tanggal)
            ->where('poli', $poli)
            ->pluck('no_antrean')
            ->map(fn ($n) => (int) preg_replace('/\D/', '', (string) $n))
            ->max() ?? 0;

        return static::prefixAntrean($poli) . '-' . str_pad((string) ($terakhir + 1), 3, '0', STR_PAD_LEFT);
    }
}
