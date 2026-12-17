@extends('layouts.app')

@section('title', 'Atur Pengajar Kelas')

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
        padding: 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }
</style>

<div class="max-w-3xl mx-auto space-y-6">

    <div class="wali-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Atur Pengajar Kelas</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Tentukan Wali Kelas Pengajar dan daftar Guru Pengajar untuk suatu kelas.</p>
                </div>
            </div>

            <a href="{{ route('wali-kelas.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 text-white border border-white/30 text-sm font-semibold backdrop-blur-sm transition self-start sm:self-auto">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </div>

    <div class="panel-card">
        <form action="{{ route('wali-kelas.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="kelas_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Kelas</label>
                <div class="relative">
                    <i class="fas fa-school absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 pointer-events-none"></i>
                    <select
                        name="kelas_id"
                        id="kelas_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 cursor-pointer focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition @error('kelas_id') border-rose-400 @enderror"
                        required
                    >
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $item)
                            <option value="{{ $item->id }}" {{ old('kelas_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelas }} ({{ $item->waliKelas ? 'Wali: ' . $item->waliKelas->name : 'Belum ada wali' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('kelas_id')
                    <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="wali_kelas_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Wali Kelas Pengajar</label>
                <div class="relative">
                    <i class="fas fa-chalkboard-teacher absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 pointer-events-none"></i>
                    <select
                        name="wali_kelas_id"
                        id="wali_kelas_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 cursor-pointer focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition @error('wali_kelas_id') border-rose-400 @enderror"
                    >
                        <option value="">-- Pilih Wali Kelas --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('wali_kelas_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->role === 'wali_kelas' ? 'Wali Kelas' : 'Guru' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('wali_kelas_id')
                    <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Guru Pengajar (Bisa pilih lebih dari 1)</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-60 overflow-y-auto p-3 rounded-xl bg-slate-50 border border-slate-200">
                    @foreach($users as $user)
                        <label class="flex items-center gap-3 p-2.5 rounded-xl bg-white border border-slate-200 hover:border-sky-300 cursor-pointer transition">
                            <input
                                type="checkbox"
                                name="guru_pengajar_ids[]"
                                value="{{ $user->id }}"
                                {{ in_array($user->id, old('guru_pengajar_ids', [])) ? 'checked' : '' }}
                                class="rounded text-sky-600 focus:ring-sky-500"
                            >
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-800 truncate">{{ $user->name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $user->role === 'wali_kelas' ? 'Wali Kelas' : 'Guru' }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="pt-3 flex flex-col sm:flex-row items-center gap-3">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition inline-flex items-center justify-center gap-2">
                    <i class="fas fa-check"></i>
                    <span>Simpan Pengajar</span>
                </button>
                <a href="{{ route('wali-kelas.index') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm text-center transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
