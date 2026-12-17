@extends('layouts.app')

@section('title', 'Daftar Wali Kelas')

@section('content')
<style>
    .wali-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .wali-hero::after {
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
        padding: 20px 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }

    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 999px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
</style>

@php
    $totalKelas = $kelas->count();
    $sudahAdaWali = $kelas->filter(fn($k) => !is_null($k->waliKelas))->count();
    $totalGuruPengajar = $kelas->pluck('guruPengajar')->flatten()->unique('id')->count();
    $adminUtama = \App\Models\User::where('role', 'admin')->first();
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Cheerful Hero --}}
    <div class="wali-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Daftar Wali Kelas</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Kelola penunjukan wali kelas untuk setiap rombel.</p>
                </div>
            </div>

            <a href="{{ route('wali-kelas.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-sm font-bold shadow-sm transition self-start sm:self-auto">
                <i class="fas fa-user-plus"></i>
                <span>Atur Pengajar Kelas</span>
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- 4 Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-sky-50 border border-sky-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-sky-700">Total Kelas</p>
                <p class="text-2xl font-extrabold text-sky-900 mt-0.5">{{ $totalKelas }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sky-500 text-white flex items-center justify-center text-lg">
                <i class="fa-solid fa-school"></i>
            </div>
        </div>

        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-emerald-700">Wali Kelas</p>
                <p class="text-2xl font-extrabold text-emerald-900 mt-0.5">{{ $sudahAdaWali }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-lg">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <div class="rounded-2xl bg-cyan-50 border border-cyan-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-cyan-700">Guru Pengajar</p>
                <p class="text-2xl font-extrabold text-cyan-900 mt-0.5">{{ $totalGuruPengajar }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-cyan-500 text-white flex items-center justify-center text-lg">
                <i class="fa-solid fa-user-tie"></i>
            </div>
        </div>

        <div class="rounded-2xl bg-indigo-50 border border-indigo-200 px-5 py-4 flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase text-indigo-700">Admin Utama</p>
                <p class="text-sm font-extrabold text-indigo-950 truncate mt-1">{{ $adminUtama->name ?? 'Admin' }}</p>
                <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-md bg-indigo-600 text-white text-[10px] font-bold">
                    <i class="fa-solid fa-shield-halved"></i> Full Akses
                </span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-indigo-500 text-white flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-crown"></i>
            </div>
        </div>
    </div>

    {{-- Card Search, Filter Status & Per-Page --}}
    <div class="panel-card">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="relative flex-1 max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 text-sm"></i>
                <input
                    type="text"
                    id="wali-search-input"
                    value="{{ request('search') }}"
                    placeholder="Cari nama kelas, wali kelas, atau guru pengajar..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                >
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" class="wali-status-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-sky-600 text-white transition" data-status="all">Semua</button>
                <button type="button" class="wali-status-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition" data-status="assigned">Wali Kelas</button>
                <button type="button" class="wali-status-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-cyan-50 hover:text-cyan-700 transition" data-status="has_guru">Guru Pengajar</button>

                <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                    <label for="wali-per-page" class="text-xs font-semibold text-slate-500">Tampilkan:</label>
                    <select id="wali-per-page" class="rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-400 cursor-pointer">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Wali Kelas --}}
    @if($kelas->isEmpty())
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mx-auto mb-3">
                <i class="fas fa-school"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Belum Ada Data Kelas</h3>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Silakan tambahkan data kelas terlebih dahulu di menu Master Kelas.</p>
        </div>
    @else
        <div class="panel-card p-0 overflow-hidden">
            <div class="overflow-x-auto max-h-[460px] overflow-y-auto custom-scrollbar">
                <table class="min-w-full border-collapse">
                    <thead class="sticky top-0 z-10 shadow-sm">
                        <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                            <th class="py-3.5 px-5 text-left font-bold">No</th>
                            <th class="py-3.5 px-5 text-left font-bold">Kelas</th>
                            <th class="py-3.5 px-5 text-center font-bold">Jumlah Siswa</th>
                            <th class="py-3.5 px-5 text-left font-bold">Wali Kelas Pengajar</th>
                            <th class="py-3.5 px-5 text-left font-bold">Guru Pengajar</th>
                            <th class="py-3.5 px-5 text-center font-bold">Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @foreach($kelas as $item)
                            @php
                                $waliName = $item->waliKelas->name ?? '';
                                $guruNames = $item->guruPengajar->pluck('name')->implode(' ');
                                $statusVal = $item->waliKelas ? 'assigned' : 'unassigned';
                                $hasGuruVal = $item->guruPengajar->isNotEmpty() ? '1' : '0';
                            @endphp
                            <tr class="wali-row hover:bg-sky-50/50 transition" data-search="{{ strtolower($item->nama_kelas . ' ' . $waliName . ' ' . $guruNames) }}" data-status="{{ $statusVal }}" data-has-guru="{{ $hasGuruVal }}">
                                <td class="py-3.5 px-5 font-semibold text-slate-500 whitespace-nowrap">{{ $loop->iteration }}</td>
                                <td class="py-3.5 px-5">
                                    <span class="font-bold text-slate-900">{{ $item->nama_kelas }}</span>
                                    @if($item->tahunAjaran)
                                        <span class="block text-xs text-slate-400">TA {{ $item->tahunAjaran->tahun_mulai }}/{{ $item->tahunAjaran->tahun_selesai }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        <i class="fa-solid fa-users text-sky-500 text-[11px]"></i>
                                        {{ $item->siswa_count ?? 0 }} Siswa
                                    </span>
                                </td>
                                <td class="py-3.5 px-5">
                                    @if($item->waliKelas)
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($item->waliKelas->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900">{{ $item->waliKelas->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $item->waliKelas->email }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Belum ditunjuk</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5">
                                    @if($item->guruPengajar->isNotEmpty())
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($item->guruPengajar as $gp)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200 text-xs font-semibold">
                                                    <i class="fa-solid fa-user-tie text-[10px]"></i>
                                                    {{ $gp->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Belum ada guru pengajar</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <a href="{{ route('wali-kelas.edit', $item->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-bold transition">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Edit
                                        </a>
                                        @if($item->waliKelas)
                                            <form action="{{ route('wali-kelas.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penunjukan wali kelas dari kelas ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold transition">
                                                    <i class="fa-solid fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer Pagination --}}
            <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p id="wali-pagination-info" class="text-xs font-semibold text-slate-500">Menampilkan data...</p>
                <div id="wali-pagination-controls" class="flex items-center gap-1.5 flex-wrap"></div>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('wali-search-input');
        const statusBtns = document.querySelectorAll('.wali-status-btn');
        const perPageSelect = document.getElementById('wali-per-page');
        const paginationInfo = document.getElementById('wali-pagination-info');
        const paginationControls = document.getElementById('wali-pagination-controls');
        const rows = Array.from(document.querySelectorAll('.wali-row'));
        let activeStatus = 'all';
        let currentPage = 1;

        function renderPagination(totalItems, totalPages, startIdx, endIdx) {
            if (!paginationInfo || !paginationControls) return;
            if (totalItems === 0) {
                paginationInfo.textContent = 'Tidak ada kelas yang cocok.';
                paginationControls.innerHTML = '';
                return;
            }
            paginationInfo.textContent = `Menampilkan ${startIdx + 1}–${endIdx} dari ${totalItems} kelas`;

            if (totalPages <= 1) {
                paginationControls.innerHTML = '';
                return;
            }

            let html = `<button type="button" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''} class="wali-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&lt;</button>`;
            for (let p = 1; p <= totalPages; p++) {
                const activeClass = p === currentPage
                    ? 'bg-sky-600 text-white border-sky-600'
                    : 'bg-white text-slate-600 border-slate-200 hover:bg-sky-50';
                html += `<button type="button" data-page="${p}" class="wali-page-btn min-w-[32px] px-2.5 py-1.5 rounded-lg text-xs font-bold border ${activeClass} transition">${p}</button>`;
            }
            html += `<button type="button" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''} class="wali-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&gt;</button>`;
            paginationControls.innerHTML = html;

            paginationControls.querySelectorAll('.wali-page-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetPage = parseInt(btn.dataset.page, 10);
                    if (targetPage >= 1 && targetPage <= totalPages) {
                        currentPage = targetPage;
                        filterAndPaginate();
                    }
                });
            });
        }

        function filterAndPaginate() {
            const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
            const perPageVal = perPageSelect ? perPageSelect.value : '10';

            const filtered = rows.filter(row => {
                const matchText = !q || row.dataset.search.includes(q);
                let matchStatus = true;
                if (activeStatus === 'has_guru') {
                    matchStatus = row.dataset.hasGuru === '1';
                } else if (activeStatus !== 'all') {
                    matchStatus = row.dataset.status === activeStatus;
                }
                return matchText && matchStatus;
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

            renderPagination(totalItems, totalPages, startIdx, endIdx);
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                currentPage = 1;
                filterAndPaginate();
            });
        }

        if (perPageSelect) {
            perPageSelect.addEventListener('change', () => {
                currentPage = 1;
                filterAndPaginate();
            });
        }

        statusBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeStatus = btn.dataset.status;
                currentPage = 1;
                statusBtns.forEach(b => {
                    b.classList.remove('bg-sky-600', 'text-white');
                    b.classList.add('bg-slate-100', 'text-slate-600');
                });
                btn.classList.remove('bg-slate-100', 'text-slate-600');
                btn.classList.add('bg-sky-600', 'text-white');
                filterAndPaginate();
            });
        });

        filterAndPaginate();
    });
</script>
@endsection
