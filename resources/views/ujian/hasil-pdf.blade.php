<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Hasil Ujian — {{ $sesi->peserta?->nomor_peserta }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.45; }
        .header { border-bottom: 2px solid #0284c7; padding-bottom: 10px; margin-bottom: 14px; }
        .title { font-size: 16px; font-weight: bold; color: #0369a1; margin: 0; }
        .sub { font-size: 11px; color: #475569; margin: 2px 0 0; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .meta-table td { padding: 4px 6px; vertical-align: top; }
        .score-box { background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 6px; padding: 10px; margin-bottom: 16px; }
        .score-table { width: 100%; text-align: center; border-collapse: collapse; }
        .score-val { font-size: 16px; font-weight: bold; color: #0284c7; }
        .q-card { border: 1px solid #e2e8f0; border-radius: 6px; padding: 9px 11px; margin-bottom: 10px; page-break-inside: avoid; }
        .q-head { font-weight: bold; font-size: 10px; color: #0369a1; margin-bottom: 4px; }
        .q-text { font-weight: bold; margin-bottom: 5px; color: #0f172a; }
        .ans-row { font-size: 10px; color: #334155; }
        .badge-ok { color: #059669; font-weight: bold; }
        .badge-no { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">BUKTI HASIL UJIAN &amp; PEMBAHASAN ({{ $sesi->jadwal?->periode?->jenis ?? 'UJIAN' }})</p>
        <p class="sub">{{ $sesi->jadwal?->periode?->nama_periode }} &bull; {{ $sesi->jadwal?->mataPelajaran?->nama_mapel }}</p>
    </div>

    <table class="meta-table">
        <tr>
            <td width="18%"><strong>Nama Siswa</strong></td>
            <td width="32%">: {{ $sesi->peserta?->siswa?->nama_siswa }}</td>
            <td width="18%"><strong>No. Peserta</strong></td>
            <td width="32%">: {{ $sesi->peserta?->nomor_peserta }}</td>
        </tr>
        <tr>
            <td><strong>NISN</strong></td>
            <td>: {{ $sesi->peserta?->siswa?->nisn }}</td>
            <td><strong>Kelas</strong></td>
            <td>: {{ $sesi->jadwal?->kelas?->nama_kelas }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal Ujian</strong></td>
            <td>: {{ $sesi->jadwal?->tanggal?->format('d M Y') }}</td>
            <td><strong>Status</strong></td>
            <td>: {{ $sesi->status }}</td>
        </tr>
    </table>

    <div class="score-box">
        <table class="score-table">
            <tr>
                <td>
                    <div>Nilai Pilihan Ganda</div>
                    <div class="score-val">{{ formatNilai($sesi->nilai_pg) }}</div>
                </td>
                <td>
                    <div>Nilai Esai</div>
                    <div class="score-val">{{ formatNilai($sesi->nilai_esai) }}</div>
                </td>
                <td>
                    <div>Nilai Akhir</div>
                    <div class="score-val" style="color: #059669;">{{ formatNilai($sesi->nilai_akhir) }}</div>
                </td>
            </tr>
        </table>
    </div>

    @foreach($sesi->jawabans as $idx => $jwb)
        @php $soal = $jwb->soal; @endphp
        @if($soal)
            <div class="q-card">
                <div class="q-head">
                    Soal No. {{ $idx + 1 }} ({{ $soal->tipe === 'pg' ? 'Pilihan Ganda' : 'Esai' }}) &bull; Skor: {{ formatNilai($jwb->skor) }} / {{ formatNilai($soal->bobot) }}
                </div>
                <div class="q-text">{{ $soal->pertanyaan }}</div>

                @if($soal->tipe === 'pg')
                    <div class="ans-row">
                        @foreach($soal->opsiList() as $lbl => $teks)
                            <div>{{ $lbl }}. {{ $teks }}</div>
                        @endforeach
                    </div>
                    <div class="ans-row" style="margin-top: 4px;">
                        <strong>Jawaban Anda:</strong> {{ $jwb->jawaban ?? '-' }} &nbsp;|&nbsp;
                        <strong>Kunci Jawaban:</strong> {{ $soal->kunci_jawaban }} &nbsp;|&nbsp;
                        <span class="{{ $jwb->is_benar ? 'badge-ok' : 'badge-no' }}">
                            {{ $jwb->is_benar ? 'BENAR' : 'SALAH' }}
                        </span>
                    </div>
                @else
                    <div class="ans-row">
                        <strong>Jawaban Anda:</strong> {{ $jwb->jawaban ?? '(Tidak dijawab)' }}
                    </div>
                @endif
            </div>
        @endif
    @endforeach
</body>
</html>
