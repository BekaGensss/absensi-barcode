<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor Siswa — {{ $siswa->nama_siswa }}</title>
    <style>
        @page { margin: 24pt 32pt; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 10.5px; color: #000000; line-height: 1.45; margin: 0; }
        .kop-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        .kop-logo { width: 62px; vertical-align: middle; }
        .kop-logo img { width: 52px; height: 52px; object-fit: contain; }
        .kop-text { vertical-align: middle; text-align: center; padding-right: 42px; }
        .kop-sekolah { font-size: 15px; font-weight: bold; color: #000000; text-transform: uppercase; margin: 0; }
        .kop-sub { font-size: 9.5px; color: #111111; margin: 2px 0 0; }
        .kop-line-1 { border-top: 2px solid #000000; margin-top: 6px; }
        .kop-line-2 { border-top: 0.8px solid #000000; margin-top: 2px; margin-bottom: 14px; }
        .doc-title { text-align: center; margin-bottom: 12px; }
        .doc-title h2 { font-size: 13px; margin: 0; text-transform: uppercase; letter-spacing: 0.5px; color: #000000; }
        .doc-title p { font-size: 10px; color: #111111; margin: 2px 0 0; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .meta td { padding: 3px 4px; vertical-align: top; }
        table.nilai { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.nilai th, table.nilai td { border: 1px solid #000000; padding: 6px 7px; color: #000000; }
        table.nilai th { background: #ffffff; font-weight: bold; font-size: 10px; }
        .num { text-align: center; }
        .summary-row td { font-weight: bold; }
        .bottom-grid { width: 100%; border-collapse: collapse; margin-top: 14px; }
        .bottom-grid td.col { vertical-align: top; }
        .ttd { width: 100%; margin-top: 26px; text-align: center; border-collapse: collapse; }
        .ttd td { width: 50%; vertical-align: top; color: #000000; }
        .ttd-img-box { height: 42px; line-height: 42px; }
        .ttd-img-box img { max-height: 40px; max-width: 120px; object-fit: contain; vertical-align: middle; }
    </style>
</head>
<body>
    @php
        $logoFile = $settings['logo_sekolah'] ?? 'images/logo-sekolah-circle.png';
        if (!file_exists(public_path($logoFile))) {
            $logoFile = 'images/logo-sekolah-circle.png';
        }
        $logoAbs = public_path($logoFile);
        $namaSekolah = !empty($settings['nama_sekolah']) ? $settings['nama_sekolah'] : 'SMK TEKNIK INFORMATIKA';
        $ketSekolahRaw = !empty($settings['surat_pkl_kop_sub']) ? $settings['surat_pkl_kop_sub'] : (!empty($settings['keterangan_aplikasi']) ? $settings['keterangan_aplikasi'] : 'SISKO (Sistem Informasi Sekolah)');
        $ketSekolah = str_replace(['•', ' • '], [' | ', ' | '], $ketSekolahRaw);
        $kota = $settings['sertifikat_kota'] ?? 'Jakarta';

        $namaKepsek = $settings['sertifikat_nama_kepsek'] ?? 'Drs. H. Ahmad Fauzi, M.Pd';
        $nipKepsek = $settings['sertifikat_nip_kepsek'] ?? 'NIP. 19750412 200003 1 004';
        $ttdKepsekFile = $settings['sertifikat_ttd_kepsek'] ?? null;
        $ttdKepsekAbs = ($ttdKepsekFile && file_exists(public_path($ttdKepsekFile))) ? public_path($ttdKepsekFile) : null;

        $wali = $siswa->kelas?->waliKelas;
        $ttdWaliFile = $wali?->ttd_digital;
        $ttdWaliAbs = ($ttdWaliFile && file_exists(public_path($ttdWaliFile))) ? public_path($ttdWaliFile) : null;

        $rataAkhir = $rapors->count() > 0 ? round($rapors->avg('nilai_akhir'), 2) : 0;
    @endphp

    <table class="kop-table">
        <tr>
            @if(file_exists($logoAbs))
                <td class="kop-logo"><img src="{{ $logoAbs }}" alt="Logo"></td>
            @endif
            <td class="kop-text">
                <div class="kop-sekolah">{{ $namaSekolah }}</div>
                <div class="kop-sub">{{ $ketSekolah }}</div>
            </td>
        </tr>
    </table>
    <div class="kop-line-1"></div>
    <div class="kop-line-2"></div>

    <div class="doc-title">
        <h2>Laporan Hasil Belajar Siswa (Rapor)</h2>
        <p>Tahun Ajaran {{ $ta?->tahun_mulai }}/{{ $ta?->tahun_selesai }}</p>
    </div>

    <table class="meta">
        <tr>
            <td width="16%"><strong>Nama Siswa</strong></td>
            <td width="34%">: {{ $siswa->nama_siswa }}</td>
            <td width="16%"><strong>Kelas</strong></td>
            <td width="34%">: {{ $siswa->kelas?->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>NISN</strong></td>
            <td>: {{ $siswa->nisn }}</td>
            <td><strong>Wali Kelas</strong></td>
            <td>: {{ $wali?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal Cetak</strong></td>
            <td>: {{ formatTanggalId(now('Asia/Jakarta')) }}</td>
            <td><strong>Rata-Rata Nilai</strong></td>
            <td>: <strong>{{ formatNilai($rataAkhir) }}</strong></td>
        </tr>
    </table>

    <table class="nilai">
        <thead>
            <tr>
                <th class="num" width="5%">No</th>
                <th width="29%">Mata Pelajaran</th>
                <th class="num" width="9%">Kehadiran</th>
                <th class="num" width="8%">Tugas</th>
                <th class="num" width="8%">UTS</th>
                <th class="num" width="8%">UAS</th>
                <th class="num" width="10%">Nilai Akhir</th>
                <th class="num" width="8%">Predikat</th>
                <th>Catatan Guru</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rapors as $idx => $r)
                <tr>
                    <td class="num">{{ $idx + 1 }}</td>
                    <td>{{ $r->mataPelajaran?->nama_mapel }}</td>
                    <td class="num">{{ formatNilai($r->nilai_kehadiran ?? 0) }}</td>
                    <td class="num">{{ formatNilai($r->nilai_tugas) }}</td>
                    <td class="num">{{ formatNilai($r->nilai_uts) }}</td>
                    <td class="num">{{ formatNilai($r->nilai_uas) }}</td>
                    <td class="num"><strong>{{ formatNilai($r->nilai_akhir) }}</strong></td>
                    <td class="num"><strong>{{ $r->predikat }}</strong></td>
                    <td>{{ $r->catatan_guru ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="num">Belum ada nilai rapor yang diinput.</td>
                </tr>
            @endforelse
            @if($rapors->isNotEmpty())
                <tr class="summary-row">
                    <td colspan="6" style="text-align:right;">Rata-Rata Nilai Keseluruhan</td>
                    <td class="num">{{ formatNilai($rataAkhir) }}</td>
                    <td class="num">{{ $rataAkhir >= 90 ? 'A' : ($rataAkhir >= 80 ? 'B' : ($rataAkhir >= 70 ? 'C' : 'D')) }}</td>
                    <td>{{ $rataAkhir >= 70 ? 'Tuntas' : 'Perlu Pembinaan' }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="nilai" style="margin-top: 12px;">
        <thead>
            <tr>
                <th class="num" width="5%">No</th>
                <th width="33%">Kegiatan Ekstrakurikuler</th>
                <th class="num" width="16%">Predikat</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ekskuls ?? [] as $eIdx => $ek)
                <tr>
                    <td class="num">{{ $eIdx + 1 }}</td>
                    <td>{{ $ek->ekstrakurikuler?->nama_ekskul }}</td>
                    <td class="num"><strong>{{ $ek->predikat }}</strong></td>
                    <td>{{ $ek->keterangan ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="num">Belum ada data kegiatan ekstrakurikuler.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="bottom-grid">
        <tr>
            <td class="col" width="54%" style="padding-right: 10px;">
                <table class="nilai" style="margin-top:0;">
                    <thead>
                        <tr><th colspan="4">Rekapitulasi Kehadiran</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="num">Hadir: <strong>{{ $rekapAbsen['Hadir'] }}</strong></td>
                            <td class="num">Izin: <strong>{{ $rekapAbsen['Izin'] }}</strong></td>
                            <td class="num">Sakit: <strong>{{ $rekapAbsen['Sakit'] }}</strong></td>
                            <td class="num">Alpa: <strong>{{ $rekapAbsen['Alpa'] }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </td>
            <td class="col" width="46%">
                <table class="nilai" style="margin-top:0;">
                    <thead>
                        <tr><th colspan="4">Keterangan Predikat</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="num"><strong>A</strong>: 90–100</td>
                            <td class="num"><strong>B</strong>: 80–89</td>
                            <td class="num"><strong>C</strong>: 70–79</td>
                            <td class="num"><strong>D</strong>: &lt; 70</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>Kepala Sekolah
                <div class="ttd-img-box">
                    @if($ttdKepsekAbs)
                        <img src="{{ $ttdKepsekAbs }}" alt="TTD Kepsek">
                    @endif
                </div>
                <strong><u>{{ $namaKepsek }}</u></strong><br>
                <span style="font-size:9.5px;">{{ $nipKepsek }}</span>
            </td>
            <td>
                {{ $kota }}, {{ formatTanggalId(now('Asia/Jakarta')) }}<br>
                Wali Kelas {{ $siswa->kelas?->nama_kelas }}
                <div class="ttd-img-box">
                    @if($ttdWaliAbs)
                        <img src="{{ $ttdWaliAbs }}" alt="TTD Wali Kelas">
                    @endif
                </div>
                <strong><u>{{ $wali?->name ?? 'Wali Kelas' }}</u></strong>
            </td>
        </tr>
    </table>
</body>
</html>
