@extends('layouts.app')

@section('title', 'Rekap Absensi Bulanan')

@section('content')
<style>
    .rekap-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .rekap-hero::after {
        content: '';
        position: absolute;
        top: -45%;
        right: -6%;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.22) 0%, transparent 70%);
        pointer-events: none;
    }

    .panel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 22px 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }

    .loading-spinner {
        width: 1rem;
        height: 1rem;
        border: 2.5px solid rgba(255, 255, 255, 0.45);
        border-top-color: #ffffff;
        border-radius: 50%;
        display: inline-block;
        animation: rotation 0.8s linear infinite;
    }

    .loading-spinner.hidden {
        display: none;
    }

    @keyframes rotation {
        to { transform: rotate(360deg); }
    }
</style>

@php
    $nama_bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $totalHadirBulan = 0;
    $totalSakitBulan = 0;
    $totalIzinBulan = 0;
    $totalAlfaBulan = 0;
    foreach ($absensi_rekap as $items) {
        $totalHadirBulan += $items->where('status', 'Hadir')->count();
        $totalSakitBulan += $items->where('status', 'Sakit')->count();
        $totalIzinBulan += $items->where('status', 'Izin')->count();
        $totalAlfaBulan += $items->where('status', 'Alfa')->count();
    }
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Cheerful Hero --}}
    <div class="rekap-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Rekapitulasi Absensi Bulanan</h1>
                    <p class="text-sm text-sky-100 mt-0.5">
                        Periode {{ $nama_bulan[(int) $bulan] ?? $bulan }} {{ $tahun }} &bull; Ringkasan kehadiran per siswa.
                    </p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 backdrop-blur-sm border border-white/25 text-xs font-bold self-start sm:self-auto">
                <i class="fa-solid fa-users"></i>
                <span>{{ $absensi_rekap->count() }} Siswa Tercatat</span>
            </div>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('error') }}</span>
        </div>
    @endif
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Filter & Export Card --}}
    <div class="panel-card">
        <form id="filter-form" action="{{ route('rekap-absensi') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-3">
                <label for="kelas_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Kelas</label>
                <div class="relative">
                    <select name="kelas_id" id="kelas_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 cursor-pointer focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition">
                        <option value="">-- Semua Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ $kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                    <i class="fas fa-chalkboard-teacher absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 pointer-events-none"></i>
                </div>
            </div>

            <div class="md:col-span-3">
                <label for="bulan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Bulan</label>
                <div class="relative">
                    <select name="bulan" id="bulan" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 cursor-pointer focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition">
                        @foreach($nama_bulan as $num => $name)
                            <option value="{{ $num }}" {{ (int) $bulan === $num ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    <i class="fas fa-calendar-alt absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 pointer-events-none"></i>
                </div>
            </div>

            <div class="md:col-span-2">
                <label for="tahun" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tahun</label>
                <div class="relative">
                    <input type="number" name="tahun" id="tahun" value="{{ $tahun }}" placeholder="Tahun" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-3 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition">
                    <i class="fas fa-calendar absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 pointer-events-none"></i>
                </div>
            </div>

            <div class="md:col-span-2">
                <button type="submit" id="filter-button" class="w-full px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
                    <span class="loading-spinner hidden"></span>
                    <span id="button-text"><i class="fas fa-filter mr-1.5"></i>Filter</span>
                </button>
            </div>

            <div class="md:col-span-2 relative">
                <button type="button" id="export-menu-btn" class="w-full px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
                    <i class="fas fa-file-export"></i>
                    <span>Ekspor</span>
                    <i class="fas fa-chevron-down text-xs ml-0.5"></i>
                </button>
                <div id="export-menu" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 z-30">
                    <button type="button" onclick="submitMonthlyExport('xlsx_rapi')" class="w-full text-left px-4 py-2.5 hover:bg-sky-50 transition flex items-start gap-3">
                        <i class="fas fa-file-excel text-emerald-600 mt-0.5"></i>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Excel XLSX (Sudah Dirapihkan)</p>
                            <p class="text-[11px] text-slate-500">Tabel berwarna, border &amp; lebar otomatis</p>
                        </div>
                    </button>
                    <button type="button" onclick="submitMonthlyExport('xlsx_mentah')" class="w-full text-left px-4 py-2.5 hover:bg-sky-50 transition flex items-start gap-3">
                        <i class="fas fa-table text-sky-600 mt-0.5"></i>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Excel XLSX (Mentah)</p>
                            <p class="text-[11px] text-slate-500">Data polos tanpa format tambahan</p>
                        </div>
                    </button>
                    <button type="button" onclick="submitMonthlyExport('csv')" class="w-full text-left px-4 py-2.5 hover:bg-sky-50 transition flex items-start gap-3">
                        <i class="fas fa-file-csv text-amber-600 mt-0.5"></i>
                        <div>
                            <p class="text-xs font-bold text-slate-800">File CSV (Mentah)</p>
                            <p class="text-[11px] text-slate-500">Ringan untuk olah data / impor</p>
                        </div>
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if($absensi_rekap->isEmpty())
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mx-auto mb-3">
                <i class="fas fa-calendar-xmark"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Belum Ada Data Rekap Bulanan</h3>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Belum ada catatan absensi pada kelas dan bulan yang dipilih. Silakan pilih periode atau kelas lain.</p>
        </div>
    @else
        {{-- 4 Summary Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase text-emerald-700">Total Hadir</p>
                    <p class="text-2xl font-extrabold text-emerald-800 mt-0.5">{{ $totalHadirBulan }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>
            <div class="rounded-2xl bg-sky-50 border border-sky-200 px-4 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase text-sky-700">Total Izin</p>
                    <p class="text-2xl font-extrabold text-sky-800 mt-0.5">{{ $totalIzinBulan }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-sky-500 text-white flex items-center justify-center">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
            </div>
            <div class="rounded-2xl bg-amber-50 border border-amber-200 px-4 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase text-amber-700">Total Sakit</p>
                    <p class="text-2xl font-extrabold text-amber-800 mt-0.5">{{ $totalSakitBulan }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center">
                    <i class="fa-solid fa-notes-medical"></i>
                </div>
            </div>
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase text-rose-700">Total Alfa</p>
                    <p class="text-2xl font-extrabold text-rose-800 mt-0.5">{{ $totalAlfaBulan }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-500 text-white flex items-center justify-center">
                    <i class="fa-solid fa-user-xmark"></i>
                </div>
            </div>
        </div>

        {{-- Card Search & Filter Persentase --}}
        <div class="panel-card">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 text-sm"></i>
                    <input
                        type="text"
                        id="rekap-search-input"
                        placeholder="Cari nama siswa, NISN, atau kelas..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                    >
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" class="rate-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-sky-600 text-white transition" data-rate="all">Semua Siswa</button>
                    <button type="button" class="rate-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition" data-rate="good">Rajin (&ge; 80%)</button>
                    <button type="button" class="rate-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-rose-50 hover:text-rose-700 transition" data-rate="low">Perlu Perhatian (&lt; 80%)</button>

                    <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                        <label for="rekap-per-page-select" class="text-xs font-semibold text-slate-500">Tampilkan:</label>
                        <select id="rekap-per-page-select" class="rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-400 cursor-pointer">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Rekap Bulanan dengan Scroll Internal & Pagination --}}
        <div class="panel-card p-0 overflow-hidden">
            <div class="overflow-x-auto max-h-[460px] overflow-y-auto">
                <table class="min-w-full border-collapse">
                    <thead class="sticky top-0 z-10 shadow-sm">
                        <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                            <th class="py-3.5 px-5 text-left font-bold">No</th>
                            <th class="py-3.5 px-5 text-left font-bold">Siswa</th>
                            <th class="py-3.5 px-4 text-center font-bold">Hadir</th>
                            <th class="py-3.5 px-4 text-center font-bold">Sakit</th>
                            <th class="py-3.5 px-4 text-center font-bold">Izin</th>
                            <th class="py-3.5 px-4 text-center font-bold">Alfa</th>
                            <th class="py-3.5 px-5 text-left font-bold">Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @foreach($absensi_rekap as $siswa_id => $absen_data)
                            @php
                                $first = $absen_data->first();
                                $nama = $first->siswa->nama_siswa ?? '-';
                                $nisn = $first->siswa->nisn ?? '-';
                                $namaKelas = $first->kelas->nama_kelas ?? '-';
                                $hadir = $absen_data->where('status', 'Hadir')->count();
                                $sakit = $absen_data->where('status', 'Sakit')->count();
                                $izin = $absen_data->where('status', 'Izin')->count();
                                $alfa = $absen_data->where('status', 'Alfa')->count();
                                $total = max(1, $hadir + $sakit + $izin + $alfa);
                                $persen = round(($hadir / $total) * 100);
                                $barColor = $persen >= 80 ? 'bg-emerald-500' : ($persen >= 50 ? 'bg-amber-500' : 'bg-rose-500');
                                $rateCategory = $persen >= 80 ? 'good' : 'low';
                            @endphp
                            <tr class="rekap-row hover:bg-sky-50/50 transition" data-search="{{ strtolower($nama . ' ' . $nisn . ' ' . $namaKelas) }}" data-rate="{{ $rateCategory }}">
                                <td class="py-3.5 px-5 font-semibold text-slate-500 whitespace-nowrap">{{ $loop->iteration }}</td>
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $nama }}</p>
                                            <p class="text-xs text-slate-500">{{ $nisn }} &bull; {{ $namaKelas }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[2rem] px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 font-extrabold text-xs">{{ $hadir }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[2rem] px-2.5 py-1 rounded-lg bg-amber-100 text-amber-700 font-extrabold text-xs">{{ $sakit }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[2rem] px-2.5 py-1 rounded-lg bg-sky-100 text-sky-700 font-extrabold text-xs">{{ $izin }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[2rem] px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 font-extrabold text-xs">{{ $alfa }}</span>
                                </td>
                                <td class="py-3.5 px-5 min-w-[140px]">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $persen }}%;"></div>
                                        </div>
                                        <span class="text-xs font-extrabold text-slate-700 w-9 text-right">{{ $persen }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer Pagination --}}
            <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p id="rekap-pagination-info" class="text-xs font-semibold text-slate-500">Menampilkan data...</p>
                <div id="rekap-pagination-controls" class="flex items-center gap-1.5 flex-wrap"></div>
            </div>
        </div>
    @endif
</div>

<form id="export-monthly-form" action="{{ route('rekap-absensi.export') }}" method="GET" class="hidden">
    <input type="hidden" name="kelas_id" value="{{ $kelas_id ?? '' }}">
    <input type="hidden" name="bulan" value="{{ $bulan }}">
    <input type="hidden" name="tahun" value="{{ $tahun }}">
    <input type="hidden" name="format" id="monthly-export-format" value="xlsx_rapi">
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('filter-form');
        const filterButton = document.getElementById('filter-button');
        const buttonText = document.getElementById('button-text');
        const loadingSpinner = filterButton.querySelector('.loading-spinner');

        if (form) {
            form.addEventListener('submit', function() {
                filterButton.disabled = true;
                filterButton.classList.add('opacity-75', 'cursor-not-allowed');
                loadingSpinner.classList.remove('hidden');
                buttonText.textContent = 'Memuat...';
            });
        }

        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                filterButton.disabled = false;
                filterButton.classList.remove('opacity-75', 'cursor-not-allowed');
                loadingSpinner.classList.add('hidden');
                buttonText.innerHTML = '<i class="fas fa-filter mr-1.5"></i>Filter';
            }
        });

        // Dropdown Ekspor
        const exportBtn = document.getElementById('export-menu-btn');
        const exportMenu = document.getElementById('export-menu');
        if (exportBtn && exportMenu) {
            exportBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                exportMenu.classList.toggle('hidden');
            });
            window.addEventListener('click', (e) => {
                if (!exportMenu.contains(e.target) && !exportBtn.contains(e.target)) {
                    exportMenu.classList.add('hidden');
                }
            });
        }

        // Card Search, Filter Persentase, Per-Page & Pagination
        const searchInput = document.getElementById('rekap-search-input');
        const rateBtns = document.querySelectorAll('.rate-filter-btn');
        const perPageSelect = document.getElementById('rekap-per-page-select');
        const paginationInfo = document.getElementById('rekap-pagination-info');
        const paginationControls = document.getElementById('rekap-pagination-controls');
        const rows = Array.from(document.querySelectorAll('.rekap-row'));
        let activeRate = 'all';
        let currentPage = 1;

        function renderRekapPagination(totalItems, totalPages, startIdx, endIdx) {
            if (!paginationInfo || !paginationControls) return;
            if (totalItems === 0) {
                paginationInfo.textContent = 'Tidak ada data yang cocok.';
                paginationControls.innerHTML = '';
                return;
            }
            paginationInfo.textContent = `Menampilkan ${startIdx + 1}–${endIdx} dari ${totalItems} siswa`;

            if (totalPages <= 1) {
                paginationControls.innerHTML = '';
                return;
            }

            let html = `<button type="button" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''} class="rekap-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&lt;</button>`;
            for (let p = 1; p <= totalPages; p++) {
                const activeClass = p === currentPage
                    ? 'bg-sky-600 text-white border-sky-600'
                    : 'bg-white text-slate-600 border-slate-200 hover:bg-sky-50';
                html += `<button type="button" data-page="${p}" class="rekap-page-btn min-w-[32px] px-2.5 py-1.5 rounded-lg text-xs font-bold border ${activeClass} transition">${p}</button>`;
            }
            html += `<button type="button" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''} class="rekap-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&gt;</button>`;
            paginationControls.innerHTML = html;

            paginationControls.querySelectorAll('.rekap-page-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetPage = parseInt(btn.dataset.page, 10);
                    if (targetPage >= 1 && targetPage <= totalPages) {
                        currentPage = targetPage;
                        filterAndPaginateRekap();
                    }
                });
            });
        }

        function filterAndPaginateRekap() {
            const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
            const perPageVal = perPageSelect ? perPageSelect.value : '10';

            const filtered = rows.filter(row => {
                const matchText = !q || row.dataset.search.includes(q);
                const matchRate = activeRate === 'all' || row.dataset.rate === activeRate;
                return matchText && matchRate;
            });

            const totalItems = filtered.length;
            const perPage = perPageVal === 'all' ? Math.max(1, totalItems) : parseInt(perPageVal, 10);
            const totalPages = Math.max(1, Math.ceil(totalItems / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * perPage;
            const endIdx = Math.min(startIdx + perPage, totalItems);
            const visibleSet = new Set(filtered.slice(startIdx, endIdx));

            rows.forEach(row => {
                row.style.display = visibleSet.has(row) ? '' : 'none';
            });

            renderRekapPagination(totalItems, totalPages, startIdx, endIdx);
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                currentPage = 1;
                filterAndPaginateRekap();
            });
        }

        if (perPageSelect) {
            perPageSelect.addEventListener('change', () => {
                currentPage = 1;
                filterAndPaginateRekap();
            });
        }

        rateBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeRate = btn.dataset.rate;
                currentPage = 1;
                rateBtns.forEach(b => {
                    b.classList.remove('bg-sky-600', 'text-white');
                    b.classList.add('bg-slate-100', 'text-slate-600');
                });
                btn.classList.remove('bg-slate-100', 'text-slate-600');
                btn.classList.add('bg-sky-600', 'text-white');
                filterAndPaginateRekap();
            });
        });

        filterAndPaginateRekap();
    });

    function submitMonthlyExport(format) {
        const formatInput = document.getElementById('monthly-export-format');
        const exportForm = document.getElementById('export-monthly-form');
        if (formatInput && exportForm) {
            formatInput.value = format;
            exportForm.submit();
        }
        const exportMenu = document.getElementById('export-menu');
        if (exportMenu) exportMenu.classList.add('hidden');
    }
</script>
@endsection
