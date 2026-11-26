<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poktan extends Model
{
    protected $guarded = ['id'];

    public function petanis()
    {
        return $this->hasMany(Petani::class);
    }
}
