@extends('layouts.app')

@section('title', 'Berita Acara Ujian')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                <i class="fas fa-file-signature"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Berita Acara Pelaksanaan Ujian</h1>
                <p class="text-sky-100 text-sm mt-1">Pilih jadwal ujian untuk mencatat kehadiran ruang, mengisi catatan kejadian, dan mencetak berita acara.</p>
            </div>
        </div>
    </div>

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal &amp; Jam</th>
                        <th class="px-5 py-3.5">Mapel &amp; Kelas</th>
                        <th class="px-5 py-3.5">Ruang &amp; Pengawas</th>
                        <th class="px-5 py-3.5">Status Berita Acara</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($jadwals as $j)
                        <tr class="hover:bg-sky-50/40">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $j->tanggal->format('d M Y') }}</div>
                                <div class="text-xs text-slate-500">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-slate-800">{{ $j->mataPelajaran?->nama_mapel }}</div>
                                <div class="text-xs text-sky-600 font-semibold">{{ $j->kelas?->nama_kelas }} &bull; {{ $j->periode?->nama_periode }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <div class="font-bold text-slate-700">{{ $j->ruang?->kode_ruang }} - {{ $j->ruang?->nama_ruang }}</div>
                                <div class="text-slate-500">{{ $j->pengawas?->name }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($j->beritaAcara?->status === 'Final')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 whitespace-nowrap">Final (Disahkan)</span>
                                @elseif($j->beritaAcara)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 whitespace-nowrap">Draft</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500 whitespace-nowrap">Belum Diisi</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('ujian.berita-acara.show', $j) }}" class="px-3.5 py-1.5 rounded-xl bg-sky-600 text-white text-xs font-bold hover:bg-sky-700">Kelola</a>
                                    @if($j->beritaAcara)
                                        <a href="{{ route('ujian.berita-acara.cetak', $j) }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200">Cetak</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada jadwal ujian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
