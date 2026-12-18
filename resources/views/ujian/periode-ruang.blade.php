@extends('layouts.app')

@section('title', 'Periode & Ruang Ujian')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Hero -->
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Periode &amp; Ruang Ujian</h1>
                    <p class="text-sky-100 text-sm mt-1">Kelola periode ujian (UTS, UAS, Tryout, Remedial, dll), ruangan, dan generate nomor peserta otomatis.</p>
                </div>
            </div>
            @if($periodeAktif)
                <div class="bg-white/15 backdrop-blur-md border border-white/30 rounded-2xl px-4 py-2.5 text-sm font-bold">
                    Aktif: {{ $periodeAktif->nama_periode }} ({{ $periodeAktif->jenis }})
                </div>
            @endif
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Tambah Periode Ujian -->
        <div class="lg:col-span-6 h-full bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
            <h2 class="text-lg font-extrabold text-slate-800 flex items-center gap-2">
                <i class="fas fa-plus-circle text-sky-500"></i> Tambah Periode Ujian
            </h2>
            <form action="{{ route('ujian.periode.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                            @foreach($tahunAjarans as $ta)
                                <option value="{{ $ta->id }}" {{ $ta->is_active ? 'selected' : '' }}>
                                    {{ $ta->tahun_mulai }}/{{ $ta->tahun_selesai }} {{ $ta->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jenis Ujian</label>
                        <select name="jenis" id="jenisSelect" onchange="toggleCustomJenis()" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                            <option value="UTS">UTS (Ujian Tengah Semester)</option>
                            <option value="UAS">UAS (Ujian Akhir Semester)</option>
                            <option value="Tryout">Tryout / Simulasi</option>
                            <option value="Remedial">Remedial / Perbaikan</option>
                            <option value="Ulangan Harian">Ulangan Harian / Kuis</option>
                            <option value="Ujian Sekolah">Ujian Sekolah (US)</option>
                            <option value="__custom__">+ Lainnya (Ketik Sendiri)</option>
                        </select>
                        <input type="text" name="jenis_custom" id="jenisCustomInput" placeholder="Ketik jenis ujian..."
                            class="hidden mt-2 w-full rounded-xl border border-sky-300 px-3.5 py-2 text-sm bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Periode</label>
                    <input type="text" name="nama_periode" required placeholder="Contoh: UTS Ganjil 2026/2027"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                </div>
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    <span>Langsung aktifkan periode ini</span>
                </label>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm shadow-md shadow-sky-500/20 hover:opacity-95 transition">
                    Simpan Periode Ujian
                </button>
            </form>
            </div>
        </div>

        <!-- Tambah Ruang Ujian -->
        <div class="lg:col-span-6 h-full bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-800 flex items-center gap-2">
                <i class="fas fa-door-open text-cyan-500"></i> Tambah Ruang Ujian
            </h2>
            <form action="{{ route('ujian.ruang.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kode Ruang</label>
                        <input type="text" name="kode_ruang" required placeholder="R-01"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Ruang</label>
                        <input type="text" name="nama_ruang" required placeholder="Contoh: Ruang Teori 01 / Lab TI"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kapasitas Kursi</label>
                    <input type="number" name="kapasitas" value="30" min="1" max="200" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-teal-600 text-white font-bold text-sm shadow-md shadow-cyan-500/20 hover:opacity-95 transition">
                    Simpan Ruang Ujian
                </button>
            </form>

            <div class="pt-2 border-t border-slate-100">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Daftar Ruang Tersedia ({{ $ruangs->count() }})</h3>
                <div class="max-h-48 overflow-y-auto space-y-2 pr-1">
                    @forelse($ruangs as $ruang)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div>
                                <span class="font-bold text-slate-800 text-sm">{{ $ruang->kode_ruang }} — {{ $ruang->nama_ruang }}</span>
                                <span class="ml-2 text-xs font-semibold text-sky-600 bg-sky-100 px-2 py-0.5 rounded-full">{{ $ruang->kapasitas }} Kursi</span>
                            </div>
                            <form action="{{ route('ujian.ruang.destroy', $ruang) }}" method="POST" onsubmit="return confirm('Hapus ruang ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-2 py-1">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada ruang ujian.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Periode & Generate Peserta -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-lg font-extrabold text-slate-800">Daftar Periode Ujian</h2>
            <span class="text-xs font-bold text-slate-500">{{ $periodes->count() }} Periode</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Periode</th>
                        <th class="px-5 py-3.5">Jenis</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Peserta / Jadwal</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($periodes as $p)
                        <tr class="hover:bg-sky-50/40">
                            <td class="px-5 py-3.5 font-bold text-slate-800">
                                {{ $p->nama_periode }}
                                <div class="text-xs font-normal text-slate-400">TA {{ $p->tahunAjaran?->tahun_mulai }}/{{ $p->tahunAjaran?->tahun_selesai }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 whitespace-nowrap">{{ $p->jenis }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                {{ $p->tanggal_mulai->format('d M Y') }} s/d {{ $p->tanggal_selesai->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-slate-700 whitespace-nowrap">
                                {{ $p->pesertas_count }} Peserta &bull; {{ $p->jadwals_count }} Jadwal
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($p->is_active)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 whitespace-nowrap">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500 whitespace-nowrap">Non-aktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5 flex-nowrap">
                                    <form action="{{ route('ujian.periode.generate-peserta', $p) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-sky-100 text-sky-700 hover:bg-sky-200 text-xs font-bold whitespace-nowrap transition">
                                            <i class="fas fa-users-gear mr-1.5"></i> Generate Peserta
                                        </button>
                                    </form>
                                    @if(!$p->is_active)
                                        <form action="{{ route('ujian.periode.activate', $p) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-700 hover:bg-emerald-200 text-xs font-bold whitespace-nowrap transition">
                                                Aktifkan
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('ujian.periode.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus periode ujian ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-bold whitespace-nowrap transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada periode ujian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleCustomJenis() {
    const sel = document.getElementById('jenisSelect');
    const custom = document.getElementById('jenisCustomInput');
    if (sel.value === '__custom__') {
        custom.classList.remove('hidden');
        custom.required = true;
        custom.focus();
    } else {
        custom.classList.add('hidden');
        custom.required = false;
    }
}
</script>
@endsection
