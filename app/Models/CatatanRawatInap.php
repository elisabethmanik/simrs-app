<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanRawatInap extends Model
{
    use HasFactory;

    protected $table = 'catatan_rawat_inaps';

    protected $guarded = ['id'];

    public function rawatInap()
    {
        return $this->belongsTo(RawatInap::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
