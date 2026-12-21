<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SKL — {{ $siswa->nama_siswa }}</title>
    <style>
        @page { margin: 22pt 36pt 24pt 36pt; }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 10.5px;
            color: #000000;
            line-height: 1.45;
            margin: 0;
        }
        .kop-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        .kop-logo { width: 60px; vertical-align: middle; }
        .kop-logo img { width: 52px; height: 52px; object-fit: contain; }
        .kop-text { vertical-align: middle; text-align: center; padding-right: 40px; }
        .kop-sekolah { font-size: 15px; font-weight: bold; text-transform: uppercase; margin: 0; letter-spacing: 0.3px; }
        .kop-npsn { font-size: 9.5px; font-weight: bold; margin: 2px 0 0; }
        .kop-sub { font-size: 9px; margin: 2px 0 0; }
        .kop-line-1 { border-top: 2px solid #000000; margin-top: 6px; }
        .kop-line-2 { border-top: 0.8px solid #000000; margin-top: 2px; margin-bottom: 14px; }
        .doc-title { text-align: center; margin-bottom: 14px; }
        .doc-title h2 { font-size: 13.5px; margin: 0; text-transform: uppercase; text-decoration: underline; letter-spacing: 0.5px; }
        .doc-title p { font-size: 10px; margin: 4px 0 0; }
        .meta { width: 100%; border-collapse: collapse; margin: 12px 0 14px 12px; }
        .meta td { padding: 3px 4px; vertical-align: top; }
        .status-box {
            border: 1.8px solid #000000;
            text-align: center;
            padding: 9px 14px;
            margin: 14px auto 16px;
            width: 58%;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1.2px;
        }
        table.nilai { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.nilai th, table.nilai td { border: 1px solid #000000; padding: 5px 8px; }
        table.nilai th { background: #ffffff; font-weight: bold; font-size: 10px; }
        .num { text-align: center; }
        .ttd-wrap { width: 100%; margin-top: 22px; border-collapse: collapse; page-break-inside: avoid; }
        .ttd-wrap td { vertical-align: top; }
        .ttd-area { position: relative; height: 60px; margin: 4px auto; width: 150px; text-align: center; }
        .ttd-img { max-height: 46px; max-width: 130px; object-fit: contain; position: relative; z-index: 2; margin-top: 6px; }
        .stempel-img {
            position: absolute;
            left: -14px;
            top: -6px;
            width: 72px;
            height: 72px;
            object-fit: contain;
            opacity: 0.78;
            z-index: 1;
        }
        .qr-box {
            padding: 2px 0;
            display: inline-block;
            text-align: center;
        }
        .page-break { page-break-before: always; }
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
        $npsn = !empty($settings['npsn_sekolah']) ? $settings['npsn_sekolah'] : '20109999';
        $ketSekolahRaw = !empty($settings['surat_pkl_kop_sub'])
            ? $settings['surat_pkl_kop_sub']
            : (!empty($settings['keterangan_aplikasi']) ? $settings['keterangan_aplikasi'] : 'Jl. Pendidikan Raya No. 123 | Telp. (021) 555-0192 | Email: humas@smkti.sch.id');
        $ketSekolah = str_replace(['•', ' • '], [' | ', ' | '], $ketSekolahRaw);

        $kota = $settings['skl_kota'] ?? ($settings['sertifikat_kota'] ?? 'Jakarta');
        $judulSkl = $settings['skl_judul'] ?? 'SURAT KETERANGAN LULUS (SKL)';
        $pembuka = $settings['skl_isi_pembuka'] ?? 'Kepala Sekolah menerangkan bahwa peserta didik di bawah ini telah memenuhi seluruh kriteria kelulusan satuan pendidikan sesuai hasil rapat pleno dewan guru:';
        $penutup = $settings['skl_isi_penutup'] ?? 'Surat Keterangan Lulus ini diterbitkan sebagai bukti kelulusan resmi peserta didik dan berlaku hingga Ijazah asli diterbitkan oleh satuan pendidikan sesuai ketentuan yang berlaku.';
        if (str_contains($penutup, 'pengganti ijazah sementara')) {
            $penutup = 'Surat Keterangan Lulus ini diterbitkan sebagai bukti kelulusan resmi peserta didik dan berlaku hingga Ijazah asli diterbitkan oleh satuan pendidikan sesuai ketentuan yang berlaku.';
        }

        $namaKepsek = $settings['sertifikat_nama_kepsek'] ?? 'Drs. H. Ahmad Fauzi, M.Pd';
        $nipKepsek = $settings['sertifikat_nip_kepsek'] ?? 'NIP. 19750412 200003 1 004';
        $ttdKepsekFile = $settings['sertifikat_ttd_kepsek'] ?? null;
        $ttdKepsekAbs = ($ttdKepsekFile && file_exists(public_path($ttdKepsekFile))) ? public_path($ttdKepsekFile) : null;
        $stempelAbs = public_path('images/stempel-sekolah.png');

        $tampilkanNilai = ($settings['skl_tampilkan_nilai'] ?? '1') === '1';

        $programKeahlian = $siswa->program_keahlian ?: ($settings['skl_program_keahlian_default'] ?? 'Teknik Komputer dan Jaringan');
        $ttl = ($siswa->tempat_lahir ?: 'Jakarta') . ', ' . ($siswa->tanggal_lahir ? formatTanggalId($siswa->tanggal_lahir) : '14 Mei 2008');
        $nisDisplay = ($siswa->nis ?: substr((string) $siswa->nisn, -6)) . ' / ' . $siswa->nisn;
        $ortuDisplay = $siswa->nama_orang_tua ?: '-';

        $qrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(56)
            ->margin(0)
            ->generate(route('kelulusan.verifikasi-skl', $kelulusan->id));
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
    @endphp

    {{-- HALAMAN 1: SURAT KETERANGAN LULUS RESMI --}}
    <table class="kop-table">
        <tr>
            @if(file_exists($logoAbs))
                <td class="kop-logo"><img src="{{ $logoAbs }}" alt="Logo"></td>
            @endif
            <td class="kop-text">
                <div class="kop-sekolah">{{ $namaSekolah }}</div>
                <div class="kop-npsn">NPSN: {{ $npsn }}</div>
                <div class="kop-sub">{{ $ketSekolah }}</div>
            </td>
        </tr>
    </table>
    <div class="kop-line-1"></div>
    <div class="kop-line-2"></div>

    <div class="doc-title">
        <h2>{{ $judulSkl }}</h2>
        <p>Nomor: <strong>{{ $kelulusan->nomor_skl ?: ('421.5/' . str_pad((string) $siswa->id, 3, '0', STR_PAD_LEFT) . '/SKL/SMK-TI/' . date('Y')) }}</strong></p>
    </div>

    <p style="text-align: justify; margin: 0 0 8px;">{{ $pembuka }}</p>

    <table class="meta">
        <tr><td width="185"><strong>Nama Peserta Didik</strong></td><td width="12">:</td><td><strong>{{ $siswa->nama_siswa }}</strong></td></tr>
        <tr><td><strong>Tempat, Tanggal Lahir</strong></td><td>:</td><td>{{ $ttl }}</td></tr>
        <tr><td><strong>Nama Orang Tua / Wali</strong></td><td>:</td><td>{{ $ortuDisplay }}</td></tr>
        <tr><td><strong>NIS / NISN</strong></td><td>:</td><td>{{ $nisDisplay }}</td></tr>
        <tr><td><strong>Program / Konsentrasi Keahlian</strong></td><td>:</td><td>{{ $programKeahlian }}</td></tr>
        <tr><td><strong>Kelas / Tahun Ajaran</strong></td><td>:</td><td>{{ $siswa->kelas?->nama_kelas ?? $siswa->kelas_terakhir ?? '-' }} | {{ $ta?->tahun_mulai }}/{{ $ta?->tahun_selesai }}</td></tr>
        <tr><td><strong>Rata-Rata Nilai Akhir</strong></td><td>:</td><td><strong>{{ formatNilai($kelulusan->nilai_rata_rapor) }}</strong></td></tr>
    </table>

    <div class="status-box">
        DINYATAKAN: {{ $kelulusan->status === 'lulus' ? 'LULUS' : ($kelulusan->status === 'ditunda' ? 'DITUNDA' : 'TIDAK LULUS') }}
    </div>

    <p style="text-align: justify; margin: 0 0 10px;">{{ $penutup }}</p>

    @if($tampilkanNilai && $rapors->isNotEmpty())
        <p style="font-size: 9.5px; font-style: italic; margin: 0 0 6px;">
            Daftar nilai hasil belajar tercantum pada halaman lampiran yang merupakan bagian tidak terpisahkan dari Surat Keterangan Lulus ini.
        </p>
    @endif

    <table class="ttd-wrap">
        <tr>
            <td width="46%" style="vertical-align: middle;">
                <div class="qr-box">
                    <img src="{{ $qrBase64 }}" alt="QR Verifikasi SKL" style="width: 50pt; height: 50pt; display: block; margin: 0 auto;">
                    <div style="font-size: 7.5px; margin-top: 3px; font-weight: bold;">Scan Verifikasi Keaslian SKL</div>
                </div>
            </td>
            <td width="54%" style="text-align: center;">
                Ditetapkan di {{ $kota }}, {{ formatTanggalId($kelulusan->tanggal_lulus ?? now('Asia/Jakarta')) }}<br>
                Kepala Sekolah,
                <div class="ttd-area">
                    @if(file_exists($stempelAbs))
                        <img src="{{ $stempelAbs }}" alt="Stempel Sekolah" class="stempel-img">
                    @endif
                    @if($ttdKepsekAbs)
                        <img src="{{ $ttdKepsekAbs }}" alt="TTD Kepsek" class="ttd-img" style="vertical-align: middle;">
                    @endif
                </div>
                <strong><u>{{ $namaKepsek }}</u></strong><br>
                <span style="font-size: 9.5px;">{{ $nipKepsek }}</span>
            </td>
        </tr>
    </table>

    {{-- HALAMAN 2: LAMPIRAN DAFTAR NILAI (DISTINCT MAPEL, TIDAK TERPOTONG) --}}
    @if($tampilkanNilai && $rapors->isNotEmpty())
        <div class="page-break"></div>

        <table class="kop-table">
            <tr>
                @if(file_exists($logoAbs))
                    <td class="kop-logo"><img src="{{ $logoAbs }}" alt="Logo"></td>
                @endif
                <td class="kop-text">
                    <div class="kop-sekolah">{{ $namaSekolah }}</div>
                    <div class="kop-npsn">NPSN: {{ $npsn }}</div>
                    <div class="kop-sub">LAMPIRAN SURAT KETERANGAN LULUS</div>
                </td>
            </tr>
        </table>
        <div class="kop-line-1"></div>
        <div class="kop-line-2"></div>

        <table class="meta" style="margin: 6px 0 10px 0;">
            <tr><td width="150"><strong>Nomor SKL</strong></td><td width="10">:</td><td>{{ $kelulusan->nomor_skl ?: '-' }}</td></tr>
            <tr><td><strong>Nama Peserta Didik</strong></td><td>:</td><td><strong>{{ $siswa->nama_siswa }}</strong></td></tr>
            <tr><td><strong>NIS / NISN</strong></td><td>:</td><td>{{ $nisDisplay }}</td></tr>
            <tr><td><strong>Program Keahlian</strong></td><td>:</td><td>{{ $programKeahlian }}</td></tr>
        </table>

        <table class="nilai">
            <thead>
                <tr>
                    <th class="num" width="7%">No</th>
                    <th width="55%">Mata Pelajaran</th>
                    <th class="num" width="19%">Nilai Akhir</th>
                    <th class="num" width="19%">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rapors as $idx => $r)
                    <tr>
                        <td class="num">{{ $idx + 1 }}</td>
                        <td>{{ $r->mataPelajaran?->nama_mapel }}</td>
                        <td class="num">{{ formatNilai($r->nilai_akhir) }}</td>
                        <td class="num"><strong>{{ $r->predikat }}</strong></td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2" style="text-align: right; font-weight: bold;">Rata-Rata Nilai Akhir</td>
                    <td class="num"><strong>{{ formatNilai($kelulusan->nilai_rata_rapor) }}</strong></td>
                    <td class="num"><strong>{{ $kelulusan->nilai_rata_rapor >= 90 ? 'A' : ($kelulusan->nilai_rata_rapor >= 80 ? 'B' : 'C') }}</strong></td>
                </tr>
            </tbody>
        </table>

        <table class="ttd-wrap" style="margin-top: 18px;">
            <tr>
                <td width="52%"></td>
                <td width="48%" style="text-align: center;">
                    {{ $kota }}, {{ formatTanggalId($kelulusan->tanggal_lulus ?? now('Asia/Jakarta')) }}<br>
                    Kepala Sekolah,
                    <div class="ttd-area">
                        @if(file_exists($stempelAbs))
                            <img src="{{ $stempelAbs }}" alt="Stempel Sekolah" class="stempel-img">
                        @endif
                        @if($ttdKepsekAbs)
                            <img src="{{ $ttdKepsekAbs }}" alt="TTD Kepsek" class="ttd-img" style="vertical-align: middle;">
                        @endif
                    </div>
                    <strong><u>{{ $namaKepsek }}</u></strong><br>
                    <span style="font-size: 9.5px;">{{ $nipKepsek }}</span>
                </td>
            </tr>
        </table>
    @endif
</body>
</html>
