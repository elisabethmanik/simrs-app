<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempatTidur extends Model
{
    use HasFactory;

    protected $table = 'tempat_tidurs';

    protected $guarded = ['id'];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
}
