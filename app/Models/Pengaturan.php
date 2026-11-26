<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $guarded = ['id'];

    public static function ambil($kunci, $default = null)
    {
        $item = self::where('kunci', $kunci)->first();
        return $item ? $item->nilai : $default;
    }
}