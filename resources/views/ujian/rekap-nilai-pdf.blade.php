<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai Ujian</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        .header { border-bottom: 2px solid #0284c7; padding-bottom: 8px; margin-bottom: 12px; }
        h1 { font-size: 15px; margin: 0; color: #0369a1; }
        p { margin: 2px 0 0; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; }
        th { background: #e0f2fe; color: #0369a1; font-weight: bold; }
        .num { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REKAPITULASI NILAI UJIAN &amp; EVALUASI (CBT)</h1>
        <p>Tanggal Cetak: {{ now('Asia/Jakarta')->format('d M Y, H:i') }} WIB &bull; Total Peserta: {{ $sesis->count() }} &bull; Rata-rata Nilai: {{ $rataRata }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="num" width="4%">No</th>
                <th width="13%">No. Peserta</th>
                <th width="11%">NISN</th>
                <th width="18%">Nama Siswa</th>
                <th width="9%">Kelas</th>
                <th width="18%">Mata Pelajaran</th>
                <th class="num" width="7%">PG</th>
                <th class="num" width="7%">Esai</th>
                <th class="num" width="7%">Akhir</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sesis as $idx => $s)
                <tr>
                    <td class="num">{{ $idx + 1 }}</td>
                    <td>{{ $s->peserta?->nomor_peserta ?? '-' }}</td>
                    <td>{{ $s->peserta?->siswa?->nisn ?? '-' }}</td>
                    <td>{{ $s->peserta?->siswa?->nama_siswa ?? '-' }}</td>
                    <td>{{ $s->jadwal?->kelas?->nama_kelas ?? '-' }}</td>
                    <td>{{ $s->jadwal?->mataPelajaran?->nama_mapel ?? '-' }}</td>
                    <td class="num">{{ formatNilai($s->nilai_pg) }}</td>
                    <td class="num">{{ formatNilai($s->nilai_esai) }}</td>
                    <td class="num"><strong>{{ formatNilai($s->nilai_akhir) }}</strong></td>
                    <td>{{ $s->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="num">Belum ada data nilai ujian.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
