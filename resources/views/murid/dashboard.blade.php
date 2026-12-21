@extends('layouts.murid')

@section('title', 'Dashboard Murid')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Banner Sambutan -->
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-teal-500 p-6 sm:p-8 text-white shadow-lg shadow-sky-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 text-[11px] font-extrabold uppercase tracking-wider">
                    <i class="fas fa-user-check"></i> Portal Murid Resmi
                </span>
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold mt-2">Selamat Datang, {{ $siswa->nama_siswa }}!</h1>
                <p class="text-sky-100 text-sm mt-1">
                    {{ $siswa->kelas?->nama_kelas ?? '-' }} &middot; NISN: <span class="font-mono font-bold text-white">{{ $siswa->nisn }}</span>
                    @if($ta) &middot; TA {{ $ta->tahun_mulai }}/{{ $ta->tahun_selesai }} @endif
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('kelulusan.portal') }}" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs shadow-sm hover:bg-sky-50 transition">
                    <i class="fas fa-award mr-1.5"></i> Cek Kelulusan &amp; SKL
                </a>
            </div>
        </div>
    </div>

    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('murid.absensi') }}" class="bg-white/95 rounded-3xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase text-slate-400">Kehadiran</span>
                <span class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="fas fa-calendar-check"></i></span>
            </div>
            <div class="font-display text-2xl font-extrabold text-slate-900 mt-3">{{ $hadirCount }} Hadir</div>
            <div class="text-xs text-slate-500 mt-1">{{ $izinSakitCount }} Izin/Sakit tercatat</div>
        </a>

        <a href="{{ route('murid.ujian') }}" class="bg-white/95 rounded-3xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase text-slate-400">Ujian &amp; CBT</span>
                <span class="w-10 h-10 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center"><i class="fas fa-laptop-file"></i></span>
            </div>
            <div class="font-display text-2xl font-extrabold text-slate-900 mt-3">{{ $jadwalCount }} Jadwal</div>
            <div class="text-xs text-slate-500 mt-1">Lihat kartu peserta &amp; soal</div>
        </a>

        <a href="{{ route('murid.tugas') }}" class="bg-white/95 rounded-3xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase text-slate-400">e-Tugas</span>
                <span class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center"><i class="fas fa-clipboard-list"></i></span>
            </div>
            <div class="font-display text-2xl font-extrabold text-slate-900 mt-3">{{ $tugasSelesaiCount }} / {{ $tugasCount }}</div>
            <div class="text-xs text-slate-500 mt-1">Tugas dikumpulkan</div>
        </a>

        <a href="{{ route('kelulusan.portal') }}" class="bg-white/95 rounded-3xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase text-slate-400">Kelulusan &amp; SKL</span>
                <span class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center"><i class="fas fa-award"></i></span>
            </div>
            <div class="font-display text-xl font-extrabold text-slate-900 mt-3">
                @if($kelulusan)
                    {{ $kelulusan->status === 'lulus' ? 'LULUS' : strtoupper($kelulusan->status) }}
                @else
                    Belum Tersedia
                @endif
            </div>
            <div class="text-xs text-slate-500 mt-1">Lihat ucapan &amp; unduh SKL</div>
        </a>
    </div>

    <!-- Riwayat Absensi & Pintasan Layanan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display text-base font-extrabold text-slate-800">Riwayat Absensi Terbaru</h2>
                <a href="{{ route('murid.absensi') }}" class="text-xs font-bold text-sky-600 hover:underline">Buka Detail &rarr;</a>
            </div>
            <div class="space-y-2.5">
                @forelse($absensiTerbaru as $ab)
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                        <div>
                            <div class="font-bold text-slate-800">{{ formatTanggalId($ab->tanggal) }}</div>
                            <div class="text-slate-400">{{ $ab->jam_masuk ? 'Masuk: ' . $ab->jam_masuk : 'Tanpa jam masuk' }}</div>
                        </div>
                        <span class="px-3 py-1 rounded-full font-extrabold {{ $ab->status === 'Hadir' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $ab->status }}
                        </span>
                    </div>
                @empty
                    <div class="p-4 rounded-2xl bg-slate-50 text-xs text-slate-500 text-center">Belum ada catatan absensi terbaru.</div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-3">
            <h2 class="font-display text-base font-extrabold text-slate-800">Identitas Peserta Didik</h2>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between py-2 border-b border-slate-100"><span class="text-slate-400">Nama Lengkap</span><strong class="text-slate-800">{{ $siswa->nama_siswa }}</strong></div>
                <div class="flex justify-between py-2 border-b border-slate-100"><span class="text-slate-400">NIS / NISN</span><strong class="text-slate-800 font-mono">{{ $siswa->nis ?: '-' }} / {{ $siswa->nisn }}</strong></div>
                <div class="flex justify-between py-2 border-b border-slate-100"><span class="text-slate-400">Kelas</span><strong class="text-slate-800">{{ $siswa->kelas?->nama_kelas ?? '-' }}</strong></div>
                <div class="flex justify-between py-2 border-b border-slate-100"><span class="text-slate-400">Program Keahlian</span><strong class="text-slate-800">{{ $siswa->program_keahlian ?: '-' }}</strong></div>
                <div class="flex justify-between py-2"><span class="text-slate-400">TTL</span><strong class="text-slate-800">{{ ($siswa->tempat_lahir ?: '-') . ($siswa->tanggal_lahir ? ', ' . formatTanggalId($siswa->tanggal_lahir) : '') }}</strong></div>
            </div>
        </div>
    </div>
</div>
@endsection
