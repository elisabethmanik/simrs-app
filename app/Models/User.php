<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'poli',
        'kuota_harian',
        'hari_praktik',
        'jam_mulai',
        'jam_selesai',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Foto stok untuk profil dokter dummy.
     * Foto berasal dari fotografer Unsplash dan dipakai sebagai ilustrasi profil,
     * bukan identitas dokter atau tenaga medis RS yang sebenarnya.
     */
    public function getFotoDokterUrlAttribute(): string
    {
        $fotoPria = [
            'https://images.unsplash.com/photo-1642975967602-653d378f3b5b?auto=format&fit=crop&crop=faces&w=720&q=85',
            'https://images.unsplash.com/photo-1659353885824-1199aeeebfc6?auto=format&fit=crop&crop=faces&w=720&q=85',
            'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&crop=faces&w=720&q=85',
        ];

        $fotoWanita = [
            'https://images.unsplash.com/photo-1729842624774-315566ecab45?auto=format&fit=crop&crop=faces&w=720&q=85',
            'https://images.unsplash.com/photo-1673865641073-4479f93a7776?auto=format&fit=crop&crop=faces&w=720&q=85',
            'https://images.unsplash.com/photo-1678695972687-033fa0bdbac9?auto=format&fit=crop&crop=faces&w=720&q=85',
        ];

        $nama = preg_replace('/^(?:drg\.?|dr\.?)\s*/i', '', (string) $this->name);
        $namaDepan = strtolower(strtok(trim((string) $nama), ' ,'));

        $namaDokterWanita = [
            'alya', 'nadia', 'maya', 'intan', 'larasati', 'celine', 'shinta',
            'kirana', 'tania', 'nabila', 'monica', 'putri', 'salsabila', 'rania',
            'vania', 'melati', 'clara', 'salma', 'alyssa', 'amalia', 'siska',
            'vina', 'ratih', 'citra', 'felicia', 'niken', 'evelyn', 'tasya',
            'aulia', 'devi', 'michelle', 'rahma',
        ];

        $daftarFoto = in_array($namaDepan, $namaDokterWanita, true) ? $fotoWanita : $fotoPria;
        $index = abs((int) $this->id) % count($daftarFoto);

        return $daftarFoto[$index];
    }

    public function pasien()
    {
        return $this->hasOne(Pasien::class);
    }

    public function jadwalDokters()
    {
        return $this->hasMany(JadwalDokter::class, 'dokter_id');
    }

    public function pendaftaransSebagaiDokter()
    {
        return $this->hasMany(Pendaftaran::class, 'dokter_id');
    }

    public function resepDiproses()
    {
        return $this->hasMany(Resep::class, 'diproses_oleh');
    }
}
