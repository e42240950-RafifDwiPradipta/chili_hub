<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setoran extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function petani()
    {
        return $this->belongsTo(Petani::class);
    }

    public function alokasis()
    {
        return $this->hasMany(AlokasiPenjualan::class);
    }
}