<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';
    protected $primaryKey = 'absensi_id';

    protected $fillable = [
        'santri_id',
        'jadwal_id',
        'tanggal',
        'status_kehadiran',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi: Absensi belongs to Santri
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id', 'santri_id');
    }

    // Relasi: Absensi belongs to Jadwal
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id', 'jadwal_id');
    }

    // Relasi: Absensi belongs to User (Pengajar yang input)
    public function pengajar()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
