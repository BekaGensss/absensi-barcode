<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar PKL</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11.5px; color: #0f172a; line-height: 1.55; margin: 26px 38px; }
        .kop-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .kop-logo { width: 76px; vertical-align: middle; text-align: center; }
        .kop-logo img { width: 68px; height: 68px; object-fit: contain; }
        .kop-text { text-align: center; vertical-align: middle; padding-right: 20px; }
        .kop-atas { font-size: 10.5px; font-weight: bold; letter-spacing: 0.5px; color: #334155; text-transform: uppercase; }
        .kop-nama { font-size: 16px; font-weight: bold; text-transform: uppercase; margin: 2px 0; color: #0f172a; }
        .kop-sub { font-size: 9.5px; color: #475569; }
        .kop-line-1 { border-top: 2.5px solid #0f172a; margin-top: 6px; }
        .kop-line-2 { border-top: 1px solid #0f172a; margin-top: 2px; margin-bottom: 16px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .meta-table td { vertical-align: top; padding: 2px 0; }
        .info-wrap { margin: 10px 0 14px 20px; }
        table.info { width: 100%; border-collapse: collapse; }
        table.info td { padding: 3px 4px; vertical-align: top; }
        .ttd-wrap { width: 100%; margin-top: 28px; }
        .ttd-box { width: 44%; margin-left: 56%; text-align: center; }
    </style>
</head>
<body>
    @php
        $logoFile = $settings['surat_pkl_logo'] ?? ($settings['logo_sekolah'] ?? 'images/logo-sekolah.jpg');
        $logoAbs = public_path($logoFile);
        $kopAtas = $settings['surat_pkl_kop_atas'] ?? 'YAYASAN PENDIDIKAN TEKNOLOGI INFORMATIKA';
        $kopNama = $settings['surat_pkl_kop_nama'] ?? ($settings['nama_sekolah'] ?? 'SMK TEKNIK INFORMATIKA');
        $kopSubRaw = $settings['surat_pkl_kop_sub'] ?? 'Jl. Pendidikan Raya No. 123 | Telp. (021) 555-0192 | Email: humas@smkti.sch.id';
        $kopSub = str_replace(['•', ' • '], [' | ', ' | '], $kopSubRaw);
        $kota = $settings['surat_pkl_kota'] ?? 'Jakarta';
        $prefix = $settings['surat_pkl_nomor_prefix'] ?? '421.5/PKL-SMK';
        $lampiran = $settings['surat_pkl_lampiran'] ?? '1 (Satu) Berkas';
        $perihal = $settings['surat_pkl_perihal'] ?? 'Permohonan & Pengantar Praktek Kerja Lapangan (PKL)';
        $pembuka = $settings['surat_pkl_pembuka'] ?? 'Dalam rangka pelaksanaan program Praktek Kerja Lapangan (PKL) untuk meningkatkan kompetensi keahlian peserta didik di dunia kerja, bersama ini kami menugaskan serta memohon kesediaan Bapak/Ibu untuk menerima peserta didik berikut:';
        $penutup = $settings['surat_pkl_penutup'] ?? 'Demikian surat permohonan dan pengantar Praktek Kerja Lapangan ini kami sampaikan. Besar harapan kami atas bimbingan serta kerja sama Bapak/Ibu. Atas perhatiannya, kami ucapkan terima kasih.';
        $jabatanTtd = $settings['surat_pkl_jabatan_ttd'] ?? 'Kepala Sekolah / Ketua Pokja PKL';
        $namaTtd = $settings['surat_pkl_nama_ttd'] ?? 'Drs. H. Ahmad Fauzi, M.Pd';
        $nipTtd = $settings['surat_pkl_nip_ttd'] ?? 'NIP. 19750412 200003 1 004';
        $nomorSurat = $prefix . '/' . str_pad((string) $penempatan->id, 3, '0', STR_PAD_LEFT) . '/' . date('Y');
    @endphp

    <table class="kop-table">
        <tr>
            @if(file_exists($logoAbs))
                <td class="kop-logo"><img src="{{ $logoAbs }}" alt="Logo"></td>
            @endif
            <td class="kop-text">
                @if($kopAtas)<div class="kop-atas">{{ $kopAtas }}</div>@endif
                <div class="kop-nama">{{ $kopNama }}</div>
                @if($kopSub)<div class="kop-sub">{{ $kopSub }}</div>@endif
            </td>
        </tr>
    </table>
    <div class="kop-line-1"></div>
    <div class="kop-line-2"></div>

    <table class="meta-table">
        <tr>
            <td width="75">Nomor</td>
            <td width="12">:</td>
            <td><strong>{{ $nomorSurat }}</strong></td>
            <td style="text-align:right;">{{ $kota }}, {{ formatTanggalId(now()) }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td colspan="2">{{ $lampiran ?: '-' }}</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td colspan="2"><strong>{{ $perihal }}</strong></td>
        </tr>
    </table>

    <p style="margin-bottom: 12px;">
        Kepada Yth.<br>
        <strong>Pimpinan / Pembimbing Lapangan {{ $penempatan->dudi?->nama_dudi }}</strong><br>
        {{ $penempatan->dudi?->alamat }}
    </p>

    <p>Dengan hormat,</p>
    <p style="text-align: justify; white-space: pre-line;">{{ $pembuka }}</p>

    <div class="info-wrap">
        <table class="info">
            <tr><td width="150"><strong>Nama Siswa</strong></td><td width="12">:</td><td>{{ $penempatan->siswa?->nama_siswa }}</td></tr>
            <tr><td><strong>NISN</strong></td><td>:</td><td>{{ $penempatan->siswa?->nisn }}</td></tr>
            <tr><td><strong>Kelas</strong></td><td>:</td><td>{{ $penempatan->siswa?->kelas?->nama_kelas }}</td></tr>
            <tr><td><strong>Periode PKL</strong></td><td>:</td><td>{{ formatTanggalId($penempatan->tanggal_mulai) }} s/d {{ formatTanggalId($penempatan->tanggal_selesai) }}</td></tr>
            <tr><td><strong>Guru Pembimbing</strong></td><td>:</td><td>{{ $penempatan->pembimbing?->name ?? 'Guru Pembimbing Sekolah' }}</td></tr>
        </table>
    </div>

    <p style="text-align: justify; white-space: pre-line;">{{ $penutup }}</p>

    @php
        $ttdKepsekSurat = $settings['sertifikat_ttd_kepsek'] ?? null;
        $ttdKepsekSuratAbs = ($ttdKepsekSurat && file_exists(public_path($ttdKepsekSurat))) ? public_path($ttdKepsekSurat) : null;
    @endphp
    <div class="ttd-wrap">
        <div class="ttd-box">
            <div>{{ $kota }}, {{ formatTanggalId(now()) }}</div>
            <div>{{ $jabatanTtd }},</div>
            @if($ttdKepsekSuratAbs)
                <div style="margin: 6px 0;"><img src="{{ $ttdKepsekSuratAbs }}" alt="TTD" style="max-height:46px;object-fit:contain;"></div>
            @else
                <br><br><br>
            @endif
            <div><strong><u>{{ $namaTtd }}</u></strong></div>
            @if($nipTtd)<div style="font-size:10.5px;">{{ $nipTtd }}</div>@endif
        </div>
    </div>
</body>
</html>
