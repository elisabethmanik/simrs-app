<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'diverifikasi_at' => 'datetime',
            'diserahkan_at' => 'datetime',
        ];
    }

    public function details()
    {
        return $this->hasMany(ResepDetail::class);
    }

    public function rekamMedis()
    {
        return $this->belongsTo(RekamMedis::class);
    }

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function pasien()
{
    return $this->belongsTo(Pasien::class);
}

    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function diprosesOleh()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }
}
