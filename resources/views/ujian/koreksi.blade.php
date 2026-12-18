@extends('layouts.app')

@section('title', 'Koreksi & Nilai Ujian')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                <i class="fas fa-award"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Koreksi &amp; Nilai Ujian (CBT)</h1>
                <p class="text-sky-100 text-sm mt-1">Nilai Pilihan Ganda otomatis dihitung; koreksi soal Esai untuk mendapatkan Nilai Akhir.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5">
        <form method="GET" action="{{ route('ujian.koreksi') }}" class="flex flex-col sm:flex-row gap-3 items-center">
            <label class="text-xs font-bold text-slate-500 uppercase shrink-0">Pilih Jadwal:</label>
            <select name="jadwal_ujian_id" onchange="this.form.submit()" class="flex-1 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 font-semibold">
                @foreach($jadwals as $j)
                    <option value="{{ $j->id }}" {{ (string)$jadwalId === (string)$j->id ? 'selected' : '' }}>
                        {{ $j->mataPelajaran?->nama_mapel }} — {{ $j->kelas?->nama_kelas }} ({{ $j->tanggal->format('d M Y') }} &bull; {{ $j->sesis_count ?? 0 }} Sesi)
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Peserta</th>
                        <th class="px-5 py-3.5">Pindah Tab</th>
                        <th class="px-5 py-3.5">Nilai PG</th>
                        <th class="px-5 py-3.5">Nilai Esai</th>
                        <th class="px-5 py-3.5">Nilai Akhir</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($sesis as $s)
                        <tr class="hover:bg-sky-50/40">
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-slate-800">{{ $s->peserta?->siswa?->nama_siswa }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $s->peserta?->nomor_peserta }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold whitespace-nowrap {{ $s->tab_switch_count > 0 ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $s->tab_switch_count }}x
                                </span>
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-slate-700 whitespace-nowrap">{{ formatNilai($s->nilai_pg) }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-700 whitespace-nowrap">{{ formatNilai($s->nilai_esai) }}</td>
                            <td class="px-5 py-3.5 font-extrabold text-sky-700 text-base whitespace-nowrap">{{ formatNilai($s->nilai_akhir) }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap {{ $s->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : ($s->status === 'Menunggu Koreksi' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-700') }}">
                                    {{ $s->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('ujian.koreksi.show', $s) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-sky-600 text-white text-xs font-bold hover:bg-sky-700 whitespace-nowrap">
                                    Lihat / Koreksi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada siswa yang mengikuti CBT pada jadwal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
