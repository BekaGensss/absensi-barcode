<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiTugas extends Model
{
    use HasFactory;

    protected $table = 'nilai_tugas';

    protected $fillable = [
        'tugas_id',
        'siswa_id',
        'nilai',
        'jawaban_siswa',
        'file_jawaban',
        'jawaban_tugas_json',
        'catatan',
    ];

    protected $casts = [
        'jawaban_tugas_json' => 'array',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
