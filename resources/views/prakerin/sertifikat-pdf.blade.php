<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat PKL</title>
    @php
        $motifKey = $settings['sertifikat_motif'] ?? 'batik_emas';
        $themes = [
            'batik_emas' => [
                'bgImg' => public_path('images/sertifikat/bingkai-batik-emas.png'),
                'outer' => 'none',
                'inner' => 'none',
                'frameBg' => 'transparent',
                'cardBg' => 'transparent',
                'accent' => '#b45309',
                'title' => '#1e3a8a',
                'thBg' => '#fef3c7',
                'thText' => '#92400e',
                'badgeBg' => '#b45309',
            ],
            'batik_emerald' => [
                'bgImg' => public_path('images/sertifikat/bingkai-batik-emerald.png'),
                'outer' => 'none',
                'inner' => 'none',
                'frameBg' => 'transparent',
                'cardBg' => 'transparent',
                'accent' => '#047857',
                'title' => '#065f46',
                'thBg' => '#d1fae5',
                'thText' => '#065f46',
                'badgeBg' => '#059669',
            ],
            'eksklusif_royal' => [
                'bgImg' => public_path('images/sertifikat/bingkai-eksklusif-royal.png'),
                'outer' => 'none',
                'inner' => 'none',
                'frameBg' => 'transparent',
                'cardBg' => 'transparent',
                'accent' => '#1d4ed8',
                'title' => '#1e3a8a',
                'thBg' => '#dbeafe',
                'thText' => '#1e40af',
                'badgeBg' => '#1d4ed8',
            ],
            'royal_gold' => [
                'outer' => '8px solid #b45309',
                'inner' => '3px double #1e3a8a',
                'frameBg' => '#fef3c7',
                'cardBg' => '#fffdf7',
                'accent' => '#b45309',
                'title' => '#1e3a8a',
                'thBg' => '#fef3c7',
                'thText' => '#92400e',
                'badgeBg' => '#b45309',
            ],
            'sky_modern' => [
                'outer' => '8px solid #0284c7',
                'inner' => '2px dashed #06b6d4',
                'frameBg' => '#e0f2fe',
                'cardBg' => '#f8fcff',
                'accent' => '#0284c7',
                'title' => '#0369a1',
                'thBg' => '#e0f2fe',
                'thText' => '#0369a1',
                'badgeBg' => '#0284c7',
            ],
            'emerald_batik' => [
                'outer' => '8px ridge #047857',
                'inner' => '3px double #0f766e',
                'frameBg' => '#d1fae5',
                'cardBg' => '#f6fef9',
                'accent' => '#047857',
                'title' => '#065f46',
                'thBg' => '#d1fae5',
                'thText' => '#065f46',
                'badgeBg' => '#059669',
            ],
            'crimson_prestasi' => [
                'outer' => '8px solid #9f1239',
                'inner' => '3px double #d97706',
                'frameBg' => '#ffe4e6',
                'cardBg' => '#fffafa',
                'accent' => '#9f1239',
                'title' => '#881337',
                'thBg' => '#ffe4e6',
                'thText' => '#9f1239',
                'badgeBg' => '#be123c',
            ],
            'indigo_tech' => [
                'outer' => '8px solid #4338ca',
                'inner' => '2px solid #7c3aed',
                'frameBg' => '#e0e7ff',
                'cardBg' => '#f8f9ff',
                'accent' => '#4338ca',
                'title' => '#312e81',
                'thBg' => '#e0e7ff',
                'thText' => '#3730a3',
                'badgeBg' => '#4f46e5',
            ],
            'minimal_slate' => [
                'outer' => '6px solid #1e293b',
                'inner' => '2px dotted #64748b',
                'frameBg' => '#e2e8f0',
                'cardBg' => '#ffffff',
                'accent' => '#334155',
                'title' => '#0f172a',
                'thBg' => '#f1f5f9',
                'thText' => '#1e293b',
                'badgeBg' => '#1e293b',
            ],
        ];
        $t = $themes[$motifKey] ?? $themes['royal_gold'];

        $logoFile = $settings['sertifikat_logo'] ?? 'images/logo-sekolah-circle.png';
        if (!file_exists(public_path($logoFile))) {
            $logoFile = $settings['logo_sekolah'] ?? 'images/logo-sekolah.jpg';
        }
        $logoAbs = public_path($logoFile);
        $instansi = $settings['sertifikat_instansi'] ?? ($settings['nama_sekolah'] ?? 'SMK TEKNIK INFORMATIKA');
        $judul = $settings['sertifikat_judul'] ?? 'SERTIFIKAT PRAKTEK KERJA LAPANGAN';
        $subjudul = $settings['sertifikat_subjudul'] ?? 'Penghargaan Kompetensi & Pengalaman Kerja Industri';
        $pembuka = $settings['sertifikat_pembuka'] ?? 'Dengan bangga diberikan kepada:';
        $predikatHuruf = strtoupper((string) ($penempatan->nilai?->predikat ?? 'A'));
        $predikatTeks = match ($predikatHuruf) {
            'A' => 'sangat memuaskan',
            'B' => 'baik dan kompeten',
            'C' => 'cukup baik',
            'D' => 'memadai',
            default => 'baik dan memuaskan',
        };
        $keteranganRaw = $settings['sertifikat_keterangan'] ?? 'Telah menyelesaikan seluruh rangkaian Praktek Kerja Lapangan (PKL) dengan dedikasi, kedisiplinan, dan hasil kompetensi yang {predikat_teks}.';
        if (str_contains($keteranganRaw, '{predikat_teks}')) {
            $keterangan = str_replace('{predikat_teks}', $predikatTeks, $keteranganRaw);
        } else {
            $keterangan = str_ireplace('sangat memuaskan', $predikatTeks, $keteranganRaw);
        }
        $kota = $settings['sertifikat_kota'] ?? 'Jakarta';
        $tampilNilai = ($settings['sertifikat_tampil_nilai'] ?? '1') === '1';

        $jabDudi = $settings['sertifikat_jabatan_dudi'] ?? 'Pembimbing Lapangan (DUDI)';
        $jabKepsek = $settings['sertifikat_jabatan_kepsek'] ?? 'Kepala Sekolah';
        $namaKepsek = $settings['sertifikat_nama_kepsek'] ?? 'Drs. H. Ahmad Fauzi, M.Pd';
        $nipKepsek = $settings['sertifikat_nip_kepsek'] ?? 'NIP. 19750412 200003 1 004';
        $jabPemb = $settings['sertifikat_jabatan_pembimbing'] ?? 'Guru Pembimbing Sekolah';

        $ttdKepsekFile = $settings['sertifikat_ttd_kepsek'] ?? null;
        $ttdKepsekAbs = ($ttdKepsekFile && file_exists(public_path($ttdKepsekFile))) ? public_path($ttdKepsekFile) : null;

        $ttdGuruFile = $penempatan->pembimbing?->ttd_digital;
        $ttdGuruAbs = ($ttdGuruFile && file_exists(public_path($ttdGuruFile))) ? public_path($ttdGuruFile) : null;

        $qrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(58)
            ->margin(0)
            ->generate(route('prakerin.verifikasi-sertifikat', $penempatan->id));
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
    @endphp
    <style>
        @page { size: a4 landscape; margin: 0; }
        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
        }
        .outer-frame {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 14pt solid {{ $t['accent'] }};
            background: {{ $t['frameBg'] }};
            z-index: 0;
        }
        .inner-frame {
            position: fixed;
            top: 22pt;
            left: 22pt;
            right: 22pt;
            bottom: 22pt;
            border: {{ $t['inner'] }};
            background: {{ $t['cardBg'] }};
            z-index: 1;
        }
        .corner-tl, .corner-tr, .corner-bl, .corner-br {
            position: fixed;
            width: 34pt;
            height: 34pt;
            z-index: 2;
        }
        .corner-tl { top: 22pt; left: 22pt; border-top: 6pt solid {{ $t['title'] }}; border-left: 6pt solid {{ $t['title'] }}; }
        .corner-tr { top: 22pt; right: 22pt; border-top: 6pt solid {{ $t['title'] }}; border-right: 6pt solid {{ $t['title'] }}; }
        .corner-bl { bottom: 22pt; left: 22pt; border-bottom: 6pt solid {{ $t['title'] }}; border-left: 6pt solid {{ $t['title'] }}; }
        .corner-br { bottom: 22pt; right: 22pt; border-bottom: 6pt solid {{ $t['title'] }}; border-right: 6pt solid {{ $t['title'] }}; }
        .content-wrap {
            position: relative;
            z-index: 3;
            padding: {{ !empty($t['bgImg']) ? '90pt 84pt 54pt' : '46pt 56pt 32pt' }};
            text-align: center;
        }
        .instansi {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2.2px;
            text-transform: uppercase;
            color: {{ $t['accent'] }};
            margin-top: 5px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: {{ $t['title'] }};
            letter-spacing: 1.5px;
            margin: 5px 0 3px;
            text-transform: uppercase;
        }
        .subjudul {
            font-size: 11px;
            color: #475569;
            font-style: italic;
        }
        .nomor {
            display: inline-block;
            margin-top: 7px;
            padding: 3px 14px;
            border-radius: 999px;
            background: {{ $t['thBg'] }};
            color: {{ $t['thText'] }};
            font-size: 10.5px;
            font-weight: bold;
        }
        .name {
            font-size: 24px;
            font-weight: bold;
            color: {{ $t['title'] }};
            border-bottom: 2px solid {{ $t['accent'] }};
            display: inline-block;
            padding: 0 26px 3px;
            margin: 7px 0 5px;
        }
        .meta {
            font-size: 11px;
            color: #334155;
            margin-bottom: 8px;
        }
        .desc {
            font-size: 10px;
            color: #1e293b;
            width: 96%;
            margin: 0 auto 10px;
            line-height: 1.45;
        }
        table.nilai {
            width: 84%;
            margin: 6px auto 12px;
            border-collapse: collapse;
            font-size: 11px;
            background: #ffffff;
        }
        table.nilai th, table.nilai td {
            border: 1px solid #cbd5e1;
            padding: 5px 8px;
            text-align: center;
        }
        table.nilai th {
            background: {{ $t['thBg'] }};
            color: {{ $t['thText'] }};
            font-weight: bold;
        }
        .predikat-pill {
            display: inline-block;
            padding: 2px 11px;
            border-radius: 999px;
            background: {{ $t['badgeBg'] }};
            color: #ffffff;
            font-weight: bold;
        }
        .ttd-table {
            width: 100%;
            margin-top: 14px;
            border-collapse: collapse;
        }
        .ttd-table td {
            text-align: center;
            vertical-align: top;
            font-size: 10px;
            color: #1e293b;
        }
        .ttd-img-box {
            height: 36pt;
            line-height: 36pt;
        }
        .ttd-img-box img {
            max-height: 34pt;
            max-width: 105pt;
            object-fit: contain;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    @if(!empty($t['bgImg']) && file_exists($t['bgImg']))
        <img src="{{ $t['bgImg'] }}" alt="" style="position:fixed;top:0;left:0;width:100%;height:100%;z-index:0;">
    @else
        <div class="outer-frame"></div>
        <div class="inner-frame"></div>
        <div class="corner-tl"></div>
        <div class="corner-tr"></div>
        <div class="corner-bl"></div>
        <div class="corner-br"></div>
    @endif
    <div class="content-wrap">
        @if(file_exists($logoAbs))
            <img src="{{ $logoAbs }}" alt="Logo" style="width:52px;height:52px;object-fit:contain;">
        @endif

            <div class="instansi">{{ $instansi }}</div>
            <div class="title">{{ $judul }}</div>
            @if($subjudul)<div class="subjudul">{{ $subjudul }}</div>@endif
            <div class="nomor">Nomor: {{ $penempatan->nilai?->nomor_sertifikat ?? ('PKL/' . date('Y') . '/' . str_pad((string)$penempatan->id, 4, '0', STR_PAD_LEFT)) }}</div>

            <div style="font-size:11px;color:#475569;margin-top:10px;">{{ $pembuka }}</div>
            <div class="name">{{ $penempatan->siswa?->nama_siswa }}</div>
            <div class="meta">
                <div>NISN <strong>{{ $penempatan->siswa?->nisn }}</strong> &mdash; <strong>{{ $penempatan->siswa?->kelas?->nama_kelas }}</strong></div>
                <div style="margin-top:2px;">Lokasi PKL: <strong>{{ $penempatan->dudi?->nama_dudi }}</strong> ({{ formatTanggalId($penempatan->tanggal_mulai) }} – {{ formatTanggalId($penempatan->tanggal_selesai) }})</div>
            </div>

            <div class="desc">{{ $keterangan }}</div>

            @if($tampilNilai)
                <table class="nilai">
                    <thead>
                        <tr>
                            <th>Sikap &amp; Disiplin (30%)</th>
                            <th>Kompetensi DUDI (50%)</th>
                            <th>Jurnal Harian (20%)</th>
                            <th>Nilai Akhir</th>
                            <th>Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ number_format($penempatan->nilai?->nilai_sikap ?? 0, 1) }}</td>
                            <td>{{ number_format($penempatan->nilai?->nilai_kompetensi ?? 0, 1) }}</td>
                            <td>{{ number_format($penempatan->nilai?->nilai_laporan ?? 0, 1) }}</td>
                            <td><strong>{{ number_format($penempatan->nilai?->nilai_akhir ?? 0, 1) }}</strong></td>
                            <td><span class="predikat-pill">{{ $penempatan->nilai?->predikat ?? '-' }}</span></td>
                        </tr>
                    </tbody>
                </table>
            @endif

            <table class="ttd-table">
                <tr>
                    <td width="24%" style="vertical-align:middle;">
                        <div style="border:1px solid #cbd5e1;border-radius:6px;padding:5pt;background:#ffffff;display:inline-block;">
                            <img src="{{ $qrBase64 }}" alt="QR Verifikasi" style="width:52pt;height:52pt;display:block;margin:0 auto;">
                            <div style="font-size:7.5px;color:#475569;margin-top:2pt;">Scan Verifikasi</div>
                        </div>
                    </td>
                    <td width="38%">
                        {{ $kota }}, {{ formatTanggalId($penempatan->nilai?->tanggal_sertifikat ?? now()) }}<br>
                        {{ $jabKepsek }}
                        <div class="ttd-img-box">
                            @if($ttdKepsekAbs)
                                <img src="{{ $ttdKepsekAbs }}" alt="TTD Kepsek">
                            @endif
                        </div>
                        <strong><u>{{ $namaKepsek }}</u></strong><br>
                        <span style="font-size:9px;color:#475569;">{{ $nipKepsek }}</span>
                    </td>
                    <td width="38%">
                        Mengetahui,<br>{{ $jabPemb }}
                        <div class="ttd-img-box">
                            @if($ttdGuruAbs)
                                <img src="{{ $ttdGuruAbs }}" alt="TTD Pembimbing">
                            @endif
                        </div>
                        <strong><u>{{ $penempatan->pembimbing?->name ?? 'Guru Pembimbing' }}</u></strong>
                    </td>
                </tr>
            </table>
    </div>
</body>
</html>
