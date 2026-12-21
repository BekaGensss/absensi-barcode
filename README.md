<div align="center">
  <img src="public/images/logo-sekolah.jpg" alt="SISKO Logo" width="95" height="95" />
  <h1>SISKO — Sistem Informasi Sekolah</h1>
  <p><strong>SMK Teknik Informatika &bull; Presensi QR Code &amp; GPS, Portal Murid, Ujian CBT, e-Tugas, e-Rapor, e-Prakerin &amp; Kelulusan/Alumni Terpadu</strong></p>

  <p>
    <img src="https://img.shields.io/badge/DEVELOPER-BARA%20KUSUMA-09090B?style=for-the-badge&logo=github&logoColor=F59E0B&labelColor=18181B&color=D97706" alt="Developer: BARA KUSUMA" />
    <img src="https://img.shields.io/badge/Status-Tahap%20Pengembangan-F59E0B?style=for-the-badge" alt="Status: Tahap Pengembangan" />
    <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12" />
    <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+" />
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

**SISKO (Sistem Informasi Sekolah)** adalah aplikasi web berbasis **Laravel 12 + MySQL** untuk pengelolaan operasional sekolah menengah kejuruan secara terpadu: mulai dari **Absen QR Code & Absen GPS Radius Sekolah**, **Absen Kelas & Verifikasi Izin**, **Portal Murid Terlindungi**, **Ujian & CBT (Tryout, UTS, UAS, Remedial)**, **e-Tugas (PG/Esai & Upload File)**, **Rapor & Nilai Akhir (Bobot Fleksibel, Kalkulator, Ekstrakurikuler, e-Rapor PDF)**, **e-Prakerin (PKL)**, hingga **Kelulusan, Surat Keterangan Lulus (SKL) PDF, Arsip Data Alumni, dan Verifikasi QR Publik**.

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
[Admin Utama / Wali Kelas & Guru / Murid Aktif / Verifikasi Publik (QR)]
                      │
                      ▼
┌──────────────────────────────────────────────────────────────────┐
│  Lapisan Keamanan HTTP, WAF & Isolasi Sesi                       │
│  • SecurityHeadersMiddleware    -> CSP Ketat, X-Frame-Options    │
│  • AntiBotAndWafMiddleware      -> Blokir Scanner, SQLi, XSS     │
│  • PortalMuridAuthMiddleware    -> Login Murid, Anti-Intip &     │
│                                    Saklar ON/OFF Menu Murid      │
│  • CheckRole & Isolasi Kelas    -> Guru hanya akses kelas diampu │
│  • RateLimiter                  -> Limit::none() akses serentak  │
└──────────────────────────────────────────────────────────────────┘
                      │
                      ▼
┌──────────────────────────────────────────────────────────────────┐
│  Laravel 12 Application Core (PHP 8.3+ & MySQL)                  │
│  • Presensi QR & GPS     -> Scan QR, Radar Peta GPS, Deteksi     │
│                             Radius & IP Perangkat, Izin/Sakit    │
│  • Portal Murid Terpadu  -> Login NISN+Tgl Lahir, Dashboard,     │
│                             Absensi, Ujian, Tugas, PKL, SKL,     │
│                             Profil & Kunci Otomatis Alumni       │
│  • Ujian & CBT           -> Periode/Ruang, Kartu+Foto, Bank Soal │
│                             Token CBT, Pengunci Jam, PDF/XLSX    │
│  • e-Tugas               -> Kelola Tugas, Soal PG/Esai, Penilaian│
│  • Rapor & Nilai         -> Bobot Fleksibel, Kalkulator, Ekskul  │
│                             & Cetak e-Rapor PDF (Hitam-Putih)    │
│  • e-Prakerin (PKL)      -> DUDI, Penempatan, Jurnal, Nilai,     │
│                             Surat & Sertifikat Batik/TTD Digital │
│  • Kelulusan & Alumni    -> Data Kelulusan, SKL PDF + Stempel +  │
│                             QR Publik, Arsip Alumni Per Angkatan │
└──────────────────────────────────────────────────────────────────┘
```

---

## Tech Stack & Tools

| Komponen | Teknologi / Paket | Kegunaan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 12.x (PHP 8.3+) | Routing, Eloquent ORM, Auth, Middleware, Mailer, Rate Limiter |
| **Database** | MySQL / MariaDB (Laragon) | Penyimpanan data siswa, alumni, presensi GPS/QR, CBT, tugas, PKL, & rapor |
| **Frontend & Styling** | Blade Templates, Tailwind CSS 3.4, Bootstrap 5.2 | Antarmuka responsif, sidebar seragam Admin/Guru/Murid, kartu, & tabel |
| **Build Tool** | Vite 5.0 (`laravel-vite-plugin`) | Bundling aset CSS/JS modern |
| **Peta & Geofencing** | Leaflet.js 1.9.4 + OpenStreetMap + Haversine PHP | Peta interaktif titik sekolah, lingkaran radius, deteksi posisi & bolos |
| **QR Code & Scanner** | `simplesoftwareio/simple-qrcode` (^4.2), `instascan` / `html5-qrcode` | QR Code unik per NISN, scanner kamera, & QR verifikasi SKL/Sertifikat |
| **Export & Dokumen** | `maatwebsite/excel` (^3.1), `barryvdh/laravel-dompdf` (^3.1) | Export Excel (`.xlsx`), CSV, Kartu Ujian, Rapor PDF, SKL PDF, & Sertifikat PDF |
| **Ikon & Visualisasi** | Font Awesome 6.5, Chart.js, Plus Jakarta Sans | Ikon antarmuka dan grafik statistik |
| **Notifikasi** | Laravel Mail (SMTP Gmail) | Pengiriman pengumuman resmi sekolah ke email siswa/guru |

---

## Fitur Utama

### 1. Absen QR Code & Absen GPS (Terpisah & Terintegrasi)
* **Absen QR Code (`MENU UTAMA -> Absen QR Code`):**
  * **Scan Absen QR (`/absensi-qr`):** Pemindaian QR via kamera dengan deteksi otomatis `Tepat Waktu` / `Terlambat X menit` dan reset otomatis pukul **00:00 WIB**.
  * **Cetak Kartu QR (`/siswa/cetak-qr`):** Cetak kartu barcode/QR siswa secara massal maupun satuan.
* **Absen GPS (`MENU UTAMA -> Absen GPS`):**
  * **Pengaturan GPS & Radius (`/pengaturan-gps`):** Admin menentukan titik koordinat sekolah (`Latitude` & `Longitude`) lewat klik peta interaktif atau GPS perangkat, mengatur **batas radius (meter)**, dan memilih metode absen murid (**Keduanya QR & GPS**, **GPS Saja**, atau **QR Code Saja**).
  * **Monitoring Absen GPS (`/absen-gps/monitoring`):** Peta sebaran interaktif berisi lingkaran radius sekolah, **titik hijau** (murid absen di dalam radius), **titik merah** (murid di luar lingkaran / terindikasi bolos), jarak dalam meter, waktu masuk, **Alamat IP perangkat**, serta tautan langsung ke Google Maps.
* **Absen Kelas, Verifikasi Izin & Rekap:** Pencatatan kehadiran per kelas, persetujuan pengajuan izin/sakit beserta lampiran bukti, rekap harian/bulanan (`.xlsx`/`.csv`), dan laporan keterlambatan.

### 2. Portal Murid Terpadu & Terlindungi (`/login-murid`)
* **Login Murid Terpisah & Anti-Bentrok:** Menggunakan sesi terpisah (`portal_siswa_id`) dengan **NISN + Tanggal Lahir** tanpa mengganggu sesi login Admin/Guru, serta tampilan halaman login yang seragam dengan Admin/Guru.
* **Sidebar & Dashboard Murid (`/portal-murid`):** Desain identik dengan dashboard Admin/Guru, berisi ringkasan kehadiran, ujian, tugas, status kelulusan, dan dropdown **Profil Saya + Logout** di pojok kanan atas.
* **Absensi & Izin Murid (`/portal-murid/absensi`):** Murid memilih absen **via GPS** (peta radius real-time + validasi Haversine di server) atau **QR Code sekolah**, serta mengajukan Izin/Sakit dengan unggah bukti surat.
* **Ujian & CBT (`/portal-murid/ujian`), e-Tugas (`/portal-murid/tugas`), e-Prakerin (`/prakerin-siswa`), Kelulusan & SKL (`/cek-kelulusan`):** Seluruh layanan murid tampil di dalam satu sidebar yang konsisten.
* **Profil Murid (`/portal-murid/profil`):** Murid dapat mengunggah foto profil dan melengkapi email, TTL, serta nama orang tua/wali (NIS/NISN, Kelas, dan Jurusan terkunci *read-only*).
* **Proteksi Anti-Intip & Saklar Menu Admin:** Murid tidak bisa menembak URL/NISN/ID siswa lain (**HTTP 403**). Admin dapat menyalakan/mematikan tiap menu murid (Absensi, Ujian, Tugas, PKL, Kelulusan, Profil) melalui **Pengaturan Umum**; jika OFF, muncul pesan *"Maaf, konten ini belum dapat dibuka..."*.

### 3. Ujian & CBT (Tryout, UTS, UAS, Remedial)
* **Periode & Ruang Ujian:** Mendukung jenis ujian fleksibel (`Tryout`, `UTS`, `UAS`, `Remedial`) lengkap dengan kapasitas ruang.
* **Jadwal Ujian, Token & Penguncian Jam:** Token unik per jadwal, durasi menit, serta penguncian otomatis (**Terlewat** jika melewati jam selesai dan **Belum Dimulai** sebelum jam buka) di UI maupun server (`UjianSiswaController::mulai`).
* **Kartu Peserta + Foto Siswa:** Generate nomor peserta & kursi otomatis, upload foto peserta, dan cetak Kartu Peserta PDF presisi.
* **Bank Soal (PG A–J Dinamis & Esai) & Salin Soal:** Tambah/kurangi opsi jawaban secara dinamis, atur bobot poin, dan salin soal antar-kelas paralel.
* **Portal Ujian Siswa & Anti-Curang:** Navigasi kotak nomor soal, hitung mundur timer otomatis, deteksi perpindahan tab (`pindah_tab`), serta unduh bukti PDF pertanyaan, jawaban, dan hasil ujian.
* **Berita Acara, Koreksi & Rekap Nilai:** Pencatatan berita acara pengawas, koreksi nilai esai + nilai PG otomatis, serta export Rekap Nilai ke **PDF, CSV, dan Excel**.

### 4. e-Tugas (Terpisah 3 Sub-Menu)
* **Kelola Tugas (`/akademik/e-tugas`):** Buat tugas per kelas & mata pelajaran, batas kumpul, serta salin/buka link portal murid.
* **Soal e-Tugas (`/akademik/e-tugas/soal`):** Tambahkan soal **Pilihan Ganda (opsi A–J dinamis)**, **Esai/Isian**, atau campuran untuk tugas tertentu.
* **Pengumpulan & Nilai (`/akademik/e-tugas/penilaian`):** Pantau status pengumpulan, unduh lampiran file siswa, lihat detail jawaban PG/Esai lewat pratinjau langsung, dan simpan nilai akhir.
* **Portal Pengerjaan Horizontal Siswa (`/tugas-siswa/{id}`):** Tampilan horizontal ringkas dengan kotak navigasi nomor soal, opsi 2 kolom, lampiran file opsional, dan tanpa menampilkan poin/nilai ke murid.

### 5. Rapor & Nilai Akhir (e-Rapor & Ekstrakurikuler)
* **Atur Bobot Nilai Fleksibel (`/akademik/bobot-nilai`):** Tambah, ubah label, atur persentase (%), aktif/nonaktifkan, atau hapus komponen penilaian secara bebas (mis. Kehadiran, e-Tugas, UTS, UAS).
* **Kalkulator Nilai (`/akademik/kalkulator`):** Simulasi perhitungan nilai akhir berdasarkan komponen bobot aktif.
* **Ekstrakurikuler (`/akademik/ekstrakurikuler`):** Pengelolaan daftar ekskul & nilai predikat siswa dengan tombol edit/hapus massal, pencarian, dan paginasi ringkas (`< 1 2 >`).
* **e-Rapor (`/erapor`):** Tarik nilai kehadiran, e-Tugas, UTS, dan UAS otomatis per kelas & mapel, berikan catatan wali kelas, lihat pratinjau atau unduh **e-Rapor PDF** hitam-putih resmi berfont `Arial/Helvetica` tanpa kotak berwarna.

### 6. e-Prakerin (PKL — Praktek Kerja Lapangan)
* **Mitra DUDI (`/prakerin/dudi`):** Kelola perusahaan/instansi mitra, bidang usaha, alamat, kontak, pembimbing lapangan, dan kuota.
* **Penempatan PKL (`/prakerin/penempatan`):** Penempatan siswa satu per satu atau **massal per kelas**, filter otomatis siswa bimbingan per guru, persetujuan pengajuan tempat PKL mandiri dari siswa (`Setujui`/`Tolak`), serta cetak **Surat Pengantar PKL (PDF)**.
* **Jurnal & Absen PKL (`/prakerin/jurnal`):** Monitoring absen & kegiatan harian PKL dengan kolom komentar lega (`textarea`) serta tombol **ACC satu per satu** maupun **ACC Semua Menunggu**.
* **Nilai & Sertifikat PKL (`/prakerin/nilai`):** Input nilai Sikap (30%), Kompetensi DUDI (50%), dan Jurnal Harian (20%), otomatis menghitung Nilai Akhir & Predikat, dan cetak **Sertifikat PKL PDF (A4 Landscape Full-Bleed)**.
* **Pengaturan Surat & Sertifikat Sekolah:** Kustomisasi logo kop surat, teks surat pengantar, **9 pilihan motif sertifikat** (termasuk **3 bingkai Batik Nusantara & Royal Guilloche eksklusif**), tanggal Bahasa Indonesia penuh, **TTD Digital** Kepala Sekolah & tiap Guru (di Profil), serta **QR Code Verifikasi Keaslian** (`/verifikasi-sertifikat/{id}`).

### 7. Kelulusan, SKL Resmi & Arsip Data Alumni
* **Data Kelulusan (`/kelulusan`):** Tarik rata-rata nilai dari e-Rapor, tetapkan status (`LULUS` / `TIDAK LULUS` / `DITUNDA`), atur nomor SKL, berikan ucapan/pesan personal per anak, aksi massal **Luluskan Semua**, serta **Arsipkan ke Alumni** (paginasi maksimal 20/halaman `< 1 2 >` + pencarian).
* **Data Alumni (`/kelulusan/alumni`):** Arsip lulusan per **Tahun Lulus / Angkatan** (mis. Angkatan 2019, 2026) yang terpisah dari kelas aktif sehingga kelas siap menerima kenaikan kelas & murid baru tanpa tercampur alumni. Admin tetap dapat mencetak ulang SKL alumni & membuka link verifikasi publik kapan saja.
* **Pengaturan SKL (`/kelulusan/pengaturan-skl`):** Saklar buka/tutup pengumuman kelulusan, saklar **Blokir Login Alumni (ON/OFF)**, pengaturan **NPSN Sekolah**, **Program Keahlian Default**, prefix nomor SKL, tanggal & kota penetapan, redaksi SKL, ucapan selamat/motivasi, dan opsi lampiran nilai halaman 2.
* **PDF SKL Resmi:** Format hitam-putih `Helvetica, Arial, sans-serif` (margin presisi anti-terpotong):
  * **Halaman 1:** Kop Sekolah + NPSN, Nomor SKL, Identitas SMK Lengkap (Nama, TTL, Nama Orang Tua/Wali, NIS/NISN, Program/Konsentrasi Keahlian, Kelas/Tahun Ajaran, Rata-Rata Nilai), kotak `DINYATAKAN: LULUS`, redaksi resmi masa berlaku SKL, QR Code Verifikasi, **Stempel Resmi Sekolah PNG transparan** menempel pada **TTD Kepala Sekolah**, dan tanggal penetapan.
  * **Halaman 2 (Opsional):** Lampiran Daftar Nilai dengan query `DISTINCT` per mata pelajaran (tanpa duplikasi).
* **Verifikasi Publik (`/verifikasi-skl/{kelulusan}`):** Halaman publik tanpa login hasil scan QR Code yang menampilkan bukti keaslian lulusan (Nomor SKL, Nama, NISN, Kelas, Program Keahlian, Angkatan/Tahun Ajaran, Status Kelulusan, dan Tanggal Penetapan) tanpa membocorkan rincian nilai.

### 8. Master Data, Isolasi Kelas Guru & Kontrol Admin
* **Data Master:** Siswa aktif (Kelas X, XI, XII + foto + identitas SMK), Cetak Kartu QR Massal, Wali Kelas, Kelas, Tahun Ajaran, serta Mapel & Jadwal Mengajar.
* **Isolasi Data Guru (`kelas_guru`):** Akun guru (seperti wali kelas/guru pengajar) otomatis hanya melihat kelas yang diampu di seluruh modul akademik, absensi, CBT, e-Tugas, dan e-Rapor tanpa kebocoran kelas lain.
* **Manajemen User & Hak Akses Dinamis (ON/OFF):** Pengaturan akses fitur per akun Wali Kelas & Guru, broadcast pengumuman SMTP Gmail, dan Log Aktivitas sistem.

---

## Use Case Diagram & Skenario

```mermaid
flowchart LR
    Admin(["Admin Utama"])
    Wali(["Wali Kelas / Guru"])
    Murid(["Murid Aktif"])
    Publik(["Publik (Verifikasi QR)"])

    subgraph SISKO["SISKO — Sistem Informasi Sekolah"]
        UC1(["Kelola User, Hak Akses, Saklar Menu Murid & Pengaturan GPS"])
        UC2(["Master Data, Cetak Kartu QR & Jadwal Mengajar"])
        UC3(["Scan QR, Monitoring Absen GPS & Verifikasi Izin"])
        UC4(["Kelola Periode, Jadwal, Kartu Peserta & Bank Soal CBT"])
        UC5(["Koreksi Ujian, Berita Acara & Rekap PDF/CSV/Excel"])
        UC6(["Kelola e-Tugas, Bobot, Ekskul & Cetak e-Rapor PDF"])
        UC7(["Kelola e-Prakerin (DUDI, Penempatan, Jurnal, Nilai & Sertifikat)"])
        UC8(["Kelola Kelulusan, SKL PDF & Arsip Data Alumni Per Tahun"])
        UC9(["Login Murid, Absen GPS/QR, CBT, e-Tugas, PKL, Profil & SKL"])
        UC10(["Scan QR Verifikasi Keaslian SKL & Sertifikat PKL"])
    end

    Admin --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8

    Wali --> UC3
    Wali --> UC4
    Wali --> UC5
    Wali --> UC6
    Wali --> UC7
    Wali --> UC8

    Murid --> UC9
    Publik --> UC10
```

### Ringkasan Aktor & Peran

| Aktor | Peran Utama |
| :--- | :--- |
| **Admin Utama** | Mengelola seluruh sistem (*Full Akses*), saklar menu murid, koordinat & radius GPS, data master, pengumuman email, kelulusan, arsip alumni, dan log aktivitas. |
| **Wali Kelas & Guru** | Mengelola absensi, monitoring GPS kelasnya, verifikasi izin, jadwal & bank soal CBT, koreksi ujian, e-Tugas, bobot penilaian, e-Rapor, bimbingan PKL, serta kelulusan kelasnya. |
| **Murid Aktif** | Masuk melalui `/login-murid` (NISN + Tanggal Lahir), melakukan absen GPS/QR atau izin, mengikuti ujian CBT sesuai jadwal, mengerjakan e-Tugas, mengisi jurnal PKL, memperbarui profil, serta melihat kelulusan & mengunduh SKL. |
| **Publik** | Memindai QR Code pada SKL atau Sertifikat PKL untuk memvalidasi keaslian dokumen kelulusan/PKL secara publik tanpa perlu akun sekolah. |

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ JADWAL_MENGAJARS : "mengajar"
    USERS ||--o{ TUGAS : "membuat"
    USERS ||--o{ ACTIVITY_LOGS : "mencatat"
    USERS }o--o{ KELAS : "mengampu (kelas_guru)"

    TAHUN_AJARAN ||--o{ KELAS : "memiliki"
    TAHUN_AJARAN ||--o{ KELULUSANS : "periode_lulus"
    KELAS ||--o{ SISWA : "berisi_siswa_aktif"
    KELAS ||--o{ ABSENSI : "tercatat_di"
    KELAS ||--o{ JADWAL_UJIANS : "dijadwalkan"
    KELAS ||--o{ TUGAS : "diberikan"
    KELAS ||--o{ NILAI_RAPORS : "rekap"

    SISWA ||--o{ ABSENSI : "melakukan_qr_gps"
    SISWA ||--o{ KARTU_UJIANS : "memiliki"
    SISWA ||--o{ SESI_UJIANS : "mengikuti"
    SISWA ||--o{ NILAI_TUGAS : "mengumpulkan"
    SISWA ||--o{ NILAI_RAPORS : "menerima"
    SISWA ||--o{ NILAI_EKSTRAKURIKULERS : "ekskul"
    SISWA ||--o{ PRAKERIN_PENEMPATANS : "pkl"
    SISWA ||--o{ KELULUSANS : "lulus_skl"

    DUDIS ||--o{ PRAKERIN_PENEMPATANS : "lokasi_pkl"
    PRAKERIN_PENEMPATANS ||--o{ PRAKERIN_JURNALS : "jurnal_harian"
    PRAKERIN_PENEMPATANS ||--o| PRAKERIN_NILAIS : "nilai_sertifikat"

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
* **PHP 8.3+** (ekstensi `gd`, `mbstring`, `pdo_mysql`, `zip`, `xml`, `fileinfo` aktif)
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
  > Pada mode `production`, **Content Security Policy (CSP) ketat penuh** aktif otomatis untuk aset build di `public/build/`, dan gunakan **HTTPS** agar fitur GPS browser di HP murid berjalan optimal.

### 6. Akun Default Admin Utama
* **URL Login Admin/Guru:** `http://127.0.0.1:8000/login`
  * **Email:** `admin@gmail.com`
  * **Password:** `admin123`
* **URL Login Portal Murid:** `http://127.0.0.1:8000/login-murid`
  * **Kredensial:** `NISN` + `Tanggal Lahir` murid aktif

---

## Daftar Route & Endpoint

| Area | Method & Path | Keterangan |
| :--- | :--- | :--- |
| **Auth & Portal Login** | `GET/POST /login`, `GET/POST /register`, `POST /logout` | Login Admin & Guru |
| **Login Murid** | `GET/POST /login-murid`, `POST /logout-murid` | Login khusus murid (`NISN` + `Tanggal Lahir`) |
| **Verifikasi QR Publik** | `GET /verifikasi-skl/{kelulusan}`, `GET /verifikasi-sertifikat/{penempatan}` | Validasi keaslian SKL & Sertifikat PKL secara publik tanpa login |
| **Portal Murid** | `GET /portal-murid`, `/portal-murid/absensi`, `/portal-murid/ujian`, `/portal-murid/tugas`, `GET/POST /portal-murid/profil` | Dashboard, Absen GPS/QR, CBT, Tugas, & Profil Murid |
| **Absensi & GPS (Admin/Guru)** | `GET /dashboard`, `GET /absensi-qr`, `GET /siswa/cetak-qr`, `GET /absen-gps/monitoring`, `GET/POST /pengaturan-gps` | Scan QR, Cetak Kartu QR, Peta Sebaran GPS & Radius |
| **Absen Kelas & Rekap** | `RESOURCE /absen-kelas`, `GET /verifikasi-izin`, `GET /kehadiran`, `GET /rekap-absensi`, `GET /rekap-terlambat` | Absen kelas, verifikasi izin, & export Excel/CSV |
| **Master** | `RESOURCE /siswa`, `RESOURCE /kelas`, `RESOURCE /wali-kelas`, `RESOURCE /tahun-ajaran`, `GET /jadwal-mengajar` | Data master siswa aktif, kelas, & jadwal |
| **Ujian & CBT** | `GET /ujian/periode-ruang`, `/ujian/jadwal`, `/ujian/kartu`, `/ujian/bank-soal`, `/ujian/berita-acara`, `/ujian/koreksi`, `/ujian/rekap-nilai` | Manajemen CBT lengkap & export nilai |
| **e-Tugas** | `GET /akademik/e-tugas`, `GET /akademik/e-tugas/soal`, `GET /akademik/e-tugas/penilaian`, `GET/POST /tugas-siswa/{tugas}` | Kelola tugas, soal tugas, penilaian, & portal tugas |
| **Rapor, Bobot & Ekskul** | `GET /akademik/bobot-nilai`, `GET /akademik/kalkulator`, `GET /akademik/ekstrakurikuler`, `GET /erapor`, `GET /erapor/cetak/{siswa}` | Bobot fleksibel, kalkulator, ekskul, & e-Rapor PDF |
| **e-Prakerin (PKL)** | `GET /prakerin/dudi`, `/prakerin/penempatan`, `/prakerin/jurnal`, `/prakerin/nilai`, `/prakerin/pengaturan-surat`, `/prakerin/pengaturan-sertifikat`, `GET /prakerin-siswa` | DUDI, penempatan, jurnal, nilai, & template PDF |
| **Kelulusan & Alumni** | `GET /kelulusan`, `POST /kelulusan/arsipkan-alumni`, `GET /kelulusan/alumni`, `GET/POST /kelulusan/pengaturan-skl`, `GET /cek-kelulusan`, `GET /kelulusan/skl/{siswa}` | Kelulusan, Arsip Alumni per tahun, & SKL PDF |
| **Profil & Pengaturan** | `GET /profil`, `PUT /profil/update`, `RESOURCE /users`, `GET/PUT /pengaturan-umum`, `RESOURCE /pengumuman`, `GET /log-aktivitas` | Profil, TTD digital, saklar menu murid, & log |

---

## Keamanan Sistem (Security)

1. **HTTP Security Headers ([`SecurityHeadersMiddleware.php`](app/Http/Middleware/SecurityHeadersMiddleware.php))**
   - `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`.
   - `Content-Security-Policy` ketat penuh di mode `production` (`object-src 'none'`, `frame-ancestors 'self'`, `base-uri 'self'`, `form-action 'self'`).
2. **Anti-Bot & Web Application Firewall ([`AntiBotAndWafMiddleware.php`](app/Http/Middleware/AntiBotAndWafMiddleware.php))**
   - Memblokir (`HTTP 403`) scanner otomatis (`sqlmap`, `nikto`, `nuclei`, `hydra`, dll.), payload SQLi, XSS, null byte, dan path traversal `../../`, serta honeypot anti-bot di form login.
3. **Proteksi Data Murid & Isolasi Alumni ([`PortalMuridAuthMiddleware.php`](app/Http/Middleware/PortalMuridAuthMiddleware.php))**
   - Seluruh rute layanan murid dikunci wajib login melalui `/login-murid`, divalidasi kepemilikan `NISN`/`siswa_id` (anti-intip **HTTP 403**), dilengkapi saklar ON/OFF per menu dari Admin, serta pemblokiran login otomatis bagi siswa berstatus **Alumni**.
4. **Akses Serentak Tanpa Limit ([`RouteServiceProvider.php`](app/Providers/RouteServiceProvider.php))**
   - `auth-strict`, `public-absen`, dan `sensitive-write` dikonfigurasi `Limit::none()` agar ribuan siswa dalam satu jaringan WiFi sekolah dan banyak guru dapat login, absen QR/GPS, mengerjakan CBT, serta mengirim tugas secara serentak tanpa terkena blokir *rate limit*.
5. **Session, CSRF & Proteksi File**
   - Session terenkripsi (`'encrypt' => true`), cookie `http_only`, CSRF pada seluruh form, Eloquent parameter binding, serta [`public/.htaccess`](public/.htaccess) untuk memblokir akses langsung file sensitif.

---

## Status Modul

- [x] **Absen QR Code & Absen GPS:** Scan QR harian, cetak kartu QR massal, absen GPS dengan validasi radius Haversine, peta sebaran interaktif (titik hijau/merah deteksi bolos), pencatatan alamat IP, serta pengaturan koordinat & radius sekolah.
- [x] **Absen Kelas, Verifikasi Izin & Rekapitulasi:** Absen manual per kelas, verifikasi izin/sakit dengan lampiran, kehadiran harian, rekap bulanan Excel/CSV, dan laporan keterlambatan.
- [x] **Portal Murid Terpadu & Terlindungi:** Login terpisah via NISN + Tanggal Lahir, Dashboard & Sidebar seragam Admin/Guru, Absensi GPS/QR, Ujian CBT terkunci jadwal, e-Tugas, e-Prakerin, Profil + foto, Kelulusan & SKL, serta saklar ON/OFF menu murid dari Admin.
- [x] **Data Master & Isolasi Guru:** Siswa aktif (X/XI/XII + identitas SMK), Kelas, Wali Kelas, Tahun Ajaran, Mapel & Jadwal Mengajar, serta isolasi kelas per guru.
- [x] **Modul Ujian & CBT:** Periode/Ruang, Jadwal & Token + pengunci jam ujian, Kartu Peserta + Foto, Bank Soal (A–J & Esai) + Salin Soal, Portal Ujian + Bukti PDF, Berita Acara, Koreksi, dan Rekap PDF/CSV/Excel.
- [x] **Modul e-Tugas:** Kelola Tugas, Soal e-Tugas, Pengumpulan & Nilai, serta Portal Pengerjaan Horizontal Siswa.
- [x] **Modul Rapor, Ekstrakurikuler & Nilai:** Bobot Penilaian Fleksibel, Kalkulator Nilai, Ekstrakurikuler, dan e-Rapor PDF hitam-putih resmi terintegrasi.
- [x] **Modul e-Prakerin (PKL):** Mitra DUDI, Penempatan satu/massal & pengajuan mandiri siswa, Jurnal & Absen PKL, Nilai & Sertifikat Batik/Eksklusif full-bleed, Pengaturan Surat & Sertifikat, TTD Digital (Kepala Sekolah & Guru), serta QR Code Verifikasi Keaslian.
- [x] **Modul Kelulusan, SKL & Data Alumni:** Data Kelulusan, tarik nilai e-Rapor, ucapan personal per anak, SKL PDF hitam-putih lengkap dengan NPSN, identitas SMK, stempel resmi, TTD Kepsek, QR Code Verifikasi Publik, lampiran nilai `DISTINCT`, Arsip Data Alumni per tahun lulus, dan pemblokiran login alumni otomatis.

---

## Catatan Data Dummy (Simulasi & Pengujian)

Seluruh data awal yang tersedia di dalam sistem saat pengujian merupakan **data dummy (data contoh/simulasi)**, bukan data pribadi siswa maupun instansi yang sebenarnya.

* **Apa itu Data Dummy?** Data dummy adalah data buatan yang sengaja diisi ke dalam database untuk menguji fungsionalitas, tampilan, cetak PDF, grafik, dan alur kerja aplikasi sebelum digunakan secara nyata di sekolah.
* **Cakupan Data Dummy pada Aplikasi ini:**
  * Data siswa contoh (Kelas X, XI, XII beserta NISN, NIS, TTL, dan nama orang tua contoh), serta 1 contoh arsip **Alumni Angkatan 2019**.
  * Data akun uji coba Guru (`nadia@gmail.com`) dan Admin (`admin@gmail.com`).
  * Data simulasi Absensi GPS (koordinat sekitar titik sekolah, jarak meter, termasuk simulasi titik di luar lingkaran/bolos, serta contoh alamat IP perangkat).
  * Data simulasi nilai tugas, ujian CBT, e-Rapor, ekstrakurikuler, jurnal/penempatan PKL, kelulusan SKL, dan contoh tanda tangan digital.
* **Penggunaan di Lingkungan Sekolah Nyata:** Sebelum aplikasi dipakai resmi oleh sekolah, seluruh data dummy tersebut dapat dihapus/direset dan diganti dengan data siswa, guru, mata pelajaran, serta pengaturan sekolah yang sebenarnya.
