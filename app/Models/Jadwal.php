<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';
    protected $primaryKey = 'jadwal_id';

    protected $fillable = [
        'kelas_id',
        'mapel_id',
        'user_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan',
        'status',
    ];

    protected $casts = [
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    // Relasi: Jadwal belongs to Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'kelas_id');
    }

    // Relasi: Jadwal belongs to MataPelajaran
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id', 'mapel_id');
    }

    // Relasi: Jadwal belongs to User (Pengajar)
    public function pengajar()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relasi: Jadwal memiliki banyak absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'jadwal_id', 'jadwal_id');
    }
}
