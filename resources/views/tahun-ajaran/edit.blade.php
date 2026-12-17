@extends('layouts.app')

@section('title', 'Edit Tahun Ajaran')

@section('content')
<style>
    .ta-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .ta-hero::after {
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

    <div class="ta-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Edit Tahun Ajaran</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Periode: <span class="font-bold text-white">{{ $tahunAjaran->tahun_mulai }} / {{ $tahunAjaran->tahun_selesai }}</span></p>
                </div>
            </div>

            <a href="{{ route('tahun-ajaran.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 text-white border border-white/30 text-sm font-semibold backdrop-blur-sm transition self-start sm:self-auto">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <div class="panel-card">
        <form action="{{ route('tahun-ajaran.update', $tahunAjaran->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="tahun_mulai" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tahun Mulai</label>
                    <div class="relative">
                        <i class="fas fa-calendar-alt absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                        <input
                            type="number"
                            name="tahun_mulai"
                            id="tahun_mulai"
                            value="{{ old('tahun_mulai', $tahunAjaran->tahun_mulai) }}"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition @error('tahun_mulai') border-rose-400 @enderror"
                            required
                        >
                    </div>
                    @error('tahun_mulai')
                        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tahun_selesai" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tahun Selesai</label>
                    <div class="relative">
                        <i class="fas fa-calendar-alt absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                        <input
                            type="number"
                            name="tahun_selesai"
                            id="tahun_selesai"
                            value="{{ old('tahun_selesai', $tahunAjaran->tahun_selesai) }}"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition @error('tahun_selesai') border-rose-400 @enderror"
                            required
                        >
                    </div>
                    @error('tahun_selesai')
                        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <label class="flex items-center gap-3 p-3.5 rounded-xl bg-sky-50/70 border border-sky-200 cursor-pointer">
                <input type="checkbox" name="is_active" id="is_active" {{ $tahunAjaran->is_active ? 'checked' : '' }} class="h-4 w-4 text-sky-600 rounded focus:ring-sky-500">
                <div>
                    <span class="block text-sm font-bold text-slate-800">Jadikan Tahun Ajaran Aktif</span>
                    <span class="block text-xs text-slate-500">Tahun ajaran lain akan otomatis dinonaktifkan jika opsi ini dicentang.</span>
                </div>
            </label>

            <div class="pt-3 flex flex-col sm:flex-row items-center gap-3">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition inline-flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Perbarui Data</span>
                </button>
                <a href="{{ route('tahun-ajaran.index') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm text-center transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
