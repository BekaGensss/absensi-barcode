@extends('layouts.app')

@section('title', 'Mitra DUDI — e-Prakerin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Mitra DUDI (Tempat PKL)</h1>
                    <p class="text-sky-100 text-sm mt-1">Kelola daftar Dunia Usaha / Dunia Industri mitra Prakerin beserta pembimbing lapangan dan kuota.</p>
                </div>
            </div>
            <a href="{{ route('prakerin.siswa.portal') }}" target="_blank" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                <i class="fas fa-external-link-alt mr-1.5"></i> Portal PKL Siswa
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-4 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-800">Tambah Mitra DUDI</h2>
            <form action="{{ route('prakerin.dudi.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Perusahaan / Instansi</label>
                    <input type="text" name="nama_dudi" required placeholder="Contoh: PT Nusantara Digital" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Bidang Usaha</label>
                    <input type="text" name="bidang_usaha" placeholder="Contoh: Software & Jaringan" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-slate-50">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pembimbing DUDI</label>
                        <input type="text" name="pembimbing_dudi" placeholder="Nama PIC" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kuota Siswa</label>
                        <input type="number" name="kuota" value="10" min="1" max="500" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-slate-50">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kontak / Telepon</label>
                    <input type="text" name="kontak" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" placeholder="Alamat kantor/industri..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-slate-50"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-md">
                    + Simpan Mitra DUDI
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-800">Daftar Mitra DUDI ({{ $dudis->count() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3">Mitra DUDI</th>
                            <th class="px-5 py-3">Pembimbing &amp; Kontak</th>
                            <th class="px-5 py-3 text-center">Terisi / Kuota</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($dudis as $d)
                            <tr class="hover:bg-sky-50/40">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-800">{{ $d->nama_dudi }}</div>
                                    <div class="text-xs text-sky-600 font-semibold">{{ $d->bidang_usaha ?: '-' }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $d->alamat }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-xs">
                                    <div class="font-semibold text-slate-700">{{ $d->pembimbing_dudi ?: '-' }}</div>
                                    <div class="text-slate-400">{{ $d->kontak ?: '-' }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-sky-100 text-sky-700 text-xs font-extrabold">
                                        {{ $d->aktif_count }} / {{ $d->kuota }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form action="{{ route('prakerin.dudi.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Hapus mitra DUDI ini?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-bold hover:bg-rose-100">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada mitra DUDI.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
