<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $primaryKey = 'kelas_id';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'keterangan',
        'status',
    ];

    // Relasi: Kelas memiliki banyak santri
    public function santri()
    {
        return $this->hasMany(Santri::class, 'kelas_id', 'kelas_id');
    }

    // Relasi: Kelas memiliki banyak jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'kelas_id', 'kelas_id');
    }
}
