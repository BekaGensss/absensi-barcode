@extends('layouts.app')

@section('title', 'Penempatan PKL — e-Prakerin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-map-location-dot"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Penempatan &amp; Pembimbing PKL</h1>
                    <p class="text-sky-100 text-sm mt-1">Pilih satu atau banyak siswa sekaligus untuk ditempatkan ke Mitra DUDI, atur pembimbing, dan cetak Surat Pengantar PDF.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button type="button" onclick="navigator.clipboard.writeText('{{ route('prakerin.siswa.portal') }}'); this.innerHTML='<i class=\'fas fa-check mr-1.5\'></i> Link Tersalin!';"
                    class="px-4 py-2.5 rounded-2xl bg-white/20 hover:bg-white/30 border border-white/30 text-white font-extrabold text-xs whitespace-nowrap transition">
                    <i class="fas fa-link mr-1.5"></i> Salin Link Pendaftaran PKL
                </button>
                <a href="{{ route('prakerin.siswa.portal') }}" target="_blank" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                    <i class="fas fa-external-link-alt mr-1.5"></i> Buka Portal PKL
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-800">Tambah Penempatan (Satu / Massal)</h2>
            <form action="{{ route('prakerin.penempatan.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase">Pilih Siswa (<span id="selectedSiswaCount">0</span> dipilih)</label>
                        <div class="flex items-center gap-1.5">
                            <button type="button" id="btnPilihSemuaSiswa" class="px-2 py-0.5 rounded-lg bg-sky-50 text-sky-700 text-[11px] font-bold hover:bg-sky-100">Pilih Semua</button>
                            <button type="button" id="btnBatalSemuaSiswa" class="px-2 py-0.5 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold hover:bg-slate-200">Reset</button>
                        </div>
                    </div>
                    <select id="filterKelasMassal" class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs bg-slate-50 font-semibold mb-2">
                        <option value="">Tampilkan Semua Kelas</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                    <div id="siswaCheckList" class="max-h-48 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50/70 p-2 space-y-1">
                        @foreach($siswas as $s)
                            <label class="siswa-check-item flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg bg-white border border-slate-100 hover:border-sky-300 cursor-pointer text-xs" data-kelas="{{ $s->kelas_id }}">
                                <input type="checkbox" name="siswa_ids[]" value="{{ $s->id }}" class="siswa-cb text-sky-600 rounded">
                                <span class="font-bold text-slate-800">{{ $s->nama_siswa }}</span>
                                <span class="text-slate-400 ml-auto text-[11px]">{{ $s->kelas?->nama_kelas }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Mitra DUDI</label>
                    <select name="dudi_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold bg-slate-50">
                        <option value="">-- Pilih DUDI --</option>
                        @foreach($dudis as $d)
                            <option value="{{ $d->id }}">{{ $d->nama_dudi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Guru Pembimbing</label>
                    <select name="pembimbing_id" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold bg-slate-50">
                        <option value="">-- Otomatis Akun Login --</option>
                        @foreach($pembimbings as $p)
                            <option value="{{ $p->id }}" {{ auth()->id() === $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Mulai PKL</label>
                        <input type="date" name="tanggal_mulai" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Selesai PKL</label>
                        <input type="date" name="tanggal_selesai" value="{{ date('Y-m-d', strtotime('+3 months')) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Catatan (Opsional)</label>
                    <input type="text" name="catatan" placeholder="Catatan penempatan..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-md">
                    + Simpan Penempatan PKL
                </button>
            </form>
        </div>

        <div class="lg:col-span-7 bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-base font-extrabold text-slate-800">Daftar Penempatan ({{ $penempatans->count() }})</h2>
                <form method="GET" action="{{ route('prakerin.penempatan') }}" class="flex flex-wrap items-center gap-2">
                    <select name="scope" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs bg-slate-50 font-semibold">
                        <option value="bimbingan" {{ $scope === 'bimbingan' ? 'selected' : '' }}>Bimbingan Saya</option>
                        <option value="semua" {{ $scope === 'semua' ? 'selected' : '' }}>Semua Siswa PKL</option>
                    </select>
                    <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs bg-slate-50 font-semibold">
                        <option value="">Semua Status</option>
                        <option value="pengajuan" {{ $statusFilter === 'pengajuan' ? 'selected' : '' }}>Pengajuan Siswa</option>
                        <option value="aktif" {{ $statusFilter === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="selesai" {{ $statusFilter === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ $statusFilter === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="dibatalkan" {{ $statusFilter === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3">Siswa</th>
                            <th class="px-5 py-3">DUDI &amp; Pembimbing</th>
                            <th class="px-5 py-3">Periode &amp; Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($penempatans as $p)
                            <tr class="hover:bg-sky-50/40">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-800">{{ $p->siswa?->nama_siswa }}</div>
                                    <div class="text-xs text-slate-400">{{ $p->siswa?->kelas?->nama_kelas }} &bull; {{ $p->siswa?->nisn }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-xs">
                                    <div class="font-bold text-sky-700">{{ $p->dudi?->nama_dudi }}</div>
                                    <div class="text-slate-500">Pembimbing: {{ $p->pembimbing?->name ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-xs space-y-1">
                                    <div class="text-slate-600 font-semibold">{{ $p->tanggal_mulai?->format('d M Y') }} – {{ $p->tanggal_selesai?->format('d M Y') }}</div>
                                    <form action="{{ route('prakerin.penempatan.status', $p->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 px-2 py-0.5 text-[11px] font-bold bg-slate-50">
                                            <option value="pengajuan" {{ $p->status === 'pengajuan' ? 'selected' : '' }}>Pengajuan</option>
                                            <option value="aktif" {{ $p->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="selesai" {{ $p->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="ditolak" {{ $p->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                            <option value="dibatalkan" {{ $p->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1">
                                    @if($p->status === 'pengajuan')
                                        <form action="{{ route('prakerin.penempatan.status', $p->id) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" name="status" value="aktif" class="px-2.5 py-1.5 rounded-xl bg-emerald-500 text-white text-xs font-bold hover:bg-emerald-600">Setujui</button>
                                            <button type="submit" name="status" value="ditolak" class="px-2.5 py-1.5 rounded-xl bg-amber-500 text-white text-xs font-bold hover:bg-amber-600">Tolak</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('prakerin.penempatan.surat', $p->id) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-sky-50 text-sky-700 text-xs font-bold hover:bg-sky-100">
                                        Surat PDF
                                    </a>
                                    <form action="{{ route('prakerin.penempatan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus penempatan ini?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-bold hover:bg-rose-100">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada penempatan PKL.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const filterSel = document.getElementById('filterKelasMassal');
        const items = Array.from(document.querySelectorAll('.siswa-check-item'));
        const countEl = document.getElementById('selectedSiswaCount');
        const btnAll = document.getElementById('btnPilihSemuaSiswa');
        const btnReset = document.getElementById('btnBatalSemuaSiswa');

        function updateCount() {
            countEl.textContent = document.querySelectorAll('.siswa-cb:checked').length;
        }

        filterSel.addEventListener('change', function () {
            const val = this.value;
            items.forEach(item => {
                item.classList.toggle('hidden', val !== '' && item.dataset.kelas !== val);
            });
        });

        btnAll.addEventListener('click', function () {
            items.forEach(item => {
                if (!item.classList.contains('hidden')) {
                    const cb = item.querySelector('.siswa-cb');
                    if (cb) cb.checked = true;
                }
            });
            updateCount();
        });

        btnReset.addEventListener('click', function () {
            document.querySelectorAll('.siswa-cb').forEach(cb => cb.checked = false);
            updateCount();
        });

        document.querySelectorAll('.siswa-cb').forEach(cb => cb.addEventListener('change', updateCount));
    })();
</script>
@endsection
