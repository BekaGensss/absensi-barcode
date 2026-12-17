@extends('layouts.app')

@section('title', 'Edit Pengumuman')

@section('content')
<style>
    .pengumuman-hero {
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
        padding: 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }
</style>

<div class="max-w-3xl mx-auto space-y-6">
    <div class="pengumuman-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Edit Pengumuman</h1>
                    <p class="text-sm text-sky-100 mt-0.5">{{ $pengumuman->judul }}</p>
                </div>
            </div>
            <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 text-white border border-white/30 text-sm font-semibold transition self-start sm:self-auto">
                <i class="fas fa-arrow-left"></i> <span>Kembali</span>
            </a>
        </div>
    </div>

    <div class="panel-card">
        <form action="{{ route('pengumuman.update', $pengumuman->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="judul" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Judul Pengumuman</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul', $pengumuman->judul) }}" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400" required>
                @error('judul') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="isi" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Isi Pengumuman</label>
                <textarea name="isi" id="isi" rows="5" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400" required>{{ old('isi', $pengumuman->isi) }}</textarea>
                @error('isi') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-3 p-3.5 rounded-xl bg-sky-50/70 border border-sky-200 cursor-pointer">
                <input type="checkbox" name="is_active" id="is_active" {{ $pengumuman->is_active ? 'checked' : '' }} class="h-4 w-4 text-sky-600 rounded focus:ring-sky-500">
                <div>
                    <span class="block text-sm font-bold text-slate-800">Aktifkan Pengumuman</span>
                    <span class="block text-xs text-slate-500">Jika aktif, pengumuman langsung tampil di Welcome, Dashboard, &amp; Portal Siswa.</span>
                </div>
            </label>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> <span>Perbarui Data</span>
                </button>
                <a href="{{ route('pengumuman.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
