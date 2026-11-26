<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlokasiPenjualan extends Model
{
    protected $guarded = ['id'];

    public function setoran()
    {
        return $this->belongsTo(Setoran::class);
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
}