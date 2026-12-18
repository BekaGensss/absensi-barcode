@extends('layouts.app')

@section('title', 'Bank Soal Ujian (CBT)')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-book-open-reader"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Bank Soal Ujian (CBT)</h1>
                    <p class="text-sky-100 text-sm mt-1">Atur durasi waktu ujian dan kelola soal Pilihan Ganda (opsi A–J dinamis) atau Esai per kelas.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="bg-white/15 backdrop-blur-md border border-white/30 rounded-2xl px-4 py-2.5 text-sm font-bold">
                    Total: {{ $soals->count() }} Soal ({{ formatNilai($soals->sum('bobot')) }} Poin)
                </div>
                @if($selectedJadwal && $soals->count() > 0)
                    <form action="{{ route('ujian.bank-soal.bagi-rata', $selectedJadwal->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 hover:bg-sky-50 text-xs font-extrabold shadow-sm transition">
                            <i class="fas fa-scale-balanced mr-1"></i> Bagi Rata Bobot = 100
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <!-- Pilih Jadwal + Link & Pengaturan Waktu -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5 space-y-4">
        <form method="GET" action="{{ route('ujian.bank-soal') }}" class="flex flex-col sm:flex-row gap-3 items-center">
            <label class="text-xs font-bold text-slate-500 uppercase shrink-0">Pilih Jadwal Ujian:</label>
            <select name="jadwal_ujian_id" onchange="this.form.submit()" class="flex-1 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 font-semibold">
                @forelse($jadwals as $j)
                    <option value="{{ $j->id }}" {{ (string)$jadwalId === (string)$j->id ? 'selected' : '' }}>
                        {{ $j->mataPelajaran?->nama_mapel }} — {{ $j->kelas?->nama_kelas }} ({{ $j->tanggal->format('d M Y') }} | {{ $j->periode?->nama_periode }})
                    </option>
                @empty
                    <option value="">Belum ada jadwal ujian</option>
                @endforelse
            </select>
        </form>

        @if($selectedJadwal)
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
                <div class="flex flex-wrap items-center gap-2 text-slate-600">
                    <strong>Link Siswa ({{ $selectedJadwal->kelas?->nama_kelas }}):</strong>
                    <a href="{{ route('ujian.siswa.portal', $selectedJadwal->id) }}" target="_blank" class="text-sky-600 font-mono underline">{{ route('ujian.siswa.portal', $selectedJadwal->id) }}</a>
                    <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 font-mono font-bold">Token: {{ $selectedJadwal->token_ujian }}</span>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ route('ujian.siswa.portal', $selectedJadwal->id) }}'); this.textContent='Tersalin!';" class="px-3 py-1 rounded-lg bg-emerald-100 text-emerald-700 font-bold hover:bg-emerald-200">
                        Salin Link
                    </button>
                </div>

                <!-- Pengaturan Waktu / Durasi Ujian -->
                <form action="{{ route('ujian.bank-soal.durasi', $selectedJadwal->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <label class="font-bold text-slate-600 uppercase whitespace-nowrap"><i class="far fa-clock text-sky-500 mr-1"></i> Durasi (Menit):</label>
                    <input type="number" name="durasi_menit" value="{{ $selectedJadwal->durasi_menit }}" min="1" max="360" required
                        class="w-20 rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-sky-600 text-white font-bold hover:bg-sky-700 transition">
                        Simpan Waktu
                    </button>
                </form>
            </div>

            <!-- Salin Soal Antar-Kelas -->
            @php $otherJadwals = $jadwals->where('id', '!=', $selectedJadwal->id); @endphp
            @if($otherJadwals->isNotEmpty())
                <form action="{{ route('ujian.bank-soal.copy', $selectedJadwal->id) }}" method="POST" class="flex flex-col sm:flex-row sm:items-center gap-2 pt-3 border-t border-slate-100 text-xs">
                    @csrf
                    <label class="font-bold text-slate-500 uppercase whitespace-nowrap"><i class="fas fa-copy text-indigo-500 mr-1"></i> Salin Soal Dari Jadwal Lain:</label>
                    <select name="source_jadwal_id" required class="flex-1 rounded-xl border border-slate-200 px-3 py-1.5 text-xs bg-slate-50 font-semibold">
                        @foreach($otherJadwals as $oj)
                            <option value="{{ $oj->id }}">{{ $oj->mataPelajaran?->nama_mapel }} — {{ $oj->kelas?->nama_kelas }} ({{ $oj->periode?->nama_periode }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 whitespace-nowrap transition">
                        Salin Semua Soal
                    </button>
                </form>
            @endif
        @endif
    </div>

    @if($selectedJadwal)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Tambah Soal -->
            <div class="lg:col-span-5 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
                <h2 class="text-lg font-extrabold text-slate-800">Tambah Soal Baru</h2>
                <form action="{{ route('ujian.bank-soal.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="jadwal_ujian_id" value="{{ $selectedJadwal->id }}">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tipe Soal</label>
                            <select name="tipe" id="tipe_soal" onchange="togglePgFields()" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-slate-50">
                                <option value="pg">Pilihan Ganda</option>
                                <option value="esai">Esai / Uraian</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Bobot Poin</label>
                            <input type="number" name="bobot" value="10" min="1" max="100" step="0.5" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-slate-50">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pertanyaan</label>
                        <textarea name="pertanyaan" rows="3" required placeholder="Tulis pertanyaan soal di sini..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-slate-50"></textarea>
                    </div>

                    <div id="pg_fields" class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-500 uppercase">Opsi Jawaban (Min. 2, Maks. 10)</label>
                            <button type="button" onclick="addOption()" class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-700 hover:bg-sky-200 text-xs font-bold">
                                <i class="fas fa-plus mr-1"></i> Tambah Opsi
                            </button>
                        </div>
                        <div id="optionsContainer" class="space-y-2"></div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kunci Jawaban</label>
                            <select name="kunci_jawaban" id="kunciSelect" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-slate-50 font-bold"></select>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm shadow-md shadow-sky-500/20">
                        Tambah Soal
                    </button>
                </form>
            </div>

            <!-- Daftar Soal -->
            <div class="lg:col-span-7 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
                <h2 class="text-lg font-extrabold text-slate-800">Daftar Soal ({{ $soals->count() }})</h2>
                <div class="max-h-[580px] overflow-y-auto space-y-3 pr-1">
                    @forelse($soals as $idx => $s)
                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-sky-100 text-sky-700">No. {{ $idx + 1 }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $s->tipe === 'pg' ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $s->tipe === 'pg' ? 'Pilihan Ganda' : 'Esai' }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-500">Bobot: {{ formatNilai($s->bobot) }}</span>
                                </div>
                                <form action="{{ route('ujian.bank-soal.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-bold">Hapus</button>
                                </form>
                            </div>
                            <p class="text-sm font-semibold text-slate-800">{{ $s->pertanyaan }}</p>
                            @if($s->tipe === 'pg')
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-xs text-slate-600">
                                    @foreach($s->opsiList() as $lbl => $val)
                                        <div class="{{ $s->kunci_jawaban === $lbl ? 'font-bold text-emerald-700' : '' }}">
                                            {{ $lbl }}. {{ $val }} {!! $s->kunci_jawaban === $lbl ? '<i class="fas fa-check ml-1"></i>' : '' !!}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-8">Belum ada soal untuk jadwal ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>

<script>
const letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
let optionCount = 4; // Default A-D, bebas ditambah sampai J atau dikurangi sampai 2

function renderOptions(values = []) {
    const container = document.getElementById('optionsContainer');
    const kunci = document.getElementById('kunciSelect');
    const prevKunci = kunci.value;
    container.innerHTML = '';
    kunci.innerHTML = '';

    for (let i = 0; i < optionCount; i++) {
        const lbl = letters[i];
        const row = document.createElement('div');
        row.className = 'flex items-center gap-2';
        row.innerHTML = `
            <span class="w-7 h-9 rounded-xl bg-sky-100 text-sky-700 font-extrabold text-xs flex items-center justify-center shrink-0">${lbl}</span>
            <input type="text" name="opsi[]" value="${values[i] ?? ''}" placeholder="Opsi ${lbl}" required class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50 focus:bg-white outline-none">
            ${optionCount > 2 ? `<button type="button" onclick="removeOption(${i})" title="Hapus opsi" class="px-2.5 py-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold"><i class="fas fa-times"></i></button>` : ''}
        `;
        container.appendChild(row);

        const opt = document.createElement('option');
        opt.value = lbl;
        opt.textContent = lbl;
        if (prevKunci === lbl) opt.selected = true;
        kunci.appendChild(opt);
    }
}

function getCurrentValues() {
    return Array.from(document.querySelectorAll('#optionsContainer input[name="opsi[]"]')).map(el => el.value);
}

function addOption() {
    if (optionCount >= letters.length) return;
    const vals = getCurrentValues();
    optionCount++;
    renderOptions(vals);
}

function removeOption(idx) {
    if (optionCount <= 2) return;
    const vals = getCurrentValues();
    vals.splice(idx, 1);
    optionCount--;
    renderOptions(vals);
}

function togglePgFields() {
    const tipe = document.getElementById('tipe_soal').value;
    const pgDiv = document.getElementById('pg_fields');
    pgDiv.style.display = (tipe === 'pg') ? 'block' : 'none';
    pgDiv.querySelectorAll('input').forEach(inp => inp.required = (tipe === 'pg'));
}

renderOptions();
</script>
@endsection
