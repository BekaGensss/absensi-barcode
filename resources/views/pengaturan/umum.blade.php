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
            <form action="{{ route('pengaturan-umum.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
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
                    <label for="keterangan_aplikasi" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Keterangan / Nama Sistem (Di Bawah Nama Sekolah)</label>
                    <div class="relative">
                        <i class="fas fa-tag absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                        <input
                            type="text"
                            name="keterangan_aplikasi"
                            id="keterangan_aplikasi"
                            value="{{ old('keterangan_aplikasi', $settings['keterangan_aplikasi'] ?? 'SISKO (Sistem Informasi Sekolah)') }}"
                            placeholder="Contoh: SISKO (Sistem Informasi Sekolah)"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition @error('keterangan_aplikasi') border-rose-400 @enderror"
                        >
                    </div>
                    @error('keterangan_aplikasi')
                        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="logo_sekolah" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Logo Sekolah (Opsional)</label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-3.5 rounded-xl border border-slate-200 bg-slate-50/70">
                        <div class="w-14 h-14 rounded-full flex items-center justify-center shrink-0 overflow-hidden shadow-sm">
                            <img src="{{ (!empty($settings['logo_sekolah']) && file_exists(public_path($settings['logo_sekolah']))) ? asset($settings['logo_sekolah']) : asset('images/logo-sekolah.jpg') }}" alt="Logo Sekolah" class="w-full h-full object-cover rounded-full">
                        </div>
                        <div class="flex-1 space-y-2">
                            <input type="file" name="logo_sekolah" id="logo_sekolah" accept="image/png,image/jpeg,image/webp,image/svg+xml"
                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200 cursor-pointer">
                            @if(!empty($settings['logo_sekolah']))
                                <label class="inline-flex items-center gap-2 text-xs text-rose-600 font-semibold cursor-pointer">
                                    <input type="checkbox" name="hapus_logo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    <span>Hapus logo kustom (gunakan ikon sekolah default)</span>
                                </label>
                            @endif
                        </div>
                    </div>
                    @error('logo_sekolah')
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

                <div class="pt-4 border-t border-slate-100 space-y-3">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-800">Saklar Menu Portal Murid (ON / OFF)</h3>
                        <p class="text-xs text-slate-500">Nonaktifkan menu jika konten belum boleh dibuka oleh murid. Saat OFF, murid akan melihat pesan bahwa konten belum dapat dibuka.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @php
                            $muridMenus = [
                                'absensi' => 'Absensi & Izin',
                                'ujian' => 'Ujian & CBT',
                                'tugas' => 'e-Tugas',
                                'prakerin' => 'e-Prakerin (PKL)',
                                'kelulusan' => 'Kelulusan & SKL',
                                'profil' => 'Profil Murid',
                            ];
                        @endphp
                        @foreach($muridMenus as $mKey => $mLabel)
                            @php $isMenuOn = ($settings['murid_menu_' . $mKey] ?? '1') === '1'; @endphp
                            <label class="flex items-center justify-between gap-2 p-3 rounded-xl border {{ $isMenuOn ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200' }} cursor-pointer">
                                <span class="text-xs font-bold text-slate-800">{{ $mLabel }}</span>
                                <input type="checkbox" name="murid_menu_{{ $mKey }}" value="1" {{ $isMenuOn ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-600">
                            </label>
                        @endforeach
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
