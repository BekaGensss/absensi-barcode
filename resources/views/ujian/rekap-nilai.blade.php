@extends('layouts.app')

@section('title', 'Rekap Nilai Ujian')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Hero Banner -->
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-chart-column"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Rekap Nilai Ujian</h1>
                    <p class="text-sky-100 text-sm mt-1">Rekapitulasi nilai PG, Esai, dan Nilai Akhir peserta beserta ekspor Excel, CSV, dan PDF.</p>
                </div>
            </div>

            @php $qParams = request()->only(['periode_ujian_id', 'kelas_id', 'jadwal_ujian_id', 'search']); @endphp
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('ujian.rekap-nilai.excel', $qParams) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-extrabold shadow-sm whitespace-nowrap transition">
                    <i class="fas fa-file-excel"></i> Export Excel (.xlsx)
                </a>
                <a href="{{ route('ujian.rekap-nilai.csv', $qParams) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white/20 hover:bg-white/30 backdrop-blur-sm border border-white/30 text-white text-xs font-extrabold whitespace-nowrap transition">
                    <i class="fas fa-file-csv"></i> Export CSV
                </a>
                <a href="{{ route('ujian.rekap-nilai.pdf', $qParams) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white text-xs font-extrabold shadow-sm whitespace-nowrap transition">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white/95 rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase">Total Hasil</div>
            <div class="text-2xl font-black text-slate-800 mt-1">{{ $sesis->count() }}</div>
        </div>
        <div class="bg-sky-50/90 rounded-2xl p-4 border border-sky-100 shadow-sm">
            <div class="text-xs font-bold text-sky-600 uppercase">Rata-Rata Nilai</div>
            <div class="text-2xl font-black text-sky-700 mt-1">{{ $rataRata }}</div>
        </div>
        <div class="bg-emerald-50/90 rounded-2xl p-4 border border-emerald-100 shadow-sm">
            <div class="text-xs font-bold text-emerald-600 uppercase">Nilai Tertinggi</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $tertinggi }}</div>
        </div>
        <div class="bg-amber-50/90 rounded-2xl p-4 border border-amber-100 shadow-sm">
            <div class="text-xs font-bold text-amber-600 uppercase">Nilai Terendah</div>
            <div class="text-2xl font-black text-amber-700 mt-1">{{ $terendah }}</div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5">
        <form method="GET" action="{{ route('ujian.rekap-nilai') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NISN, no peserta..."
                class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white outline-none">
            <select name="periode_ujian_id" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                <option value="">Semua Periode</option>
                @foreach($periodes as $p)
                    <option value="{{ $p->id }}" {{ (string)request('periode_ujian_id') === (string)$p->id ? 'selected' : '' }}>{{ $p->nama_periode }}</option>
                @endforeach
            </select>
            <select name="kelas_id" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                <option value="">Semua Kelas</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ (string)request('kelas_id') === (string)$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="jadwal_ujian_id" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                <option value="">Semua Mapel / Jadwal</option>
                @foreach($jadwals as $j)
                    <option value="{{ $j->id }}" {{ (string)request('jadwal_ujian_id') === (string)$j->id ? 'selected' : '' }}>{{ $j->mataPelajaran?->nama_mapel }} ({{ $j->kelas?->nama_kelas }})</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm py-2.5">
                    Filter
                </button>
                <a href="{{ route('ujian.rekap-nilai') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 font-bold text-sm hover:bg-slate-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Rekap Nilai -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto max-h-[560px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 sticky top-0 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">No. Peserta</th>
                        <th class="px-5 py-3.5">Siswa</th>
                        <th class="px-5 py-3.5">Kelas</th>
                        <th class="px-5 py-3.5">Mata Pelajaran</th>
                        <th class="px-5 py-3.5">PG</th>
                        <th class="px-5 py-3.5">Esai</th>
                        <th class="px-5 py-3.5">Nilai Akhir</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($sesis as $s)
                        <tr class="hover:bg-sky-50/40">
                            <td class="px-5 py-3.5 font-mono font-bold text-sky-700 whitespace-nowrap">{{ $s->peserta?->nomor_peserta }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-slate-800">{{ $s->peserta?->siswa?->nama_siswa }}</div>
                                <div class="text-xs text-slate-400">NISN: {{ $s->peserta?->siswa?->nisn }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-slate-700 whitespace-nowrap">{{ $s->jadwal?->kelas?->nama_kelas }}</td>
                            <td class="px-5 py-3.5 text-xs font-bold text-slate-800">{{ $s->jadwal?->mataPelajaran?->nama_mapel }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-700 whitespace-nowrap">{{ formatNilai($s->nilai_pg) }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-700 whitespace-nowrap">{{ formatNilai($s->nilai_esai) }}</td>
                            <td class="px-5 py-3.5 font-extrabold text-sky-700 text-base whitespace-nowrap">{{ formatNilai($s->nilai_akhir) }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap {{ $s->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : ($s->status === 'Menunggu Koreksi' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-700') }}">
                                    {{ $s->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-slate-400">Belum ada data nilai ujian yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
