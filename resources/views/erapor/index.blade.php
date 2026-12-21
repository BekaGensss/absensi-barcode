@extends('layouts.app')

@section('title', 'e-Rapor & Nilai Akhir')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Hero -->
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">e-Rapor &amp; Nilai Akhir</h1>
                    <p class="text-sky-100 text-sm mt-1">
                        Gabungkan {{ $weights['kehadiran']['label'] }} ({{ formatNilai($weights['kehadiran']['pct']) }}%), {{ $weights['tugas']['label'] }} ({{ formatNilai($weights['tugas']['pct']) }}%), {{ $weights['uts']['label'] }} ({{ formatNilai($weights['uts']['pct']) }}%), &amp; {{ $weights['uas']['label'] }} ({{ formatNilai($weights['uas']['pct']) }}%) otomatis.
                    </p>
                </div>
            </div>
            @if($tahunAjaranAktif)
                <div class="bg-white/15 backdrop-blur-md border border-white/30 rounded-2xl px-4 py-2.5 text-sm font-bold whitespace-nowrap">
                    TA {{ $tahunAjaranAktif->tahun_mulai }}/{{ $tahunAjaranAktif->tahun_selesai }}
                </div>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <!-- Filter & Tarik Nilai CBT -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form method="GET" action="{{ route('erapor.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <select name="kelas_id" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 font-semibold">
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ (string)$kelasId === (string)$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="mata_pelajaran_id" onchange="this.form.submit()" class="flex-1 min-w-[220px] rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 font-semibold">
                @foreach($mapelList as $m)
                    <option value="{{ $m->id }}" {{ (string)$mapelId === (string)$m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                @endforeach
            </select>
        </form>

        @if($kelasId && $mapelId)
            <form action="{{ route('erapor.tarik-ujian') }}" method="POST">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                <input type="hidden" name="mata_pelajaran_id" value="{{ $mapelId }}">
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-100 text-amber-800 hover:bg-amber-200 text-xs font-extrabold whitespace-nowrap transition">
                    <i class="fas fa-bolt"></i> Tarik Kehadiran, e-Tugas &amp; CBT
                </button>
            </form>
        @endif
    </div>

    <!-- Form Input & Rekap Nilai e-Rapor -->
    @if($kelasId && $mapelId)
        <form action="{{ route('erapor.simpan') }}" method="POST" class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
            <input type="hidden" name="mata_pelajaran_id" value="{{ $mapelId }}">

            <div class="overflow-x-auto max-h-[560px] overflow-y-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 sticky top-0 text-xs font-bold text-slate-500 uppercase z-10">
                        <tr>
                            <th class="px-4 py-3.5">Siswa</th>
                            <th class="px-3 py-3.5">{{ $weights['kehadiran']['label'] }} ({{ formatNilai($weights['kehadiran']['pct']) }}%)</th>
                            <th class="px-3 py-3.5">{{ $weights['tugas']['label'] }} ({{ formatNilai($weights['tugas']['pct']) }}%)</th>
                            <th class="px-3 py-3.5">{{ $weights['uts']['label'] }} ({{ formatNilai($weights['uts']['pct']) }}%)</th>
                            <th class="px-3 py-3.5">{{ $weights['uas']['label'] }} ({{ formatNilai($weights['uas']['pct']) }}%)</th>
                            <th class="px-4 py-3.5">Nilai Akhir</th>
                            <th class="px-4 py-3.5">Predikat</th>
                            <th class="px-4 py-3.5">Catatan</th>
                            <th class="px-4 py-3.5 text-right">Rapor PDF</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($siswas as $s)
                            @php $nr = $nilaiMap->get($s->id); @endphp
                            <tr class="hover:bg-sky-50/40">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-800">{{ $s->nama_siswa }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ $s->nisn }}</div>
                                </td>
                                <td class="px-3 py-3">
                                    <input type="number" name="nilai_kehadiran[{{ $s->id }}]" value="{{ formatNilai($nr?->nilai_kehadiran ?? 100) }}" min="0" max="100" step="0.5"
                                        class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold bg-slate-50">
                                </td>
                                <td class="px-3 py-3">
                                    <input type="number" name="nilai_tugas[{{ $s->id }}]" value="{{ formatNilai($nr?->nilai_tugas ?? 0) }}" min="0" max="100" step="0.5"
                                        class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold bg-slate-50">
                                </td>
                                <td class="px-3 py-3">
                                    <input type="number" name="nilai_uts[{{ $s->id }}]" value="{{ formatNilai($nr?->nilai_uts ?? 0) }}" min="0" max="100" step="0.5"
                                        class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold bg-slate-50">
                                </td>
                                <td class="px-3 py-3">
                                    <input type="number" name="nilai_uas[{{ $s->id }}]" value="{{ formatNilai($nr?->nilai_uas ?? 0) }}" min="0" max="100" step="0.5"
                                        class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold bg-slate-50">
                                </td>
                                <td class="px-4 py-3 font-extrabold text-sky-700 text-base whitespace-nowrap">
                                    {{ $nr ? formatNilai($nr->nilai_akhir) : '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($nr)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold {{ $nr->predikat === 'A' ? 'bg-emerald-100 text-emerald-700' : ($nr->predikat === 'B' ? 'bg-sky-100 text-sky-700' : ($nr->predikat === 'C' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-700')) }}">
                                            {{ $nr->predikat }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <textarea name="catatan_guru[{{ $s->id }}]" rows="2" placeholder="Tulis catatan wali kelas / guru..."
                                        class="w-full min-w-[240px] rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none leading-relaxed">{{ $nr?->catatan_guru }}</textarea>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('erapor.cetak', [$s->id, 'mode' => 'view']) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-sky-500 hover:bg-sky-600 text-white text-xs font-bold whitespace-nowrap transition">
                                        <i class="fas fa-eye"></i> Lihat PDF
                                    </a>
                                    <a href="{{ route('erapor.cetak', $s->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold whitespace-nowrap transition">
                                        <i class="fas fa-download"></i> Unduh
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-10 text-center text-slate-400">Belum ada siswa di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($siswas->isNotEmpty())
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-md hover:opacity-95 transition">
                        <i class="fas fa-save mr-1.5"></i> Simpan Nilai e-Rapor
                    </button>
                </div>
            @endif
        </form>
    @endif
</div>
@endsection
