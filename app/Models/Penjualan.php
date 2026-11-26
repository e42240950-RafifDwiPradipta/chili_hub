<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
        'jatuh_tempo' => 'date',
    ];

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class);
    }

    public function alokasis()
    {
        return $this->hasMany(AlokasiPenjualan::class);
    }
}