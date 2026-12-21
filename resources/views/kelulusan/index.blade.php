@extends('layouts.app')

@section('title', 'Data Kelulusan & SKL')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Data Kelulusan &amp; SKL</h1>
                    <p class="text-sky-100 text-sm mt-1">Tarik rata-rata e-Rapor, tetapkan kelulusan siswa, beri ucapan khusus, dan cetak Surat Keterangan Lulus (SKL) PDF.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button type="button" onclick="navigator.clipboard.writeText('{{ route('siswa.login') }}'); this.innerHTML='<i class=\'fas fa-check mr-1.5\'></i> Link Tersalin!';"
                    class="px-4 py-2.5 rounded-2xl bg-white/20 hover:bg-white/30 border border-white/30 text-white font-extrabold text-xs whitespace-nowrap transition">
                    <i class="fas fa-link mr-1.5"></i> Salin Link Login Murid
                </button>
                <a href="{{ route('siswa.login') }}" target="_blank" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                    <i class="fas fa-external-link-alt mr-1.5"></i> Buka Portal Login Murid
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

    <!-- Filter & Aksi Cepat -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form method="GET" action="{{ route('kelulusan.index') }}" class="flex flex-wrap items-center gap-2.5">
            <select name="kelas_id" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-bold bg-slate-50">
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ (string)$kelasId === (string)$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / NISN..."
                class="rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
            <select name="per_page" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-2.5 py-2 text-xs font-semibold bg-slate-50">
                <option value="20" {{ $perPageInput == '20' ? 'selected' : '' }}>20 / hal</option>
                <option value="50" {{ $perPageInput == '50' ? 'selected' : '' }}>50 / hal</option>
                <option value="all" {{ $perPageInput == 'all' ? 'selected' : '' }}>Semua</option>
            </select>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-sky-500 text-white text-xs font-bold hover:bg-sky-600">Cari</button>
        </form>

        <div class="flex flex-wrap items-center gap-2">
            <form action="{{ route('kelulusan.tarik-rapor') }}" method="POST">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 text-white text-xs font-extrabold hover:bg-amber-600 shadow-sm">
                    <i class="fas fa-bolt mr-1"></i> Tarik Rata-Rata e-Rapor
                </button>
            </form>
            <form action="{{ route('kelulusan.luluskan-semua') }}" method="POST" onsubmit="return confirm('Tetapkan seluruh siswa di kelas ini menjadi LULUS?')">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-500 text-white text-xs font-extrabold hover:bg-emerald-600 shadow-sm">
                    <i class="fas fa-check-double mr-1"></i> Luluskan Semua
                </button>
            </form>
            <form action="{{ route('kelulusan.arsipkan-alumni') }}" method="POST" onsubmit="return confirm('Arsipkan seluruh siswa LULUS di kelas ini ke Data Alumni? Mereka akan dilepas dari kelas aktif agar kelas siap untuk tahun ajaran baru.')">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-extrabold hover:bg-indigo-700 shadow-sm">
                    <i class="fas fa-box-archive mr-1"></i> Arsipkan ke Alumni
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Kelulusan -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto max-h-[540px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 sticky top-0 z-10 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3.5">Siswa</th>
                        <th class="px-4 py-3.5">Rata-Rata</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Nomor SKL &amp; Ucapan Khusus</th>
                        <th class="px-4 py-3.5 text-right">Aksi &amp; SKL PDF</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($siswas as $s)
                        @php $kl = $kelulusanMap->get($s->id); @endphp
                        <tr class="hover:bg-sky-50/40 align-top">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800 text-sm">{{ $s->nama_siswa }}</div>
                                <div class="text-slate-400 font-mono">{{ $s->nisn }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <form id="klForm{{ $s->id }}" action="{{ route('kelulusan.update-siswa', $s->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                </form>
                                <input type="number" form="klForm{{ $s->id }}" name="nilai_rata_rapor" value="{{ formatNilai($kl?->nilai_rata_rapor ?? 0) }}" step="0.01" min="0" max="100"
                                    class="w-20 rounded-xl border border-slate-200 px-2.5 py-1.5 font-extrabold text-sky-700 bg-slate-50 text-center">
                            </td>
                            <td class="px-4 py-3">
                                <select form="klForm{{ $s->id }}" name="status" class="rounded-xl border border-slate-200 px-2.5 py-1.5 font-bold bg-slate-50">
                                    <option value="lulus" {{ ($kl?->status ?? 'lulus') === 'lulus' ? 'selected' : '' }}>LULUS</option>
                                    <option value="ditunda" {{ $kl?->status === 'ditunda' ? 'selected' : '' }}>DITUNDA</option>
                                    <option value="tidak_lulus" {{ $kl?->status === 'tidak_lulus' ? 'selected' : '' }}>TIDAK LULUS</option>
                                </select>
                            </td>
                            <td class="px-4 py-3 space-y-1.5">
                                <input type="text" form="klForm{{ $s->id }}" name="nomor_skl" value="{{ $kl?->nomor_skl }}" placeholder="Otomatis jika kosong..."
                                    class="w-full min-w-[200px] rounded-xl border border-slate-200 px-2.5 py-1.5 font-mono bg-slate-50">
                                <input type="text" form="klForm{{ $s->id }}" name="catatan" value="{{ $kl?->catatan }}" placeholder="Ucapan / catatan khusus untuk murid (opsional)..."
                                    class="w-full min-w-[220px] rounded-xl border border-slate-200 px-2.5 py-1.5 bg-slate-50">
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <button type="submit" form="klForm{{ $s->id }}" class="px-3 py-1.5 rounded-xl bg-sky-500 text-white font-bold hover:bg-sky-600">Simpan</button>
                                @if($kl)
                                    <a href="{{ route('kelulusan.skl', [$s->id, 'mode' => 'view']) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 font-bold hover:bg-indigo-100">
                                        <i class="fas fa-eye"></i> Lihat SKL
                                    </a>
                                    <a href="{{ route('kelulusan.skl', $s->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 font-bold hover:bg-rose-100">
                                        <i class="fas fa-download"></i> Unduh
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Tidak ada siswa ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($siswas instanceof \Illuminate\Pagination\AbstractPaginator && $siswas->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/70 flex items-center justify-center gap-1.5">
                @if($siswas->onFirstPage())
                    <span class="w-8 h-8 rounded-xl border border-slate-200 bg-white/60 text-slate-300 flex items-center justify-center text-xs"><i class="fas fa-chevron-left"></i></span>
                @else
                    <a href="{{ $siswas->previousPageUrl() }}" class="w-8 h-8 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 flex items-center justify-center text-xs"><i class="fas fa-chevron-left"></i></a>
                @endif
                @foreach($siswas->getUrlRange(1, $siswas->lastPage()) as $page => $url)
                    @if($page == $siswas->currentPage())
                        <span class="w-8 h-8 rounded-xl bg-sky-500 text-white font-extrabold flex items-center justify-center text-xs">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-8 h-8 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 font-bold flex items-center justify-center text-xs">{{ $page }}</a>
                    @endif
                @endforeach
                @if($siswas->hasMorePages())
                    <a href="{{ $siswas->nextPageUrl() }}" class="w-8 h-8 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 flex items-center justify-center text-xs"><i class="fas fa-chevron-right"></i></a>
                @else
                    <span class="w-8 h-8 rounded-xl border border-slate-200 bg-white/60 text-slate-300 flex items-center justify-center text-xs"><i class="fas fa-chevron-right"></i></span>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
