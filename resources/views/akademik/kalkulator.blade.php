@extends('layouts.app')

@section('title', 'Kalkulator Perhitungan Nilai')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-calculator"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Kalkulator Perhitungan Nilai</h1>
                    <p class="text-sky-100 text-sm mt-1">Simulasikan dan buktikan rumus perhitungan bobot nilai secara transparan &amp; real-time.</p>
                </div>
            </div>
            <a href="{{ route('akademik.bobot-nilai') }}" class="px-4 py-2.5 rounded-2xl bg-white/20 hover:bg-white/30 text-white text-xs font-bold whitespace-nowrap">
                <i class="fas fa-sliders mr-1"></i> Ubah Bobot Default
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Input Nilai & Bobot -->
        <div class="lg:col-span-7 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-800">Simulasi Nilai &amp; Bobot (%)</h2>
                <button type="button" onclick="resetSimulasi()" class="text-xs font-bold text-sky-600 hover:underline">Reset Contoh</button>
            </div>

            <div id="calcRows" class="space-y-3">
                @foreach($bobots as $b)
                    <div class="calc-row grid grid-cols-12 gap-3 items-center p-3.5 rounded-2xl border border-slate-200 bg-slate-50/70">
                        <div class="col-span-5">
                            <div class="text-xs font-extrabold text-slate-700">{{ $b->nama_komponen }}</div>
                            <div class="text-[11px] text-slate-400">Nilai (0 - 100)</div>
                        </div>
                        <div class="col-span-4">
                            <input type="number" value="85" min="0" max="100" step="0.5" oninput="calculateNow()"
                                class="calc-val w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-bold text-slate-800" data-name="{{ $b->nama_komponen }}">
                        </div>
                        <div class="col-span-3">
                            <div class="relative">
                                <input type="number" value="{{ formatNilai($b->persentase) }}" min="0" max="100" step="0.5" oninput="calculateNow()"
                                    class="calc-pct w-full rounded-xl border border-slate-200 bg-white pl-3 pr-7 py-2 text-sm font-extrabold text-sky-700">
                                <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">%</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Hasil & Bukti Rumus -->
        <div class="lg:col-span-5 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-5">
            <h2 class="text-lg font-extrabold text-slate-800">Hasil &amp; Rincian Rumus</h2>

            <div class="p-5 rounded-2xl bg-gradient-to-br from-sky-50 to-cyan-50 border border-sky-200 text-center space-y-1">
                <div class="text-xs font-bold uppercase text-sky-600">Nilai Akhir Terhitung</div>
                <div id="finalScore" class="text-5xl font-black text-sky-700">85</div>
                <div class="inline-flex items-center gap-2 pt-1">
                    <span class="text-xs font-bold text-slate-500">Predikat:</span>
                    <span id="finalPredikat" class="px-3 py-0.5 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-700">B</span>
                    <span class="text-xs font-bold text-slate-500">&bull; Total Bobot: <strong id="calcTotalPct">100</strong>%</span>
                </div>
            </div>

            <div class="space-y-2">
                <div class="text-xs font-bold uppercase text-slate-400">Langkah Perhitungan:</div>
                <div id="formulaBreakdown" class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono text-slate-700 space-y-1.5"></div>
            </div>
        </div>
    </div>
</div>

<script>
function fmt(num) {
    const r = Math.round(num * 100) / 100;
    return Number.isInteger(r) ? String(r) : String(r).replace('.', ',');
}

function calculateNow() {
    let totalPct = 0;
    let weightedSum = 0;
    let lines = [];

    document.querySelectorAll('.calc-row').forEach(row => {
        const valEl = row.querySelector('.calc-val');
        const pctEl = row.querySelector('.calc-pct');
        const name = valEl.dataset.name;
        const val = Math.max(0, Math.min(100, parseFloat(valEl.value || 0)));
        const pct = Math.max(0, Math.min(100, parseFloat(pctEl.value || 0)));
        const contrib = (val * pct) / 100;

        totalPct += pct;
        weightedSum += val * pct;
        lines.push(`<div>${name}: (${fmt(val)} &times; ${fmt(pct)}%) = <strong>${fmt(contrib)}</strong></div>`);
    });

    const finalVal = totalPct > 0 ? (weightedSum / totalPct) : 0;
    let pred = 'D', pClass = 'bg-rose-100 text-rose-700';
    if (finalVal >= 90) { pred = 'A'; pClass = 'bg-emerald-100 text-emerald-700'; }
    else if (finalVal >= 80) { pred = 'B'; pClass = 'bg-sky-100 text-sky-700'; }
    else if (finalVal >= 70) { pred = 'C'; pClass = 'bg-amber-100 text-amber-800'; }

    document.getElementById('finalScore').textContent = fmt(finalVal);
    document.getElementById('calcTotalPct').textContent = fmt(totalPct);
    const pEl = document.getElementById('finalPredikat');
    pEl.textContent = pred;
    pEl.className = 'px-3 py-0.5 rounded-full text-xs font-extrabold ' + pClass;

    lines.push(`<div class="pt-2 border-t border-slate-200 font-bold text-sky-700">Total Akhir = ${fmt(finalVal)} (Skala ${fmt(totalPct)}%)</div>`);
    document.getElementById('formulaBreakdown').innerHTML = lines.join('');
}

function resetSimulasi() {
    document.querySelectorAll('.calc-val').forEach(el => el.value = 85);
    calculateNow();
}

calculateNow();
</script>
@endsection
