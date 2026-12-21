<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Siswa extends Model
{
    use HasFactory, Notifiable;
    
    protected $table = 'siswa';
    
    protected $fillable = [
        'nama_siswa',
        'nisn',
        'nis',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_orang_tua',
        'email',
        'qr_code_path',
        'foto',
        'kelas_id',
        'status_siswa',
        'tahun_lulus',
        'kelas_terakhir',
        'program_keahlian',
    ];

    public function scopeAktif($query)
    {
        return $query->where('status_siswa', 'aktif');
    }

    public function scopeAlumni($query)
    {
        return $query->where('status_siswa', 'lulus');
    }

    /**
     * Relasi dengan tabel Kelas
     * Satu Siswa dimiliki oleh satu Kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi dengan tabel Absensi
     * Satu Siswa memiliki banyak Absensi
     *
     * PERBAIKAN: Nama method diubah menjadi 'absensis'
     * agar sesuai dengan yang dipanggil di controller (Siswa::with(['absensis']))
     */
    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }
}
