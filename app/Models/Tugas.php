<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'kelas_id',
        'mata_pelajaran_id',
        'user_id',
        'judul',
        'deskripsi',
        'deadline',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function nilaiList()
    {
        return $this->hasMany(NilaiTugas::class, 'tugas_id');
    }

    public function soals()
    {
        return $this->hasMany(TugasSoal::class, 'tugas_id');
    }
}
