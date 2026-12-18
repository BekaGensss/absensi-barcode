@extends('layouts.app')

@section('title', 'Kartu Peserta Ujian')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-id-card"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Kartu Peserta Ujian</h1>
                    <p class="text-sky-100 text-sm mt-1">Atur kelayakan peserta ujian dan cetak kartu ujian massal (format A4).</p>
                </div>
            </div>
            <a href="{{ route('ujian.kartu.cetak', ['periode_ujian_id' => $periodeId, 'kelas_id' => $kelasId, 'ruang_ujian_id' => $ruangId]) }}" target="_blank"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white text-sky-700 font-bold text-sm shadow-md hover:bg-sky-50 transition">
                <i class="fas fa-print"></i> Cetak Kartu Massal (A4)
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5">
        <form method="GET" action="{{ route('ujian.kartu') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <select name="periode_ujian_id" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                @foreach($periodes as $p)
                    <option value="{{ $p->id }}" {{ (string)$periodeId === (string)$p->id ? 'selected' : '' }}>{{ $p->nama_periode }}</option>
                @endforeach
            </select>
            <select name="kelas_id" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                <option value="">Semua Kelas</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ (string)$kelasId === (string)$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="ruang_ujian_id" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                <option value="">Semua Ruang</option>
                @foreach($ruangs as $r)
                    <option value="{{ $r->id }}" {{ (string)$ruangId === (string)$r->id ? 'selected' : '' }}>{{ $r->kode_ruang }} - {{ $r->nama_ruang }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm py-2.5">
                Filter Peserta
            </button>
        </form>
    </div>

    <!-- Tabel Peserta -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto max-h-[560px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 sticky top-0 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">No. Peserta</th>
                        <th class="px-5 py-3.5">Siswa</th>
                        <th class="px-5 py-3.5">Kelas</th>
                        <th class="px-5 py-3.5">Ruang &amp; Kursi</th>
                        <th class="px-5 py-3.5">Status Kartu</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($pesertas as $ps)
                        <tr class="hover:bg-sky-50/40">
                            <td class="px-5 py-3.5 font-mono font-bold text-sky-700 whitespace-nowrap">{{ $ps->nomor_peserta }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-12 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shrink-0 flex items-center justify-center">
                                        @if($ps->siswa?->foto && file_exists(public_path($ps->siswa->foto)))
                                            <img src="{{ asset($ps->siswa->foto) }}" alt="Foto" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-user text-slate-400 text-sm"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $ps->siswa?->nama_siswa }}</div>
                                        <div class="text-xs text-slate-400">NISN: {{ $ps->siswa?->nisn }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-slate-700 whitespace-nowrap">{{ $ps->siswa?->kelas?->nama_kelas }}</td>
                            <td class="px-5 py-3.5 text-xs whitespace-nowrap">
                                <span class="font-bold text-slate-800">{{ $ps->ruang?->kode_ruang }}</span> &bull; Kursi {{ str_pad((string)$ps->nomor_kursi, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($ps->is_eligible)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 whitespace-nowrap">Layak Cetak</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 whitespace-nowrap">Ditangguhkan</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5 flex-nowrap">
                                    @if($ps->siswa)
                                        <form action="{{ route('ujian.kartu.upload-foto', $ps->siswa) }}" method="POST" enctype="multipart/form-data" class="inline-flex">
                                            @csrf
                                            <label class="inline-flex items-center px-3 py-1.5 rounded-xl bg-sky-100 text-sky-700 hover:bg-sky-200 text-xs font-bold cursor-pointer whitespace-nowrap transition">
                                                <i class="fas fa-camera mr-1.5"></i> Upload Foto
                                                <input type="file" name="foto" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="this.form.submit()">
                                            </label>
                                        </form>
                                    @endif
                                    <form action="{{ route('ujian.kartu.toggle', $ps) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap {{ $ps->is_eligible ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
                                            {{ $ps->is_eligible ? 'Tangguhkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada peserta. Silakan klik "Generate Peserta" di menu Periode &amp; Ruang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
