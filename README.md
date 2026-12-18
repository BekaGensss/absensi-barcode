<div align="center">
  <img src="public/images/logo-sekolah.jpg" alt="SISKO Logo" width="95" height="95" />
  <h1>SISKO — Sistem Informasi Sekolah</h1>
  <p><strong>SMK Teknik Informatika &bull; Presensi QR Code, Ujian CBT, e-Tugas &amp; e-Rapor Terpadu</strong></p>

  <p>
    <img src="https://img.shields.io/badge/DEVELOPER-BARA%20KUSUMA-09090B?style=for-the-badge&logo=github&logoColor=F59E0B&labelColor=18181B&color=D97706" alt="Developer: BARA KUSUMA" />
    <img src="https://img.shields.io/badge/Status-Final%20Release-10B981?style=for-the-badge" alt="Status: Final Release" />
    <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 10" />
    <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.1+" />
    <img src="https://img.shields.io/badge/Tailwind%20CSS-3.4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 3.4" />
    <img src="https://img.shields.io/badge/Timezone-Asia%2FJakarta%20(WIB)-0EA5E9?style=for-the-badge" alt="Asia/Jakarta WIB" />
  </p>

  <table>
    <tr>
      <td align="center">
        <h3>✦ DEVELOPER : BARA KUSUMA ✦</h3>
      </td>
    </tr>
  </table>
</div>

---

**SISKO (Sistem Informasi Sekolah)** adalah aplikasi web berbasis **Laravel 10 + MySQL** untuk pengelolaan sekolah terpadu: mulai dari **Presensi QR Code / Barcode**, **Absensi Kelas**, **Verifikasi Izin**, **Ujian & CBT (Tryout, UTS, UAS, Remedial)**, **e-Tugas (PG/Esai & Upload File)**, hingga **Rapor & Nilai Akhir (Bobot Fleksibel, Kalkulator Nilai, dan Cetak e-Rapor PDF)**.

---

## Daftar Isi

- [Arsitektur Sistem](#arsitektur-sistem)
- [Tech Stack & Tools](#tech-stack--tools)
- [Fitur Utama](#fitur-utama)
- [Use Case Diagram & Skenario](#use-case-diagram--skenario)
- [Entity Relationship Diagram (ERD)](#entity-relationship-diagram-erd)
- [Tutorial Instalasi & Cara Mengaktifkan](#tutorial-instalasi--cara-mengaktifkan)
- [Daftar Route & Endpoint](#daftar-route--endpoint)
- [Keamanan Sistem (Security)](#keamanan-sistem-security)
- [Status Modul](#status-modul)

---

## Arsitektur Sistem

```text
[Siswa / Wali Kelas / Guru Pengajar / Admin Utama]
                      │
                      ▼
┌──────────────────────────────────────────────────────────────────┐
│  Lapisan Keamanan HTTP & WAF (Laravel Global & Route Middleware) │
│  • SecurityHeadersMiddleware -> CSP Ketat, X-Frame-Options       │
│  • AntiBotAndWafMiddleware   -> Blokir Scanner, SQLi, XSS, Bot   │
│  • RateLimiter               -> auth-strict, public-absen, write │
└──────────────────────────────────────────────────────────────────┘
                      │
                      ▼
┌──────────────────────────────────────────────────────────────────┐
│  Laravel 10 Application Core (PHP 8.1+ & MySQL)                  │
│  • Portal Publik Siswa   -> Cari NISN/Nama, Dashboard, Izin/Sakit│
│  • Presensi QR & Kelas   -> Scan Kamera 1x/Hari, Deteksi Telat   │
│  • Ujian & CBT           -> Periode/Ruang, Kartu+Foto, Bank Soal │
│                             Token CBT, Anti-Pindah Tab, PDF/XLSX │
│  • e-Tugas               -> Kelola Tugas, Soal PG/Esai, Penilaian│
│                             Portal Pengerjaan Horizontal Siswa   │
│  • Rapor & Nilai         -> Bobot Fleksibel, Kalkulator, e-Rapor │
│  • Master & Admin        -> Siswa (X/XI/XII), Cetak QR, RBAC     │
└──────────────────────────────────────────────────────────────────┘
```

---

## Tech Stack & Tools

| Komponen | Teknologi / Paket | Kegunaan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 10.x (PHP 8.1+) | Routing, Eloquent ORM, Auth, Middleware, Mailer, Rate Limiter |
| **Database** | MySQL / MariaDB (Laragon) | Penyimpanan data siswa, presensi, ujian CBT, tugas, & rapor |
| **Frontend & Styling** | Blade Templates, Tailwind CSS 3.4, Bootstrap 5.2 | Antarmuka responsif, navigasi sidebar pinned, kartu, & tabel |
| **Build Tool** | Vite 5.0 (`laravel-vite-plugin`) | Bundling aset CSS/JS modern |
| **QR Code & Scanner** | `simplesoftwareio/simple-qrcode` (^4.2), `instascan` / `html5-qrcode` | Pembuatan QR Code unik per NISN dan pemindaian kamera |
| **Export & Dokumen** | `maatwebsite/excel` (^3.1), `barryvdh/laravel-dompdf` (^3.1) | Export Excel (`.xlsx`), CSV, Kartu Ujian, Bukti Ujian PDF, & e-Rapor PDF |
| **Ikon & Visualisasi** | Font Awesome 6.5, Chart.js, Plus Jakarta Sans | Ikon antarmuka dan grafik statistik |
| **Notifikasi** | Laravel Mail (SMTP Gmail) | Pengiriman pengumuman resmi sekolah ke email siswa/guru |

---

## Fitur Utama

### 1. Presensi QR Code, Kelas & Rekapitulasi
* **Portal Publik & Pencarian Cepat Siswa:** Halaman Welcome menampilkan pengumuman interaktif (modal detail), jam WIB real-time, cuaca lokal, dan *live search* NISN/nama menuju **Dashboard Siswa**.
* **Scan QR Code (1x Scan Harian):** Pemindaian QR via kamera dengan deteksi otomatis `Tepat Waktu` / `Terlambat X menit` dan reset otomatis pukul **00:00 WIB**.
* **Absen Kelas Manual & Verifikasi Izin:** Pencatatan kehadiran kelas serta persetujuan pengajuan izin/sakit beserta lampiran bukti.
* **Rekapitulasi & Export:** Kehadiran harian, rekap bulanan (`.xlsx`/`.csv` format Rapih & Raw), dan laporan keterlambatan.

### 2. Ujian & CBT (Tryout, UTS, UAS, Remedial)
* **Periode & Ruang Ujian:** Mendukung jenis ujian fleksibel (`Tryout`, `UTS`, `UAS`, `Remedial`) lengkap dengan kapasitas ruang.
* **Jadwal Ujian & Token CBT:** Token unik per jadwal, pengaturan durasi waktu ujian (menit), serta link khusus masuk ujian per kelas.
* **Kartu Peserta + Foto Siswa:** Generate nomor peserta & kursi otomatis, upload foto peserta, dan cetak Kartu Peserta PDF presisi.
* **Bank Soal (PG A–J Dinamis & Esai) & Salin Soal:** Tambah/kurangi opsi jawaban secara dinamis, atur bobot poin, dan salin soal antar-kelas paralel.
* **Portal Ujian Siswa & Anti-Curang:** Navigasi kotak nomor soal, hitung mundur timer otomatis, deteksi perpindahan tab (`pindah_tab`), serta unduh bukti PDF pertanyaan, jawaban, dan hasil ujian.
* **Berita Acara, Koreksi & Rekap Nilai:** Pencatatan berita acara pengawas, koreksi nilai esai + nilai PG otomatis, serta export Rekap Nilai ke **PDF, CSV, dan Excel**.

### 3. e-Tugas (Terpisah 3 Sub-Menu)
* **Kelola Tugas (`/akademik/e-tugas`):** Buat tugas per kelas & mata pelajaran, batas kumpul, serta salin/buka link portal murid.
* **Soal e-Tugas (`/akademik/e-tugas/soal`):** Tambahkan soal **Pilihan Ganda (opsi A–J dinamis)**, **Esai/Isian**, atau campuran untuk tugas tertentu.
* **Pengumpulan & Nilai (`/akademik/e-tugas/penilaian`):** Pantau status pengumpulan, unduh lampiran file siswa, lihat detail jawaban PG/Esai lewat pratinjau langsung, dan simpan nilai akhir.
* **Portal Pengerjaan Horizontal Siswa (`/tugas-siswa/{id}`):** Tampilan horizontal ringkas dengan kotak navigasi nomor soal (1 soal per layar), opsi 2 kolom, lampiran file opsional, dan **tanpa menampilkan poin/nilai ke murid**.

### 4. Rapor & Nilai Akhir
* **Atur Bobot Nilai Fleksibel (`/akademik/bobot-nilai`):** Tambah, ubah label, atur persentase (%), aktif/nonaktifkan, atau hapus komponen penilaian secara bebas (mis. Kehadiran, e-Tugas, UTS, UAS).
* **Kalkulator Nilai (`/akademik/kalkulator`):** Simulasi perhitungan nilai akhir berdasarkan komponen bobot aktif.
* **e-Rapor (`/erapor`):** Tarik nilai UTS/UAS dari modul CBT dan rata-rata e-Tugas secara otomatis per kelas & mapel, berikan catatan wali kelas, dan cetak **e-Rapor PDF**.

### 5. Master Data, Branding & Kontrol Admin
* **Data Master:** Siswa (Kelas X, XI, XII + foto), Cetak Kartu QR Massal, Wali Kelas, Kelas, Tahun Ajaran, serta Mapel & Jadwal Mengajar.
* **Navigasi Sidebar Profesional:** Header logo & nama sekolah (`SMK TEKNIK INFORMATIKA / SISKO`) tetap di atas saat menu di-scroll, serta animasi buka/tutup sidebar yang mulus.
* **Hak Akses Menu Dinamis (ON/OFF):** Pengaturan akses fitur per akun Wali Kelas & Guru, broadcast pengumuman SMTP Gmail, dan Log Aktivitas sistem.

---

## Use Case Diagram & Skenario

```mermaid
flowchart LR
    Admin(["Admin Utama"])
    Wali(["Wali Kelas / Guru"])
    Siswa(["Siswa"])

    subgraph SISKO["SISKO — Sistem Informasi Sekolah"]
        UC1(["Kelola User, Hak Akses ON/OFF & Pengaturan"])
        UC2(["Master Data, Cetak QR & Jadwal Mengajar"])
        UC3(["Scan QR Absensi, Absen Kelas & Verifikasi Izin"])
        UC4(["Kelola Periode, Jadwal, Kartu Peserta & Bank Soal CBT"])
        UC5(["Koreksi Ujian, Berita Acara & Rekap PDF/CSV/Excel"])
        UC6(["Kelola e-Tugas, Soal Tugas & Pengumpulan/Nilai"])
        UC7(["Atur Bobot Fleksibel, Kalkulator & Cetak e-Rapor PDF"])
        UC8(["Dashboard Siswa, Kerjakan CBT & Kerjakan e-Tugas"])
    end

    Admin --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7

    Wali --> UC3
    Wali --> UC4
    Wali --> UC5
    Wali --> UC6
    Wali --> UC7

    Siswa --> UC8
```

### Ringkasan Aktor & Peran

| Aktor | Peran Utama |
| :--- | :--- |
| **Admin Utama** | Mengelola seluruh sistem (*Full Akses*), hak akses menu ON/OFF, data master, pengumuman email, pengaturan umum, dan log aktivitas. |
| **Wali Kelas & Guru** | Mengelola absensi, verifikasi izin, jadwal & bank soal CBT, koreksi ujian, e-Tugas, bobot penilaian, serta e-Rapor sesuai izin menu. |
| **Siswa** | Mengakses portal publik via NISN, melihat pengumuman, mengerjakan ujian CBT dengan token, mengerjakan/mengumpulkan e-Tugas, dan mengunduh bukti PDF ujian. |

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ JADWAL_MENGAJARS : "mengajar"
    USERS ||--o{ TUGAS : "membuat"
    USERS ||--o{ ACTIVITY_LOGS : "mencatat"
    USERS }o--o{ KELAS : "mengampu (kelas_guru)"

    TAHUN_AJARAN ||--o{ KELAS : "memiliki"
    KELAS ||--o{ SISWA : "berisi"
    KELAS ||--o{ ABSENSI : "tercatat_di"
    KELAS ||--o{ JADWAL_UJIANS : "dijadwalkan"
    KELAS ||--o{ TUGAS : "diberikan"
    KELAS ||--o{ NILAI_RAPORS : "rekap"

    SISWA ||--o{ ABSENSI : "melakukan"
    SISWA ||--o{ KARTU_UJIANS : "memiliki"
    SISWA ||--o{ SESI_UJIANS : "mengikuti"
    SISWA ||--o{ NILAI_TUGAS : "mengumpulkan"
    SISWA ||--o{ NILAI_RAPORS : "menerima"

    PERIODE_UJIANS ||--o{ JADWAL_UJIANS : "memiliki"
    PERIODE_UJIANS ||--o{ KARTU_UJIANS : "menerbitkan"
    RUANG_UJIANS ||--o{ KARTU_UJIANS : "lokasi"

    MATA_PELAJARANS ||--o{ JADWAL_MENGAJARS : "mapel"
    MATA_PELAJARANS ||--o{ JADWAL_UJIANS : "diujikan"
    MATA_PELAJARANS ||--o{ TUGAS : "mapel_tugas"
    MATA_PELAJARANS ||--o{ NILAI_RAPORS : "mapel_rapor"

    JADWAL_UJIANS ||--o{ BANK_SOALS : "berisi"
    JADWAL_UJIANS ||--o{ SESI_UJIANS : "sesi"
    JADWAL_UJIANS ||--o| BERITA_ACARAS : "berita_acara"
    SESI_UJIANS ||--o{ JAWABAN_UJIANS : "jawaban"
    BANK_SOALS ||--o{ JAWABAN_UJIANS : "dijawab"

    TUGAS ||--o{ TUGAS_SOALS : "soal_tugas"
    TUGAS ||--o{ NILAI_TUGAS : "nilai"
```

---

## Tutorial Instalasi & Cara Mengaktifkan

### 1. Prasyarat
* **PHP 8.1+** (ekstensi `gd`, `mbstring`, `pdo_mysql`, `zip`, `xml`, `fileinfo` aktif)
* **Composer**, **Node.js & npm**
* **MySQL / MariaDB** (Laragon / XAMPP)

### 2. Clone Repository & Install Dependensi
```powershell
git clone https://github.com/BekaGensss/absensi-barcode.git
cd absensi-barcode
composer install
npm install
```

### 3. Konfigurasi File `.env`
```powershell
copy .env.example .env
php artisan key:generate
```
Atur koneksi database & zona waktu di `.env`:
```env
APP_NAME="SISKO"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_barcode
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi Database, Storage Link & Seeder
```powershell
php artisan migrate --force
php artisan storage:link
php artisan db:seed
```

### 5. Menjalankan Aplikasi
* **Development:** jalankan di 2 terminal terpisah:
  ```powershell
  php artisan serve --host=127.0.0.1 --port=8000
  npm run dev
  ```
* **Production:** set `APP_ENV=production` dan `APP_DEBUG=false`, lalu jalankan:
  ```powershell
  npm run build
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```
  > Pada mode `production`, **Content Security Policy (CSP) ketat penuh** aktif otomatis untuk aset build di `public/build/`.

### 6. Akun Default Admin Utama
* **URL Login:** `http://127.0.0.1:8000/login`
* **Email:** `admin@gmail.com`
* **Password:** `admin123`

---

## Daftar Route & Endpoint

| Area | Method & Path | Keterangan |
| :--- | :--- | :--- |
| **Publik** | `GET /`, `GET /cari-siswa`, `GET /siswa-dashboard/{nisn}` | Welcome, pencarian siswa, dashboard siswa |
| **Auth** | `GET/POST /login`, `GET/POST /register`, `POST /logout` | Autentikasi pengguna |
| **Presensi** | `GET /dashboard`, `GET /absensi-qr`, `POST /absensi-qr/scan`, `RESOURCE /absen-kelas` | Dashboard, scan QR, absen kelas |
| **Verifikasi & Rekap** | `GET /verifikasi-izin`, `GET /kehadiran`, `GET /rekap-absensi`, `GET /rekap-terlambat` | Izin/sakit, kehadiran, rekap Excel/CSV |
| **Master** | `RESOURCE /siswa`, `GET /siswa/cetak-qr`, `RESOURCE /kelas`, `RESOURCE /wali-kelas`, `RESOURCE /tahun-ajaran`, `GET /jadwal-mengajar` | Data master, cetak QR, & jadwal |
| **Ujian & CBT** | `GET /ujian/periode-ruang`, `/ujian/jadwal`, `/ujian/kartu`, `/ujian/bank-soal`, `/ujian/berita-acara`, `/ujian/koreksi`, `/ujian/rekap-nilai` | Manajemen CBT lengkap & export nilai |
| **Portal Ujian Siswa** | `GET /ujian-masuk/{jadwal}`, `POST /ujian-masuk/{jadwal}`, `GET /ujian-kerjakan/{sesi}`, `GET /ujian-selesai/{sesi}`, `GET /ujian-selesai/{sesi}/pdf` | Pengerjaan ujian CBT & bukti PDF |
| **e-Tugas** | `GET /akademik/e-tugas`, `GET /akademik/e-tugas/soal`, `GET /akademik/e-tugas/penilaian` | Kelola tugas, soal tugas, & penilaian |
| **Portal e-Tugas Siswa** | `GET /tugas-siswa/{tugas}`, `POST /tugas-siswa/{tugas}` | Pengerjaan PG/Esai & pengumpulan file |
| **Rapor & Nilai** | `GET /akademik/bobot-nilai`, `GET /akademik/kalkulator`, `GET /erapor`, `GET /erapor/cetak/{siswa}` | Bobot fleksibel, kalkulator, & e-Rapor PDF |
| **Pengaturan** | `RESOURCE /users`, `GET/PUT /pengaturan-umum`, `RESOURCE /pengumuman`, `GET /log-aktivitas` | User, branding, SMTP email, & log |

---

## Keamanan Sistem (Security)

1. **HTTP Security Headers ([`SecurityHeadersMiddleware.php`](app/Http/Middleware/SecurityHeadersMiddleware.php))**
   - `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`.
   - `Content-Security-Policy` ketat penuh di mode `production` (`object-src 'none'`, `frame-ancestors 'self'`, `base-uri 'self'`, `form-action 'self'`).
2. **Anti-Bot & Web Application Firewall ([`AntiBotAndWafMiddleware.php`](app/Http/Middleware/AntiBotAndWafMiddleware.php))**
   - Memblokir (`HTTP 403`) scanner otomatis (`sqlmap`, `nikto`, `nuclei`, `hydra`, dll.), payload SQLi, XSS, null byte, dan path traversal `../../`, serta honeypot anti-bot di form login.
3. **Rate Limiting ([`RouteServiceProvider.php`](app/Providers/RouteServiceProvider.php))**
   - `auth-strict` (10/menit), `public-absen` (25/menit), dan `sensitive-write` (40/menit).
4. **Session, CSRF & Proteksi File**
   - Session terenkripsi (`'encrypt' => true`), cookie `http_only`, CSRF pada seluruh form, Eloquent parameter binding, serta [`public/.htaccess`](public/.htaccess) untuk memblokir akses langsung file sensitif.

---

## Status Modul

- [x] **Presensi QR Code & Absensi Kelas:** Scan QR harian, deteksi keterlambatan WIB, absen manual, dan verifikasi izin.
- [x] **Data Master & Penjadwalan:** Siswa (X/XI/XII), Cetak QR Massal, Kelas, Wali Kelas, Tahun Ajaran, dan Jadwal Mengajar.
- [x] **Modul Ujian & CBT:** Periode/Ruang, Jadwal & Token, Kartu Peserta + Foto, Bank Soal (A–J & Esai), Portal Ujian + Bukti PDF, Berita Acara, Koreksi, dan Rekap PDF/CSV/Excel.
- [x] **Modul e-Tugas:** Kelola Tugas, Soal e-Tugas, Pengumpulan & Nilai (dengan detail jawaban), serta Portal Pengerjaan Horizontal Siswa.
- [x] **Modul Rapor & Nilai:** Bobot Penilaian Fleksibel, Kalkulator Nilai, dan e-Rapor PDF terintegrasi.
