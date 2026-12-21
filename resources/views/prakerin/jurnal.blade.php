@extends('layouts.app')

@section('title', 'Jurnal & Absen PKL — e-Prakerin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Jurnal &amp; Absen Harian PKL</h1>
                    <p class="text-sky-100 text-sm mt-1">Verifikasi jurnal satu per satu dengan komentar lengkap, atau ACC semua jurnal menunggu dalam 1 klik.</p>
                </div>
            </div>
            <a href="{{ route('prakerin.siswa.portal') }}" target="_blank" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                <i class="fas fa-external-link-alt mr-1.5"></i> Buka Portal Jurnal Siswa
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form method="GET" action="{{ route('prakerin.jurnal') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
            <select name="scope" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold bg-slate-50">
                <option value="bimbingan" {{ $scope === 'bimbingan' ? 'selected' : '' }}>Siswa Bimbingan Saya</option>
                <option value="semua" {{ $scope === 'semua' ? 'selected' : '' }}>Semua Siswa PKL</option>
            </select>
            <select name="penempatan_id" onchange="this.form.submit()" class="flex-1 min-w-[220px] rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold bg-slate-50">
                <option value="">Semua Siswa PKL</option>
                @foreach($penempatans as $pn)
                    <option value="{{ $pn->id }}" {{ (string)$penempatanId === (string)$pn->id ? 'selected' : '' }}>
                        {{ $pn->siswa?->nama_siswa }} — {{ $pn->dudi?->nama_dudi }}
                    </option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold bg-slate-50">
                <option value="">Semua Status ACC</option>
                <option value="menunggu" {{ $statusFilter === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ $statusFilter === 'disetujui' ? 'selected' : '' }}>Disetujui (ACC)</option>
                <option value="revisi" {{ $statusFilter === 'revisi' ? 'selected' : '' }}>Perlu Revisi</option>
            </select>
        </form>

        @if($menungguCount > 0)
            <form action="{{ route('prakerin.jurnal.acc-semua') }}" method="POST" onsubmit="return confirm('ACC semua {{ $menungguCount }} jurnal yang masih Menunggu?')">
                @csrf
                <input type="hidden" name="scope" value="{{ $scope }}">
                <input type="hidden" name="penempatan_id" value="{{ $penempatanId }}">
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-500 text-white text-xs font-extrabold hover:bg-emerald-600 shadow-sm whitespace-nowrap">
                    <i class="fas fa-check-double mr-1.5"></i> ACC Semua Menunggu ({{ $menungguCount }})
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal &amp; Jam</th>
                        <th class="px-5 py-3.5">Siswa &amp; DUDI</th>
                        <th class="px-5 py-3.5">Kegiatan Harian</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 min-w-[290px]">Komentar &amp; Verifikasi Pembimbing</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($jurnals as $j)
                        <tr class="hover:bg-sky-50/40 align-top">
                            <td class="px-5 py-4 whitespace-nowrap text-xs">
                                <div class="font-bold text-slate-800">{{ $j->tanggal?->format('d M Y') }}</div>
                                <div class="text-slate-400">{{ $j->jam_masuk ? substr($j->jam_masuk, 0, 5) : '--:--' }} – {{ $j->jam_pulang ? substr($j->jam_pulang, 0, 5) : '--:--' }}</div>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <div class="font-bold text-slate-800">{{ $j->penempatan?->siswa?->nama_siswa }}</div>
                                <div class="text-sky-600 font-semibold">{{ $j->penempatan?->dudi?->nama_dudi }}</div>
                            </td>
                            <td class="px-5 py-4 text-xs max-w-sm">
                                <p class="text-slate-700 leading-relaxed">{{ $j->kegiatan }}</p>
                                @if($j->foto)
                                    <a href="{{ asset($j->foto) }}" target="_blank" class="inline-block mt-1.5 text-sky-600 font-bold underline">Lihat Foto Kegiatan</a>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($j->status_verifikasi === 'disetujui')
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-bold">Disetujui</span>
                                @elseif($j->status_verifikasi === 'revisi')
                                    <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-bold">Revisi</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 text-[11px] font-bold">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <form action="{{ route('prakerin.jurnal.verifikasi', $j->id) }}" method="POST" class="space-y-2">
                                    @csrf
                                    <textarea name="catatan_pembimbing" rows="3" placeholder="Tulis komentar / catatan pembimbing di sini..."
                                        class="w-full min-w-[260px] rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none leading-relaxed">{{ $j->catatan_pembimbing }}</textarea>
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="submit" name="status_verifikasi" value="disetujui" class="px-3.5 py-1.5 rounded-xl bg-emerald-500 text-white text-xs font-bold hover:bg-emerald-600">
                                            <i class="fas fa-check mr-1"></i> ACC
                                        </button>
                                        <button type="submit" name="status_verifikasi" value="revisi" class="px-3.5 py-1.5 rounded-xl bg-amber-500 text-white text-xs font-bold hover:bg-amber-600">
                                            <i class="fas fa-rotate-left mr-1"></i> Revisi
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada jurnal harian PKL.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
