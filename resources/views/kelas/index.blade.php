@extends('layouts.app')

@section('title', 'Daftar Kelas')

@section('content')
<style>
    .kelas-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .kelas-hero::after {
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
    $totalSiswaAll = $kelas->sum('siswa_count');
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Cheerful Hero --}}
    <div class="kelas-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-school"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Daftar Kelas</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Kelola rombongan belajar, wali kelas, dan tahun ajaran.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/20 backdrop-blur-sm border border-white/25 text-xs font-bold">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>{{ $totalKelas }} Kelas &bull; {{ $totalSiswaAll }} Siswa</span>
                </span>
                <a href="{{ route('kelas.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-sm font-bold shadow-sm transition">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Kelas</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Card Search & Per-Page --}}
    <div class="panel-card">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="relative flex-1 max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 text-sm"></i>
                <input
                    type="text"
                    id="kelas-search-input"
                    placeholder="Cari nama kelas, wali kelas, atau tahun ajaran..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                >
            </div>

            <div class="flex items-center gap-2">
                <label for="kelas-per-page" class="text-xs font-semibold text-slate-500">Tampilkan:</label>
                <select id="kelas-per-page" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-400 cursor-pointer">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="all">Semua</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Tabel Kelas --}}
    @if($kelas->isEmpty())
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mx-auto mb-3">
                <i class="fas fa-school"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Belum Ada Data Kelas</h3>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Silakan tambahkan kelas baru untuk mulai mengelola siswa dan absensi.</p>
        </div>
    @else
        <div class="panel-card p-0 overflow-hidden">
            <div class="overflow-x-auto max-h-[480px] overflow-y-auto custom-scrollbar">
                <table class="min-w-full border-collapse">
                    <thead class="sticky top-0 z-10 shadow-sm">
                        <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                            <th class="py-3.5 px-5 text-left font-bold">No</th>
                            <th class="py-3.5 px-5 text-left font-bold">Nama Kelas</th>
                            <th class="py-3.5 px-5 text-center font-bold">Siswa</th>
                            <th class="py-3.5 px-5 text-left font-bold">Wali Kelas</th>
                            <th class="py-3.5 px-5 text-left font-bold">Tahun Ajaran</th>
                            <th class="py-3.5 px-5 text-center font-bold">Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @foreach($kelas as $item)
                            @php
                                $waliNama = $item->waliKelas->name ?? 'Belum Ditunjuk';
                                $taText = ($item->tahunAjaran->tahun_mulai ?? '-') . '/' . ($item->tahunAjaran->tahun_selesai ?? '-');
                            @endphp
                            <tr class="kelas-row hover:bg-sky-50/50 transition" data-search="{{ strtolower($item->nama_kelas . ' ' . $waliNama . ' ' . $taText) }}">
                                <td class="py-3.5 px-5 font-semibold text-slate-500 whitespace-nowrap">{{ $loop->iteration }}</td>
                                <td class="py-3.5 px-5">
                                    <span class="font-bold text-slate-900">{{ $item->nama_kelas }}</span>
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        <i class="fa-solid fa-users text-sky-500 text-[11px]"></i>
                                        {{ $item->siswa_count ?? 0 }} Siswa
                                    </span>
                                </td>
                                <td class="py-3.5 px-5">
                                    @if($item->waliKelas)
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($item->waliKelas->name, 0, 1)) }}
                                            </div>
                                            <span class="font-semibold text-slate-800">{{ $item->waliKelas->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Belum Ditunjuk</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200 text-xs font-bold">
                                        {{ $taText }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <a href="{{ route('kelas.edit', $item->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-bold transition">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                        <form action="{{ route('kelas.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold transition">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p id="kelas-pagination-info" class="text-xs font-semibold text-slate-500">Menampilkan data...</p>
                <div id="kelas-pagination-controls" class="flex items-center gap-1.5 flex-wrap"></div>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('kelas-search-input');
        const perPageSelect = document.getElementById('kelas-per-page');
        const paginationInfo = document.getElementById('kelas-pagination-info');
        const paginationControls = document.getElementById('kelas-pagination-controls');
        const rows = Array.from(document.querySelectorAll('.kelas-row'));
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

            let html = `<button type="button" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''} class="kelas-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&lt;</button>`;
            for (let p = 1; p <= totalPages; p++) {
                const activeClass = p === currentPage
                    ? 'bg-sky-600 text-white border-sky-600'
                    : 'bg-white text-slate-600 border-slate-200 hover:bg-sky-50';
                html += `<button type="button" data-page="${p}" class="kelas-page-btn min-w-[32px] px-2.5 py-1.5 rounded-lg text-xs font-bold border ${activeClass} transition">${p}</button>`;
            }
            html += `<button type="button" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''} class="kelas-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&gt;</button>`;
            paginationControls.innerHTML = html;

            paginationControls.querySelectorAll('.kelas-page-btn').forEach(btn => {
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
            const filtered = rows.filter(row => !q || row.dataset.search.includes(q));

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

        filterAndPaginate();
    });
</script>
@endsection
