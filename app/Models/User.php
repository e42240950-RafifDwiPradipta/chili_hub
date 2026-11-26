<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nomor_hp',
        'role',
        'pin',
    ];

    protected $hidden = [
        'pin',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->pin;
    }

    protected function casts(): array
    {
        return [
            'pin' => 'hashed',
        ];
    }
}