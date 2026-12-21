@extends('layouts.app')

@section('title', 'Ekstrakurikuler — Rapor & Nilai')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-medal"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Ekstrakurikuler Siswa</h1>
                    <p class="text-sky-100 text-sm mt-1">Input massal/satuan, cari cepat, edit langsung di tabel, atau hapus semua data nilai ekskul per kelas.</p>
                </div>
            </div>
            <a href="{{ route('erapor.index', ['kelas_id' => $kelasId]) }}" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                <i class="fas fa-arrow-left mr-1.5"></i> Kembali ke e-Rapor
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kiri: Kelola Master Ekstrakurikuler -->
        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-800">Tambah Ekstrakurikuler</h2>
                <form action="{{ route('akademik.ekskul.master.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Ekstrakurikuler</label>
                        <input type="text" name="nama_ekskul" required placeholder="Contoh: Pramuka / Coding Club" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pembina</label>
                        <input type="text" name="pembina" placeholder="Nama Pembina" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jadwal Latihan</label>
                        <input type="text" name="jadwal" placeholder="Contoh: Jumat, 15:00 WIB" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-slate-50">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-xs shadow-md">
                        + Simpan Ekstrakurikuler
                    </button>
                </form>
            </div>

            <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5 space-y-3">
                <h3 class="text-sm font-extrabold text-slate-800">Daftar Ekskul ({{ $ekskuls->count() }})</h3>
                <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                    @forelse($ekskuls as $ek)
                        <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/70 flex items-center justify-between gap-2 text-xs">
                            <div>
                                <div class="font-bold text-slate-800">{{ $ek->nama_ekskul }}</div>
                                <div class="text-slate-400">{{ $ek->pembina ?: 'Pembina' }} &bull; {{ $ek->jadwal ?: '-' }}</div>
                            </div>
                            <form action="{{ route('akademik.ekskul.master.destroy', $ek->id) }}" method="POST" onsubmit="return confirm('Hapus ekskul ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-500 font-bold hover:underline">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400">Belum ada data ekskul.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Kanan: Input Nilai & Tabel Pencarian + Inline Edit -->
        <div class="lg:col-span-8 space-y-5">
            <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-extrabold text-slate-800">Input Nilai Ekstrakurikuler (Satu / Banyak Siswa)</h2>
                    <form method="GET" action="{{ route('akademik.ekskul') }}">
                        <select name="kelas_id" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold bg-slate-50">
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}" {{ (string)$kelasId === (string)$k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <form action="{{ route('akademik.ekskul.nilai.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label class="text-xs font-bold text-slate-500 uppercase">Pilih Siswa (<span id="ekskulSiswaCount">0</span> dipilih)</label>
                            <div class="flex items-center gap-1.5">
                                <input type="text" id="filterSiswaInput" placeholder="Cari nama siswa..." class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs bg-slate-50 outline-none focus:ring-1 focus:ring-sky-400">
                                <button type="button" id="btnPilihSemuaEkskul" class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-[11px] font-bold hover:bg-sky-100">Pilih Semua</button>
                                <button type="button" id="btnResetEkskul" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold hover:bg-slate-200">Reset</button>
                            </div>
                        </div>
                        <div class="max-h-36 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50/70 p-2 grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                            @foreach($siswas as $s)
                                <label class="ekskul-siswa-item flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-white border border-slate-100 hover:border-sky-300 cursor-pointer text-xs" data-name="{{ strtolower($s->nama_siswa . ' ' . $s->nisn) }}">
                                    <input type="checkbox" name="siswa_ids[]" value="{{ $s->id }}" class="ekskul-cb text-sky-600 rounded">
                                    <span class="font-bold text-slate-800 truncate">{{ $s->nama_siswa }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Ekstrakurikuler</label>
                            <select name="ekstrakurikuler_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold bg-slate-50">
                                @foreach($ekskuls as $ek)
                                    <option value="{{ $ek->id }}">{{ $ek->nama_ekskul }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Predikat</label>
                            <select name="predikat" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold bg-slate-50">
                                <option value="Sangat Baik">Sangat Baik</option>
                                <option value="Baik" selected>Baik</option>
                                <option value="Cukup">Cukup</option>
                                <option value="Kurang">Kurang</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Keterangan</label>
                            <input type="text" name="keterangan" placeholder="Contoh: Aktif mengikuti latihan rutin." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-xs shadow-md">
                            + Simpan Nilai Ekskul
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Nilai Ekstrakurikuler (Max 20/halaman, Search, Edit Langsung, Hapus Semua) -->
            <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-800">Daftar Nilai Ekstrakurikuler ({{ $nilaiEkskuls->total() }})</h3>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <form method="GET" action="{{ route('akademik.ekskul') }}" class="flex flex-wrap items-center gap-2">
                            <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari siswa / ekskul..."
                                class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                            <select name="per_page" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-semibold bg-slate-50">
                                <option value="20" {{ $perPageInput == '20' ? 'selected' : '' }}>20 / hal</option>
                                <option value="50" {{ $perPageInput == '50' ? 'selected' : '' }}>50 / hal</option>
                                <option value="all" {{ $perPageInput == 'all' ? 'selected' : '' }}>Banyak (Semua)</option>
                            </select>
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-sky-500 text-white text-xs font-bold hover:bg-sky-600">Cari</button>
                        </form>

                        @if($nilaiEkskuls->total() > 0)
                            <form action="{{ route('akademik.ekskul.nilai.destroy-all') }}" method="POST" onsubmit="return confirm('Hapus SEMUA {{ $nilaiEkskuls->total() }} data nilai ekskul di kelas ini?')">
                                @csrf @method('DELETE')
                                <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-500 text-white text-xs font-extrabold hover:bg-rose-600">
                                    <i class="fas fa-trash mr-1"></i> Hapus Semua
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="overflow-x-auto max-h-[520px] overflow-y-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 sticky top-0 z-10 text-xs font-bold text-slate-500 uppercase">
                            <tr>
                                <th class="px-4 py-3">Siswa &amp; Ekskul</th>
                                <th class="px-4 py-3">Predikat</th>
                                <th class="px-4 py-3">Keterangan</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($nilaiEkskuls as $ne)
                                <tr class="hover:bg-sky-50/40">
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-slate-800">{{ $ne->siswa?->nama_siswa }}</div>
                                        <div class="text-sky-600 font-semibold">{{ $ne->ekstrakurikuler?->nama_ekskul }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <form id="editEkskul{{ $ne->id }}" action="{{ route('akademik.ekskul.nilai.update', $ne->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <select name="predikat" class="rounded-lg border border-slate-200 px-2 py-1 text-xs font-bold bg-slate-50">
                                                @foreach(['Sangat Baik', 'Baik', 'Cukup', 'Kurang'] as $opt)
                                                    <option value="{{ $opt }}" {{ $ne->predikat === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" form="editEkskul{{ $ne->id }}" name="keterangan" value="{{ $ne->keterangan }}"
                                            class="w-full min-w-[180px] rounded-lg border border-slate-200 px-2.5 py-1 text-xs bg-slate-50 focus:bg-white">
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                        <button type="submit" form="editEkskul{{ $ne->id }}" class="px-2.5 py-1 rounded-lg bg-sky-500 text-white font-bold hover:bg-sky-600">Simpan</button>
                                        <form action="{{ route('akademik.ekskul.nilai.destroy', $ne->id) }}" method="POST" onsubmit="return confirm('Hapus nilai ekskul ini?')" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-600 font-bold hover:bg-rose-100">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Tidak ada data ekstrakurikuler yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($nilaiEkskuls->hasPages())
                    <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/70 flex items-center justify-center gap-1.5">
                        @if($nilaiEkskuls->onFirstPage())
                            <span class="w-8 h-8 rounded-xl border border-slate-200 bg-white/60 text-slate-300 flex items-center justify-center text-xs"><i class="fas fa-chevron-left"></i></span>
                        @else
                            <a href="{{ $nilaiEkskuls->previousPageUrl() }}" class="w-8 h-8 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 hover:text-sky-600 flex items-center justify-center text-xs transition"><i class="fas fa-chevron-left"></i></a>
                        @endif

                        @foreach($nilaiEkskuls->getUrlRange(1, $nilaiEkskuls->lastPage()) as $page => $url)
                            @if($page == $nilaiEkskuls->currentPage())
                                <span class="w-8 h-8 rounded-xl bg-sky-500 text-white font-extrabold flex items-center justify-center text-xs shadow-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="w-8 h-8 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 hover:text-sky-600 font-bold flex items-center justify-center text-xs transition">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($nilaiEkskuls->hasMorePages())
                            <a href="{{ $nilaiEkskuls->nextPageUrl() }}" class="w-8 h-8 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 hover:text-sky-600 flex items-center justify-center text-xs transition"><i class="fas fa-chevron-right"></i></a>
                        @else
                            <span class="w-8 h-8 rounded-xl border border-slate-200 bg-white/60 text-slate-300 flex items-center justify-center text-xs"><i class="fas fa-chevron-right"></i></span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const searchIn = document.getElementById('filterSiswaInput');
        const items = Array.from(document.querySelectorAll('.ekskul-siswa-item'));
        const countEl = document.getElementById('ekskulSiswaCount');
        const btnAll = document.getElementById('btnPilihSemuaEkskul');
        const btnReset = document.getElementById('btnResetEkskul');

        function updateCount() {
            countEl.textContent = document.querySelectorAll('.ekskul-cb:checked').length;
        }

        if (searchIn) {
            searchIn.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                items.forEach(item => {
                    item.classList.toggle('hidden', q !== '' && !item.dataset.name.includes(q));
                });
            });
        }

        btnAll.addEventListener('click', function () {
            items.forEach(item => {
                if (!item.classList.contains('hidden')) {
                    const cb = item.querySelector('.ekskul-cb');
                    if (cb) cb.checked = true;
                }
            });
            updateCount();
        });

        btnReset.addEventListener('click', function () {
            document.querySelectorAll('.ekskul-cb').forEach(cb => cb.checked = false);
            updateCount();
        });

        document.querySelectorAll('.ekskul-cb').forEach(cb => cb.addEventListener('change', updateCount));
    })();
</script>
@endsection
