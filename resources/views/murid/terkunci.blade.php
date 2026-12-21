@extends('layouts.murid')

@section('title', $menuLabel . ' Belum Dibuka')

@section('content')
<div class="max-w-3xl mx-auto py-8">
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-8 sm:p-10 text-center space-y-4">
        <div class="w-16 h-16 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mx-auto">
            <i class="fas fa-lock"></i>
        </div>
        <h1 class="font-display text-xl sm:text-2xl font-extrabold text-slate-900">{{ $menuLabel }} Belum Dapat Dibuka</h1>
        <p class="text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
            Maaf, konten ini belum dapat dibuka saat ini. Silakan tunggu informasi selanjutnya dari pihak sekolah atau wali kelas Anda.
        </p>
        <div class="pt-2">
            <a href="{{ route('murid.dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-xs shadow-md hover:opacity-95 transition">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard Murid
            </a>
        </div>
    </div>
</div>
@endsection
