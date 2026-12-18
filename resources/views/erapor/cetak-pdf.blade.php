<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor Siswa — {{ $siswa->nama_siswa }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 2px solid #0284c7; padding-bottom: 8px; margin-bottom: 14px; }
        h1 { font-size: 16px; margin: 0; color: #0369a1; }
        p { margin: 2px 0 0; color: #475569; }
        .meta { width: 100%; margin-bottom: 12px; }
        .meta td { padding: 3px 4px; }
        table.nilai { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.nilai th, table.nilai td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        table.nilai th { background: #e0f2fe; color: #0369a1; font-weight: bold; }
        .num { text-align: center; }
        .ttd { width: 100%; margin-top: 36px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN HASIL BELAJAR SISWA (e-RAPOR)</h1>
        <p>SMK TEKNIK INFORMATIKA &bull; Tahun Ajaran {{ $ta?->tahun_mulai }}/{{ $ta?->tahun_selesai }}</p>
    </div>

    <table class="meta">
        <tr>
            <td width="16%"><strong>Nama Siswa</strong></td>
            <td width="34%">: {{ $siswa->nama_siswa }}</td>
            <td width="16%"><strong>Kelas</strong></td>
            <td width="34%">: {{ $siswa->kelas?->nama_kelas }}</td>
        </tr>
        <tr>
            <td><strong>NISN</strong></td>
            <td>: {{ $siswa->nisn }}</td>
            <td><strong>Tanggal Cetak</strong></td>
            <td>: {{ now('Asia/Jakarta')->format('d M Y') }}</td>
        </tr>
    </table>

    <table class="nilai">
        <thead>
            <tr>
                <th class="num" width="5%">No</th>
                <th width="32%">Mata Pelajaran</th>
                <th class="num" width="10%">Tugas</th>
                <th class="num" width="10%">UTS</th>
                <th class="num" width="10%">UAS</th>
                <th class="num" width="11%">Nilai Akhir</th>
                <th class="num" width="9%">Predikat</th>
                <th width="13%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rapors as $idx => $r)
                <tr>
                    <td class="num">{{ $idx + 1 }}</td>
                    <td>{{ $r->mataPelajaran?->nama_mapel }}</td>
                    <td class="num">{{ formatNilai($r->nilai_tugas) }}</td>
                    <td class="num">{{ formatNilai($r->nilai_uts) }}</td>
                    <td class="num">{{ formatNilai($r->nilai_uas) }}</td>
                    <td class="num"><strong>{{ formatNilai($r->nilai_akhir) }}</strong></td>
                    <td class="num"><strong>{{ $r->predikat }}</strong></td>
                    <td>{{ $r->catatan_guru ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="num">Belum ada nilai rapor yang diinput.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="nilai" style="margin-top: 16px; width: 55%;">
        <thead>
            <tr><th colspan="4">Rekapitulasi Kehadiran</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>Hadir: <strong>{{ $rekapAbsen['Hadir'] }}</strong></td>
                <td>Izin: <strong>{{ $rekapAbsen['Izin'] }}</strong></td>
                <td>Sakit: <strong>{{ $rekapAbsen['Sakit'] }}</strong></td>
                <td>Alpa: <strong>{{ $rekapAbsen['Alpa'] }}</strong></td>
            </tr>
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td width="50%">
                Mengetahui,<br>Kepala Sekolah
                <br><br><br><br>
                <strong>_________________________</strong>
            </td>
            <td width="50%">
                Wali Kelas
                <br><br><br><br><br>
                <strong>_________________________</strong>
            </td>
        </tr>
    </table>
</body>
</html>
