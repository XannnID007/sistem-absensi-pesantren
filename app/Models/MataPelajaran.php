<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';
    protected $primaryKey = 'mapel_id';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'deskripsi',
        'status',
    ];

    // Relasi: MataPelajaran memiliki banyak jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'mapel_id', 'mapel_id');
    }
}
