{{-- File: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    @php
        $faviconPath = (!empty($settings['logo_sekolah']) && file_exists(public_path($settings['logo_sekolah'])))
            ? asset($settings['logo_sekolah'])
            : asset('images/logo-sekolah.jpg');
    @endphp
    <link rel="icon" type="image/jpeg" href="{{ $faviconPath }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ $faviconPath }}">
    <link rel="apple-touch-icon" href="{{ $faviconPath }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('head')

    <style>
        :root {
            --sidebar-width: 264px;
            --sidebar-collapsed-width: 78px;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f4f8fc;
            color: #0f172a;
        }

        /* Sidebar Cerah & Modern (Sky Frosted Wave) */
        .sidebar {
            width: var(--sidebar-width);
            background:
                radial-gradient(circle at 15% 10%, rgba(56, 189, 248, 0.22), transparent 45%),
                radial-gradient(circle at 90% 90%, rgba(20, 184, 166, 0.16), transparent 45%),
                linear-gradient(180deg, #e0f2fe 0%, #f0f9ff 48%, #ecfeff 100%);
            color: #475569;
            z-index: 50;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border-right: 1.5px solid rgba(56, 189, 248, 0.28);
            box-shadow: 4px 0 24px rgba(14, 165, 233, 0.08);
            transition: width 0.32s cubic-bezier(0.4, 0, 0.2, 1), transform 0.32s cubic-bezier(0.4, 0, 0.2, 1);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
        }

        .sidebar-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 0;
            line-height: 0;
            opacity: 0.7;
        }

        .sidebar > *:not(.sidebar-wave) {
            position: relative;
            z-index: 1;
        }

        .sidebar-nav {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-nav::-webkit-scrollbar { width: 5px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 999px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }

        .sidebar-brand {
            height: 72px;
            padding: 0 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #e0f2fe;
            flex-shrink: 0;
            text-decoration: none;
            transition: gap 0.32s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 9999px;
            background: transparent;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 6px 14px rgba(14, 165, 233, 0.22);
        }

        .sidebar-brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 9999px;
            display: block;
        }

        .sidebar-brand-text {
            flex: 1;
            min-width: 0;
            max-width: 185px;
            display: flex;
            flex-direction: column;
            opacity: 1;
            overflow: hidden;
            transition: opacity 0.22s ease, max-width 0.32s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-brand-title {
            font-size: 0.82rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.015em;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-brand-sub {
            font-size: 0.67rem;
            font-weight: 600;
            color: #0284c7;
            line-height: 1.25;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.32s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #f4f8fc;
            min-width: 0;
        }

        .content-with-school-bg {
            background-image:
                linear-gradient(180deg, rgba(240, 249, 255, 0.80) 0%, rgba(248, 250, 252, 0.86) 100%),
                url('{{ asset('images/bg_sekolah.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* Top Header Cerah */
        .top-header {
            height: 68px;
            background: linear-gradient(90deg, rgba(224, 242, 254, 0.92) 0%, rgba(236, 254, 255, 0.92) 100%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1.5px solid rgba(56, 189, 248, 0.35);
            box-shadow: 0 4px 18px rgba(14, 165, 233, 0.06);
        }

        /* Collapsed State (Desktop: icon-only rail) */
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .main-content.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .sidebar-brand {
            gap: 0;
            padding: 0 18px;
        }

        .sidebar.collapsed .sidebar-brand-text {
            opacity: 0;
            max-width: 0;
            pointer-events: none;
        }

        .sidebar.collapsed .nav-label,
        .sidebar.collapsed .nav-chevron {
            opacity: 0;
            max-width: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .sidebar.collapsed .nav-section-title {
            opacity: 0;
            max-height: 0;
            padding-top: 0;
            padding-bottom: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .sidebar.collapsed .nav-link-inner {
            gap: 0;
        }

        .sidebar.collapsed .submenu {
            max-height: 0 !important;
            opacity: 0 !important;
            margin: 0 !important;
        }

        /* Nav Section Title */
        .nav-section-title {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 10px 14px 4px;
            max-height: 36px;
            white-space: nowrap;
            transition: opacity 0.22s ease, max-height 0.28s ease, padding 0.28s ease;
        }

        /* Nav Links */
        .nav-link {
            width: 100%;
            padding: 11px 16px;
            border-radius: 16px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
            position: relative;
            text-decoration: none;
            border: none;
            background: transparent;
        }

        .nav-link-inner {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            transition: gap 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link i.nav-icon {
            width: 24px;
            text-align: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            transition: color 0.2s ease;
        }

        .nav-label {
            white-space: nowrap;
            max-width: 180px;
            overflow: hidden;
            transition: opacity 0.22s ease, max-width 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-chevron {
            font-size: 0.72rem;
            max-width: 20px;
            overflow: hidden;
            transition: transform 0.28s ease, opacity 0.2s ease, max-width 0.28s ease;
            flex-shrink: 0;
        }

        .nav-link:not(.active):hover {
            background-color: #e0f2fe;
            color: #0284c7;
        }

        .nav-link.active {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(14, 165, 233, 0.28);
        }

        .nav-link.active i.nav-icon,
        .nav-link.active .nav-chevron {
            color: #ffffff;
        }

        /* Submenu tanpa titik sama sekali */
        .submenu {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 0.32s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s ease;
        }

        .submenu.active {
            max-height: 400px;
            opacity: 1;
        }

        .submenu-link {
            padding: 9px 14px 9px 44px;
            display: block;
            border-radius: 14px;
            font-size: 0.84rem;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .submenu-link:not(.active):hover {
            background-color: #f0f9ff;
            color: #0284c7;
        }

        .submenu-link.active {
            background-color: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
        }

        .rotated { transform: rotate(180deg); }

        /* Modern Hamburger / Sidebar Toggle */
        .sidebar-toggle-btn {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            border: 1px solid rgba(56, 189, 248, 0.4);
            background: #ffffff;
            color: #0284c7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(14, 165, 233, 0.1);
            transition: all 0.22s ease;
        }

        .sidebar-toggle-btn:hover {
            background: #0ea5e9;
            color: #ffffff;
            border-color: #0ea5e9;
            transform: translateY(-1px);
        }

        .sidebar-toggle-btn i {
            font-size: 1.05rem;
            transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-toggle-btn.is-collapsed i {
            transform: rotate(180deg);
        }

        /* Overlay for mobile */
        #overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(2px);
            z-index: 49;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        #overlay.visible { display: block; opacity: 1; }

        /* Dropdown menu user */
        .dropdown-menu {
            opacity: 0;
            transform: translateY(-8px);
            transition: opacity 0.2s ease, transform 0.2s ease;
            pointer-events: none;
        }
        .dropdown-menu.show { opacity: 1; transform: translateY(0); pointer-events: auto; }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                width: var(--sidebar-width) !important;
                height: 100vh;
                transform: translateX(-100%);
            }
            .sidebar.opened {
                transform: translateX(0);
            }
            .main-content,
            .main-content.sidebar-collapsed {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body class="font-sans antialiased">

    @auth
    <div class="min-h-screen flex">

        <aside id="sidebar" class="sidebar fixed z-50 h-screen">
            <a href="{{ route('dashboard') }}" class="sidebar-brand" title="Dashboard">
                <div class="sidebar-brand-icon">
                    <img src="{{ (!empty($settings['logo_sekolah']) && file_exists(public_path($settings['logo_sekolah']))) ? asset($settings['logo_sekolah']) : asset('images/logo-sekolah.jpg') }}" alt="Logo Sekolah" class="w-full h-full object-cover rounded-full">
                </div>
                <div class="sidebar-brand-text">
                    <span class="sidebar-brand-title">
                        {{ !empty($settings['nama_sekolah']) ? $settings['nama_sekolah'] : 'SMK TEKNIK INFORMATIKA' }}
                    </span>
                    <span class="sidebar-brand-sub">
                        {{ !empty($settings['keterangan_aplikasi']) ? $settings['keterangan_aplikasi'] : 'SISKO (Sistem Informasi Sekolah)' }}
                    </span>
                </div>
            </a>

            <nav class="sidebar-nav px-3 py-4 space-y-1.5">
                <div class="nav-section-title">Menu Utama</div>
                <ul class="space-y-1">
                    @php
                        $u = Auth::user();
                        $hasMasterMenu = $u->hasMenuAccess('siswa') || $u->hasMenuAccess('cetak_qr') || $u->hasMenuAccess('wali_kelas') || $u->hasMenuAccess('kelas') || $u->hasMenuAccess('tahun_ajaran') || $u->hasMenuAccess('jadwal_mengajar');
                        $hasUjianMenu = $u->hasMenuAccess('ujian_periode') || $u->hasMenuAccess('ujian_jadwal') || $u->hasMenuAccess('ujian_kartu') || $u->hasMenuAccess('ujian_bank_soal') || $u->hasMenuAccess('ujian_berita_acara') || $u->hasMenuAccess('ujian_koreksi') || $u->hasMenuAccess('ujian_rekap_nilai');
                        $hasTugasMenu = $u->hasMenuAccess('akademik_tugas');
                        $hasRaporMenu = $u->hasMenuAccess('akademik_bobot') || $u->hasMenuAccess('erapor') || $u->hasMenuAccess('akademik_ekskul') || $u->hasMenuAccess('akademik_kalkulator');
                        $hasPrakerinMenu = $u->hasMenuAccess('prakerin_dudi') || $u->hasMenuAccess('prakerin_penempatan') || $u->hasMenuAccess('prakerin_jurnal') || $u->hasMenuAccess('prakerin_nilai') || $u->hasMenuAccess('prakerin_surat') || $u->hasMenuAccess('prakerin_sertifikat');
                        $hasKelulusanMenu = $u->hasMenuAccess('kelulusan_data') || $u->hasMenuAccess('kelulusan_skl');
                        $hasAkademikMenu = $hasTugasMenu || $hasRaporMenu;
                    @endphp

                    @if($u->hasMenuAccess('dashboard'))
                        <li>
                            <a href="{{ route('dashboard') }}" class="nav-link {{ is_active('dashboard') }}" title="Dashboard">
                                <span class="nav-link-inner">
                                    <i class="fas fa-house nav-icon"></i>
                                    <span class="nav-label">Dashboard</span>
                                </span>
                            </a>
                        </li>
                    @endif

                    @if($u->hasMenuAccess('absensi_qr') || $u->hasMenuAccess('cetak_qr'))
                        <li>
                            <button type="button" class="nav-link {{ is_parent_active(['absensi-qr', 'siswa/cetak-qr']) }}" title="Absen QR Code" onclick="toggleSubMenu('absen-qr-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-qrcode nav-icon"></i>
                                    <span class="nav-label">Absen QR Code</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="absen-qr-submenu" class="submenu mt-1 space-y-1">
                                @if($u->hasMenuAccess('absensi_qr'))
                                    <li><a href="{{ route('absensi-qr.scanner') }}" class="submenu-link {{ is_active('absensi-qr.scanner') }}">Scan Absen QR</a></li>
                                @endif
                                @if($u->hasMenuAccess('cetak_qr'))
                                    <li><a href="{{ route('siswa.cetak-qr') }}" class="submenu-link {{ is_active('siswa.cetak-qr') }}">Cetak Kartu QR</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if($u->hasMenuAccess('absensi_qr') || $u->role === 'admin')
                        <li>
                            <button type="button" class="nav-link {{ is_parent_active(['absen-gps', 'pengaturan-gps']) }}" title="Absen GPS" onclick="toggleSubMenu('absen-gps-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-location-crosshairs nav-icon"></i>
                                    <span class="nav-label">Absen GPS</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="absen-gps-submenu" class="submenu mt-1 space-y-1">
                                @if($u->hasMenuAccess('absensi_qr'))
                                    <li><a href="{{ route('absensi.monitoring-gps') }}" class="submenu-link {{ is_active('absensi.monitoring-gps') }}">Monitoring Absen GPS</a></li>
                                @endif
                                @if($u->role === 'admin')
                                    <li><a href="{{ route('pengaturan-gps') }}" class="submenu-link {{ is_active('pengaturan-gps') }}">Pengaturan GPS &amp; Radius</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if($u->hasMenuAccess('absen_kelas'))
                        <li>
                            <a href="{{ route('absen-kelas.index') }}" class="nav-link {{ is_active('absen-kelas.index') }}" title="Absen Kelas">
                                <span class="nav-link-inner">
                                    <i class="fas fa-clipboard-user nav-icon"></i>
                                    <span class="nav-label">Absen Kelas</span>
                                </span>
                            </a>
                        </li>
                    @endif

                    @if($u->hasMenuAccess('verifikasi_izin'))
                        <li>
                            <a href="{{ route('verifikasi-izin.index') }}" class="nav-link {{ is_active('verifikasi-izin.index') }}" title="Verifikasi Izin">
                                <span class="nav-link-inner">
                                    <i class="fas fa-file-circle-check nav-icon"></i>
                                    <span class="nav-label">Verifikasi Izin</span>
                                </span>
                            </a>
                        </li>
                    @endif

                    @if($u->hasMenuAccess('kehadiran') || $u->hasMenuAccess('rekap_absensi') || $u->hasMenuAccess('rekap_terlambat'))
                        <li>
                            <button type="button" class="nav-link {{ is_parent_active(['kehadiran', 'rekap-absensi', 'rekap-terlambat']) }}" title="Rekap Absensi" onclick="toggleSubMenu('rekap-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-chart-pie nav-icon"></i>
                                    <span class="nav-label">Rekap</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="rekap-submenu" class="submenu mt-1 space-y-1">
                                @if($u->hasMenuAccess('kehadiran'))
                                    <li><a href="{{ route('kehadiran') }}" class="submenu-link {{ is_active('kehadiran') }}">Kehadiran</a></li>
                                @endif
                                @if($u->hasMenuAccess('rekap_absensi'))
                                    <li><a href="{{ route('rekap-absensi') }}" class="submenu-link {{ is_active('rekap-absensi') }}">Rekap Absensi</a></li>
                                @endif
                                @if($u->hasMenuAccess('rekap_terlambat'))
                                    <li><a href="{{ route('rekap.terlambat') }}" class="submenu-link {{ is_active('rekap.terlambat') }}">Laporan Terlambat</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if($hasMasterMenu || $hasUjianMenu || $hasAkademikMenu || $hasPrakerinMenu || $hasKelulusanMenu || $u->role === 'admin' || $u->hasMenuAccess('pengumuman'))
                        <div class="nav-section-title pt-3">Manajemen Data</div>
                    @endif

                    @if($hasMasterMenu)
                        <li>
                            <button type="button" class="nav-link {{ is_parent_active(['siswa', 'wali-kelas', 'kelas', 'tahun-ajaran', 'jadwal-mengajar']) }}" title="Data Master" onclick="toggleSubMenu('master-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-layer-group nav-icon"></i>
                                    <span class="nav-label">Master</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="master-submenu" class="submenu mt-1 space-y-1">
                                @if($u->hasMenuAccess('siswa'))
                                    <li><a href="{{ route('siswa.index') }}" class="submenu-link {{ is_active('siswa.index') }}">Siswa</a></li>
                                @endif
                                @if($u->hasMenuAccess('cetak_qr'))
                                    <li><a href="{{ route('siswa.cetak-qr') }}" class="submenu-link {{ is_active('siswa.cetak-qr') }}">Cetak Kartu QR</a></li>
                                @endif
                                @if($u->hasMenuAccess('wali_kelas'))
                                    <li><a href="{{ route('wali-kelas.index') }}" class="submenu-link {{ is_active('wali-kelas.index') }}">Wali Kelas</a></li>
                                @endif
                                @if($u->hasMenuAccess('kelas'))
                                    <li><a href="{{ route('kelas.index') }}" class="submenu-link {{ is_active('kelas.index') }}">Kelas</a></li>
                                @endif
                                @if($u->hasMenuAccess('tahun_ajaran'))
                                    <li><a href="{{ route('tahun-ajaran.index') }}" class="submenu-link {{ is_active('tahun-ajaran.index') }}">Tahun Ajaran</a></li>
                                @endif
                                @if($u->hasMenuAccess('jadwal_mengajar'))
                                    <li><a href="{{ route('jadwal-mengajar.index') }}" class="submenu-link {{ is_active('jadwal-mengajar.index') }}">Mapel & Jadwal</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if($hasUjianMenu)
                        <li>
                            <button type="button" class="nav-link {{ is_parent_active(['ujian']) }}" title="Ujian & Evaluasi" onclick="toggleSubMenu('ujian-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-file-pen nav-icon"></i>
                                    <span class="nav-label">Ujian &amp; CBT</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="ujian-submenu" class="submenu mt-1 space-y-1">
                                @if($u->hasMenuAccess('ujian_periode'))
                                    <li><a href="{{ route('ujian.periode-ruang') }}" class="submenu-link {{ is_active('ujian.periode-ruang') }}">Periode &amp; Ruang</a></li>
                                @endif
                                @if($u->hasMenuAccess('ujian_jadwal'))
                                    <li><a href="{{ route('ujian.jadwal') }}" class="submenu-link {{ is_active('ujian.jadwal') }}">Jadwal Ujian</a></li>
                                @endif
                                @if($u->hasMenuAccess('ujian_kartu'))
                                    <li><a href="{{ route('ujian.kartu') }}" class="submenu-link {{ is_active('ujian.kartu') }}">Kartu Peserta</a></li>
                                @endif
                                @if($u->hasMenuAccess('ujian_bank_soal'))
                                    <li><a href="{{ route('ujian.bank-soal') }}" class="submenu-link {{ is_active('ujian.bank-soal') }}">Bank Soal (CBT)</a></li>
                                @endif
                                @if($u->hasMenuAccess('ujian_berita_acara'))
                                    <li><a href="{{ route('ujian.berita-acara') }}" class="submenu-link {{ is_active('ujian.berita-acara') }}">Berita Acara</a></li>
                                @endif
                                @if($u->hasMenuAccess('ujian_koreksi'))
                                    <li><a href="{{ route('ujian.koreksi') }}" class="submenu-link {{ is_active('ujian.koreksi') }}">Koreksi &amp; Nilai</a></li>
                                @endif
                                @if($u->hasMenuAccess('ujian_rekap_nilai'))
                                    <li><a href="{{ route('ujian.rekap-nilai') }}" class="submenu-link {{ is_active('ujian.rekap-nilai') }}">Rekap Nilai</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if($hasTugasMenu)
                        <li>
                            <button type="button" class="nav-link {{ request()->is('akademik/e-tugas*') ? 'active' : '' }}" title="e-Tugas" onclick="toggleSubMenu('tugas-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-clipboard-list nav-icon"></i>
                                    <span class="nav-label">e-Tugas</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="tugas-submenu" class="submenu mt-1 space-y-1">
                                <li><a href="{{ route('akademik.e-tugas') }}" class="submenu-link {{ is_active('akademik.e-tugas') }}">Kelola Tugas</a></li>
                                <li><a href="{{ route('akademik.e-tugas.soal') }}" class="submenu-link {{ is_active('akademik.e-tugas.soal') }}">Soal e-Tugas</a></li>
                                <li><a href="{{ route('akademik.e-tugas.penilaian') }}" class="submenu-link {{ is_active('akademik.e-tugas.penilaian') }}">Pengumpulan &amp; Nilai</a></li>
                            </ul>
                        </li>
                    @endif

                    @if($hasRaporMenu)
                        <li>
                            <button type="button" class="nav-link {{ request()->is('akademik/bobot-nilai*', 'akademik/kalkulator*', 'akademik/ekstrakurikuler*', 'erapor*') ? 'active' : '' }}" title="Rapor & Nilai" onclick="toggleSubMenu('rapor-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-award nav-icon"></i>
                                    <span class="nav-label">Rapor &amp; Nilai</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="rapor-submenu" class="submenu mt-1 space-y-1">
                                @if($u->hasMenuAccess('akademik_bobot'))
                                    <li><a href="{{ route('akademik.bobot-nilai') }}" class="submenu-link {{ is_active('akademik.bobot-nilai') }}">Atur Bobot Nilai</a></li>
                                @endif
                                @if($u->hasMenuAccess('erapor'))
                                    <li><a href="{{ route('erapor.index') }}" class="submenu-link {{ is_active('erapor.index') }}">e-Rapor</a></li>
                                @endif
                                @if($u->hasMenuAccess('akademik_ekskul'))
                                    <li><a href="{{ route('akademik.ekskul') }}" class="submenu-link {{ is_active('akademik.ekskul') }}">Ekstrakurikuler</a></li>
                                @endif
                                @if($u->hasMenuAccess('akademik_kalkulator'))
                                    <li><a href="{{ route('akademik.kalkulator') }}" class="submenu-link {{ is_active('akademik.kalkulator') }}">Kalkulator Nilai</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if($hasPrakerinMenu)
                        <li>
                            <button type="button" class="nav-link {{ request()->is('prakerin/*') ? 'active' : '' }}" title="e-Prakerin" onclick="toggleSubMenu('prakerin-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-briefcase nav-icon"></i>
                                    <span class="nav-label">e-Prakerin</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="prakerin-submenu" class="submenu mt-1 space-y-1">
                                @if($u->hasMenuAccess('prakerin_dudi'))
                                    <li><a href="{{ route('prakerin.dudi') }}" class="submenu-link {{ is_active('prakerin.dudi') }}">Mitra DUDI</a></li>
                                @endif
                                @if($u->hasMenuAccess('prakerin_penempatan'))
                                    <li><a href="{{ route('prakerin.penempatan') }}" class="submenu-link {{ is_active('prakerin.penempatan') }}">Penempatan PKL</a></li>
                                @endif
                                @if($u->hasMenuAccess('prakerin_jurnal'))
                                    <li><a href="{{ route('prakerin.jurnal') }}" class="submenu-link {{ is_active('prakerin.jurnal') }}">Jurnal &amp; Absen PKL</a></li>
                                @endif
                                @if($u->hasMenuAccess('prakerin_nilai'))
                                    <li><a href="{{ route('prakerin.nilai') }}" class="submenu-link {{ is_active('prakerin.nilai') }}">Nilai &amp; Sertifikat</a></li>
                                @endif
                                @if($u->hasMenuAccess('prakerin_surat'))
                                    <li><a href="{{ route('prakerin.pengaturan-surat') }}" class="submenu-link {{ is_active('prakerin.pengaturan-surat') }}">Pengaturan Surat</a></li>
                                @endif
                                @if($u->hasMenuAccess('prakerin_sertifikat'))
                                    <li><a href="{{ route('prakerin.pengaturan-sertifikat') }}" class="submenu-link {{ is_active('prakerin.pengaturan-sertifikat') }}">Pengaturan Sertifikat</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if($hasKelulusanMenu)
                        <li>
                            <button type="button" class="nav-link {{ request()->is('kelulusan*') ? 'active' : '' }}" title="Kelulusan" onclick="toggleSubMenu('kelulusan-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-award nav-icon"></i>
                                    <span class="nav-label">Kelulusan</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="kelulusan-submenu" class="submenu mt-1 space-y-1">
                                @if($u->hasMenuAccess('kelulusan_data'))
                                    <li><a href="{{ route('kelulusan.index') }}" class="submenu-link {{ is_active('kelulusan.index') }}">Data Kelulusan</a></li>
                                    <li><a href="{{ route('kelulusan.alumni') }}" class="submenu-link {{ is_active('kelulusan.alumni') }}">Data Alumni</a></li>
                                @endif
                                @if($u->hasMenuAccess('kelulusan_skl'))
                                    <li><a href="{{ route('kelulusan.pengaturan-skl') }}" class="submenu-link {{ is_active('kelulusan.pengaturan-skl') }}">Pengaturan SKL</a></li>
                                @endif
                                <li><a href="{{ route('siswa.login') }}" target="_blank" class="submenu-link">Portal Login Murid</a></li>
                            </ul>
                        </li>
                    @endif

                    @if($u->role === 'admin' || $u->hasMenuAccess('pengumuman'))
                        <li>
                            <button type="button" class="nav-link {{ is_parent_active(['users', 'pengaturan-umum', 'pengaturan-gps', 'pengumuman', 'log-aktivitas']) }}" title="Pengaturan" onclick="toggleSubMenu('pengaturan-submenu', this)">
                                <span class="nav-link-inner">
                                    <i class="fas fa-sliders nav-icon"></i>
                                    <span class="nav-label">Pengaturan</span>
                                </span>
                                <i class="fas fa-chevron-down nav-chevron"></i>
                            </button>
                            <ul id="pengaturan-submenu" class="submenu mt-1 space-y-1">
                                @if($u->role === 'admin')
                                    <li><a href="{{ route('users.index') }}" class="submenu-link {{ is_active('users.index') }}">Kelola User</a></li>
                                    <li><a href="{{ route('pengaturan-umum') }}" class="submenu-link {{ is_active('pengaturan-umum') }}">Pengaturan Umum</a></li>
                                @endif
                                @if($u->hasMenuAccess('pengumuman'))
                                    <li><a href="{{ route('pengumuman.index') }}" class="submenu-link {{ is_active('pengumuman.index') }}">Pengumuman</a></li>
                                @endif
                                @if($u->role === 'admin')
                                    <li><a href="{{ route('log-aktivitas.index') }}" class="submenu-link {{ is_active('log-aktivitas.index') }}">Log Aktivitas</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif
                </ul>
            </nav>

            <div class="sidebar-wave" aria-hidden="true">
                <svg viewBox="0 0 300 120" preserveAspectRatio="none" class="w-full h-24">
                    <path d="M0,48 C65,85 135,15 215,52 C255,70 282,60 300,45 L300,120 L0,120 Z" fill="rgba(56, 189, 248, 0.16)"></path>
                    <path d="M0,78 C75,45 155,105 230,72 C265,56 285,68 300,76 L300,120 L0,120 Z" fill="rgba(16, 185, 129, 0.14)"></path>
                </svg>
            </div>
        </aside>

        <div id="main-content" class="main-content flex-1 flex flex-col min-h-screen">
            <header class="top-header flex items-center justify-between px-6 sticky top-0 z-40">
                <div class="flex items-center gap-3">
                    <button id="toggle-sidebar" type="button" class="sidebar-toggle-btn focus:outline-none" aria-label="Buka/Tutup Sidebar" title="Buka / Tutup Sidebar">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>
                </div>

                <div class="relative">
                    <button id="user-menu-button" type="button" class="flex items-center gap-2.5 bg-white/80 hover:bg-white text-slate-700 font-semibold text-sm border border-sky-200/80 px-3 py-1.5 rounded-xl shadow-sm transition focus:outline-none">
                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center text-xs font-bold">
                            {{ strtoupper(substr(Auth::user()?->name ?? 'A', 0, 1)) }}
                        </div>
                        <span>{{ Auth::user()?->name }}</span>
                        <i class="fas fa-chevron-down text-[11px] text-slate-400 transition-transform duration-300"></i>
                    </button>

                    <div id="user-dropdown-menu" class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-1.5 border border-slate-200 z-50">
                        <a href="{{ route('profil') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-sky-50 hover:text-sky-700">
                            <i class="fas fa-user mr-2 text-sky-500"></i> Profil
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">
                                <i class="fas fa-right-from-bracket mr-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6 overflow-y-auto content-with-school-bg">
                @yield('content')
            </main>
        </div>
    </div>
    @else
    <main class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="w-full max-w-md px-4">
            @yield('content')
        </div>
    </main>
    @endauth

    <div id="overlay"></div>

    <script>
        @auth
        function toggleSubMenu(id, button) {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleButton = document.getElementById('toggle-sidebar');

            if (sidebar.classList.contains('collapsed') && window.innerWidth > 768) {
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('sidebar-collapsed');
                toggleButton.classList.remove('is-collapsed');
                localStorage.setItem('sidebar_collapsed', 'false');
            }

            const submenu = document.getElementById(id);
            const icon = button.querySelector('.fa-chevron-down');
            const isActive = submenu.classList.contains('active');

            document.querySelectorAll('.submenu.active').forEach(sm => {
                const parentButton = sm.previousElementSibling;
                sm.classList.remove('active');
                if (parentButton) {
                    parentButton.classList.remove('active');
                    const chev = parentButton.querySelector('.fa-chevron-down');
                    if (chev) chev.classList.remove('rotated');
                }
            });

            if (!isActive) {
                submenu.classList.add('active');
                button.classList.add('active');
                if (icon) icon.classList.add('rotated');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleButton = document.getElementById('toggle-sidebar');
            const overlay = document.getElementById('overlay');
            const userMenuButton = document.getElementById('user-menu-button');
            const userDropdownMenu = document.getElementById('user-dropdown-menu');
            const currentPath = window.location.pathname;

            if (window.innerWidth > 768 && localStorage.getItem('sidebar_collapsed') === 'true') {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('sidebar-collapsed');
                toggleButton.classList.add('is-collapsed');
            }

            toggleButton.addEventListener('click', () => {
                const isMobile = window.innerWidth <= 768;

                if (isMobile) {
                    sidebar.classList.toggle('opened');
                    overlay.classList.toggle('visible');
                } else {
                    const isNowCollapsed = sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('sidebar-collapsed', isNowCollapsed);
                    toggleButton.classList.toggle('is-collapsed', isNowCollapsed);
                    localStorage.setItem('sidebar_collapsed', isNowCollapsed ? 'true' : 'false');
                }
            });

            userMenuButton.addEventListener('click', (event) => {
                event.stopPropagation();
                userDropdownMenu.classList.toggle('show');
                const chev = userMenuButton.querySelector('.fa-chevron-down');
                if (chev) chev.classList.toggle('rotated');
            });

            window.addEventListener('click', (event) => {
                if (!userDropdownMenu.contains(event.target) && !userMenuButton.contains(event.target)) {
                    userDropdownMenu.classList.remove('show');
                    const chev = userMenuButton.querySelector('.fa-chevron-down');
                    if (chev) chev.classList.remove('rotated');
                }
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.remove('opened');
                overlay.classList.remove('visible');
            });

            const allLinks = document.querySelectorAll('.nav-link[href], .submenu-link');
            allLinks.forEach(link => {
                const linkPath = new URL(link.href).pathname;
                if (linkPath === currentPath) {
                    link.classList.add('active');

                    const parentSubmenu = link.closest('.submenu');
                    if (parentSubmenu) {
                        parentSubmenu.classList.add('active');
                        const parentButton = parentSubmenu.previousElementSibling;
                        if (parentButton) {
                            parentButton.classList.add('active');
                            const chev = parentButton.querySelector('.fa-chevron-down');
                            if (chev) chev.classList.add('rotated');
                        }
                    }
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('opened');
                    overlay.classList.remove('visible');
                }
            });

            // Auto-dismiss semua banner notifikasi flash setelah 5 detik
            const flashAlerts = document.querySelectorAll(
                'main [role="alert"], main .p-4.rounded-2xl.bg-emerald-50, main .p-4.rounded-2xl.bg-rose-50, main .p-4.rounded-2xl.bg-green-50, main .p-4.rounded-2xl.bg-red-50'
            );
            flashAlerts.forEach(alertEl => {
                if (alertEl.closest('.grid')) return;
                alertEl.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                setTimeout(() => {
                    alertEl.style.opacity = '0';
                    alertEl.style.transform = 'translateY(-6px)';
                    setTimeout(() => {
                        alertEl.remove();
                    }, 500);
                }, 5000);
            });
        });
        @endauth
    </script>
</body>
</html>
