@extends('layouts.app')

@section('title', 'Data Alumni')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-indigo-600 via-blue-600 to-sky-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-box-archive"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Data Alumni (Per Tahun Lulus)</h1>
                    <p class="text-sky-100 text-sm mt-1">Arsip lulusan berdasarkan angkatan/tahun lulus. Data SKL &amp; QR verifikasi HRD tetap tersimpan meski siswa baru sudah masuk.</p>
                </div>
            </div>
            <a href="{{ route('kelulusan.index') }}" class="px-4 py-2.5 rounded-2xl bg-white text-indigo-700 font-extrabold text-xs whitespace-nowrap shadow-sm self-start lg:self-center">
                <i class="fas fa-arrow-left mr-1.5"></i> Ke Data Kelulusan Aktif
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-4 sm:p-5">
        <form method="GET" action="{{ route('kelulusan.alumni') }}" class="flex flex-wrap items-center gap-2.5">
            <select name="tahun_lulus" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700">
                <option value="">Semua Tahun Lulus</option>
                @foreach($tahunList as $thn)
                    <option value="{{ $thn }}" {{ (string) $tahunFilter === (string) $thn ? 'selected' : '' }}>Angkatan {{ $thn }}</option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NISN, atau jurusan..."
                class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-700 w-64">
            <button type="submit" class="px-4 py-2 rounded-xl bg-sky-600 text-white text-xs font-bold">Cari</button>
        </form>
    </div>

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3.5">Alumni</th>
                        <th class="px-4 py-3.5">Tahun Lulus</th>
                        <th class="px-4 py-3.5">Kelas Terakhir &amp; Jurusan</th>
                        <th class="px-4 py-3.5">Nomor SKL &amp; Nilai</th>
                        <th class="px-4 py-3.5 text-right">Arsip SKL &amp; Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($alumnis as $a)
                        @php $kl = $kelulusanMap->get($a->id); @endphp
                        <tr class="hover:bg-sky-50/40">
                            <td class="px-4 py-3">
                                <div class="font-extrabold text-slate-800">{{ $a->nama_siswa }}</div>
                                <div class="text-[11px] font-mono text-slate-400">NISN: {{ $a->nisn }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 font-extrabold">Angkatan {{ $a->tahun_lulus ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-700">{{ $a->kelas_terakhir ?: 'Kelas XII' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $a->program_keahlian ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-mono font-bold text-slate-700">{{ $kl?->nomor_skl ?? '-' }}</div>
                                <div class="text-[11px] text-sky-700 font-bold">Rata-rata: {{ $kl ? formatNilai($kl->nilai_rata_rapor) : '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                                @if($kl)
                                    <a href="{{ route('kelulusan.verifikasi-skl', $kl->id) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 font-bold hover:bg-emerald-100">
                                        <i class="fas fa-qrcode"></i> Verifikasi HRD
                                    </a>
                                @endif
                                <a href="{{ route('kelulusan.skl', [$a->id, 'mode' => 'view']) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 font-bold hover:bg-indigo-100">
                                    <i class="fas fa-eye"></i> Lihat SKL
                                </a>
                                <a href="{{ route('kelulusan.skl', $a->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 font-bold hover:bg-rose-100">
                                    <i class="fas fa-file-pdf"></i> Unduh
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400 font-semibold">
                                Belum ada alumni yang diarsipkan. Gunakan tombol <strong>Arsipkan ke Alumni</strong> di halaman Data Kelulusan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($alumnis->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 flex justify-center">
                @include('components.compact-pagination', ['paginator' => $alumnis])
            </div>
        @endif
    </div>
</div>
@endsection
