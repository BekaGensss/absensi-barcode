<div align="center">
  <img src="public/images/logo-sekolah.jpg" alt="SISKO Logo" width="95" height="95" />
  <h1>SISKO — Sistem Informasi Sekolah</h1>
  <p><strong>SMK Teknik Informatika &bull; Sistem Informasi Presensi QR Code &amp; Manajemen Akademik</strong></p>

  <p>
    <img src="https://img.shields.io/badge/DEVELOPER-BARA%20KUSUMA-09090B?style=for-the-badge&logo=github&logoColor=F59E0B&labelColor=18181B&color=D97706" alt="Developer: BARA KUSUMA" />
    <img src="https://img.shields.io/badge/Status-Masih%20Tahap%20Pengembangan-EA580C?style=for-the-badge" alt="Status: Masih Tahap Pengembangan" />
    <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 10" />
    <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.1+" />
    <img src="https://img.shields.io/badge/Tailwind%20CSS-3.4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 3.4" />
    <img src="https://img.shields.io/badge/Timezone-Asia%2FJakarta%20(WIB)-10B981?style=for-the-badge" alt="Asia/Jakarta WIB" />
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

**SISKO (Sistem Informasi Sekolah)** adalah aplikasi web berbasis **Laravel 10 + MySQL** yang dirancang untuk mengelola presensi siswa berbasis **QR Code / Barcode**, absensi kelas manual, verifikasi izin/sakit, rekapitulasi laporan Excel/CSV, jadwal mengajar, pengumuman via email SMTP, serta kontrol hak akses menu dinamis.

> **Catatan Status Proyek:** Aplikasi ini **masih dalam tahap pengembangan**. Modul presensi QR, manajemen data master, jadwal mengajar, verifikasi izin, dan lapisan keamanan sistem sudah berjalan aktif, sedangkan modul akademik lanjutan seperti **UTS/UAS dan e-Rapor** masuk dalam tahap pengembangan berikutnya.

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
- [Roadmap Pengembangan](#roadmap-pengembangan)

---

## Arsitektur Sistem

```text
[Siswa / Wali Kelas / Guru Pengajar / Admin Utama]
                      │
                      ▼
┌──────────────────────────────────────────────────────────────────┐
│  Lapisan Keamanan HTTP & WAF (Laravel Global & Route Middleware) │
│  • SecurityHeadersMiddleware -> CSP, X-Frame-Options, nosniff    │
│  • AntiBotAndWafMiddleware   -> Blokir Scanner, SQLi, XSS, Bot   │
│  • RateLimiter               -> auth-strict, public-absen, write │
└──────────────────────────────────────────────────────────────────┘
                      │
                      ▼
┌──────────────────────────────────────────────────────────────────┐
│  Laravel 10 Application Core (PHP 8.1+ & MySQL)                  │
│  • Portal Publik Siswa   -> Cari NISN/Nama, Dashboard, Izin/Sakit│
│  • Presensi QR 1x Harian -> Scan Kamera, Deteksi Terlambat WIB   │
│  • Rekap & Export        -> Excel (.xlsx) & CSV (Rapih / Raw)    │
│  • Manajemen Master      -> Siswa, Cetak QR, Kelas, Mapel, Jadwal│
│  • Admin Control & Audit -> Role ON/OFF Menu, SMTP Mail, Log     │
└──────────────────────────────────────────────────────────────────┘
```

---

## Tech Stack & Tools

| Komponen | Teknologi / Paket | Kegunaan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 10.x (PHP 8.1+) | Routing, Eloquent ORM, Auth, Middleware, Mailer, Rate Limiter |
| **Database** | MySQL / MariaDB (Laragon) | Penyimpanan data siswa, kelas, presensi, jadwal, dan log |
| **Frontend & Styling** | Blade Templates, Tailwind CSS 3.4, Bootstrap 5.2 | Antarmuka responsif, komponen form, tabel, dan kartu |
| **Build Tool** | Vite 5.0 (`laravel-vite-plugin`) | Bundling aset CSS/JS modern |
| **QR Code & Scanner** | `simplesoftwareio/simple-qrcode` (^4.2), `instascan` / `html5-qrcode` | Pembuatan QR Code unik per NISN dan pemindaian kamera |
| **Export & Dokumen** | `maatwebsite/excel` (^3.1), `barryvdh/laravel-dompdf` (^3.1) | Export rekap presensi ke `.xlsx` / `.csv` dan cetak kartu |
| **Ikon & Visualisasi** | Font Awesome 6.5, Chart.js, Plus Jakarta Sans | Ikon antarmuka dan grafik tren kehadiran mingguan |
| **Notifikasi** | Laravel Mail (SMTP Gmail), `laravel-notification-channels/telegram` | Pengiriman pengumuman resmi sekolah ke email |

---

## Fitur Utama

* **Portal Publik & Pencarian Cepat Siswa:** Halaman Welcome menampilkan ringkasan sekolah, pengumuman aktif, jam WIB real-time, cuaca, dan kolom *live search* NISN/nama untuk membuka **Dashboard Siswa** tanpa login.
* **Absensi Mandiri & Pengajuan Izin/Sakit:** Siswa dapat mengajukan izin atau sakit secara mandiri dengan mengunggah lampiran bukti (JPG/PNG/PDF maks. 2 MB) yang otomatis berstatus `Menunggu`.
* **Scan QR Code (1x Scan Harian):** Pemindaian QR siswa melalui kamera dengan deteksi otomatis status `Tepat Waktu` atau `Terlambat X menit` berdasarkan jam masuk standar, serta reset harian otomatis pukul **00:00 WIB** (`Asia/Jakarta`).
* **Verifikasi Izin / Sakit:** Guru, wali kelas, dan admin dapat meninjau pengajuan izin/sakit beserta lampiran buktinya untuk melakukan **Setujui** atau **Tolak**.
* **Absen Kelas Manual & Multi-Pengajar:** Mendukung pencatatan absensi manual per kelas. Satu kelas dapat diajar oleh Wali Kelas sekaligus beberapa Guru Pengajar (`kelas_guru`).
* **Rekapitulasi, Laporan Keterlambatan & Export Excel/CSV:** Menyediakan halaman Kehadiran Harian, Rekap Absensi bulanan (format **Rapih** dan **Raw** `.xlsx`/`.csv`), serta **Laporan Keterlambatan** khusus.
* **Master Siswa & Cetak Kartu QR Massal:** CRUD data siswa dengan generate QR Code otomatis, download QR satuan, serta halaman **Cetak Kartu QR Massal** format grid A4 yang bisa difilter per kelas.
* **Mata Pelajaran & Jadwal Mengajar:** Pengelolaan daftar mata pelajaran (`kode_mapel`, `nama_mapel`) dan jadwal mengajar guru per kelas, hari, serta jam pelajaran.
* **Kelola User & Saklar Hak Akses Menu (ON/OFF):** Admin Utama memiliki akses penuh, sementara setiap akun **Wali Kelas** dan **Guru** dapat diatur hak akses menunya satu per satu (**ON/OFF**).
* **Pengaturan Umum, Branding Logo & Log Aktivitas:** Pengaturan nama sekolah, keterangan sistem (`SISKO`), upload logo kustom, jam masuk/pulang standar, broadcast pengumuman via email SMTP, serta **Log Aktivitas** (*audit trail*) khusus Admin.

---

## Use Case Diagram & Skenario

```mermaid
flowchart LR
    Admin(["Admin Utama"])
    Wali(["Wali Kelas"])
    Guru(["Guru Pengajar"])
    Siswa(["Siswa / Tamu"])

    subgraph SISKO["SISKO — Sistem Informasi Sekolah"]
        UC1(["Kelola User & Hak Akses Menu ON/OFF"])
        UC2(["Pengaturan Umum, Upload Logo & Tahun Ajaran"])
        UC3(["Kelola Data Master (Siswa, Kelas, Mapel, Jadwal)"])
        UC4(["Cetak Kartu QR Massal"])
        UC5(["Scan QR Absensi & Absen Kelas Manual"])
        UC6(["Verifikasi Izin / Sakit Siswa"])
        UC7(["Kehadiran, Rekap, Laporan Terlambat & Export Excel"])
        UC8(["Buat & Broadcast Pengumuman via Email"])
        UC9(["Pantau Log Aktivitas Sistem"])
        UC10(["Cari NISN/Nama & Lihat Dashboard Siswa"])
        UC11(["Ajukan Izin / Sakit Mandiri + Lampiran"])
    end

    Admin --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC9

    Wali --> UC4
    Wali --> UC5
    Wali --> UC6
    Wali --> UC7

    Guru --> UC5
    Guru --> UC6
    Guru --> UC7

    Siswa --> UC10
    Siswa --> UC11
```

### Ringkasan Aktor & Peran

| Aktor | Peran Utama |
| :--- | :--- |
| **Admin Utama** | Mengelola seluruh sistem (*Full Akses*), mengatur hak akses menu ON/OFF per user, mengelola tahun ajaran, pengaturan umum, broadcast email pengumuman, dan memantau log aktivitas. |
| **Wali Kelas** | Memantau kehadiran kelas binaan, melakukan scan QR/absen manual, memverifikasi izin/sakit, mencetak kartu QR, dan mengunduh rekap sesuai izin menu dari Admin. |
| **Guru Pengajar** | Melakukan scan QR/absen kelas yang diajar, memverifikasi izin/sakit, melihat jadwal mengajar, dan memantau rekap sesuai izin menu dari Admin. |
| **Siswa / Tamu** | Mengakses halaman welcome, mencari data diri melalui NISN/nama, melihat riwayat presensi di Dashboard Siswa, serta mengajukan izin/sakit dengan bukti lampiran. |

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ JADWAL_MENGAJARS : "mengajar"
    USERS ||--o{ ACTIVITY_LOGS : "mencatat"
    USERS }o--o{ KELAS : "mengampu (kelas_guru)"

    TAHUN_AJARAN ||--o{ KELAS : "memiliki"
    KELAS ||--o{ SISWA : "berisi"
    KELAS ||--o{ ABSENSI : "tercatat_di"
    KELAS ||--o{ JADWAL_MENGAJARS : "memiliki"

    SISWA ||--o{ ABSENSI : "melakukan"
    MATA_PELAJARANS ||--o{ JADWAL_MENGAJARS : "dijadwalkan"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | wali_kelas | guru"
        json menu_permissions "Hak akses menu ON/OFF"
        string telegram_chat_id
    }

    TAHUN_AJARAN {
        bigint id PK
        int tahun_mulai
        int tahun_selesai
        boolean is_active
    }

    KELAS {
        bigint id PK
        string nama_kelas
        bigint tahun_ajaran_id FK
    }

    SISWA {
        bigint id PK
        string nisn UK
        string nama_siswa
        bigint kelas_id FK
        string jenis_kelamin
        string qr_code
    }

    ABSENSI {
        bigint id PK
        bigint siswa_id FK
        bigint kelas_id FK
        date tanggal
        datetime waktu_absen
        datetime waktu_pulang
        string status "Hadir | Izin | Sakit | Alpa"
        string status_verifikasi "Menunggu | Disetujui | Ditolak"
        string keterangan
        string attachment
    }

    MATA_PELAJARANS {
        bigint id PK
        string kode_mapel UK
        string nama_mapel
    }

    JADWAL_MENGAJARS {
        bigint id PK
        bigint kelas_id FK
        bigint mata_pelajaran_id FK
        bigint user_id FK
        string hari
        time jam_mulai
        time jam_selesai
    }

    PENGUMUMEN {
        bigint id PK
        string judul
        text isi
        boolean is_active
    }

    SETTINGS {
        bigint id PK
        string key UK
        text value
    }

    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        string aksi
        text deskripsi
        string ip_address
    }
```

---

## Tutorial Instalasi & Cara Mengaktifkan

### 1. Prasyarat
Pastikan perangkat sudah terpasang:
* **PHP 8.1+** (ekstensi `gd`, `mbstring`, `pdo_mysql`, `zip`, `xml`, `fileinfo` aktif)
* **Composer**
* **Node.js & npm**
* **MySQL / MariaDB** (misalnya melalui Laragon atau XAMPP)

### 2. Clone Repository & Install Dependensi
```powershell
git clone https://github.com/BekaGensss/absensi-barcode.git
cd absensi-barcode
composer install
npm install
```

### 3. Konfigurasi File `.env`
Salin `.env.example` menjadi `.env`, buat application key, lalu sesuaikan koneksi database dan zona waktu (`Asia/Jakarta`):
```powershell
copy .env.example .env
php artisan key:generate
```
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
*(Opsional)* Konfigurasi SMTP Gmail untuk pengiriman pengumuman via email:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailanda@gmail.com
MAIL_PASSWORD=app_password_16_digit
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=emailanda@gmail.com
MAIL_FROM_NAME="SISKO - SMK Teknik Informatika"
```

### 4. Migrasi Database & Storage Link
```powershell
php artisan migrate --force
php artisan storage:link
php artisan db:seed
```

### 5. Cara Menjalankan Website
* **Mode Pengembangan (*Development*):** jalankan di 2 terminal terpisah:
  ```powershell
  # Terminal 1: Laravel Web Server
  php artisan serve --host=127.0.0.1 --port=8000

  # Terminal 2: Vite Asset Server
  npm run dev
  ```
* **Mode Produksi (*Production*):** ubah `APP_ENV=production` dan `APP_DEBUG=false` di `.env`, hentikan `npm run dev`, lalu jalankan:
  ```powershell
  npm run build
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```
  > Pada mode `production`, **Content Security Policy (CSP) ketat penuh** otomatis aktif untuk melindungi seluruh aset statis hasil build di `public/build/`.

### 6. Akun Default Admin Utama
* **URL Login:** `http://127.0.0.1:8000/login`
* **Email:** `admin@gmail.com`
* **Password:** `admin123`

---

## Daftar Route & Endpoint

| Area | Method & Path | Keterangan |
| :--- | :--- | :--- |
| **Publik** | `GET /`, `GET /cari-siswa` | Halaman Welcome & live search siswa |
| **Portal Siswa** | `GET /siswa-dashboard/{nisn}`, `GET /absensi-mandiri/{nisn}`, `POST /absensi-mandiri/{nisn}/ajukan-absen` | Dashboard siswa & pengajuan izin/sakit |
| **Auth** | `GET/POST /login`, `GET/POST /register`, `POST /logout` | Autentikasi pengguna |
| **Utama** | `GET /dashboard`, `GET /absensi-qr`, `POST /absensi-qr/scan`, `RESOURCE /absen-kelas` | Dashboard, scan QR, dan absen kelas |
| **Verifikasi Izin** | `GET /verifikasi-izin`, `POST /verifikasi-izin/{absensi}/approve`, `POST /verifikasi-izin/{absensi}/reject` | Persetujuan pengajuan izin/sakit |
| **Rekap** | `GET /kehadiran`, `GET /rekap-absensi`, `GET /rekap-absensi/export`, `GET /rekap-terlambat` | Pemantauan harian, rekap, terlambat, & export |
| **Master** | `RESOURCE /siswa`, `GET /siswa/cetak-qr`, `RESOURCE /kelas`, `RESOURCE /wali-kelas`, `RESOURCE /tahun-ajaran`, `GET /jadwal-mengajar` | Data master, cetak QR massal, & jadwal |
| **Pengaturan** | `RESOURCE /users`, `GET/PUT /pengaturan-umum`, `RESOURCE /pengumuman`, `POST /pengumuman/send-*`, `GET /log-aktivitas` | Manajemen user, branding, email, & audit log |

---

## Keamanan Sistem (Security)

1. **HTTP Security Headers ([`SecurityHeadersMiddleware.php`](app/Http/Middleware/SecurityHeadersMiddleware.php))**
   - `X-Frame-Options: SAMEORIGIN` (anti-*clickjacking*)
   - `X-Content-Type-Options: nosniff` (anti-*MIME sniffing*)
   - `X-XSS-Protection: 1; mode=block`
   - `Referrer-Policy: strict-origin-when-cross-origin`
   - `Permissions-Policy: camera=(self), microphone=(), geolocation=(), payment=()`
   - `Content-Security-Policy`: mengizinkan Vite dev server pada mode `local`, dan menerapkan CSP ketat penuh (`object-src 'none'`, `frame-ancestors 'self'`, `base-uri 'self'`, `form-action 'self'`, `'self'` + CDN resmi) pada mode `production`.

2. **Anti-Bot & Web Application Firewall ([`AntiBotAndWafMiddleware.php`](app/Http/Middleware/AntiBotAndWafMiddleware.php))**
   - Memblokir (`HTTP 403`) User-Agent alat scanner otomatis (`sqlmap`, `nikto`, `nessus`, `acunetix`, `wpscan`, `dirbuster`, `gobuster`, `masscan`, `zgrab`, `nuclei`, `havij`, `arachni`, `wfuzz`, `ffuf`, `hydra`).
   - Memblokir (`HTTP 403`) payload serangan SQLi (`UNION SELECT`, `information_schema`, `SLEEP()`, `BENCHMARK()`), XSS (`<script>`, `javascript:`, event handler inline), null byte (`\x00`), dan path traversal `../../`.
   - **Honeypot Anti-Bot:** field tersembunyi `website_url` pada form login yang langsung menolak bot pengisi form otomatis dengan `HTTP 403`.

3. **Rate Limiting ([`RouteServiceProvider.php`](app/Providers/RouteServiceProvider.php))**
   - `auth-strict` (login, register, reset password): maks. **10 permintaan/menit** per IP + email.
   - `public-absen` (portal publik siswa): maks. **25 permintaan/menit** per IP.
   - `sensitive-write` (scan QR & broadcast email): maks. **40 permintaan/menit** per user/IP.

4. **Session, CSRF, SQLi & Proteksi File**
   - Enkripsi session aktif (`'encrypt' => true`), cookie `http_only => true`, dan `same_site => 'lax'` di [`config/session.php`](config/session.php).
   - Seluruh query database menggunakan Eloquent ORM & parameter binding, serta Blade auto-escaping `{{ }}` + token CSRF pada seluruh form.
   - [`public/.htaccess`](public/.htaccess) memblokir akses langsung ke file sensitif (`.env`, `.git`, `.log`, `.sql`, `.bak`).

---

## Roadmap Pengembangan

- [ ] **Modul Ujian (UTS & UAS):** Pengelolaan jadwal ujian, kartu peserta, dan berita acara.
- [ ] **Penilaian & e-Rapor:** Input nilai tugas, ulangan harian, UTS, UAS, dan cetak rapor digital.
- [ ] **Notifikasi Otomatis Orang Tua:** Pengiriman notifikasi presensi masuk dan keterlambatan via WhatsApp/Telegram.
- [ ] **Presensi Guru & Staf:** Rekapitulasi kehadiran pengajar berdasarkan jadwal mengajar.
