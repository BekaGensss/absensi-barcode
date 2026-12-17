@extends('layouts.app')

@section('title', 'Verifikasi Izin & Sakit')

@section('content')
<style>
    .izin-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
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
    $countMenunggu = $pengajuan->filter(fn($p) => ($p->status_verifikasi ?? 'Menunggu') === 'Menunggu')->count();
    $countDisetujui = $pengajuan->where('status_verifikasi', 'Disetujui')->count();
    $countDitolak = $pengajuan->where('status_verifikasi', 'Ditolak')->count();
@endphp

<div class="max-w-7xl mx-auto space-y-6">
    <div class="izin-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Verifikasi Izin &amp; Sakit</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Tinjau surat keterangan izin/sakit siswa dan berikan persetujuan.</p>
                </div>
            </div>

            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 border border-white/25 text-xs font-bold self-start sm:self-auto">
                <i class="fa-solid fa-clock"></i>
                <span>{{ $countMenunggu }} Menunggu Verifikasi</span>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-amber-50 border border-amber-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-amber-700">Menunggu</p>
                <p class="text-2xl font-extrabold text-amber-900 mt-0.5">{{ $countMenunggu }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-500 text-white flex items-center justify-center text-lg"><i class="fa-solid fa-hourglass-half"></i></div>
        </div>
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-emerald-700">Disetujui</p>
                <p class="text-2xl font-extrabold text-emerald-900 mt-0.5">{{ $countDisetujui }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-lg"><i class="fa-solid fa-check"></i></div>
        </div>
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-rose-700">Ditolak</p>
                <p class="text-2xl font-extrabold text-rose-900 mt-0.5">{{ $countDitolak }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-rose-500 text-white flex items-center justify-center text-lg"><i class="fa-solid fa-xmark"></i></div>
        </div>
    </div>

    {{-- Filter & Search --}}
    <div class="panel-card">
        <form action="{{ route('verifikasi-izin.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-4">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Cari Siswa</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 text-sm"></i>
                    <input type="text" id="izin-search-input" placeholder="Ketik nama siswa atau NISN..." class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400">
                </div>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kelas</label>
                <select name="kelas_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm font-medium text-slate-800">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ $kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Verifikasi</label>
                <select name="status_verifikasi" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm font-medium text-slate-800">
                    <option value="all" {{ $status_verifikasi === 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="Menunggu" {{ $status_verifikasi === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Disetujui" {{ $status_verifikasi === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Ditolak" {{ $status_verifikasi === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm shadow-sm transition">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
            </div>
        </form>
    </div>

    @if($pengajuan->isEmpty())
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mx-auto mb-3"><i class="fa-solid fa-inbox"></i></div>
            <h3 class="text-lg font-bold text-slate-800">Belum Ada Pengajuan Izin / Sakit</h3>
            <p class="text-sm text-slate-500 mt-1">Pengajuan izin atau sakit siswa akan muncul di sini.</p>
        </div>
    @else
        <div class="panel-card p-0 overflow-hidden">
            <div class="overflow-x-auto max-h-[480px] overflow-y-auto custom-scrollbar">
                <table class="min-w-full border-collapse">
                    <thead class="sticky top-0 z-10 shadow-sm">
                        <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                            <th class="py-3.5 px-5 text-left font-bold">Tanggal</th>
                            <th class="py-3.5 px-5 text-left font-bold">Siswa</th>
                            <th class="py-3.5 px-5 text-left font-bold">Jenis</th>
                            <th class="py-3.5 px-5 text-center font-bold">Lampiran</th>
                            <th class="py-3.5 px-5 text-left font-bold">Verifikasi</th>
                            <th class="py-3.5 px-5 text-center font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @foreach($pengajuan as $item)
                            @php
                                $verif = $item->status_verifikasi ?? 'Menunggu';
                                $verifBadge = match ($verif) {
                                    'Disetujui' => 'bg-emerald-500 text-white',
                                    'Ditolak' => 'bg-rose-500 text-white',
                                    default => 'bg-amber-500 text-white',
                                };
                                $nama = $item->siswa->nama_siswa ?? '-';
                                $nisn = $item->siswa->nisn ?? '-';
                            @endphp
                            <tr class="izin-row hover:bg-sky-50/50 transition" data-search="{{ strtolower($nama . ' ' . $nisn) }}">
                                <td class="py-3.5 px-5 whitespace-nowrap font-medium text-slate-600">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3.5 px-5">
                                    <p class="font-bold text-slate-900">{{ $nama }}</p>
                                    <p class="text-xs text-slate-500">{{ $nisn }} &bull; {{ $item->kelas->nama_kelas ?? '-' }}</p>
                                </td>
                                <td class="py-3.5 px-5">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $item->status === 'Sakit' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-800' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    @if($item->attachment)
                                        <a href="{{ asset('storage/' . $item->attachment) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-bold">
                                            <i class="fa-solid fa-file-lines"></i> Lihat Surat
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $verifBadge }}">{{ $verif }}</span>
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <div class="inline-flex items-center gap-1.5">
                                        <form action="{{ route('verifikasi-izin.approve', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-xs font-bold transition">
                                                <i class="fa-solid fa-check mr-1"></i>Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('verifikasi-izin.reject', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold transition">
                                                <i class="fa-solid fa-xmark mr-1"></i>Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('izin-search-input');
        const rows = document.querySelectorAll('.izin-row');
        if (input) {
            input.addEventListener('input', () => {
                const q = input.value.trim().toLowerCase();
                rows.forEach(r => {
                    r.style.display = !q || r.dataset.search.includes(q) ? '' : 'none';
                });
            });
        }
    });
</script>
@endsection
