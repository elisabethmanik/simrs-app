<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tarif_per_hari' => 'decimal:2',
        ];
    }

    public function tempatTidurs()
    {
        return $this->hasMany(TempatTidur::class)->orderBy('nomor');
    }
}
