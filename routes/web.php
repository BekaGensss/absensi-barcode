<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Import semua Controller yang dibutuhkan
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\VerifikasiIzinController;
use App\Http\Controllers\JadwalMengajarController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\AbsenKelasController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\RekapAbsensiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\UjianPeriodeController;
use App\Http\Controllers\UjianJadwalController;
use App\Http\Controllers\UjianKartuController;
use App\Http\Controllers\UjianBankSoalController;
use App\Http\Controllers\UjianBeritaAcaraController;
use App\Http\Controllers\UjianKoreksiController;
use App\Http\Controllers\UjianRekapNilaiController;
use App\Http\Controllers\EraporController;
use App\Http\Controllers\AkademikTugasController;
use App\Http\Controllers\AkademikBobotController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\KelulusanController;
use App\Http\Controllers\MuridPortalController;
use App\Http\Controllers\SiswaPortalAuthController;
use App\Http\Controllers\PrakerinController;
use App\Http\Controllers\UjianSiswaController;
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

// Rute untuk otentikasi (login, register, dll.) tanpa batasan serentak
Auth::routes();

// Rute Portal Murid & Layanan Siswa (WAJIB Login Murid via /login-murid atau Login Admin/Guru — tidak lagi publik terbuka)
Route::middleware(['murid.auth:absensi'])->group(function () {
    Route::get('/cari-siswa', [AbsensiController::class, 'cariSiswa'])->name('absensi.cariSiswa');
    Route::get('/absensi-mandiri/{nisn}', [AbsensiController::class, 'mandiri'])->name('absensi.mandiri');
    Route::post('/absensi-mandiri/{nisn}/absen', [AbsensiController::class, 'absenMandiri'])->name('absensi.absenMandiri');
    Route::post('/absensi-mandiri/{nisn}/absen-gps', [AbsensiController::class, 'absenGps'])->name('absensi.absenGps');
    Route::post('/absensi-mandiri/{nisn}/ajukan-absen', [AbsensiController::class, 'ajukanAbsen'])->name('absensi.ajukanAbsen');
    Route::get('/portal-murid/absensi', [MuridPortalController::class, 'absensi'])->name('murid.absensi');
});

Route::middleware(['murid.auth:ujian'])->group(function () {
    Route::get('/siswa-dashboard/{nisn}', [AbsensiController::class, 'siswaDashboard'])->name('absensi.siswa.dashboard');
    Route::get('/ujian-masuk/{jadwal}', [UjianSiswaController::class, 'portalJadwal'])->name('ujian.siswa.portal');
    Route::get('/ujian-siswa/{nisn}/kartu', [UjianSiswaController::class, 'kartu'])->name('ujian.siswa.kartu');
    Route::post('/ujian-siswa/mulai/{jadwal}', [UjianSiswaController::class, 'mulai'])->name('ujian.siswa.mulai');
    Route::get('/ujian-siswa/sesi/{sesi}', [UjianSiswaController::class, 'kerjakan'])->name('ujian.siswa.kerjakan');
    Route::post('/ujian-siswa/sesi/{sesi}/jawaban', [UjianSiswaController::class, 'simpanJawaban'])->name('ujian.siswa.simpan-jawaban');
    Route::post('/ujian-siswa/sesi/{sesi}/tab', [UjianSiswaController::class, 'catatTab'])->name('ujian.siswa.catat-tab');
    Route::post('/ujian-siswa/sesi/{sesi}/selesai', [UjianSiswaController::class, 'selesai'])->name('ujian.siswa.selesai');
    Route::get('/ujian-siswa/sesi/{sesi}/pdf', [UjianSiswaController::class, 'downloadHasilPdf'])->name('ujian.siswa.pdf');
    Route::get('/portal-murid/ujian', [MuridPortalController::class, 'ujian'])->name('murid.ujian');
});

Route::middleware(['murid.auth:tugas'])->group(function () {
    Route::get('/tugas-siswa/{tugas}', [AkademikTugasController::class, 'portalSiswa'])->name('akademik.e-tugas.portal');
    Route::post('/tugas-siswa/{tugas}', [AkademikTugasController::class, 'submitSiswa'])->name('akademik.e-tugas.submit');
    Route::get('/portal-murid/tugas', [MuridPortalController::class, 'tugas'])->name('murid.tugas');
});

Route::middleware(['murid.auth:prakerin'])->group(function () {
    Route::get('/prakerin-siswa', [PrakerinController::class, 'portalSiswa'])->name('prakerin.siswa.portal');
    Route::post('/prakerin-siswa/ajukan', [PrakerinController::class, 'portalAjukanPenempatan'])->name('prakerin.siswa.ajukan');
    Route::post('/prakerin-siswa/jurnal', [PrakerinController::class, 'portalSimpanJurnal'])->name('prakerin.siswa.jurnal');
    Route::get('/prakerin/penempatan/{penempatan}/surat', [PrakerinController::class, 'cetakSuratPengantar'])->name('prakerin.penempatan.surat');
    Route::get('/prakerin/nilai/{penempatan}/sertifikat', [PrakerinController::class, 'cetakSertifikat'])->name('prakerin.nilai.sertifikat');
});

Route::get('/portal-murid', [MuridPortalController::class, 'dashboard'])->middleware('murid.auth')->name('murid.dashboard');
Route::get('/portal-murid/profil', [MuridPortalController::class, 'profil'])->middleware('murid.auth:profil')->name('murid.profil');
Route::post('/portal-murid/profil', [MuridPortalController::class, 'updateProfil'])->middleware('murid.auth:profil')->name('murid.profil.update');

// Verifikasi QR Code Sertifikat PKL & SKL (Publik untuk pihak eksternal scan QR)
Route::get('/verifikasi-sertifikat/{penempatan}', [PrakerinController::class, 'verifikasiSertifikat'])->name('prakerin.verifikasi-sertifikat');
Route::get('/verifikasi-skl/{kelulusan}', [KelulusanController::class, 'verifikasiSkl'])->name('kelulusan.verifikasi-skl');

// Login & Portal Murid (terpisah 100% dari login Admin/Guru)
Route::get('/login-murid', [SiswaPortalAuthController::class, 'showLogin'])->name('siswa.login');
Route::post('/login-murid', [SiswaPortalAuthController::class, 'login'])->name('siswa.login.submit');
Route::post('/logout-murid', [SiswaPortalAuthController::class, 'logout'])->name('siswa.logout');

Route::middleware(['murid.auth:kelulusan'])->group(function () {
    Route::get('/cek-kelulusan', [KelulusanController::class, 'portalCek'])->name('kelulusan.portal');
    Route::get('/kelulusan/skl/{siswa}', [KelulusanController::class, 'cetakSkl'])->name('kelulusan.skl');
});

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

    Route::middleware(['checkrole:menu:cetak_qr'])->group(function () {
        Route::get('/siswa/cetak-qr', [SiswaController::class, 'cetakKartuQr'])->name('siswa.cetak-qr');
    });

    Route::middleware(['checkrole:menu:siswa'])->group(function () {
        Route::get('/siswa/{siswa}/download-qrcode', [SiswaController::class, 'downloadQrCode'])->name('siswa.download-qrcode');
        Route::resource('siswa', SiswaController::class);
    });

    Route::middleware(['checkrole:menu:verifikasi_izin'])->group(function () {
        Route::get('/verifikasi-izin', [VerifikasiIzinController::class, 'index'])->name('verifikasi-izin.index');
        Route::post('/verifikasi-izin/{absensi}/approve', [VerifikasiIzinController::class, 'approve'])->name('verifikasi-izin.approve');
        Route::post('/verifikasi-izin/{absensi}/reject', [VerifikasiIzinController::class, 'reject'])->name('verifikasi-izin.reject');
    });

    Route::middleware(['checkrole:menu:rekap_terlambat'])->group(function () {
        Route::get('/rekap-terlambat', [RekapAbsensiController::class, 'terlambat'])->name('rekap.terlambat');
    });

    Route::middleware(['checkrole:menu:jadwal_mengajar'])->group(function () {
        Route::get('/jadwal-mengajar', [JadwalMengajarController::class, 'index'])->name('jadwal-mengajar.index');
        Route::post('/jadwal-mengajar/mapel', [JadwalMengajarController::class, 'storeMapel'])->name('jadwal-mengajar.store-mapel');
        Route::delete('/jadwal-mengajar/mapel/{mapel}', [JadwalMengajarController::class, 'destroyMapel'])->name('jadwal-mengajar.destroy-mapel');
        Route::post('/jadwal-mengajar/jadwal', [JadwalMengajarController::class, 'storeJadwal'])->name('jadwal-mengajar.store-jadwal');
        Route::delete('/jadwal-mengajar/jadwal/{jadwal}', [JadwalMengajarController::class, 'destroyJadwal'])->name('jadwal-mengajar.destroy-jadwal');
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
        Route::post('/pengumuman/send-all', [PengumumanController::class, 'sendAll'])->middleware('throttle:sensitive-write')->name('pengumuman.send-all');
        Route::post('/pengumuman/{pengumuman}/send-manual', [PengumumanController::class, 'sendManual'])->middleware('throttle:sensitive-write')->name('pengumuman.send-manual');
        Route::post('/pengumuman/{pengumuman}/send-multiple', [PengumumanController::class, 'sendToMultiple'])->middleware('throttle:sensitive-write')->name('pengumuman.send-multiple');
        Route::resource('pengumuman', PengumumanController::class);
    });

    // --- Modul Ujian (UTS & UAS) ---
    Route::middleware(['checkrole:menu:ujian_periode'])->group(function () {
        Route::get('/ujian/periode-ruang', [UjianPeriodeController::class, 'index'])->name('ujian.periode-ruang');
        Route::post('/ujian/periode', [UjianPeriodeController::class, 'storePeriode'])->name('ujian.periode.store');
        Route::post('/ujian/periode/{periode}/activate', [UjianPeriodeController::class, 'activatePeriode'])->name('ujian.periode.activate');
        Route::delete('/ujian/periode/{periode}', [UjianPeriodeController::class, 'destroyPeriode'])->name('ujian.periode.destroy');
        Route::post('/ujian/periode/{periode}/generate-peserta', [UjianPeriodeController::class, 'generatePeserta'])->name('ujian.periode.generate-peserta');
        Route::post('/ujian/ruang', [UjianPeriodeController::class, 'storeRuang'])->name('ujian.ruang.store');
        Route::delete('/ujian/ruang/{ruang}', [UjianPeriodeController::class, 'destroyRuang'])->name('ujian.ruang.destroy');
    });

    Route::middleware(['checkrole:menu:ujian_jadwal'])->group(function () {
        Route::get('/ujian/jadwal', [UjianJadwalController::class, 'index'])->name('ujian.jadwal');
        Route::post('/ujian/jadwal', [UjianJadwalController::class, 'store'])->name('ujian.jadwal.store');
        Route::post('/ujian/jadwal/{jadwal}/refresh-token', [UjianJadwalController::class, 'refreshToken'])->name('ujian.jadwal.refresh-token');
        Route::delete('/ujian/jadwal/{jadwal}', [UjianJadwalController::class, 'destroy'])->name('ujian.jadwal.destroy');
    });

    Route::middleware(['checkrole:menu:ujian_kartu'])->group(function () {
        Route::get('/ujian/kartu-peserta', [UjianKartuController::class, 'index'])->name('ujian.kartu');
        Route::get('/ujian/kartu-peserta/cetak', [UjianKartuController::class, 'cetak'])->name('ujian.kartu.cetak');
        Route::post('/ujian/kartu-peserta/{peserta}/toggle', [UjianKartuController::class, 'toggleEligibility'])->name('ujian.kartu.toggle');
        Route::post('/ujian/kartu-peserta/siswa/{siswa}/foto', [UjianKartuController::class, 'uploadFoto'])->name('ujian.kartu.upload-foto');
    });

    Route::middleware(['checkrole:menu:ujian_bank_soal'])->group(function () {
        Route::get('/ujian/bank-soal', [UjianBankSoalController::class, 'index'])->name('ujian.bank-soal');
        Route::post('/ujian/bank-soal', [UjianBankSoalController::class, 'store'])->name('ujian.bank-soal.store');
        Route::post('/ujian/bank-soal/{jadwal}/durasi', [UjianBankSoalController::class, 'updateDurasi'])->name('ujian.bank-soal.durasi');
        Route::post('/ujian/bank-soal/{jadwal}/bagi-rata', [UjianBankSoalController::class, 'bagiRataBobot'])->name('ujian.bank-soal.bagi-rata');
        Route::post('/ujian/bank-soal/{jadwal}/copy', [UjianBankSoalController::class, 'copyFromJadwal'])->name('ujian.bank-soal.copy');
        Route::delete('/ujian/bank-soal/{soal}', [UjianBankSoalController::class, 'destroy'])->name('ujian.bank-soal.destroy');
    });

    Route::middleware(['checkrole:menu:ujian_berita_acara'])->group(function () {
        Route::get('/ujian/berita-acara', [UjianBeritaAcaraController::class, 'index'])->name('ujian.berita-acara');
        Route::get('/ujian/berita-acara/{jadwal}', [UjianBeritaAcaraController::class, 'show'])->name('ujian.berita-acara.show');
        Route::post('/ujian/berita-acara/{jadwal}/absen', [UjianBeritaAcaraController::class, 'simpanAbsen'])->name('ujian.berita-acara.absen');
        Route::post('/ujian/berita-acara/{jadwal}/simpan', [UjianBeritaAcaraController::class, 'simpanBeritaAcara'])->name('ujian.berita-acara.simpan');
        Route::get('/ujian/berita-acara/{jadwal}/cetak', [UjianBeritaAcaraController::class, 'cetak'])->name('ujian.berita-acara.cetak');
    });

    Route::middleware(['checkrole:menu:ujian_koreksi'])->group(function () {
        Route::get('/ujian/koreksi', [UjianKoreksiController::class, 'index'])->name('ujian.koreksi');
        Route::get('/ujian/koreksi/{sesi}', [UjianKoreksiController::class, 'show'])->name('ujian.koreksi.show');
        Route::post('/ujian/koreksi/{sesi}', [UjianKoreksiController::class, 'simpanNilai'])->name('ujian.koreksi.simpan');
    });

    Route::middleware(['checkrole:menu:ujian_rekap_nilai'])->group(function () {
        Route::get('/ujian/rekap-nilai', [UjianRekapNilaiController::class, 'index'])->name('ujian.rekap-nilai');
        Route::get('/ujian/rekap-nilai/excel', [UjianRekapNilaiController::class, 'exportExcel'])->name('ujian.rekap-nilai.excel');
        Route::get('/ujian/rekap-nilai/csv', [UjianRekapNilaiController::class, 'exportCsv'])->name('ujian.rekap-nilai.csv');
        Route::get('/ujian/rekap-nilai/pdf', [UjianRekapNilaiController::class, 'exportPdf'])->name('ujian.rekap-nilai.pdf');
    });

    Route::middleware(['checkrole:menu:erapor'])->group(function () {
        Route::get('/erapor', [EraporController::class, 'index'])->name('erapor.index');
        Route::post('/erapor/simpan', [EraporController::class, 'simpan'])->name('erapor.simpan');
        Route::post('/erapor/tarik-ujian', [EraporController::class, 'tarikDariUjian'])->name('erapor.tarik-ujian');
        Route::get('/erapor/cetak/{siswa}', [EraporController::class, 'cetakSiswa'])->name('erapor.cetak');
    });

    Route::middleware(['checkrole:menu:akademik_tugas'])->group(function () {
        Route::get('/akademik/e-tugas', [AkademikTugasController::class, 'index'])->name('akademik.e-tugas');
        Route::get('/akademik/e-tugas/soal', [AkademikTugasController::class, 'soalIndex'])->name('akademik.e-tugas.soal');
        Route::get('/akademik/e-tugas/penilaian', [AkademikTugasController::class, 'penilaianIndex'])->name('akademik.e-tugas.penilaian');
        Route::post('/akademik/e-tugas', [AkademikTugasController::class, 'store'])->name('akademik.e-tugas.store');
        Route::post('/akademik/e-tugas/{tugas}/nilai', [AkademikTugasController::class, 'simpanNilai'])->name('akademik.e-tugas.nilai');
        Route::post('/akademik/e-tugas/{tugas}/soal', [AkademikTugasController::class, 'storeSoal'])->name('akademik.e-tugas.soal.store');
        Route::delete('/akademik/e-tugas/soal/{soal}', [AkademikTugasController::class, 'destroySoal'])->name('akademik.e-tugas.soal.destroy');
        Route::delete('/akademik/e-tugas/{tugas}', [AkademikTugasController::class, 'destroy'])->name('akademik.e-tugas.destroy');
    });

    Route::middleware(['checkrole:menu:akademik_bobot'])->group(function () {
        Route::get('/akademik/bobot-nilai', [AkademikBobotController::class, 'index'])->name('akademik.bobot-nilai');
        Route::post('/akademik/bobot-nilai/update', [AkademikBobotController::class, 'updateAll'])->name('akademik.bobot-nilai.update');
        Route::post('/akademik/bobot-nilai/store', [AkademikBobotController::class, 'store'])->name('akademik.bobot-nilai.store');
        Route::delete('/akademik/bobot-nilai/{bobot}', [AkademikBobotController::class, 'destroy'])->name('akademik.bobot-nilai.destroy');
    });

    Route::middleware(['checkrole:menu:akademik_kalkulator'])->group(function () {
        Route::get('/akademik/kalkulator', [AkademikBobotController::class, 'kalkulator'])->name('akademik.kalkulator');
    });

    Route::middleware(['checkrole:menu:akademik_ekskul'])->group(function () {
        Route::get('/akademik/ekstrakurikuler', [EkstrakurikulerController::class, 'index'])->name('akademik.ekskul');
        Route::post('/akademik/ekstrakurikuler/master', [EkstrakurikulerController::class, 'storeMaster'])->name('akademik.ekskul.master.store');
        Route::delete('/akademik/ekstrakurikuler/master/{ekskul}', [EkstrakurikulerController::class, 'destroyMaster'])->name('akademik.ekskul.master.destroy');
        Route::post('/akademik/ekstrakurikuler/nilai', [EkstrakurikulerController::class, 'storeNilai'])->name('akademik.ekskul.nilai.store');
        Route::patch('/akademik/ekstrakurikuler/nilai/{nilai}', [EkstrakurikulerController::class, 'updateNilai'])->name('akademik.ekskul.nilai.update');
        Route::delete('/akademik/ekstrakurikuler/nilai-all', [EkstrakurikulerController::class, 'destroyAllNilai'])->name('akademik.ekskul.nilai.destroy-all');
        Route::delete('/akademik/ekstrakurikuler/nilai/{nilai}', [EkstrakurikulerController::class, 'destroyNilai'])->name('akademik.ekskul.nilai.destroy');
    });

    // --- Grup rute e-Prakerin (PKL) ---
    Route::middleware(['checkrole:menu:prakerin_dudi'])->group(function () {
        Route::get('/prakerin/dudi', [PrakerinController::class, 'dudiIndex'])->name('prakerin.dudi');
        Route::post('/prakerin/dudi', [PrakerinController::class, 'dudiStore'])->name('prakerin.dudi.store');
        Route::put('/prakerin/dudi/{dudi}', [PrakerinController::class, 'dudiUpdate'])->name('prakerin.dudi.update');
        Route::delete('/prakerin/dudi/{dudi}', [PrakerinController::class, 'dudiDestroy'])->name('prakerin.dudi.destroy');
    });

    Route::middleware(['checkrole:menu:prakerin_penempatan'])->group(function () {
        Route::get('/prakerin/penempatan', [PrakerinController::class, 'penempatanIndex'])->name('prakerin.penempatan');
        Route::post('/prakerin/penempatan', [PrakerinController::class, 'penempatanStore'])->name('prakerin.penempatan.store');
        Route::patch('/prakerin/penempatan/{penempatan}/status', [PrakerinController::class, 'penempatanUpdateStatus'])->name('prakerin.penempatan.status');
        Route::delete('/prakerin/penempatan/{penempatan}', [PrakerinController::class, 'penempatanDestroy'])->name('prakerin.penempatan.destroy');
    });

    Route::middleware(['checkrole:menu:prakerin_jurnal'])->group(function () {
        Route::get('/prakerin/jurnal', [PrakerinController::class, 'jurnalIndex'])->name('prakerin.jurnal');
        Route::post('/prakerin/jurnal/acc-semua', [PrakerinController::class, 'jurnalAccSemua'])->name('prakerin.jurnal.acc-semua');
        Route::post('/prakerin/jurnal/{jurnal}/verifikasi', [PrakerinController::class, 'jurnalVerifikasi'])->name('prakerin.jurnal.verifikasi');
    });

    Route::middleware(['checkrole:menu:prakerin_nilai'])->group(function () {
        Route::get('/prakerin/nilai', [PrakerinController::class, 'nilaiIndex'])->name('prakerin.nilai');
        Route::post('/prakerin/nilai/{penempatan}', [PrakerinController::class, 'nilaiSimpan'])->name('prakerin.nilai.simpan');
    });

    Route::middleware(['checkrole:menu:prakerin_surat'])->group(function () {
        Route::get('/prakerin/pengaturan-surat', [PrakerinController::class, 'pengaturanSurat'])->name('prakerin.pengaturan-surat');
        Route::post('/prakerin/pengaturan-surat', [PrakerinController::class, 'updatePengaturanSurat'])->name('prakerin.pengaturan-surat.update');
    });

    Route::middleware(['checkrole:menu:prakerin_sertifikat'])->group(function () {
        Route::get('/prakerin/pengaturan-sertifikat', [PrakerinController::class, 'pengaturanSertifikat'])->name('prakerin.pengaturan-sertifikat');
        Route::post('/prakerin/pengaturan-sertifikat', [PrakerinController::class, 'updatePengaturanSertifikat'])->name('prakerin.pengaturan-sertifikat.update');
    });

    // --- Grup rute Kelulusan & SKL ---
    Route::middleware(['checkrole:menu:kelulusan_data'])->group(function () {
        Route::get('/kelulusan', [KelulusanController::class, 'index'])->name('kelulusan.index');
        Route::post('/kelulusan/tarik-rapor', [KelulusanController::class, 'tarikRapor'])->name('kelulusan.tarik-rapor');
        Route::post('/kelulusan/luluskan-semua', [KelulusanController::class, 'luluskanSemua'])->name('kelulusan.luluskan-semua');
        Route::post('/kelulusan/arsipkan-alumni', [KelulusanController::class, 'arsipkanAlumni'])->name('kelulusan.arsipkan-alumni');
        Route::get('/kelulusan/alumni', [KelulusanController::class, 'alumni'])->name('kelulusan.alumni');
        Route::patch('/kelulusan/siswa/{siswa}', [KelulusanController::class, 'updateSiswa'])->name('kelulusan.update-siswa');
    });

    Route::middleware(['checkrole:menu:kelulusan_skl'])->group(function () {
        Route::get('/kelulusan/pengaturan-skl', [KelulusanController::class, 'pengaturanSkl'])->name('kelulusan.pengaturan-skl');
        Route::post('/kelulusan/pengaturan-skl', [KelulusanController::class, 'updatePengaturanSkl'])->name('kelulusan.pengaturan-skl.update');
    });

    // --- Grup rute khusus Admin Utama ---
    Route::middleware(['checkrole:admin'])->group(function () {
        Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('log-aktivitas.index');
        Route::put('/users/{user}/permissions', [UserController::class, 'updatePermissions'])->name('users.update-permissions');
        Route::resource('users', UserController::class);
        Route::get('/pengaturan-umum', [PengaturanController::class, 'pengaturanUmum'])->name('pengaturan-umum');
        Route::put('/pengaturan-umum/update', [PengaturanController::class, 'updatePengaturanUmum'])->name('pengaturan-umum.update');
        Route::get('/pengaturan-gps', [PengaturanController::class, 'pengaturanGps'])->name('pengaturan-gps');
        Route::post('/pengaturan-gps', [PengaturanController::class, 'updatePengaturanGps'])->name('pengaturan-gps.update');
    });

    Route::get('/absen-gps/monitoring', [AbsensiController::class, 'monitoringGps'])->middleware('checkrole:menu:absensi_qr')->name('absensi.monitoring-gps');
});
