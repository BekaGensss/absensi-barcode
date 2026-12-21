@extends('layouts.app')

@section('title', 'Nilai & Sertifikat PKL — e-Prakerin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-certificate"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Penilaian &amp; Sertifikat PKL</h1>
                    <p class="text-sky-100 text-sm mt-1">Input nilai Sikap (30%), Kompetensi DUDI (50%), dan Jurnal Harian (20%) serta cetak Sertifikat PKL PDF.</p>
                </div>
            </div>
            <form method="GET" action="{{ route('prakerin.nilai') }}">
                <select name="scope" onchange="this.form.submit()" class="rounded-2xl px-4 py-2 text-xs font-extrabold text-sky-800 bg-white shadow-sm">
                    <option value="bimbingan" {{ $scope === 'bimbingan' ? 'selected' : '' }}>Siswa Bimbingan Saya</option>
                    <option value="semua" {{ $scope === 'semua' ? 'selected' : '' }}>Semua Siswa PKL</option>
                </select>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Siswa &amp; DUDI</th>
                        <th class="px-5 py-3.5">Sikap (30%)</th>
                        <th class="px-5 py-3.5">Kompetensi (50%)</th>
                        <th class="px-5 py-3.5">Jurnal Harian (20%)</th>
                        <th class="px-5 py-3.5 text-center">Nilai Akhir</th>
                        <th class="px-5 py-3.5 text-right">Aksi &amp; Sertifikat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($penempatans as $p)
                        @php $n = $p->nilai; @endphp
                        <tr class="hover:bg-sky-50/40">
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-slate-800">{{ $p->siswa?->nama_siswa }}</div>
                                <div class="text-xs text-sky-600 font-semibold">{{ $p->dudi?->nama_dudi }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->siswa?->kelas?->nama_kelas }} &bull; {{ $p->siswa?->nisn }}</div>
                            </td>
                            <td colspan="3" class="px-5 py-3.5">
                                <form id="nilaiForm{{ $p->id }}" action="{{ route('prakerin.nilai.simpan', $p->id) }}" method="POST" class="grid grid-cols-3 gap-2">
                                    @csrf
                                    <input type="number" name="nilai_sikap" value="{{ $n?->nilai_sikap ?? 85 }}" min="0" max="100" step="0.5" required class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold text-center bg-slate-50">
                                    <input type="number" name="nilai_kompetensi" value="{{ $n?->nilai_kompetensi ?? 88 }}" min="0" max="100" step="0.5" required class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold text-center bg-slate-50">
                                    <input type="number" name="nilai_laporan" value="{{ $n?->nilai_laporan ?? 86 }}" min="0" max="100" step="0.5" required class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold text-center bg-slate-50">
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                @if($n)
                                    <div class="text-base font-extrabold text-sky-700">{{ number_format($n->nilai_akhir, 1) }}</div>
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-extrabold">Predikat {{ $n->predikat }}</span>
                                @else
                                    <span class="text-xs text-slate-400">Belum Dinilai</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                <button type="submit" form="nilaiForm{{ $p->id }}" class="px-3.5 py-1.5 rounded-xl bg-sky-600 text-white text-xs font-bold hover:bg-sky-700">
                                    Simpan Nilai
                                </button>
                                @if($n)
                                    <a href="{{ route('prakerin.nilai.sertifikat', $p->id) }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-bold hover:bg-rose-100">
                                        Sertifikat PDF
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada peserta PKL yang dapat dinilai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
