<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $fillable = [
        'nama',
        'foto_ktp',
        'status',
        'no_telp',
        'is_menikah'
    ];

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function rumahs()
    {
        return $this->hasMany(PenghuniRumah::class);
    }
}