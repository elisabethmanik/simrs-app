<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'harga_beli' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'tanggal_kedaluwarsa' => 'date',
        ];
    }

    public function alternatifObats()
    {
        return $this->belongsToMany(
            Obat::class,
            'obat_alternatifs',
            'obat_id',
            'alternatif_obat_id'
        )->withTimestamps();
    }

    public function resepDetails()
    {
        return $this->hasMany(ResepDetail::class);
    }

    public function movements()
    {
        return $this->hasMany(StokObatMovement::class);
    }

    public function getStatusStokAttribute(): string
    {
        if ((int) $this->stok <= 0) {
            return 'Habis';
        }

        if ((int) $this->stok <= (int) $this->stok_minimum) {
            return 'Stok Menipis';
        }

        return 'Tersedia';
    }

    public function getKedaluwarsaAttribute(): bool
    {
        return $this->tanggal_kedaluwarsa?->isBefore(now()->startOfDay()) ?? false;
    }

    public function isAvailable(int $jumlah = 1): bool
    {
        return !$this->kedaluwarsa && (int) $this->stok >= $jumlah;
    }
}
