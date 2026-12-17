@extends('layouts.app')

@section('title', 'Mata Pelajaran & Jadwal Mengajar')

@section('content')
<style>
    .jadwal-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
    }

    .panel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 20px 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }
</style>

@php
    $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
@endphp

<div class="max-w-7xl mx-auto space-y-6">
    <div class="jadwal-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Mata Pelajaran &amp; Jadwal</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Kelola daftar mata pelajaran dan jadwal mengajar guru per kelas.</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 border border-white/25 text-xs font-bold self-start sm:self-auto">
                <i class="fa-solid fa-calendar-week"></i>
                <span>{{ $mapels->count() }} Mapel &bull; {{ $jadwals->count() }} Jadwal</span>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kolom Kiri: Mata Pelajaran --}}
        <div class="panel-card lg:col-span-4 space-y-4">
            <h2 class="text-base font-extrabold text-slate-900">Mata Pelajaran</h2>
            <form action="{{ route('jadwal-mengajar.store-mapel') }}" method="POST" class="space-y-3">
                @csrf
                <input type="text" name="kode_mapel" placeholder="Kode (misal: MTK)" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm" required>
                <input type="text" name="nama_mapel" placeholder="Nama Mata Pelajaran" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm" required>
                <button type="submit" class="w-full px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white text-xs font-bold shadow-sm transition">
                    <i class="fas fa-plus mr-1"></i> Tambah Mapel
                </button>
            </form>

            <div class="space-y-2 max-h-64 overflow-y-auto pt-2 border-t border-slate-100">
                @forelse($mapels as $m)
                    <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-800 truncate">{{ $m->nama_mapel }}</p>
                            <p class="text-[11px] font-mono text-slate-500">{{ $m->kode_mapel }}</p>
                        </div>
                        <form action="{{ route('jadwal-mengajar.destroy-mapel', $m->id) }}" method="POST" onsubmit="return confirm('Hapus mata pelajaran ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-100 text-xs transition"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">Belum ada mata pelajaran.</p>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan: Tambah & Daftar Jadwal Mengajar --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="panel-card space-y-4">
                <h2 class="text-base font-extrabold text-slate-900">Tambah Jadwal Mengajar</h2>
                <form action="{{ route('jadwal-mengajar.store-jadwal') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 items-end">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Kelas</label>
                        <select name="kelas_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm" required>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Mata Pelajaran</label>
                        <select name="mata_pelajaran_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm" required>
                            @foreach($mapels as $m)
                                <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Guru Pengajar</label>
                        <select name="user_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm" required>
                            @foreach($gurus as $g)
                                <option value="{{ $g->id }}">{{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Hari</label>
                        <select name="hari" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm" required>
                            @foreach($hariList as $h)
                                <option value="{{ $h }}">{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Jam Mulai - Selesai</label>
                        <div class="flex items-center gap-1.5">
                            <input type="time" name="jam_mulai" value="07:00" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-2 py-2 text-xs" required>
                            <input type="time" name="jam_selesai" value="08:30" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-2 py-2 text-xs" required>
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="w-full px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 text-white text-xs font-bold shadow-sm transition">
                            <i class="fas fa-save mr-1"></i> Simpan Jadwal
                        </button>
                    </div>
                </form>
            </div>

            <div class="panel-card p-0 overflow-hidden">
                <div class="overflow-x-auto max-h-[420px] overflow-y-auto">
                    <table class="min-w-full border-collapse">
                        <thead class="sticky top-0 z-10 shadow-sm">
                            <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                                <th class="py-3.5 px-4 text-left font-bold">Hari &amp; Jam</th>
                                <th class="py-3.5 px-4 text-left font-bold">Kelas</th>
                                <th class="py-3.5 px-4 text-left font-bold">Mata Pelajaran</th>
                                <th class="py-3.5 px-4 text-left font-bold">Guru</th>
                                <th class="py-3.5 px-4 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse($jadwals as $j)
                                <tr class="hover:bg-sky-50/50 transition">
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="font-bold text-slate-900">{{ $j->hari }}</span>
                                        <span class="block text-xs text-slate-500">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</span>
                                    </td>
                                    <td class="py-3 px-4"><span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-bold">{{ $j->kelas->nama_kelas ?? '-' }}</span></td>
                                    <td class="py-3 px-4 font-semibold text-slate-800">{{ $j->mataPelajaran->nama_mapel ?? '-' }}</td>
                                    <td class="py-3 px-4 text-slate-700">{{ $j->guru->name ?? '-' }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <form action="{{ route('jadwal-mengajar.destroy-jadwal', $j->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold transition"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-xs text-slate-400">Belum ada jadwal mengajar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
