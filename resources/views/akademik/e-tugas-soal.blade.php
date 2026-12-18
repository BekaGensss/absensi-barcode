@extends('layouts.app')

@section('title', 'Soal e-Tugas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-list-check"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Soal e-Tugas (PG / Esai / Campuran)</h1>
                    <p class="text-sky-100 text-sm mt-1">Tambahkan soal Pilihan Ganda (A–J) atau Esai/Isian untuk tugas yang dipilih.</p>
                </div>
            </div>
            @if($selectedTugas)
                <a href="{{ route('akademik.e-tugas.portal', $selectedTugas->id) }}" target="_blank" class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                    <i class="fas fa-external-link-alt mr-1"></i> Buka Portal Murid
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <!-- Pilih Tugas -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5">
        <form method="GET" action="{{ route('akademik.e-tugas.soal') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
            <label class="text-xs font-bold text-slate-500 uppercase shrink-0">Pilih Tugas:</label>
            <select name="tugas_id" onchange="this.form.submit()" class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 font-semibold">
                @forelse($tugasList as $tg)
                    <option value="{{ $tg->id }}" {{ (string)$tugasId === (string)$tg->id ? 'selected' : '' }}>
                        {{ $tg->judul }} — {{ $tg->kelas?->nama_kelas }} ({{ $tg->mataPelajaran?->nama_mapel }} &bull; {{ $tg->soals_count }} Soal)
                    </option>
                @empty
                    <option value="">Belum ada tugas</option>
                @endforelse
            </select>
        </form>
    </div>

    @if($selectedTugas)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Form Tambah Soal -->
            <div class="lg:col-span-5 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
                <h2 class="text-lg font-extrabold text-slate-800">Tambah Soal Tugas</h2>
                <form action="{{ route('akademik.e-tugas.soal.store', $selectedTugas->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tipe Soal</label>
                            <select name="tipe" id="tugasTipeSoal" onchange="toggleTugasPg()" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold bg-slate-50">
                                <option value="pg">Pilihan Ganda (ABC...)</option>
                                <option value="esai">Esai / Isian</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Bobot Poin</label>
                            <input type="number" name="bobot" value="10" min="1" max="100" step="0.5" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold bg-slate-50">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pertanyaan</label>
                        <textarea name="pertanyaan" rows="3" required placeholder="Tulis pertanyaan soal tugas..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-slate-50"></textarea>
                    </div>

                    <div id="tugasPgBox" class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-500 uppercase">Opsi Jawaban (Min. 2, Maks. 10)</span>
                            <button type="button" onclick="addTugasOpt()" class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-700 text-xs font-bold">+ Tambah Opsi</button>
                        </div>
                        <div id="tugasOptContainer" class="space-y-2"></div>
                        <select name="kunci_jawaban" id="tugasKunciSelect" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold bg-slate-50"></select>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm shadow-md">
                        + Tambah Soal ke Tugas Ini
                    </button>
                </form>
            </div>

            <!-- Daftar Soal -->
            <div class="lg:col-span-7 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-extrabold text-slate-800">Daftar Soal ({{ $selectedTugas->soals->count() }})</h2>
                    <span class="text-xs font-bold text-sky-700 bg-sky-100 px-3 py-1 rounded-full">Total: {{ formatNilai($selectedTugas->soals->sum('bobot')) }} Poin</span>
                </div>
                <div class="space-y-3 max-h-[540px] overflow-y-auto pr-1">
                    @forelse($selectedTugas->soals as $idx => $ts)
                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-sky-100 text-sky-700">No. {{ $idx + 1 }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $ts->tipe === 'pg' ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $ts->tipe === 'pg' ? 'Pilihan Ganda' : 'Esai / Isian' }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-500">Bobot: {{ formatNilai($ts->bobot) }}</span>
                                </div>
                                <form action="{{ route('akademik.e-tugas.soal.destroy', $ts->id) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 font-bold text-xs">Hapus</button>
                                </form>
                            </div>
                            <p class="text-sm font-semibold text-slate-800">{{ $ts->pertanyaan }}</p>
                            @if($ts->tipe === 'pg' && is_array($ts->opsi_json))
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-xs text-slate-600">
                                    @foreach($ts->opsi_json as $lbl => $txt)
                                        <div class="{{ $ts->kunci_jawaban === $lbl ? 'font-bold text-emerald-700' : '' }}">{{ $lbl }}. {{ $txt }}</div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-10">Belum ada butir soal. Jika dibiarkan kosong, murid mengumpulkan tugas lewat teks/link/upload file.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>

<script>
const tLetters = ['A','B','C','D','E','F','G','H','I','J'];
let tOptCount = 4;
function renderTugasOpts(vals = []) {
    const c = document.getElementById('tugasOptContainer');
    const k = document.getElementById('tugasKunciSelect');
    if (!c || !k) return;
    c.innerHTML = ''; k.innerHTML = '';
    for (let i = 0; i < tOptCount; i++) {
        const l = tLetters[i];
        c.innerHTML += `<div class="flex items-center gap-2">
            <span class="w-7 h-8 rounded-xl bg-sky-100 text-sky-700 font-bold text-xs flex items-center justify-center shrink-0">${l}</span>
            <input type="text" name="opsi[]" value="${vals[i] ?? ''}" placeholder="Opsi ${l}" required class="flex-1 rounded-xl border border-slate-200 px-3 py-1.5 text-xs bg-slate-50">
            ${tOptCount > 2 ? `<button type="button" onclick="removeTugasOpt(${i})" class="px-2.5 py-1 rounded-xl bg-rose-50 text-rose-600 text-xs font-bold">&times;</button>` : ''}
        </div>`;
        k.innerHTML += `<option value="${l}">Kunci: ${l}</option>`;
    }
}
function addTugasOpt() {
    if (tOptCount >= tLetters.length) return;
    const vals = Array.from(document.querySelectorAll('#tugasOptContainer input')).map(e => e.value);
    tOptCount++;
    renderTugasOpts(vals);
}
function removeTugasOpt(idx) {
    if (tOptCount <= 2) return;
    const vals = Array.from(document.querySelectorAll('#tugasOptContainer input')).map(e => e.value);
    vals.splice(idx, 1);
    tOptCount--;
    renderTugasOpts(vals);
}
function toggleTugasPg() {
    const t = document.getElementById('tugasTipeSoal')?.value;
    const box = document.getElementById('tugasPgBox');
    if (!box) return;
    box.style.display = t === 'pg' ? 'block' : 'none';
    box.querySelectorAll('input').forEach(i => i.required = (t === 'pg'));
}
renderTugasOpts();
</script>
@endsection
