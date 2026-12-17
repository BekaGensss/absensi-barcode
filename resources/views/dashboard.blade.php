@extends('layouts.app')

@section('title', 'Dashboard Absensi Siswa')

@section('content')
<style>
    .hero-banner {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #4f46e5 100%);
        border-radius: 22px;
        padding: 26px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .hero-banner::after {
        content: '';
        position: absolute;
        top: -40%;
        right: -8%;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.22) 0%, transparent 70%);
        pointer-events: none;
    }

    .kpi-card {
        border-radius: 20px;
        padding: 20px 22px;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        border: 1px solid transparent;
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
    }

    .kpi-blue {
        background: linear-gradient(145deg, #e0f2fe 0%, #f0f9ff 100%);
        border-color: #bae6fd;
    }

    .kpi-green {
        background: linear-gradient(145deg, #d1fae5 0%, #ecfdf5 100%);
        border-color: #a7f3d0;
    }

    .kpi-amber {
        background: linear-gradient(145deg, #fef3c7 0%, #fffbeb 100%);
        border-color: #fde68a;
    }

    .kpi-rose {
        background: linear-gradient(145deg, #ffe4e6 0%, #fff1f2 100%);
        border-color: #fecdd3;
    }

    .panel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 22px 24px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 999px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
</style>

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Cheerful Hero Banner --}}
    <div class="hero-banner">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 relative z-10">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-sm text-white text-xs font-semibold mb-2.5">
                    <i class="fa-regular fa-calendar"></i>
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Dashboard Absensi</h1>
                <p class="text-sm text-sky-100 mt-1">
                    Selamat datang, <span class="font-bold text-white">{{ Auth::user()->name ?? 'Admin' }}</span>! Pantau kehadiran siswa hari ini secara real-time.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('absensi-qr.scanner') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-sm font-bold shadow-sm transition">
                    <i class="fa-solid fa-qrcode"></i> Scan QR Absensi
                </a>
                <a href="{{ route('rekap-absensi') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/30 text-sm font-semibold backdrop-blur-sm transition">
                    <i class="fa-solid fa-file-lines"></i> Rekap Absensi
                </a>
            </div>
        </div>
    </div>

    {{-- 4 Cheerful KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="kpi-card kpi-blue">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-sky-700">Total Siswa</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalSiswa }}</p>
                    <p class="text-xs text-sky-700/80 font-medium mt-1">Siswa terdaftar</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-sky-500 text-white flex items-center justify-center text-xl shadow-sm shrink-0">
                    <i class="fas fa-user-group"></i>
                </div>
            </div>
        </div>

        <div class="kpi-card kpi-green">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Hadir Hari Ini</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $kehadiranHariIni }}</p>
                    <p class="text-xs text-emerald-700/80 font-medium mt-1">Sudah presensi masuk</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center text-xl shadow-sm shrink-0">
                    <i class="fas fa-clipboard-check"></i>
                </div>
            </div>
        </div>

        <div class="kpi-card kpi-amber">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Izin &amp; Sakit</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $izinSakitHariIni }}</p>
                    <p class="text-xs text-amber-700/80 font-medium mt-1">Dengan keterangan</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl shadow-sm shrink-0">
                    <i class="fas fa-hospital-user"></i>
                </div>
            </div>
        </div>

        <div class="kpi-card kpi-rose">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-rose-700">Tidak Hadir</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $tidakHadirHariIni }}</p>
                    <p class="text-xs text-rose-700/80 font-medium mt-1">Belum presensi / alfa</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-rose-500 text-white flex items-center justify-center text-xl shadow-sm shrink-0">
                    <i class="fas fa-user-slash"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart + Notifications --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="panel-card lg:col-span-7 flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Grafik Kehadiran Mingguan</h2>
                        <p class="text-xs text-slate-500">Perbandingan hadir, izin/sakit, dan tidak hadir</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-bold">7 Hari</span>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="weeklyAttendanceChart"></canvas>
            </div>
        </div>

        <div class="panel-card lg:col-span-5 flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Peringatan &amp; Notifikasi</h2>
                        <p class="text-xs text-slate-500">Pengumuman aktif sekolah</p>
                    </div>
                </div>
            </div>

            <div class="space-y-3 overflow-y-auto max-h-72 pr-1 custom-scrollbar">
                @forelse($pengumuman as $item)
                    <div class="flex items-start gap-3 p-3.5 rounded-xl bg-sky-50/70 border border-sky-100 hover:bg-sky-50 transition">
                        <div class="w-8 h-8 rounded-lg bg-sky-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fas fa-bullhorn text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-slate-800">{{ $item->judul }}</p>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $item->isi }}</p>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center text-center py-10 px-4 rounded-xl bg-slate-50 border border-dashed border-slate-200">
                        <i class="fa-regular fa-bell-slash text-2xl text-slate-400 mb-2"></i>
                        <p class="font-semibold text-sm text-slate-700">Tidak ada pengumuman aktif</p>
                        <p class="text-xs text-slate-500 mt-0.5">Pengumuman baru akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Daftar Absensi Hari Ini --}}
    <div class="panel-card">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Absensi Siswa Hari Ini</h2>
                    <p class="text-xs text-slate-500">Status kehadiran siswa yang tercatat hari ini</p>
                </div>
            </div>
            <a href="{{ route('kehadiran') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 inline-flex items-center gap-1">
                Lihat semua kehadiran <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="space-y-2.5 overflow-y-auto max-h-96 pr-1 custom-scrollbar">
            @forelse($siswaHariIni as $siswa)
                @php
                    $absensi = $siswa->absensis->first();
                    $status = $absensi ? $absensi->status : 'Alfa';

                    switch ($status) {
                        case 'Hadir':
                            $badgeClasses = 'bg-emerald-500 text-white';
                            $ringColor = 'ring-emerald-300';
                            break;
                        case 'Izin':
                            $badgeClasses = 'bg-orange-500 text-white';
                            $ringColor = 'ring-orange-300';
                            break;
                        case 'Sakit':
                            $badgeClasses = 'bg-amber-500 text-white';
                            $ringColor = 'ring-amber-300';
                            break;
                        case 'Alfa':
                        default:
                            $badgeClasses = 'bg-rose-500 text-white';
                            $ringColor = 'ring-rose-300';
                            break;
                    }
                @endphp

                <div class="flex items-center justify-between gap-4 p-3.5 rounded-xl bg-slate-50/90 border border-slate-200/70 hover:bg-sky-50/50 hover:border-sky-200 transition">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <img
                            src="{{ $siswa->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($siswa->nama_siswa) . '&background=e0f2fe&color=0369a1&size=40' }}"
                            alt="{{ $siswa->nama_siswa }}"
                            class="w-10 h-10 rounded-full object-cover ring-2 {{ $ringColor }} shrink-0"
                        >
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-slate-900 truncate">{{ $siswa->nama_siswa }}</p>
                            <p class="text-xs text-slate-500 truncate">Kelas {{ $siswa->kelas->nama_kelas ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <span class="px-3.5 py-1 rounded-full text-xs font-bold shadow-sm {{ $badgeClasses }} shrink-0">
                        {{ $status }}
                    </span>
                </div>
            @empty
                <div class="py-10 text-center text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    <i class="fas fa-info-circle mr-1.5"></i> Belum ada data absensi yang tercatat untuk hari ini.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const labels = @json($labels);
        const hadirData = @json($hadirData);
        const izinSakitData = @json($izinSakitData);
        const tidakHadirData = @json($tidakHadirData);

        const ctx = document.getElementById('weeklyAttendanceChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Hadir',
                            data: hadirData,
                            backgroundColor: '#10b981',
                            borderRadius: 8,
                        },
                        {
                            label: 'Izin & Sakit',
                            data: izinSakitData,
                            backgroundColor: '#f59e0b',
                            borderRadius: 8,
                        },
                        {
                            label: 'Tidak Hadir',
                            data: tidakHadirData,
                            backgroundColor: '#f43f5e',
                            borderRadius: 8,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                                font: { family: 'Plus Jakarta Sans', size: 12 }
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    }
                }
            });
        }
    });
</script>
@endsection
