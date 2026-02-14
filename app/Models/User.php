<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Tambahkan ini karena di DB kamu namanya 'id_user', bukan 'id'
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'username',      // Sesuai screenshot DB
        'password',
        'role',          // Sesuai screenshot DB
        'nama_lengkap',
        'foto',  // Sesuai screenshot DB
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}