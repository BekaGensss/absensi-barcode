<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Peserta Ujian</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekolah.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .cards-grid {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 10px !important;
                max-width: 100% !important;
            }
            .card-ujian {
                break-inside: avoid;
                page-break-inside: avoid;
                padding: 12px !important;
                border-radius: 14px !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 font-sans text-slate-800">
    <div class="no-print max-w-5xl mx-auto mb-6 flex items-center justify-between bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="font-extrabold text-lg text-slate-800">Cetak Kartu Peserta Ujian ({{ $pesertas->count() }} Kartu)</h1>
            <p class="text-xs text-slate-500">{{ $periode?->nama_periode ?? 'Periode Ujian' }}</p>
        </div>
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-sky-600 text-white font-bold text-sm hover:bg-sky-700">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="cards-grid max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($pesertas as $ps)
            <div class="card-ujian bg-white border-2 border-sky-600 rounded-2xl p-4 shadow-sm space-y-3">
                <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
                    <img src="{{ asset('images/logo-sekolah.jpg') }}" alt="Logo" class="w-11 h-11 rounded-full object-cover">
                    <div class="flex-1">
                        <div class="text-xs font-extrabold text-sky-700 uppercase">Kartu Peserta {{ $periode?->jenis ?? 'Ujian' }}</div>
                        <div class="text-sm font-black text-slate-900">{{ $periode?->nama_periode }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-[10px] text-slate-400 uppercase font-bold">No. Peserta</div>
                        <div class="font-mono font-extrabold text-xs text-sky-700">{{ $ps->nomor_peserta }}</div>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3">
                    <div class="space-y-1 text-xs flex-1 min-w-0">
                        <div><span class="text-slate-400">Nama:</span> <strong class="text-slate-800">{{ $ps->siswa?->nama_siswa }}</strong></div>
                        <div><span class="text-slate-400">NISN:</span> <span class="font-mono font-semibold">{{ $ps->siswa?->nisn }}</span></div>
                        <div><span class="text-slate-400">Kelas:</span> <strong>{{ $ps->siswa?->kelas?->nama_kelas }}</strong></div>
                        <div class="whitespace-nowrap"><span class="text-slate-400">Ruang:</span> <strong>{{ $ps->ruang?->kode_ruang }} / Kursi {{ str_pad((string)$ps->nomor_kursi, 2, '0', STR_PAD_LEFT) }}</strong></div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <div class="w-16 h-20 rounded-xl overflow-hidden border border-slate-200 bg-slate-50 flex items-center justify-center">
                            @if($ps->siswa?->foto && file_exists(public_path($ps->siswa->foto)))
                                <img src="{{ asset($ps->siswa->foto) }}" alt="Foto {{ $ps->siswa->nama_siswa }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-[10px] font-bold text-slate-400 text-center px-1">Pas Foto</span>
                            @endif
                        </div>
                        <div class="p-1.5 border border-slate-200 rounded-xl bg-white shrink-0">
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(70)->generate((string) ($ps->siswa?->nisn ?? $ps->nomor_peserta)) !!}
                        </div>
                    </div>
                </div>

                @php $kelasJadwals = $jadwalsByKelas->get($ps->siswa?->kelas_id, collect()); @endphp
                @if($kelasJadwals->isNotEmpty())
                    <div class="border-t border-slate-100 pt-2">
                        <div class="text-[10px] font-bold uppercase text-slate-400 mb-1">Jadwal Ujian Kelas</div>
                        <div class="grid grid-cols-1 gap-1 text-[11px]">
                            @foreach($kelasJadwals as $jd)
                                <div class="flex justify-between bg-slate-50 px-2 py-1 rounded">
                                    <span class="font-semibold text-slate-700">{{ $jd->mataPelajaran?->nama_mapel }}</span>
                                    <span class="text-slate-500">{{ $jd->tanggal->format('d/m') }} &bull; {{ substr($jd->jam_mulai, 0, 5) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>
