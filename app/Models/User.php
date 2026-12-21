<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Kelas;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public const AVAILABLE_MENUS = [
        'dashboard' => 'Dashboard',
        'absensi_qr' => 'Absen QR',
        'verifikasi_izin' => 'Verifikasi Izin / Sakit',
        'kehadiran' => 'Kehadiran Harian',
        'rekap_absensi' => 'Rekap Absensi',
        'rekap_terlambat' => 'Laporan Keterlambatan',
        'siswa' => 'Master Siswa',
        'cetak_qr' => 'Cetak Kartu QR Massal',
        'wali_kelas' => 'Master Wali Kelas',
        'kelas' => 'Master Kelas',
        'tahun_ajaran' => 'Master Tahun Ajaran',
        'jadwal_mengajar' => 'Mapel & Jadwal Mengajar',
        'absen_kelas' => 'Absen Kelas Manual',
        'pengumuman' => 'Pengumuman',
        'ujian_periode' => 'Ujian: Periode & Ruang',
        'ujian_jadwal' => 'Ujian: Jadwal Ujian',
        'ujian_kartu' => 'Ujian: Kartu Peserta',
        'ujian_bank_soal' => 'Ujian: Bank Soal (CBT)',
        'ujian_berita_acara' => 'Ujian: Berita Acara',
        'ujian_koreksi' => 'Ujian: Koreksi & Nilai',
        'ujian_rekap_nilai' => 'Ujian: Rekap Nilai',
        'akademik_tugas' => 'Akademik: e-Tugas',
        'akademik_bobot' => 'Akademik: Atur Bobot Nilai',
        'erapor' => 'Akademik: e-Rapor',
        'akademik_ekskul' => 'Rapor & Nilai: Ekstrakurikuler',
        'akademik_kalkulator' => 'Akademik: Kalkulator Nilai',
        'prakerin_dudi' => 'e-Prakerin: Mitra DUDI',
        'prakerin_penempatan' => 'e-Prakerin: Penempatan PKL',
        'prakerin_jurnal' => 'e-Prakerin: Jurnal & Absen PKL',
        'prakerin_nilai' => 'e-Prakerin: Nilai & Sertifikat PKL',
        'prakerin_surat' => 'e-Prakerin: Pengaturan Surat',
        'prakerin_sertifikat' => 'e-Prakerin: Pengaturan Sertifikat Sekolah',
        'kelulusan_data' => 'Kelulusan: Data Kelulusan',
        'kelulusan_skl' => 'Kelulusan: Pengaturan SKL',
    ];

    public const DEFAULT_NON_ADMIN_MENUS = [
        'dashboard',
        'absensi_qr',
        'kehadiran',
        'rekap_absensi',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'menu_permissions',
        'ttd_digital',
        'telegram_chat_id', // Baris yang ditambahkan
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'menu_permissions' => 'array',
    ];

    /**
     * Relasi dengan tabel Kelas (sebagai Wali Kelas)
     * Satu User memiliki banyak Kelas
     */
    public function waliKelas()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    /**
     * Relasi many-to-many untuk kelas yang diajar sebagai Guru Pengajar.
     */
    public function kelasDiajar()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_guru', 'user_id', 'kelas_id')->withTimestamps();
    }

    /**
     * Mengembalikan daftar key menu yang aktif untuk user ini.
     */
    public function getEffectiveMenuPermissions(): array
    {
        if ($this->role === 'admin') {
            return array_keys(self::AVAILABLE_MENUS);
        }

        if (is_array($this->menu_permissions)) {
            return $this->menu_permissions;
        }

        return self::DEFAULT_NON_ADMIN_MENUS;
    }

    /**
     * Memeriksa apakah user memiliki akses ke menu tertentu.
     */
    public function hasMenuAccess(string $menuKey): bool
    {
        if ($this->role === 'admin') {
            return true;
        }

        return in_array($menuKey, $this->getEffectiveMenuPermissions(), true);
    }

    /**
     * Mengembalikan daftar ID kelas yang diampu user (null berarti semua kelas / admin).
     */
    public function getAccessibleKelasIds(): ?array
    {
        if ($this->role === 'admin') {
            return null;
        }

        return $this->waliKelas()->pluck('id')
            ->merge($this->kelasDiajar()->pluck('kelas.id'))
            ->unique()
            ->values()
            ->all();
    }
}