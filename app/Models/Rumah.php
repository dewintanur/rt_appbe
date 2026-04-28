<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rumah extends Model
{
    protected $fillable = [
        'nomor',
        'status'
    ];
    public function penghuni()
    {
        return $this->hasMany(PenghuniRumah::class);
    }
    public function penghuniHistory()
    {
        return $this->hasMany(PenghuniRumah::class);
    }
      public function penghuniAktif() {
        return $this->hasOne(PenghuniRumah::class)
            ->whereNull('tanggal_keluar');
    }

    public function pembayarans()
    {
        return $this->hasManyThrough(
            Pembayaran::class,
            PenghuniRumah::class,
            'rumah_id',      // FK di penghuni_rumah
            'penghuni_id',   // FK di pembayaran
            'id',            // PK rumah
            'penghuni_id'
        );
    }
}
