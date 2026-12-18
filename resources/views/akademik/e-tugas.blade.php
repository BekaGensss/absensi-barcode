@extends('layouts.app')

@section('title', 'e-Tugas Siswa')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Daftar &amp; Buat e-Tugas</h1>
                    <p class="text-sky-100 text-sm mt-1">Buat tugas kelas dan bagikan link pengumpulan ke murid; soal &amp; penilaian dipisah rapi di sub-menu.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('akademik.e-tugas.soal') }}" class="px-4 py-2.5 rounded-2xl bg-white/20 hover:bg-white/30 text-white text-xs font-bold whitespace-nowrap transition">
                    <i class="fas fa-list-check mr-1.5"></i> Kelola Soal Tugas
                </a>
                <a href="{{ route('akademik.e-tugas.penilaian') }}" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 hover:bg-sky-50 text-xs font-extrabold whitespace-nowrap shadow-sm transition">
                    <i class="fas fa-check-to-slot mr-1.5"></i> Pengumpulan &amp; Nilai
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif

    <!-- Filter Kelas & Mapel -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5">
        <form method="GET" action="{{ route('akademik.e-tugas') }}" class="flex flex-wrap items-center gap-3">
            <select name="kelas_id" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 font-semibold">
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ (string)$kelasId === (string)$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="mata_pelajaran_id" onchange="this.form.submit()" class="flex-1 min-w-[200px] rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 font-semibold">
                <option value="">Semua Mata Pelajaran</option>
                @foreach($mapelList as $m)
                    <option value="{{ $m->id }}" {{ (string)$mapelId === (string)$m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Kiri: Buat Tugas Baru -->
        <div class="lg:col-span-5 h-full bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-800">Buat Tugas Baru</h2>
            <form action="{{ route('akademik.e-tugas.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Kelas</label>
                        <select name="kelas_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold bg-slate-50">
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}" {{ (string)$kelasId === (string)$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Mata Pelajaran</label>
                        <select name="mata_pelajaran_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold bg-slate-50">
                            @foreach($mapelList as $m)
                                <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Judul Tugas</label>
                    <input type="text" name="judul" required placeholder="Contoh: Latihan CRUD Laravel" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Instruksi Tugas</label>
                    <textarea name="deskripsi" rows="3" placeholder="Tulis instruksi tugas untuk siswa..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs bg-slate-50"></textarea>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase mb-1">Batas Kumpul (Deadline)</label>
                    <input type="date" name="deadline" value="{{ date('Y-m-d', strtotime('+3 days')) }}" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm shadow-md">
                    + Simpan Tugas
                </button>
            </form>
        </div>

        <!-- Kanan: Daftar Tugas & Link Murid -->
        <div class="lg:col-span-7 h-full bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-lg font-extrabold text-slate-800">Daftar Tugas ({{ $tugasList->count() }})</h2>
            </div>

            <div class="space-y-3 max-h-[480px] overflow-y-auto pr-1">
                @forelse($tugasList as $tg)
                    <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <div class="font-extrabold text-slate-800 text-sm">{{ $tg->judul }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    {{ $tg->kelas?->nama_kelas }} &bull; {{ $tg->mataPelajaran?->nama_mapel }}
                                    @if($tg->deadline) &bull; Batas: {{ $tg->deadline->format('d M Y') }} @endif
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-100 text-sky-700 whitespace-nowrap">
                                {{ $tg->nilai_list_count }} Data Nilai
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-200/70">
                            <button type="button" onclick="navigator.clipboard.writeText('{{ route('akademik.e-tugas.portal', $tg->id) }}'); this.textContent='Tersalin!';"
                                class="inline-flex items-center px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-700 hover:bg-emerald-200 text-xs font-bold whitespace-nowrap">
                                <i class="fas fa-link mr-1"></i> Salin Link Murid
                            </button>
                            <a href="{{ route('akademik.e-tugas.portal', $tg->id) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-sky-100 text-sky-700 hover:bg-sky-200 text-xs font-bold whitespace-nowrap">
                                Buka Portal
                            </a>
                            <a href="{{ route('akademik.e-tugas.soal', ['tugas_id' => $tg->id]) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-indigo-100 text-indigo-700 hover:bg-indigo-200 text-xs font-bold whitespace-nowrap">
                                Soal Tugas
                            </a>
                            <a href="{{ route('akademik.e-tugas.penilaian', ['tugas_id' => $tg->id]) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-amber-100 text-amber-800 hover:bg-amber-200 text-xs font-bold whitespace-nowrap">
                                Pengumpulan &amp; Nilai
                            </a>
                            <form action="{{ route('akademik.e-tugas.destroy', $tg) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')" class="ml-auto">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-bold whitespace-nowrap">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-sm text-slate-400">Belum ada tugas untuk kelas ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
