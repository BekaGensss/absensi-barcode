<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $fillable = ['kode_mapel', 'nama_mapel'];

    public function jadwals()
    {
        return $this->hasMany(JadwalMengajar::class, 'mata_pelajaran_id');
    }
}
