@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
<style>
    .siswa-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .siswa-hero::after {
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

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Cheerful Hero --}}
    <div class="siswa-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Daftar Siswa</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Kelola data siswa, kelas, dan unduh kartu QR Code presensi.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/20 backdrop-blur-sm border border-white/25 text-xs font-bold">
                    <i class="fa-solid fa-users"></i>
                    <span>{{ $siswa->count() }} Siswa</span>
                </span>
                @if(auth()->user()?->hasMenuAccess('cetak_qr'))
                    <a href="{{ route('siswa.cetak-qr') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/30 text-white text-sm font-bold shadow-sm transition">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Kartu QR</span>
                    </a>
                @endif
                <a href="{{ route('siswa.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-sm font-bold shadow-sm transition">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Siswa</span>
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

    {{-- Card Search, Filter Kelas & Per-Page --}}
    <div class="panel-card">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label for="siswa-search-input" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Cari Siswa / NISN</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 text-sm"></i>
                    <input
                        type="text"
                        id="siswa-search-input"
                        value="{{ request('search') }}"
                        placeholder="Ketik nama siswa atau NISN..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                    >
                </div>
            </div>

            <div class="md:col-span-4">
                <label for="siswa-kelas-filter" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Filter Kelas</label>
                <div class="relative">
                    <i class="fas fa-chalkboard-teacher absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 text-sm pointer-events-none"></i>
                    <select id="siswa-kelas-filter" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 cursor-pointer focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition">
                        <option value="all">-- Semua Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="md:col-span-3 flex items-center justify-between md:justify-end gap-2">
                <label for="siswa-per-page" class="text-xs font-bold uppercase tracking-wider text-slate-500">Tampilkan:</label>
                <select id="siswa-per-page" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-400 cursor-pointer">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="all">Semua</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Tabel Daftar Siswa dengan Scroll Internal & Pagination --}}
    @if($siswa->isEmpty())
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mx-auto mb-3">
                <i class="fas fa-user-slash"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Belum Ada Data Siswa</h3>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Silakan tambahkan siswa baru untuk mulai membuat kartu QR Code presensi.</p>
        </div>
    @else
        <div class="panel-card p-0 overflow-hidden">
            <div class="overflow-x-auto max-h-[500px] overflow-y-auto custom-scrollbar">
                <table class="min-w-full border-collapse">
                    <thead class="sticky top-0 z-10 shadow-sm">
                        <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                            <th class="py-3.5 px-5 text-left font-bold">No</th>
                            <th class="py-3.5 px-5 text-left font-bold">Nama Siswa</th>
                            <th class="py-3.5 px-5 text-left font-bold">NISN</th>
                            <th class="py-3.5 px-5 text-left font-bold">Kelas</th>
                            <th class="py-3.5 px-5 text-center font-bold">QR Code</th>
                            <th class="py-3.5 px-5 text-center font-bold">Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @foreach($siswa as $item)
                            <tr class="siswa-row hover:bg-sky-50/50 transition" data-search="{{ strtolower($item->nama_siswa . ' ' . $item->nisn) }}" data-kelas="{{ $item->kelas_id }}">
                                <td class="py-3.5 px-5 font-semibold text-slate-500 whitespace-nowrap">{{ $loop->iteration }}</td>
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($item->nama_siswa, 0, 1)) }}
                                        </div>
                                        <span class="font-bold text-slate-900">{{ $item->nama_siswa }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-5">
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono text-xs font-semibold">
                                        {{ $item->nisn }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5">
                                    <span class="inline-block px-3 py-1 rounded-full bg-sky-50 text-sky-700 border border-sky-200 text-xs font-bold">
                                        {{ $item->kelas->nama_kelas ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    @if($item->qr_code_path)
                                        <div class="inline-flex items-center gap-2.5">
                                            <img src="{{ asset('storage/' . $item->qr_code_path) }}" alt="QR {{ $item->nama_siswa }}" class="h-12 w-12 object-contain rounded-lg border border-slate-200 bg-white p-1">
                                            <a href="{{ route('siswa.download-qrcode', $item->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-bold transition" title="Unduh QR Code">
                                                <i class="fas fa-download"></i>
                                                <span>Unduh</span>
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 font-medium">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <a href="{{ route('siswa.edit', $item->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-bold transition">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                        <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus siswa ini? QR Code juga akan ikut terhapus.');">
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

            {{-- Footer Pagination --}}
            <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p id="siswa-pagination-info" class="text-xs font-semibold text-slate-500">Menampilkan data...</p>
                <div id="siswa-pagination-controls" class="flex items-center gap-1.5 flex-wrap"></div>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('siswa-search-input');
        const kelasFilter = document.getElementById('siswa-kelas-filter');
        const perPageSelect = document.getElementById('siswa-per-page');
        const paginationInfo = document.getElementById('siswa-pagination-info');
        const paginationControls = document.getElementById('siswa-pagination-controls');
        const rows = Array.from(document.querySelectorAll('.siswa-row'));
        let currentPage = 1;

        function renderPagination(totalItems, totalPages, startIdx, endIdx) {
            if (!paginationInfo || !paginationControls) return;
            if (totalItems === 0) {
                paginationInfo.textContent = 'Tidak ada siswa yang cocok dengan filter.';
                paginationControls.innerHTML = '';
                return;
            }
            paginationInfo.textContent = `Menampilkan ${startIdx + 1}–${endIdx} dari ${totalItems} siswa`;

            if (totalPages <= 1) {
                paginationControls.innerHTML = '';
                return;
            }

            let html = `<button type="button" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''} class="siswa-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&lt;</button>`;
            for (let p = 1; p <= totalPages; p++) {
                const activeClass = p === currentPage
                    ? 'bg-sky-600 text-white border-sky-600'
                    : 'bg-white text-slate-600 border-slate-200 hover:bg-sky-50';
                html += `<button type="button" data-page="${p}" class="siswa-page-btn min-w-[32px] px-2.5 py-1.5 rounded-lg text-xs font-bold border ${activeClass} transition">${p}</button>`;
            }
            html += `<button type="button" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''} class="siswa-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&gt;</button>`;
            paginationControls.innerHTML = html;

            paginationControls.querySelectorAll('.siswa-page-btn').forEach(btn => {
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
            const kelasVal = kelasFilter ? kelasFilter.value : 'all';
            const perPageVal = perPageSelect ? perPageSelect.value : '10';

            const filtered = rows.filter(row => {
                const matchText = !q || row.dataset.search.includes(q);
                const matchKelas = kelasVal === 'all' || row.dataset.kelas === kelasVal;
                return matchText && matchKelas;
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

        if (kelasFilter) {
            kelasFilter.addEventListener('change', () => {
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
