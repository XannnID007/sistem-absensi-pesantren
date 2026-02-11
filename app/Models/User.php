<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'nama',
        'email',
        'username',
        'password',
        'role',
        'foto',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Relasi: User (pengajar) memiliki banyak jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'user_id', 'user_id');
    }

    // Relasi: User (pengajar) memiliki banyak absensi yang diinput
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'user_id', 'user_id');
    }
}
