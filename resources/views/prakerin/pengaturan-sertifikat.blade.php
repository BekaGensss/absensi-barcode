@extends('layouts.app')

@section('title', 'Pengaturan Sertifikat Sekolah — e-Prakerin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Pengaturan Sertifikat Sekolah</h1>
                    <p class="text-sky-100 text-sm mt-1">Pilih motif bingkai sertifikat, atur logo, teks penghargaan, tabel nilai, hingga 3 kolom penandatangan.</p>
                </div>
            </div>
            <a href="{{ route('prakerin.nilai') }}" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                <i class="fas fa-arrow-left mr-1.5"></i> Ke Nilai &amp; Sertifikat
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
        $activeMotif = $settings['sertifikat_motif'] ?? 'batik_emas';
        $logoPath = $settings['sertifikat_logo'] ?? ($settings['logo_sekolah'] ?? 'images/logo-sekolah.jpg');
        $hasCustomLogo = !empty($settings['sertifikat_logo']) && file_exists(public_path($settings['sertifikat_logo']));
        $tampilNilai = ($settings['sertifikat_tampil_nilai'] ?? '1') === '1';

        $motifs = [
            'batik_emas' => [
                'nama' => 'Batik Emas Parang & Kawung',
                'desc' => 'Bingkai Batik Nusantara eksklusif emas & navy',
                'bg' => 'from-amber-100 via-yellow-50 to-amber-50',
                'border' => 'border-amber-600',
                'badge' => 'bg-amber-600 text-white',
                'thumb' => 'images/sertifikat/bingkai-batik-emas.png',
            ],
            'batik_emerald' => [
                'nama' => 'Batik Mega Mendung Emerald',
                'desc' => 'Bingkai Batik hijau zamrud & emas antik',
                'bg' => 'from-emerald-100 via-teal-50 to-emerald-50',
                'border' => 'border-emerald-700',
                'badge' => 'bg-emerald-700 text-white',
                'thumb' => 'images/sertifikat/bingkai-batik-emerald.png',
            ],
            'eksklusif_royal' => [
                'nama' => 'Royal Guilloche Eksklusif',
                'desc' => 'Ornamen pita emas & sudut biru kerajaan',
                'bg' => 'from-sky-100 via-amber-50 to-blue-50',
                'border' => 'border-blue-700',
                'badge' => 'bg-blue-700 text-white',
                'thumb' => 'images/sertifikat/bingkai-eksklusif-royal.png',
            ],
            'royal_gold' => [
                'nama' => 'Emas Klasik (Royal Gold)',
                'desc' => 'Bingkai emas ganda & aksen navy resmi',
                'bg' => 'from-amber-100 via-yellow-50 to-amber-50',
                'border' => 'border-amber-500',
                'badge' => 'bg-amber-500 text-white',
            ],
            'sky_modern' => [
                'nama' => 'Biru Langit Modern',
                'desc' => 'Pita sudut cyan-biru segar & bersih',
                'bg' => 'from-sky-100 via-cyan-50 to-blue-50',
                'border' => 'border-sky-500',
                'badge' => 'bg-sky-500 text-white',
            ],
            'emerald_batik' => [
                'nama' => 'Zamrud Nusantara',
                'desc' => 'Bingkai hijau zamrud & ornamen klasik',
                'bg' => 'from-emerald-100 via-teal-50 to-emerald-50',
                'border' => 'border-emerald-600',
                'badge' => 'bg-emerald-600 text-white',
            ],
            'crimson_prestasi' => [
                'nama' => 'Marun Prestasi',
                'desc' => 'Nuansa marun & emas untuk penghargaan',
                'bg' => 'from-rose-100 via-amber-50 to-rose-50',
                'border' => 'border-rose-700',
                'badge' => 'bg-rose-700 text-white',
            ],
            'indigo_tech' => [
                'nama' => 'Indigo Teknologi (SMK IT)',
                'desc' => 'Sudut geometris tegas ungu-indigo',
                'bg' => 'from-indigo-100 via-slate-50 to-violet-50',
                'border' => 'border-indigo-600',
                'badge' => 'bg-indigo-600 text-white',
            ],
            'minimal_slate' => [
                'nama' => 'Minimalis Elegan (Slate)',
                'desc' => 'Monokrom abu gelap & perak profesional',
                'bg' => 'from-slate-200 via-white to-slate-100',
                'border' => 'border-slate-700',
                'badge' => 'bg-slate-800 text-white',
            ],
        ];
    @endphp

    <form id="sertifikatForm" action="{{ route('prakerin.pengaturan-sertifikat.update') }}" method="POST" enctype="multipart/form-data" class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-6">
        @csrf

        <!-- Pilihan Motif Sertifikat -->
        <div class="space-y-3">
            <div>
                <div class="text-sm font-extrabold text-slate-800">Pilih Motif &amp; Tema Sertifikat (6 Pilihan)</div>
                <p class="text-xs text-slate-500">Klik salah satu motif di bawah untuk mengubah tampilan bingkai, warna utama, dan ornamen sertifikat PDF.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($motifs as $key => $m)
                    <label class="cursor-pointer block">
                        <input type="radio" name="sertifikat_motif" value="{{ $key }}" {{ $activeMotif === $key ? 'checked' : '' }} class="peer sr-only">
                        <div class="p-4 rounded-2xl border-2 bg-gradient-to-br {{ $m['bg'] }} border-slate-200 peer-checked:{{ $m['border'] }} peer-checked:ring-2 peer-checked:ring-sky-400 transition space-y-2 h-full">
                            @if(!empty($m['thumb']))
                                <img src="{{ asset($m['thumb']) }}" alt="{{ $m['nama'] }}" class="w-full h-24 object-cover rounded-xl border border-slate-200/80 shadow-sm">
                            @endif
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $m['badge'] }}">{{ !empty($m['thumb']) ? 'Eksklusif' : 'Motif' }}</span>
                                <span class="text-[11px] font-bold text-slate-500">{{ $activeMotif === $key ? 'Aktif' : 'Pilih' }}</span>
                            </div>
                            <div class="text-sm font-extrabold text-slate-800">{{ $m['nama'] }}</div>
                            <div class="text-xs text-slate-600">{{ $m['desc'] }}</div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Logo & Tampilkan Nilai -->
        <div class="p-5 rounded-2xl bg-sky-50/70 border border-sky-100 flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0 shadow-sm">
                @if($logoPath && file_exists(public_path($logoPath)))
                    <img src="{{ asset($logoPath) }}" alt="Logo Sertifikat" class="w-full h-full object-contain p-1">
                @else
                    <i class="fas fa-image text-2xl text-slate-300"></i>
                @endif
            </div>
            <div class="flex-1 space-y-2">
                <div class="text-sm font-extrabold text-slate-800">Logo Sertifikat Sekolah</div>
                <div class="flex flex-wrap items-center gap-3">
                    <input type="file" name="sertifikat_logo" accept=".jpg,.jpeg,.png" class="text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                    @if($hasCustomLogo)
                        <label class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 cursor-pointer">
                            <input type="checkbox" name="hapus_logo" value="1" class="rounded text-rose-600">
                            Hapus Logo Kustom
                        </label>
                    @endif
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 pt-1 cursor-pointer">
                    <input type="checkbox" name="sertifikat_tampil_nilai" value="1" {{ $tampilNilai ? 'checked' : '' }} class="rounded text-sky-600">
                    Tampilkan Tabel Rincian Nilai (Sikap, Kompetensi, Jurnal Harian, Nilai Akhir, Predikat) di Sertifikat
                </label>
            </div>
        </div>

        <!-- Kolom Pengisian Teks Sertifikat -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Sekolah / Instansi</label>
                <input type="text" name="sertifikat_instansi" required value="{{ $settings['sertifikat_instansi'] ?? ($settings['nama_sekolah'] ?? 'SMK TEKNIK INFORMATIKA') }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-bold bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Judul Utama Sertifikat</label>
                <input type="text" name="sertifikat_judul" required value="{{ $settings['sertifikat_judul'] ?? 'SERTIFIKAT PRAKTEK KERJA LAPANGAN' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-bold bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Sub-Judul / Tagline</label>
                <input type="text" name="sertifikat_subjudul" value="{{ $settings['sertifikat_subjudul'] ?? 'Penghargaan Kompetensi & Pengalaman Kerja Industri' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Teks Pembuka</label>
                    <input type="text" name="sertifikat_pembuka" value="{{ $settings['sertifikat_pembuka'] ?? 'Dengan bangga diberikan kepada:' }}"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kota Pengesahan</label>
                    <input type="text" name="sertifikat_kota" value="{{ $settings['sertifikat_kota'] ?? 'Jakarta' }}"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Keterangan Penghargaan (Di Bawah Nama Siswa)</label>
            <textarea name="sertifikat_keterangan" rows="3" required
                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none leading-relaxed">{{ $settings['sertifikat_keterangan'] ?? 'Telah menyelesaikan seluruh rangkaian Praktek Kerja Lapangan (PKL) dengan dedikasi, kedisiplinan, dan hasil kompetensi yang {predikat_teks}.' }}</textarea>
            <p class="text-[11px] text-slate-400 mt-1">Gunakan <code>{predikat_teks}</code> agar kalimat otomatis menyesuaikan nilai siswa (Sangat Baik / Baik / Cukup / Kurang).</p>
        </div>

        <!-- 2 Kolom Penandatangan Sekolah -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jabatan Kepala Sekolah</label>
                <input type="text" name="sertifikat_jabatan_kepsek" value="{{ $settings['sertifikat_jabatan_kepsek'] ?? 'Kepala Sekolah' }}"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jabatan Guru Pembimbing</label>
                <input type="text" name="sertifikat_jabatan_pembimbing" value="{{ $settings['sertifikat_jabatan_pembimbing'] ?? 'Guru Pembimbing Sekolah' }}"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Kepala Sekolah</label>
                <input type="text" name="sertifikat_nama_kepsek" value="{{ $settings['sertifikat_nama_kepsek'] ?? 'Drs. H. Ahmad Fauzi, M.Pd' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-bold bg-slate-50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">NIP Kepala Sekolah</label>
                <input type="text" name="sertifikat_nip_kepsek" value="{{ $settings['sertifikat_nip_kepsek'] ?? 'NIP. 19750412 200003 1 004' }}"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-slate-50">
            </div>
        </div>

        <!-- Tanda Tangan Digital Kepala Sekolah -->
        <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <div class="text-sm font-extrabold text-slate-800">Tanda Tangan Digital Kepala Sekolah</div>
                    <p class="text-xs text-slate-500">Gambar langsung di kanvas atau upload file PNG transparan (otomatis muncul di Sertifikat &amp; Surat PKL).</p>
                </div>
                @if(!empty($settings['sertifikat_ttd_kepsek']) && file_exists(public_path($settings['sertifikat_ttd_kepsek'])))
                    <label class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 cursor-pointer">
                        <input type="checkbox" name="hapus_ttd_kepsek" value="1" class="rounded text-rose-600">
                        Hapus TTD Kepsek
                    </label>
                @endif
            </div>

            @if(!empty($settings['sertifikat_ttd_kepsek']) && file_exists(public_path($settings['sertifikat_ttd_kepsek'])))
                <div class="p-3 rounded-xl bg-white border border-slate-200 inline-block">
                    <div class="text-[11px] font-bold text-slate-500 mb-1">TTD Tersimpan:</div>
                    <img src="{{ asset($settings['sertifikat_ttd_kepsek']) }}" alt="TTD Kepsek" class="h-16 object-contain">
                </div>
            @endif

            <div class="space-y-2">
                <div class="flex items-center justify-between max-w-[460px]">
                    <span class="text-xs font-bold text-slate-600">Gambar Tanda Tangan (Signature Pad):</span>
                    <button type="button" id="clearKepsekTtd" class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-300">Bersihkan</button>
                </div>
                <canvas id="kepsekTtdCanvas" width="460" height="140" class="w-full max-w-[460px] h-36 rounded-xl border-2 border-dashed border-sky-300 bg-white cursor-crosshair touch-none"></canvas>
                <input type="hidden" name="sertifikat_ttd_canvas" id="kepsekTtdInput">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Atau Upload Gambar TTD (PNG/JPG)</label>
                <input type="file" name="sertifikat_ttd_kepsek" accept=".png,.jpg,.jpeg" class="text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700">
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-7 py-3 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-lg shadow-sky-500/25 hover:opacity-95 transition">
                <i class="fas fa-save mr-1.5"></i> Simpan Pengaturan Sertifikat
            </button>
        </div>
    </form>
</div>

<script>
(function () {
    const canvas = document.getElementById('kepsekTtdCanvas');
    const hiddenInput = document.getElementById('kepsekTtdInput');
    const clearBtn = document.getElementById('clearKepsekTtd');
    const form = document.getElementById('sertifikatForm');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    ctx.lineWidth = 2.6;
    ctx.lineCap = 'round';
    ctx.strokeStyle = '#0f172a';
    let drawing = false;
    let hasDrawn = false;

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return {
            x: (clientX - rect.left) * (canvas.width / rect.width),
            y: (clientY - rect.top) * (canvas.height / rect.height)
        };
    }

    function start(e) {
        drawing = true;
        hasDrawn = true;
        const p = getPos(e);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
        e.preventDefault();
    }
    function move(e) {
        if (!drawing) return;
        const p = getPos(e);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
        e.preventDefault();
    }
    function end() { drawing = false; }

    canvas.addEventListener('mousedown', start);
    canvas.addEventListener('mousemove', move);
    window.addEventListener('mouseup', end);
    canvas.addEventListener('touchstart', start, { passive: false });
    canvas.addEventListener('touchmove', move, { passive: false });
    canvas.addEventListener('touchend', end);

    clearBtn.addEventListener('click', function () {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasDrawn = false;
        hiddenInput.value = '';
    });

    form.addEventListener('submit', function () {
        if (hasDrawn) {
            hiddenInput.value = canvas.toDataURL('image/png');
        }
    });
})();
</script>
@endsection
