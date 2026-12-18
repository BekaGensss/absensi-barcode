@extends('layouts.app')

@section('title', 'Jadwal Ujian')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Jadwal Ujian (UTS &amp; UAS)</h1>
                    <p class="text-sky-100 text-sm mt-1">Atur jadwal per kelas, mapel, ruang, dan pengawas dengan validasi anti-bentrok otomatis.</p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3">
            <i class="fas fa-circle-check text-emerald-500 text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-center gap-3">
            <i class="fas fa-circle-exclamation text-rose-500 text-lg"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Form Tambah Jadwal -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
        <h2 class="text-lg font-extrabold text-slate-800">Tambah Jadwal Ujian Baru</h2>
        <form action="{{ route('ujian.jadwal.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Periode Ujian</label>
                <select name="periode_ujian_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                    @foreach($periodes as $p)
                        <option value="{{ $p->id }}" {{ (string)$periodeId === (string)$p->id ? 'selected' : '' }}>{{ $p->nama_periode }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kelas</label>
                <select name="kelas_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Mata Pelajaran</label>
                <select name="mata_pelajaran_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                    @foreach($mapels as $m)
                        <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Ruang Ujian</label>
                <select name="ruang_ujian_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                    @foreach($ruangs as $r)
                        <option value="{{ $r->id }}">{{ $r->kode_ruang }} - {{ $r->nama_ruang }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Guru Pengawas</label>
                <select name="pengawas_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                    @foreach($pengawasList as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ ucfirst(str_replace('_', ' ', $u->role)) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                <input type="date" name="tanggal" required value="{{ old('tanggal', date('Y-m-d')) }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Mulai</label>
                    <input type="time" name="jam_mulai" required value="{{ old('jam_mulai', '07:30') }}" class="w-full rounded-xl border border-slate-200 px-2.5 py-2.5 text-sm bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Selesai</label>
                    <input type="time" name="jam_selesai" required value="{{ old('jam_selesai', '09:00') }}" class="w-full rounded-xl border border-slate-200 px-2.5 py-2.5 text-sm bg-slate-50">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Durasi CBT (Menit)</label>
                <div class="flex gap-2">
                    <input type="number" name="durasi_menit" value="{{ old('durasi_menit', 90) }}" min="10" max="360" required class="w-24 rounded-xl border border-slate-200 px-3 py-2.5 text-sm bg-slate-50">
                    <button type="submit" class="flex-1 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm hover:opacity-95 transition">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Jadwal -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-extrabold text-slate-800">Daftar Jadwal Ujian</h2>
            <form method="GET" action="{{ route('ujian.jadwal') }}" class="flex gap-2">
                <select name="periode_ujian_id" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 bg-slate-50">
                    @foreach($periodes as $p)
                        <option value="{{ $p->id }}" {{ (string)$periodeId === (string)$p->id ? 'selected' : '' }}>{{ $p->nama_periode }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="overflow-x-auto max-h-[540px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 sticky top-0 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal &amp; Jam</th>
                        <th class="px-5 py-3.5">Kelas &amp; Mapel</th>
                        <th class="px-5 py-3.5">Ruang &amp; Pengawas</th>
                        <th class="px-5 py-3.5">Token CBT</th>
                        <th class="px-5 py-3.5">Soal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($jadwals as $j)
                        <tr class="hover:bg-sky-50/40">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $j->tanggal->format('d M Y') }}</div>
                                <div class="text-xs text-slate-500">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} ({{ $j->durasi_menit }} mnt)</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-slate-800">{{ $j->mataPelajaran?->nama_mapel }}</div>
                                <div class="text-xs text-sky-600 font-semibold">Kelas: {{ $j->kelas?->nama_kelas }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <div class="font-bold text-slate-700">{{ $j->ruang?->kode_ruang }} — {{ $j->ruang?->nama_ruang }}</div>
                                <div class="text-slate-500">Pengawas: {{ $j->pengawas?->name }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <span class="inline-flex items-center font-mono font-extrabold text-sm tracking-widest px-3 py-1 rounded-xl bg-amber-100 text-amber-800 whitespace-nowrap">{{ $j->token_ujian }}</span>
                                    <form action="{{ route('ujian.jadwal.refresh-token', $j) }}" method="POST">
                                        @csrf
                                        <button type="submit" title="Ganti Token" class="text-slate-400 hover:text-sky-600"><i class="fas fa-rotate"></i></button>
                                    </form>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <a href="{{ route('ujian.bank-soal', ['jadwal_ujian_id' => $j->id]) }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-700 hover:bg-sky-200 whitespace-nowrap">
                                    {{ $j->soals_count }} Soal
                                </a>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex gap-2">
                                    <button type="button" onclick="copyExamLink('{{ route('ujian.siswa.portal', $j->id) }}', this)" class="px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-700 hover:bg-emerald-200 text-xs font-bold">
                                        <i class="fas fa-link mr-1"></i> Salin Link
                                    </button>
                                    <a href="{{ route('ujian.siswa.portal', $j->id) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-sky-100 text-sky-700 hover:bg-sky-200 text-xs font-bold">Buka</a>
                                    <a href="{{ route('ujian.berita-acara.show', $j) }}" class="px-3 py-1.5 rounded-xl bg-indigo-100 text-indigo-700 hover:bg-indigo-200 text-xs font-bold">Berita Acara</a>
                                    <form action="{{ route('ujian.jadwal.destroy', $j) }}" method="POST" onsubmit="return confirm('Hapus jadwal ujian ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-bold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada jadwal ujian pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function copyExamLink(url, btn) {
    navigator.clipboard.writeText(url);
    const oldHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check mr-1"></i> Tersalin!';
    setTimeout(() => { btn.innerHTML = oldHtml; }, 2000);
}
</script>
@endsection
