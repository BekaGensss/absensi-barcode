@extends('layouts.murid')

@section('title', 'e-Tugas Murid')

@section('content')
<div class="max-w-6xl mx-auto space-y-5">
    <div class="rounded-3xl bg-gradient-to-r from-indigo-500 via-sky-500 to-cyan-500 p-6 text-white shadow-lg shadow-sky-500/20">
        <h1 class="font-display text-2xl font-extrabold">Daftar e-Tugas</h1>
        <p class="text-sky-100 text-xs mt-1">Kerjakan dan kumpulkan tugas kelas {{ $siswa->kelas?->nama_kelas }} langsung dari Portal Murid.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($tugasList as $t)
            @php
                $sub = $submissionMap->get($t->id);
            @endphp
            <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-[11px] font-extrabold">{{ $t->mataPelajaran?->nama_mapel ?? 'Mapel' }}</span>
                        @if($sub)
                            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-extrabold">Sudah Dikumpulkan</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 text-[11px] font-extrabold">Belum Dikumpulkan</span>
                        @endif
                    </div>
                    <h2 class="font-display text-base font-extrabold text-slate-900 mt-2.5">{{ $t->judul }}</h2>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $t->deskripsi ?: 'Tidak ada catatan tambahan.' }}</p>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                    <span class="text-slate-400 font-semibold">
                        Batas: {{ $t->deadline ? formatTanggalId($t->deadline) : 'Tanpa batas' }}
                    </span>
                    <a href="{{ route('akademik.e-tugas.portal', $t->id) }}" class="px-4 py-2 rounded-xl bg-sky-600 text-white font-extrabold hover:bg-sky-700 transition">
                        {{ $sub ? 'Lihat Tugas' : 'Kerjakan / Kumpulkan' }}
                    </a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 bg-white/95 rounded-3xl border border-slate-100 p-8 text-center text-xs text-slate-500">
                Belum ada e-Tugas yang diberikan untuk kelas Anda.
            </div>
        @endforelse
    </div>
</div>
@endsection
