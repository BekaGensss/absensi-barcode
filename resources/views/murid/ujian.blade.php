@extends('layouts.murid')

@section('title', 'Ujian & CBT Murid')

@section('content')
<div class="max-w-6xl mx-auto space-y-5">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 text-white shadow-lg shadow-sky-500/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-extrabold">Ujian &amp; CBT</h1>
            <p class="text-sky-100 text-xs mt-1">
                @if($periodeUjianAktif)
                    Periode Aktif: <strong class="text-white">{{ $periodeUjianAktif->nama_periode }}</strong>
                @else
                    Belum ada periode ujian aktif saat ini.
                @endif
            </p>
        </div>
        @if($pesertaUjianSiswa)
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                <span class="px-3 py-1.5 rounded-xl bg-white/20">No. Peserta: {{ $pesertaUjianSiswa->nomor_peserta }}</span>
                <span class="px-3 py-1.5 rounded-xl bg-white/20">Ruang: {{ $pesertaUjianSiswa->ruang?->kode_ruang }} (Kursi {{ str_pad((string)$pesertaUjianSiswa->nomor_kursi, 2, '0', STR_PAD_LEFT) }})</span>
                <a href="{{ route('ujian.siswa.kartu', $siswa->nisn) }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-white text-sky-700 font-extrabold shadow-sm">
                    <i class="fas fa-id-badge mr-1"></i> Kartu Peserta
                </a>
            </div>
        @endif
    </div>

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6">
        <h2 class="font-display text-base font-extrabold text-slate-800 mb-4">Jadwal Ujian Kelas {{ $siswa->kelas?->nama_kelas }}</h2>
        <div class="space-y-3">
            @forelse($jadwalUjianKelas as $j)
                @php
                    $sesi = $sesiMap->get($j->id);
                    $tglStr = $j->tanggal instanceof \Carbon\CarbonInterface ? $j->tanggal->format('Y-m-d') : substr((string) $j->tanggal, 0, 10);
                    $waktuMulai = \Carbon\Carbon::parse($tglStr . ' ' . $j->jam_mulai, 'Asia/Jakarta');
                    $waktuSelesai = \Carbon\Carbon::parse($tglStr . ' ' . $j->jam_selesai, 'Asia/Jakarta');
                    $nowWib = now('Asia/Jakarta');
                    $isTerlewat = $nowWib->gt($waktuSelesai);
                    $isBelumMulai = $nowWib->lt($waktuMulai);
                @endphp
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="font-extrabold text-slate-800 text-sm">{{ $j->mataPelajaran?->nama_mapel }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ formatTanggalId($j->tanggal) }} &middot; {{ substr((string) $j->jam_mulai, 0, 5) }} - {{ substr((string) $j->jam_selesai, 0, 5) }} WIB &middot; Ruang {{ $j->ruang?->kode_ruang ?? '-' }}
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($sesi && $sesi->status === 'selesai')
                            <span class="px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-700 text-xs font-extrabold">Selesai</span>
                            <a href="{{ route('ujian.siswa.pdf', $sesi->id) }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-sky-600 text-white text-xs font-extrabold">Hasil PDF</a>
                        @elseif($isTerlewat)
                            <span class="px-3.5 py-1.5 rounded-xl bg-rose-100 text-rose-700 text-xs font-extrabold">
                                <i class="fas fa-clock mr-1"></i> Terlewat
                            </span>
                        @elseif($isBelumMulai)
                            <span class="px-3.5 py-1.5 rounded-xl bg-amber-100 text-amber-700 text-xs font-extrabold">
                                <i class="fas fa-hourglass-start mr-1"></i> Belum Dimulai
                            </span>
                        @elseif($sesi)
                            <a href="{{ route('ujian.siswa.kerjakan', $sesi->id) }}" class="px-4 py-2 rounded-xl bg-amber-500 text-white text-xs font-extrabold">Lanjutkan Ujian</a>
                        @else
                            <a href="{{ route('ujian.siswa.portal', $j->id) }}" class="px-4 py-2 rounded-xl bg-sky-600 text-white text-xs font-extrabold">Masuk Ruang Ujian</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-500">Belum ada jadwal ujian untuk kelas Anda pada periode aktif ini.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
