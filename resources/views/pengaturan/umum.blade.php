@extends('layouts.app')

@section('title', 'Pengaturan Umum')

@section('content')
<style>
    .setting-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .setting-hero::after {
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
        padding: 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }
</style>

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Top Cheerful Hero --}}
    <div class="setting-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Pengaturan Umum</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Kelola identitas sekolah dan jadwal jam presensi standar.</p>
                </div>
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Form Pengaturan --}}
        <div class="panel-card lg:col-span-8">
            <form action="{{ route('pengaturan-umum.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_sekolah" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Sekolah</label>
                    <div class="relative">
                        <i class="fas fa-building absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                        <input
                            type="text"
                            name="nama_sekolah"
                            id="nama_sekolah"
                            value="{{ old('nama_sekolah', $settings['nama_sekolah'] ?? '') }}"
                            placeholder="Contoh: SMAN 1 Nusantara"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition @error('nama_sekolah') border-rose-400 @enderror"
                            required
                        >
                    </div>
                    @error('nama_sekolah')
                        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="alamat_sekolah" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Sekolah (Opsional)</label>
                    <div class="relative">
                        <i class="fas fa-location-dot absolute left-3.5 top-3.5 text-sky-500"></i>
                        <textarea
                            name="alamat_sekolah"
                            id="alamat_sekolah"
                            rows="2"
                            placeholder="Masukkan alamat lengkap sekolah..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                        >{{ old('alamat_sekolah', $settings['alamat_sekolah'] ?? '') }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="jam_masuk" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Jam Masuk Standar</label>
                        <div class="relative">
                            <i class="fa-regular fa-clock absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-500"></i>
                            <input
                                type="time"
                                name="jam_masuk"
                                id="jam_masuk"
                                value="{{ old('jam_masuk', $settings['jam_masuk'] ?? '07:00') }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="jam_pulang" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Jam Pulang Standar</label>
                        <div class="relative">
                            <i class="fa-regular fa-clock absolute left-3.5 top-1/2 -translate-y-1/2 text-amber-500"></i>
                            <input
                                type="time"
                                name="jam_pulang"
                                id="jam_pulang"
                                value="{{ old('jam_pulang', $settings['jam_pulang'] ?? '15:00') }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                            >
                        </div>
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition inline-flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Info & Pintasan Cepat --}}
        <div class="panel-card lg:col-span-4 space-y-4">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-500">Pintasan Pengaturan</h2>
            <div class="space-y-2.5">
                <a href="{{ route('users.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-sky-50/70 hover:bg-sky-100/80 border border-sky-100 transition">
                    <span class="flex items-center gap-2.5 text-sm font-bold text-slate-800">
                        <i class="fa-solid fa-users-gear text-sky-600"></i> Kelola User &amp; Akses
                    </span>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-400"></i>
                </a>
                <a href="{{ route('tahun-ajaran.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-emerald-50/70 hover:bg-emerald-100/80 border border-emerald-100 transition">
                    <span class="flex items-center gap-2.5 text-sm font-bold text-slate-800">
                        <i class="fa-solid fa-calendar-days text-emerald-600"></i> Tahun Ajaran
                    </span>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-400"></i>
                </a>
                <a href="{{ route('pengumuman.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-amber-50/70 hover:bg-amber-100/80 border border-amber-100 transition">
                    <span class="flex items-center gap-2.5 text-sm font-bold text-slate-800">
                        <i class="fa-solid fa-bullhorn text-amber-600"></i> Pengumuman
                    </span>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-400"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
