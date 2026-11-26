<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HargaHarian extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public static function hitungHargaBeli($hargaJual, $hargaDasar, $faktor, $biayaTetap)
    {
        $hasilHitung = ($hargaJual * $faktor) - $biayaTetap;
        return max($hargaDasar, round($hasilHitung));
    }
}