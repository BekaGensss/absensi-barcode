@extends('layouts.app')

@section('title', 'Tambah Siswa')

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
        padding: 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }
</style>

<div class="max-w-3xl mx-auto space-y-6">

    {{-- Top Cheerful Hero --}}
    <div class="siswa-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Tambah Siswa Baru</h1>
                    <p class="text-sm text-sky-100 mt-0.5">QR Code presensi akan dibuat otomatis setelah data disimpan.</p>
                </div>
            </div>

            <a href="{{ route('siswa.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 text-white border border-white/30 text-sm font-semibold backdrop-blur-sm transition self-start sm:self-auto">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="panel-card">
        <form action="{{ route('siswa.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="nama_siswa" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Siswa</label>
                <div class="relative">
                    <i class="fas fa-user-circle absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                    <input
                        type="text"
                        name="nama_siswa"
                        id="nama_siswa"
                        value="{{ old('nama_siswa') }}"
                        placeholder="Masukkan nama lengkap siswa..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 focus:border-sky-400 transition @error('nama_siswa') border-rose-400 @enderror"
                        required
                    >
                </div>
                @error('nama_siswa')
                    <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nisn" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">NISN</label>
                <div class="relative">
                    <i class="fas fa-id-card absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                    <input
                        type="text"
                        name="nisn"
                        id="nisn"
                        value="{{ old('nisn') }}"
                        placeholder="Masukkan nomor NISN..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-mono font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 focus:border-sky-400 transition @error('nisn') border-rose-400 @enderror"
                        required
                    >
                </div>
                @error('nisn')
                    <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kelas_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kelas</label>
                <div class="relative">
                    <i class="fas fa-graduation-cap absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 pointer-events-none"></i>
                    <select
                        name="kelas_id"
                        id="kelas_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 cursor-pointer focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 focus:border-sky-400 transition @error('kelas_id') border-rose-400 @enderror"
                        required
                    >
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->id }}" {{ old('kelas_id') == $item->id ? 'selected' : '' }}>{{ $item->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                @error('kelas_id')
                    <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="foto" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pas Foto Siswa (Opsional)</label>
                <input type="file" name="foto" id="foto" accept="image/png,image/jpeg,image/webp"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                @error('foto')
                    <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-3 flex flex-col sm:flex-row items-center gap-3">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition inline-flex items-center justify-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Data</span>
                </button>
                <a href="{{ route('siswa.index') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm text-center transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
