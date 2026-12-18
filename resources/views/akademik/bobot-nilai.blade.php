@extends('layouts.app')

@section('title', 'Atur Bobot Nilai')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-sliders"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Atur Bobot Nilai</h1>
                    <p class="text-sky-100 text-sm mt-1">Ubah teks nama komponen dan persentase bobot (%) dengan leluasa untuk perhitungan e-Rapor.</p>
                </div>
            </div>
            <div class="bg-white/20 backdrop-blur-md border border-white/30 rounded-2xl px-4 py-2.5 text-sm font-extrabold whitespace-nowrap">
                Total Aktif: <span id="liveTotalPct">{{ formatNilai($totalPersen) }}</span>%
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <div id="pctWarning" class="{{ abs($totalPersen - 100) < 0.01 ? 'hidden' : '' }} p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
        Catatan: Total bobot aktif saat ini bukan 100%. Sistem e-Rapor tetap menghitung proporsional terhadap total persentase aktif, namun disarankan totalnya tepat 100%.
    </div>

    <!-- Form Edit Komponen & Persentase -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-extrabold text-slate-800">Komponen Penilaian Aktif</h2>
            <a href="{{ route('akademik.kalkulator') }}" class="px-3.5 py-1.5 rounded-xl bg-sky-100 text-sky-700 hover:bg-sky-200 text-xs font-bold">
                <i class="fas fa-calculator mr-1"></i> Uji di Kalkulator Nilai
            </a>
        </div>

        <form action="{{ route('akademik.bobot-nilai.update') }}" method="POST" class="space-y-3">
            @csrf
            @foreach($bobots as $b)
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center p-3.5 rounded-2xl border border-slate-200 bg-slate-50/70">
                    <div class="sm:col-span-5">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama Komponen ({{ $b->kode }})</label>
                        <input type="text" name="nama_komponen[{{ $b->id }}]" value="{{ $b->nama_komponen }}" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-bold text-slate-800">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Bobot (%)</label>
                        <input type="number" name="persentase[{{ $b->id }}]" value="{{ formatNilai($b->persentase) }}" min="0" max="100" step="0.5"
                            oninput="recalcTotalPct()"
                            class="pct-input w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-extrabold text-sky-700">
                    </div>
                    <div class="sm:col-span-2 flex items-center gap-2 pt-4 sm:pt-0">
                        <input type="checkbox" name="is_active[{{ $b->id }}]" value="1" {{ $b->is_active ? 'checked' : '' }} onchange="recalcTotalPct()" class="pct-active rounded border-slate-300 text-sky-600">
                        <span class="text-xs font-bold text-slate-700">Aktif</span>
                    </div>
                    <div class="sm:col-span-2 text-right">
                        @if($bobots->count() > 1)
                            <button type="button" onclick="deleteBobot('{{ route('akademik.bobot-nilai.destroy', $b->id) }}', '{{ $b->nama_komponen }}')"
                                class="inline-flex items-center px-3 py-1.5 rounded-xl bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-bold whitespace-nowrap transition">
                                <i class="fas fa-trash-can mr-1.5"></i> Hapus
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-md">
                    Simpan Pengaturan Bobot
                </button>
            </div>
        </form>
    </div>

    <!-- Tambah Komponen Kustom -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-3">
        <h2 class="text-base font-extrabold text-slate-800">Tambah Komponen Penilaian Baru (Opsional)</h2>
        <form action="{{ route('akademik.bobot-nilai.store') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <input type="text" name="nama_komponen" required placeholder="Contoh: Praktikum / Sikap / Kuis" class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
            <input type="number" name="persentase" value="10" min="0" max="100" step="0.5" required class="w-32 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 font-bold">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-cyan-600 text-white font-bold text-sm hover:bg-cyan-700 whitespace-nowrap">
                + Tambah Komponen
            </button>
        </form>
    </div>
</div>

<form id="deleteBobotForm" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
function deleteBobot(url, nama) {
    if (!confirm('Hapus komponen "' + nama + '"?')) return;
    const f = document.getElementById('deleteBobotForm');
    f.action = url;
    f.submit();
}

function recalcTotalPct() {
    let total = 0;
    document.querySelectorAll('.pct-input').forEach((inp) => {
        const row = inp.closest('.grid');
        const chk = row.querySelector('.pct-active');
        if (chk && chk.checked) {
            total += parseFloat(inp.value || 0);
        }
    });
    document.getElementById('liveTotalPct').textContent = total % 1 === 0 ? total : total.toFixed(1);
    const warn = document.getElementById('pctWarning');
    if (Math.abs(total - 100) < 0.01) warn.classList.add('hidden');
    else warn.classList.remove('hidden');
}
</script>
@endsection
