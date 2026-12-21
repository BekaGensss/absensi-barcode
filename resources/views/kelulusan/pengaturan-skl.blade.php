@extends('layouts.app')

@section('title', 'Pengaturan SKL & Pengumuman Kelulusan')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-scroll"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Pengaturan SKL &amp; Pengumuman</h1>
                    <p class="text-sky-100 text-sm mt-1">Atur jadwal buka/tutup pengumuman siswa, ucapan selamat &amp; motivasi, serta isi Surat Keterangan Lulus (SKL).</p>
                </div>
            </div>
            <a href="{{ route('kelulusan.index') }}" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                <i class="fas fa-arrow-left mr-1.5"></i> Ke Data Kelulusan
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
        $isDibuka = ($settings['kelulusan_pengumuman_dibuka'] ?? '1') === '1';
        $blokirAlumni = ($settings['kelulusan_blokir_login_alumni'] ?? '1') === '1';
        $tampilkanNilai = ($settings['skl_tampilkan_nilai'] ?? '1') === '1';
    @endphp

    <form action="{{ route('kelulusan.pengaturan-skl.update') }}" method="POST" class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-6">
        @csrf

        <!-- Saklar Buka/Tutup Pengumuman & Blokir Login Alumni -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-5 rounded-2xl {{ $isDibuka ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' }} border flex flex-col justify-between gap-3">
                <div>
                    <div class="text-sm font-extrabold text-slate-800">Status Portal Pengumuman Kelulusan</div>
                    <p class="text-xs text-slate-600 mt-0.5">Aktifkan jika siswa sudah diizinkan melihat hasil kelulusan &amp; SKL PDF.</p>
                </div>
                <label class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-white border border-slate-200 shadow-sm cursor-pointer self-start">
                    <input type="checkbox" name="kelulusan_pengumuman_dibuka" value="1" {{ $isDibuka ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-600">
                    <span class="text-xs font-extrabold text-slate-800">Buka Pengumuman (ON)</span>
                </label>
            </div>

            <div class="p-5 rounded-2xl {{ $blokirAlumni ? 'bg-rose-50 border-rose-200' : 'bg-sky-50 border-sky-200' }} border flex flex-col justify-between gap-3">
                <div>
                    <div class="text-sm font-extrabold text-slate-800">Blokir Login Portal Murid bagi Alumni</div>
                    <p class="text-xs text-slate-600 mt-0.5">Jika ON, siswa yang sudah diarsipkan ke Alumni tidak bisa login ke Portal Murid lagi (HRD tetap bisa scan QR SKL).</p>
                </div>
                <label class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-white border border-slate-200 shadow-sm cursor-pointer self-start">
                    <input type="checkbox" name="kelulusan_blokir_login_alumni" value="1" {{ $blokirAlumni ? 'checked' : '' }} class="w-4 h-4 rounded text-rose-600">
                    <span class="text-xs font-extrabold text-slate-800">Blokir Login Alumni (ON)</span>
                </label>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">NPSN Sekolah</label>
                <input type="text" name="npsn_sekolah" value="{{ $settings['npsn_sekolah'] ?? '20109999' }}"
                    placeholder="Contoh: 20109999"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Program / Konsentrasi Keahlian Default (SMK)</label>
                <input type="text" name="skl_program_keahlian_default" value="{{ $settings['skl_program_keahlian_default'] ?? 'Teknik Komputer dan Jaringan' }}"
                    placeholder="Contoh: Teknik Komputer dan Jaringan"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            </div>
        </div>

        <label class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer">
            <input type="checkbox" name="skl_tampilkan_nilai" value="1" {{ $tampilkanNilai ? 'checked' : '' }} class="mt-0.5 w-4 h-4 rounded text-sky-600">
            <div>
                <div class="text-xs font-extrabold text-slate-800">Sertakan Lampiran Daftar Nilai (Halaman 2 SKL)</div>
                <p class="text-[11px] text-slate-500 mt-0.5">Memisahkan daftar nilai rapor ke halaman lampiran agar halaman utama SKL rapi dan tidak terpotong.</p>
            </div>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Prefix Nomor SKL</label>
                <input type="text" name="skl_nomor_prefix" required value="{{ $settings['skl_nomor_prefix'] ?? '421.5/SKL-SMK' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal Penetapan Lulus</label>
                <input type="date" name="skl_tanggal_lulus" required value="{{ $settings['skl_tanggal_lulus'] ?? date('Y-m-d') }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kota Pengesahan</label>
                <input type="text" name="skl_kota" required value="{{ $settings['skl_kota'] ?? ($settings['sertifikat_kota'] ?? 'Jakarta') }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Judul Dokumen SKL</label>
            <input type="text" name="skl_judul" required value="{{ $settings['skl_judul'] ?? 'SURAT KETERANGAN LULUS (SKL)' }}"
                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-bold bg-slate-50">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Ucapan Selamat &amp; Motivasi (Status LULUS)</label>
                <textarea name="kelulusan_ucapan_lulus" rows="4" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 leading-relaxed">{{ $settings['kelulusan_ucapan_lulus'] ?? 'Selamat atas kelulusanmu! Teruslah melangkah dengan ilmu, akhlak mulia, dan semangat berkarya untuk masa depan yang gemilang.' }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kata Penyemangat (Status DITUNDA / TIDAK LULUS)</label>
                <textarea name="kelulusan_ucapan_tunda" rows="4" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 leading-relaxed">{{ $settings['kelulusan_ucapan_tunda'] ?? 'Tetap semangat dan jangan menyerah! Silakan segera menghubungi Wali Kelas untuk arahan serta bimbingan lebih lanjut.' }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Paragraf Pembuka PDF SKL</label>
                <textarea name="skl_isi_pembuka" rows="4" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 leading-relaxed">{{ $settings['skl_isi_pembuka'] ?? 'Kepala SMK Teknik Informatika menerangkan bahwa peserta didik di bawah ini telah memenuhi seluruh kriteria kelulusan satuan pendidikan sesuai hasil rapat pleno dewan guru:' }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Paragraf Penutup &amp; Masa Berlaku SKL</label>
                <textarea name="skl_isi_penutup" rows="4" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 leading-relaxed">{{ $settings['skl_isi_penutup'] ?? 'Surat Keterangan Lulus ini diterbitkan sebagai bukti kelulusan resmi peserta didik dan berlaku hingga Ijazah asli diterbitkan oleh satuan pendidikan sesuai ketentuan yang berlaku.' }}</textarea>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-7 py-3 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-lg shadow-sky-500/25">
                <i class="fas fa-save mr-1.5"></i> Simpan Pengaturan SKL
            </button>
        </div>
    </form>
</div>
@endsection
