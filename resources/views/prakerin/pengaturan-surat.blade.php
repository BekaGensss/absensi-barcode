@extends('layouts.app')

@section('title', 'Pengaturan Surat PKL — e-Prakerin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-file-signature"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Pengaturan Surat PKL</h1>
                    <p class="text-sky-100 text-sm mt-1">Atur logo kop surat, nomor surat, perihal, isi kata-kata pembuka/penutup, hingga penandatangan Surat Pengantar PKL.</p>
                </div>
            </div>
            <a href="{{ route('prakerin.penempatan') }}" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                <i class="fas fa-arrow-left mr-1.5"></i> Ke Penempatan PKL
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">{{ $errors->first() }}</div>
    @endif

    @php
        $logoPath = $settings['surat_pkl_logo'] ?? ($settings['logo_sekolah'] ?? 'images/logo-sekolah.jpg');
        $hasCustomLogo = !empty($settings['surat_pkl_logo']) && file_exists(public_path($settings['surat_pkl_logo']));
    @endphp

    <form action="{{ route('prakerin.pengaturan-surat.update') }}" method="POST" enctype="multipart/form-data" class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-6">
        @csrf

        <!-- Logo Kop Surat -->
        <div class="p-5 rounded-2xl bg-sky-50/70 border border-sky-100 flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0 shadow-sm">
                @if($logoPath && file_exists(public_path($logoPath)))
                    <img src="{{ asset($logoPath) }}" alt="Logo Surat" class="w-full h-full object-contain p-1">
                @else
                    <i class="fas fa-image text-2xl text-slate-300"></i>
                @endif
            </div>
            <div class="flex-1 space-y-2">
                <div class="text-sm font-extrabold text-slate-800">Logo Kop Surat PKL</div>
                <p class="text-xs text-slate-500">Upload logo resmi sekolah/instansi (PNG/JPG, maks. 2MB). Jika belum diunggah khusus, otomatis memakai logo sekolah utama.</p>
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <input type="file" name="surat_pkl_logo" accept=".jpg,.jpeg,.png" class="text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                    @if($hasCustomLogo)
                        <label class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 cursor-pointer">
                            <input type="checkbox" name="hapus_logo" value="1" class="rounded text-rose-600">
                            Hapus Logo Kustom Surat
                        </label>
                    @endif
                </div>
            </div>
        </div>

        <!-- Kop Surat & Identitas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kop Baris Atas (Instansi / Yayasan)</label>
                <input type="text" name="surat_pkl_kop_atas" value="{{ $settings['surat_pkl_kop_atas'] ?? 'YAYASAN PENDIDIKAN TEKNOLOGI INFORMATIKA' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kop Nama Sekolah</label>
                <input type="text" name="surat_pkl_kop_nama" required value="{{ $settings['surat_pkl_kop_nama'] ?? ($settings['nama_sekolah'] ?? 'SMK TEKNIK INFORMATIKA') }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-bold bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kop Baris Bawah (Alamat, Telepon, Email, Website)</label>
                <input type="text" name="surat_pkl_kop_sub" value="{{ $settings['surat_pkl_kop_sub'] ?? 'Jl. Pendidikan Raya No. 123 • Telp. (021) 555-0192 • Email: humas@smkti.sch.id' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
        </div>

        <!-- Nomor, Lampiran, Kota & Perihal -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Prefix Nomor Surat</label>
                <input type="text" name="surat_pkl_nomor_prefix" value="{{ $settings['surat_pkl_nomor_prefix'] ?? '421.5/PKL-SMK' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Lampiran</label>
                <input type="text" name="surat_pkl_lampiran" value="{{ $settings['surat_pkl_lampiran'] ?? '1 (Satu) Berkas' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kota Tanggal Surat</label>
                <input type="text" name="surat_pkl_kota" value="{{ $settings['surat_pkl_kota'] ?? 'Jakarta' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Perihal Surat</label>
            <input type="text" name="surat_pkl_perihal" required value="{{ $settings['surat_pkl_perihal'] ?? 'Permohonan & Pengantar Praktek Kerja Lapangan (PKL)' }}"
                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
        </div>

        <!-- Isi Kata-kata Surat -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Paragraf Pembuka Surat</label>
                <textarea name="surat_pkl_pembuka" rows="5" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none leading-relaxed">{{ $settings['surat_pkl_pembuka'] ?? 'Dalam rangka pelaksanaan program Praktek Kerja Lapangan (PKL) untuk meningkatkan kompetensi keahlian peserta didik di dunia kerja, bersama ini kami menugaskan serta memohon kesediaan Bapak/Ibu untuk menerima peserta didik berikut:' }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Paragraf Penutup Surat</label>
                <textarea name="surat_pkl_penutup" rows="5" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none leading-relaxed">{{ $settings['surat_pkl_penutup'] ?? 'Demikian surat permohonan dan pengantar Praktek Kerja Lapangan ini kami sampaikan. Besar harapan kami atas bimbingan serta kerja sama Bapak/Ibu. Atas perhatiannya, kami ucapkan terima kasih.' }}</textarea>
            </div>
        </div>

        <!-- Penandatangan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jabatan Penandatangan</label>
                <input type="text" name="surat_pkl_jabatan_ttd" value="{{ $settings['surat_pkl_jabatan_ttd'] ?? 'Kepala Sekolah / Ketua Pokja PKL' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Penandatangan</label>
                <input type="text" name="surat_pkl_nama_ttd" value="{{ $settings['surat_pkl_nama_ttd'] ?? 'Drs. H. Ahmad Fauzi, M.Pd' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-bold bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">NIP / NRP</label>
                <input type="text" name="surat_pkl_nip_ttd" value="{{ $settings['surat_pkl_nip_ttd'] ?? 'NIP. 19750412 200003 1 004' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-7 py-3 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-lg shadow-sky-500/25 hover:opacity-95 transition">
                <i class="fas fa-save mr-1.5"></i> Simpan Pengaturan Surat
            </button>
        </div>
    </form>
</div>
@endsection
