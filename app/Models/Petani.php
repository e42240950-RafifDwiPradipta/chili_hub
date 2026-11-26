<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Petani extends Authenticatable
{
    protected $guarded = ['id'];

    protected $hidden = ['pin'];

    public function getAuthPassword()
    {
        return $this->pin;
    }

    public function poktan()
    {
        return $this->belongsTo(Poktan::class);
    }

    public function setorans()
    {
        return $this->hasMany(Setoran::class);
    }

    public function getKuotaTerpakaiAttribute()
    {
        return $this->setorans()->sum('berat_kg');
    }

    public function getSisaKuotaAttribute()
    {
        return max(0, $this->kuota_maksimal - $this->kuota_terpakai);
    }
}