<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Murid') — {{ $settings['nama_sekolah'] ?? 'SISKO' }}</title>

    @php
        $faviconPath = (!empty($settings['logo_sekolah']) && file_exists(public_path($settings['logo_sekolah'])))
            ? asset($settings['logo_sekolah'])
            : asset('images/logo-sekolah.jpg');
        $muridNavSiswa = $siswa ?? \App\Models\Siswa::with('kelas')->find(session('portal_siswa_id'));
        $namaSekolah = !empty($settings['nama_sekolah']) ? $settings['nama_sekolah'] : 'SMK TEKNIK INFORMATIKA';
    @endphp
    <link rel="icon" type="image/jpeg" href="{{ $faviconPath }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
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
        .font-display { font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif; }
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
            position: absolute; left: 0; right: 0; bottom: 0;
            pointer-events: none; z-index: 0; line-height: 0; opacity: 0.7;
        }
        .sidebar > *:not(.sidebar-wave) { position: relative; z-index: 1; }
        .sidebar-nav { flex: 1; min-height: 0; overflow-y: auto; overflow-x: hidden; }
        .sidebar-nav::-webkit-scrollbar { width: 5px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 999px; }
        .sidebar-brand {
            height: 72px; padding: 0 18px; display: flex; align-items: center; gap: 12px;
            border-bottom: 1px solid #e0f2fe; flex-shrink: 0; text-decoration: none;
            transition: gap 0.32s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-brand-icon {
            width: 44px; height: 44px; border-radius: 9999px; overflow: hidden; flex-shrink: 0;
            box-shadow: 0 6px 14px rgba(14, 165, 233, 0.22);
        }
        .sidebar-brand-icon img { width: 100%; height: 100%; object-fit: cover; border-radius: 9999px; display: block; }
        .sidebar-brand-text {
            flex: 1; min-width: 0; max-width: 185px; display: flex; flex-direction: column;
            opacity: 1; overflow: hidden; transition: opacity 0.22s ease, max-width 0.32s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-brand-title { font-size: 0.82rem; font-weight: 800; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-brand-sub { font-size: 0.67rem; font-weight: 600; color: #0284c7; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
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
            background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;
        }
        .top-header {
            height: 68px;
            background: linear-gradient(90deg, rgba(224, 242, 254, 0.92) 0%, rgba(236, 254, 255, 0.92) 100%);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-bottom: 1.5px solid rgba(56, 189, 248, 0.35);
            box-shadow: 0 4px 18px rgba(14, 165, 233, 0.06);
        }
        .sidebar.collapsed { width: var(--sidebar-collapsed-width); }
        .main-content.sidebar-collapsed { margin-left: var(--sidebar-collapsed-width); }
        .sidebar.collapsed .sidebar-brand { gap: 0; padding: 0 18px; }
        .sidebar.collapsed .sidebar-brand-text,
        .sidebar.collapsed .nav-label { opacity: 0; max-width: 0; overflow: hidden; pointer-events: none; }
        .sidebar.collapsed .nav-section-title { opacity: 0; max-height: 0; padding-top: 0; padding-bottom: 0; overflow: hidden; }
        .sidebar.collapsed .nav-link-inner { gap: 0; }
        .nav-section-title {
            font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;
            color: #94a3b8; padding: 10px 14px 4px; max-height: 36px; white-space: nowrap;
            transition: opacity 0.22s ease, max-height 0.28s ease, padding 0.28s ease;
        }
        .nav-link {
            width: 100%; padding: 11px 16px; border-radius: 16px; font-size: 0.88rem; font-weight: 600;
            color: #475569; display: flex; align-items: center; justify-content: space-between;
            transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none;
        }
        .nav-link-inner { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .nav-link i.nav-icon { width: 24px; text-align: center; font-size: 1.05rem; flex-shrink: 0; }
        .nav-label { white-space: nowrap; max-width: 180px; overflow: hidden; transition: opacity 0.22s ease, max-width 0.28s ease; }
        .nav-link:not(.active):hover { background-color: #e0f2fe; color: #0284c7; }
        .nav-link.active {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            color: #ffffff; box-shadow: 0 6px 16px rgba(14, 165, 233, 0.28);
        }
        .sidebar-toggle-btn {
            width: 40px; height: 40px; border-radius: 14px; border: 1px solid rgba(56, 189, 248, 0.4);
            background: #ffffff; color: #0284c7; display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; box-shadow: 0 2px 8px rgba(14, 165, 233, 0.1); transition: all 0.22s ease;
        }
        .sidebar-toggle-btn:hover { background: #0ea5e9; color: #ffffff; border-color: #0ea5e9; }
        .dropdown-menu {
            opacity: 0; transform: translateY(-8px) scale(0.97); pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .dropdown-menu.show { opacity: 1; transform: translateY(0) scale(1); pointer-events: auto; }
        #overlay { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.4); z-index: 45; }
        #overlay.active { display: block; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0 !important; }
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex">
        <aside id="sidebar" class="sidebar">
            <a href="{{ route('murid.dashboard') }}" class="sidebar-brand">
                <div class="sidebar-brand-icon">
                    <img src="{{ $faviconPath }}" alt="Logo">
                </div>
                <div class="sidebar-brand-text">
                    <span class="sidebar-brand-title">{{ $namaSekolah }}</span>
                    <span class="sidebar-brand-sub">Portal Murid (SISKO)</span>
                </div>
            </a>

            <nav class="sidebar-nav px-3 py-4">
                @php
                    $mOff = fn (string $k) => (($settings['murid_menu_' . $k] ?? \App\Models\Setting::where('key', 'murid_menu_' . $k)->value('value') ?? '1') !== '1');
                @endphp
                <ul class="space-y-1">
                    <li class="nav-section-title">MENU UTAMA</li>
                    <li>
                        <a href="{{ route('murid.dashboard') }}" class="nav-link {{ request()->routeIs('murid.dashboard') ? 'active' : '' }}" title="Dashboard Murid">
                            <span class="nav-link-inner"><i class="fas fa-home nav-icon"></i><span class="nav-label">Dashboard</span></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('murid.absensi') }}" class="nav-link {{ request()->routeIs('murid.absensi') ? 'active' : '' }}" title="Absensi &amp; Izin">
                            <span class="nav-link-inner"><i class="fas fa-qrcode nav-icon"></i><span class="nav-label">Absensi &amp; Izin</span></span>
                            @if($mOff('absensi'))<i class="fas fa-lock text-[10px] opacity-70"></i>@endif
                        </a>
                    </li>

                    <li class="nav-section-title mt-3">AKADEMIK &amp; LAYANAN</li>
                    <li>
                        <a href="{{ route('murid.ujian') }}" class="nav-link {{ request()->routeIs('murid.ujian') ? 'active' : '' }}" title="Ujian &amp; CBT">
                            <span class="nav-link-inner"><i class="fas fa-file-signature nav-icon"></i><span class="nav-label">Ujian &amp; CBT</span></span>
                            @if($mOff('ujian'))<i class="fas fa-lock text-[10px] opacity-70"></i>@endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('murid.tugas') }}" class="nav-link {{ request()->routeIs('murid.tugas') ? 'active' : '' }}" title="e-Tugas">
                            <span class="nav-link-inner"><i class="fas fa-clipboard-list nav-icon"></i><span class="nav-label">e-Tugas</span></span>
                            @if($mOff('tugas'))<i class="fas fa-lock text-[10px] opacity-70"></i>@endif
                        </a>
                    </li>
                    @if($muridNavSiswa)
                        <li>
                            <a href="{{ route('prakerin.siswa.portal', ['nisn' => $muridNavSiswa->nisn]) }}" class="nav-link {{ request()->routeIs('prakerin.siswa.portal') ? 'active' : '' }}" title="e-Prakerin">
                                <span class="nav-link-inner"><i class="fas fa-briefcase nav-icon"></i><span class="nav-label">e-Prakerin</span></span>
                                @if($mOff('prakerin'))<i class="fas fa-lock text-[10px] opacity-70"></i>@endif
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('kelulusan.portal') }}" class="nav-link {{ request()->routeIs('kelulusan.portal') ? 'active' : '' }}" title="Kelulusan &amp; SKL">
                            <span class="nav-link-inner"><i class="fas fa-award nav-icon"></i><span class="nav-label">Kelulusan &amp; SKL</span></span>
                            @if($mOff('kelulusan'))<i class="fas fa-lock text-[10px] opacity-70"></i>@endif
                        </a>
                    </li>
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
                    <button id="murid-menu-button" type="button" class="flex items-center gap-2.5 bg-white/80 hover:bg-white text-slate-700 font-semibold text-sm border border-sky-200/80 px-3 py-1.5 rounded-xl shadow-sm transition focus:outline-none">
                        @if($muridNavSiswa && !empty($muridNavSiswa->foto) && file_exists(public_path($muridNavSiswa->foto)))
                            <img src="{{ asset($muridNavSiswa->foto) }}" alt="Foto" class="w-7 h-7 rounded-full object-cover">
                        @else
                            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr($muridNavSiswa?->nama_siswa ?? 'M', 0, 1)) }}
                            </div>
                        @endif
                        <span>{{ $muridNavSiswa?->nama_siswa ?? 'Murid' }}</span>
                        <i class="fas fa-chevron-down text-[11px] text-slate-400"></i>
                    </button>

                    <div id="murid-dropdown-menu" class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-1.5 border border-slate-200 z-50">
                        <a href="{{ route('murid.profil') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-sky-50 hover:text-sky-700">
                            <i class="fas fa-user mr-2 text-sky-500"></i> Profil Saya
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <form method="POST" action="{{ route('siswa.logout') }}">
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

    <div id="overlay"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleButton = document.getElementById('toggle-sidebar');
            const overlay = document.getElementById('overlay');

            if (window.innerWidth > 768 && localStorage.getItem('murid_sidebar_collapsed') === 'true') {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('sidebar-collapsed');
            }

            toggleButton.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                } else {
                    const collapsed = sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('sidebar-collapsed', collapsed);
                    localStorage.setItem('murid_sidebar_collapsed', collapsed ? 'true' : 'false');
                }
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });

            const userBtn = document.getElementById('murid-menu-button');
            const userMenu = document.getElementById('murid-dropdown-menu');
            userBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userMenu.classList.toggle('show');
            });
            document.addEventListener('click', () => userMenu.classList.remove('show'));
        });
    </script>
</body>
</html>
