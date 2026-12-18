<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Ujian - {{ $jadwal->mataPelajaran?->nama_mapel }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekolah.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@media print { .no-print { display: none !important; } }</style>
</head>
<body class="bg-slate-100 p-8 font-serif text-slate-900">
    <div class="no-print max-w-3xl mx-auto mb-6 flex justify-between items-center bg-white p-4 rounded-xl shadow-sm font-sans">
        <span class="font-bold text-sm">Pratinjau Cetak Berita Acara</span>
        <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-sky-600 text-white font-bold text-xs">Cetak / Simpan PDF</button>
    </div>

    <div class="max-w-3xl mx-auto bg-white p-10 shadow-sm border border-slate-200 space-y-6">
        <div class="flex items-center gap-4 border-b-2 border-slate-800 pb-4">
            <img src="{{ asset('images/logo-sekolah.jpg') }}" alt="Logo" class="w-16 h-16 rounded-full object-cover">
            <div class="text-center flex-1">
                <h1 class="text-xl font-bold uppercase">Berita Acara Pelaksanaan {{ $jadwal->periode?->jenis }}</h1>
                <p class="text-sm font-semibold">{{ $jadwal->periode?->nama_periode }} (TA {{ $jadwal->periode?->tahunAjaran?->tahun_mulai }}/{{ $jadwal->periode?->tahunAjaran?->tahun_selesai }})</p>
            </div>
        </div>

        <table class="w-full text-sm">
            <tr><td class="py-1 w-44">Hari / Tanggal</td><td>: <strong>{{ $jadwal->tanggal->translatedFormat('l, d F Y') }}</strong></td></tr>
            <tr><td class="py-1">Waktu Pelaksanaan</td><td>: {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</td></tr>
            <tr><td class="py-1">Mata Pelajaran</td><td>: <strong>{{ $jadwal->mataPelajaran?->nama_mapel }}</strong></td></tr>
            <tr><td class="py-1">Kelas / Ruang</td><td>: {{ $jadwal->kelas?->nama_kelas }} / {{ $jadwal->ruang?->kode_ruang }} ({{ $jadwal->ruang?->nama_ruang }})</td></tr>
            <tr><td class="py-1">Jumlah Seharusnya</td><td>: {{ $jadwal->beritaAcara?->jumlah_seharusnya ?? $pesertas->count() }} Siswa</td></tr>
            <tr><td class="py-1">Jumlah Hadir</td><td>: {{ $jadwal->beritaAcara?->jumlah_hadir ?? $absenMap->where('status', 'Hadir')->count() }} Siswa</td></tr>
            <tr><td class="py-1">Jumlah Tidak Hadir</td><td>: {{ $jadwal->beritaAcara?->jumlah_tidak_hadir ?? 0 }} Siswa</td></tr>
        </table>

        <div>
            <h2 class="font-bold text-sm mb-2">Catatan Kejadian Selama Ujian:</h2>
            <div class="p-4 border border-slate-300 rounded text-sm min-h-[70px]">
                {{ $jadwal->beritaAcara?->catatan_kejadian ?? 'Ujian berjalan dengan tertib dan lancar.' }}
            </div>
        </div>

        @php
            $tidakHadir = $pesertas->filter(fn($p) => ($absenMap->get($p->id)?->status ?? 'Hadir') !== 'Hadir');
        @endphp
        @if($tidakHadir->isNotEmpty())
            <div>
                <h2 class="font-bold text-sm mb-2">Daftar Peserta Tidak Hadir:</h2>
                <table class="w-full text-xs border border-slate-300 border-collapse">
                    <thead>
                        <tr class="bg-slate-100">
                            <th class="border border-slate-300 p-2 text-left">No. Peserta</th>
                            <th class="border border-slate-300 p-2 text-left">Nama Siswa</th>
                            <th class="border border-slate-300 p-2 text-left">Status</th>
                            <th class="border border-slate-300 p-2 text-left">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tidakHadir as $th)
                            @php $ab = $absenMap->get($th->id); @endphp
                            <tr>
                                <td class="border border-slate-300 p-2">{{ $th->nomor_peserta }}</td>
                                <td class="border border-slate-300 p-2">{{ $th->siswa?->nama_siswa }}</td>
                                <td class="border border-slate-300 p-2">{{ $ab?->status }}</td>
                                <td class="border border-slate-300 p-2">{{ $ab?->keterangan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="grid grid-cols-2 gap-8 pt-10 text-sm text-center">
            <div>
                <p>Mengetahui,</p>
                <p>Kepala Sekolah</p>
                <div class="h-16"></div>
                <p class="font-bold underline">_________________________</p>
            </div>
            <div>
                <p>Pengawas Ruang Ujian</p>
                <p>&nbsp;</p>
                <div class="h-16"></div>
                <p class="font-bold underline">{{ $jadwal->pengawas?->name ?? '_________________________' }}</p>
            </div>
        </div>
    </div>
</body>
</html>
