@extends('layouts.app')

@section('title', 'Detail Berita Acara Ujian')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold">{{ $jadwal->mataPelajaran?->nama_mapel }} — {{ $jadwal->kelas?->nama_kelas }}</h1>
                <p class="text-sky-100 text-sm mt-1">
                    {{ $jadwal->tanggal->format('d M Y') }} &bull; {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }} &bull; {{ $jadwal->ruang?->nama_ruang }} &bull; Token CBT:
                    <span class="font-mono font-black bg-white/20 px-2.5 py-0.5 rounded-lg">{{ $jadwal->token_ujian }}</span>
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('ujian.berita-acara') }}" class="px-4 py-2 rounded-xl bg-white/20 text-white text-xs font-bold hover:bg-white/30">Kembali</a>
                <a href="{{ route('ujian.berita-acara.cetak', $jadwal) }}" target="_blank" class="px-4 py-2 rounded-xl bg-white text-sky-700 text-xs font-bold hover:bg-sky-50">
                    <i class="fas fa-print mr-1"></i> Cetak Berita Acara
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <!-- Ringkasan Otomatis -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase">Peserta Seharusnya</div>
            <div class="text-3xl font-black text-slate-800 mt-1">{{ $jumlahSeharusnya }}</div>
        </div>
        <div class="bg-emerald-50 rounded-2xl p-5 border border-emerald-100 shadow-sm">
            <div class="text-xs font-bold text-emerald-600 uppercase">Peserta Hadir</div>
            <div class="text-3xl font-black text-emerald-700 mt-1">{{ $jumlahHadir }}</div>
        </div>
        <div class="bg-rose-50 rounded-2xl p-5 border border-rose-100 shadow-sm">
            <div class="text-xs font-bold text-rose-600 uppercase">Tidak Hadir</div>
            <div class="text-3xl font-black text-rose-700 mt-1">{{ $jumlahTidakHadir }}</div>
        </div>
    </div>

    @php $isFinal = $jadwal->beritaAcara?->status === 'Final'; @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Daftar Hadir Ruang Ujian -->
        <div class="lg:col-span-7 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-extrabold text-slate-800">Daftar Hadir Peserta Ruang</h2>
                @if(!$isFinal)
                    <form action="{{ route('ujian.berita-acara.absen', $jadwal) }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="scan_kode" placeholder="Scan NISN / No. Peserta..." class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs bg-slate-50">
                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-sky-600 text-white text-xs font-bold">Scan</button>
                    </form>
                @endif
            </div>

            <form action="{{ route('ujian.berita-acara.absen', $jadwal) }}" method="POST" class="space-y-4">
                @csrf
                <div class="max-h-[420px] overflow-y-auto divide-y divide-slate-100">
                    @forelse($pesertas as $ps)
                        @php $abs = $absenMap->get($ps->id); $st = $abs?->status ?? 'Hadir'; @endphp
                        <div class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="font-bold text-sm text-slate-800">{{ $ps->siswa?->nama_siswa }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $ps->nomor_peserta }} &bull; Kursi #{{ $ps->nomor_kursi }}</div>
                            </div>
                            <div class="flex items-center gap-2">
                                <select name="status[{{ $ps->id }}]" {{ $isFinal ? 'disabled' : '' }} class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-bold bg-slate-50">
                                    @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $opt)
                                        <option value="{{ $opt }}" {{ $st === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                <textarea name="keterangan[{{ $ps->id }}]" rows="2" {{ $isFinal ? 'disabled' : '' }} placeholder="Catatan pengawas..." class="w-full sm:w-64 rounded-xl border border-slate-200 px-3 py-1.5 text-xs bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none leading-relaxed">{{ $abs?->keterangan }}</textarea>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 py-6 text-center">Belum ada peserta di kelas ini.</p>
                    @endforelse
                </div>
                @if(!$isFinal && $pesertas->isNotEmpty())
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-sky-600 text-white font-bold text-sm hover:bg-sky-700">
                        Simpan Daftar Hadir
                    </button>
                @endif
            </form>
        </div>

        <!-- Form Berita Acara -->
        <div class="lg:col-span-5 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-800">Pengesahan Berita Acara</h2>
            <form action="{{ route('ujian.berita-acara.simpan', $jadwal) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Catatan Kejadian Selama Ujian</label>
                    <textarea name="catatan_kejadian" rows="5" {{ $isFinal ? 'disabled' : '' }} placeholder="Contoh: Ujian berjalan dengan tertib dan lancar."
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">{{ $jadwal->beritaAcara?->catatan_kejadian ?? 'Ujian berjalan dengan tertib dan lancar.' }}</textarea>
                </div>

                @if($isFinal)
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                        Berita Acara sudah disahkan (Final) pada {{ $jadwal->beritaAcara?->disahkan_pada?->format('d M Y H:i') }}.
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <button type="submit" name="aksi_status" value="Draft" class="py-2.5 rounded-xl bg-amber-100 text-amber-800 font-bold text-sm hover:bg-amber-200">
                            Simpan Draft
                        </button>
                        <button type="submit" name="aksi_status" value="Final" onclick="return confirm('Sahkan Berita Acara menjadi Final? Data tidak bisa diubah lagi setelah Final.')"
                            class="py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold text-sm hover:opacity-95">
                            Sahkan (Final)
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
