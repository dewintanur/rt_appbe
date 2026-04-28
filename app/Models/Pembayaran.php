<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'penghuni_id',
        'bulan',
        'tahun',
        'jenis',
        'jumlah',
        'status'
    ];
    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }
}
