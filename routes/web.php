<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Import semua Controller yang dibutuhkan
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\AbsenKelasController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\RekapAbsensiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengumumanController;
use App\Models\TahunAjaran;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Pengumuman;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan rute web untuk aplikasi Anda.
| Rute-rute ini dimuat oleh RouteServiceProvider dan akan
| diberikan grup middleware "web".
|
*/

// Halaman utama yang tidak memerlukan otentikasi (publik)
Route::get('/', function () {
    $tahunAjaranAktif = null;
    $totalSiswa = 0;
    $totalKelas = 0;
    $pengumumanTerbaru = collect();

    try {
        $ta = TahunAjaran::where('is_active', 1)->first();
        if ($ta) {
            $tahunAjaranAktif = $ta->tahun_mulai . '/' . $ta->tahun_selesai;
        }
        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count();
        $pengumumanTerbaru = Pengumuman::where('is_active', 1)
            ->latest()
            ->take(3)
            ->get();
    } catch (\Throwable $e) {
        // Fallback aman jika database belum siap
    }

    return view('welcome', compact(
        'tahunAjaranAktif',
        'totalSiswa',
        'totalKelas',
        'pengumumanTerbaru'
    ));
})->name('welcome');

// Rute untuk otentikasi (login, register, dll.)
Auth::routes();

// Rute Absensi Mandiri untuk Siswa (Publik)
// Rute ini tidak dilindungi middleware 'auth' karena siswa belum login
Route::get('/cari-siswa', [AbsensiController::class, 'cariSiswa'])->name('absensi.cariSiswa');
Route::get('/absensi-mandiri/{nisn}', [AbsensiController::class, 'mandiri'])->name('absensi.mandiri');
Route::post('/absensi-mandiri/{nisn}/absen', [AbsensiController::class, 'absenMandiri'])->name('absensi.absenMandiri');
Route::post('/absensi-mandiri/{nisn}/ajukan-absen', [AbsensiController::class, 'ajukanAbsen'])->name('absensi.ajukanAbsen');
Route::get('/siswa-dashboard/{nisn}', [AbsensiController::class, 'siswaDashboard'])->name('absensi.siswa.dashboard');

// --- Grup rute yang hanya bisa diakses setelah login ---
Route::middleware(['auth'])->group(function () {

    // Rute Home utama, akan langsung mengarahkan ke dashboard
    Route::get('/home', function () {
        return redirect()->route('dashboard');
    })->name('home');

    // Rute untuk profil pengguna (dapat diakses oleh semua pengguna yang login)
    Route::get('/profil', [PengaturanController::class, 'profil'])->name('profil');
    Route::put('/profil/update', [PengaturanController::class, 'updateProfil'])->name('profil.update');

    
    // --- Rute dengan hak akses menu dinamis (ON/OFF per user, Admin selalu full akses) ---
    Route::middleware(['checkrole:menu:dashboard'])->group(function () {
        Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    });

    Route::middleware(['checkrole:menu:kehadiran'])->group(function () {
        Route::get('/kehadiran', [RekapAbsensiController::class, 'kehadiran'])->name('kehadiran');
        Route::get('/absensi/export/excel', [RekapAbsensiController::class, 'exportExcel'])->name('absensi.export.excel');
    });

    Route::middleware(['checkrole:menu:rekap_absensi'])->group(function () {
        Route::get('/rekap-absensi', [RekapAbsensiController::class, 'rekapAbsensi'])->name('rekap-absensi');
        Route::get('/rekap-absensi/export', [RekapAbsensiController::class, 'export'])->name('rekap-absensi.export');
    });

    Route::middleware(['checkrole:menu:absensi_qr'])->group(function () {
        Route::get('/absensi-qr', [AbsensiController::class, 'scanner'])->name('absensi-qr.scanner');
        Route::post('/absensi-qr/scan', [AbsensiController::class, 'scan'])->name('absensi-qr.scan');
    });

    Route::middleware(['checkrole:menu:siswa'])->group(function () {
        Route::get('/siswa/{siswa}/download-qrcode', [SiswaController::class, 'downloadQrCode'])->name('siswa.download-qrcode');
        Route::resource('siswa', SiswaController::class);
    });

    Route::middleware(['checkrole:menu:absen_kelas'])->group(function () {
        Route::delete('/absen-kelas/{absensi}/attachment', [AbsenKelasController::class, 'deleteAttachment'])->name('absen-kelas.delete-attachment');
        Route::resource('absen-kelas', AbsenKelasController::class);
    });

    Route::middleware(['checkrole:menu:tahun_ajaran'])->group(function () {
        Route::resource('tahun-ajaran', TahunAjaranController::class);
    });

    Route::middleware(['checkrole:menu:kelas'])->group(function () {
        Route::resource('kelas', KelasController::class);
    });

    Route::middleware(['checkrole:menu:wali_kelas'])->group(function () {
        Route::resource('wali-kelas', WaliKelasController::class)->parameters(['wali-kelas' => 'waliKelas']);
    });

    Route::middleware(['checkrole:menu:pengumuman'])->group(function () {
        Route::post('/pengumuman/send-all', [PengumumanController::class, 'sendAll'])->name('pengumuman.send-all');
        Route::post('/pengumuman/{pengumuman}/send-manual', [PengumumanController::class, 'sendManual'])->name('pengumuman.send-manual');
        Route::post('/pengumuman/{pengumuman}/send-multiple', [PengumumanController::class, 'sendToMultiple'])->name('pengumuman.send-multiple');
        Route::resource('pengumuman', PengumumanController::class);
    });

    // --- Grup rute khusus Admin Utama ---
    Route::middleware(['checkrole:admin'])->group(function () {
        Route::put('/users/{user}/permissions', [UserController::class, 'updatePermissions'])->name('users.update-permissions');
        Route::resource('users', UserController::class);
        Route::get('/pengaturan-umum', [PengaturanController::class, 'pengaturanUmum'])->name('pengaturan-umum');
        Route::put('/pengaturan-umum/update', [PengaturanController::class, 'updatePengaturanUmum'])->name('pengaturan-umum.update');
    });
});
