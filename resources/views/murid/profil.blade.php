@extends('layouts.murid')

@section('title', 'Profil Murid')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 text-white shadow-lg shadow-sky-500/20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            @if(!empty($siswa->foto) && file_exists(public_path($siswa->foto)))
                <img src="{{ asset($siswa->foto) }}" alt="{{ $siswa->nama_siswa }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-white/60 shadow-md shrink-0">
            @else
                <div class="w-16 h-16 rounded-2xl bg-white/20 border border-white/30 flex items-center justify-center text-2xl font-extrabold shrink-0">
                    {{ strtoupper(substr($siswa->nama_siswa, 0, 1)) }}
                </div>
            @endif
            <div>
                <h1 class="font-display text-2xl font-extrabold">{{ $siswa->nama_siswa }}</h1>
                <p class="text-sky-100 text-xs mt-1">
                    {{ $siswa->kelas?->nama_kelas ?? '-' }} &bull; NISN: <span class="font-mono font-bold text-white">{{ $siswa->nisn }}</span>
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('murid.profil.update') }}" method="POST" enctype="multipart/form-data" class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Nama Lengkap</label>
                <input type="text" value="{{ $siswa->nama_siswa }}" disabled class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-100 text-slate-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">NIS / NISN</label>
                <input type="text" value="{{ ($siswa->nis ?: '-') . ' / ' . $siswa->nisn }}" disabled class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-100 text-slate-500 font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Kelas</label>
                <input type="text" value="{{ $siswa->kelas?->nama_kelas ?? '-' }}" disabled class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-100 text-slate-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Program Keahlian</label>
                <input type="text" value="{{ $siswa->program_keahlian ?: '-' }}" disabled class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-100 text-slate-500">
            </div>
        </div>

        <div class="border-t border-slate-100 pt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Foto Profil (JPG/PNG/WEBP, maks 2MB)</label>
                <input type="file" name="foto" accept="image/*" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $siswa->email) }}" placeholder="contoh@gmail.com"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Orang Tua / Wali</label>
                <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua', $siswa->nama_orang_tua) }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-lg shadow-sky-500/25">
                <i class="fas fa-save mr-1.5"></i> Simpan Profil
            </button>
        </div>
    </form>
</div>
@endsection
