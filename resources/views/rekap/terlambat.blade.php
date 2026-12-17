@extends('layouts.app')

@section('title', 'Laporan Keterlambatan')

@section('content')
<style>
    .telat-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
    }

    .panel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 20px 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }

    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 999px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
</style>

@php
    $nama_bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-6">
    <div class="telat-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Laporan Keterlambatan</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Daftar siswa yang terlambat melewati jam masuk standar ({{ $nama_bulan[(int) $bulan] ?? $bulan }} {{ $tahun }}).</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 border border-white/25 text-xs font-bold self-start sm:self-auto">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ $terlambat->count() }} Catatan Terlambat</span>
            </span>
        </div>
    </div>

    <div class="panel-card">
        <form action="{{ route('rekap.terlambat') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-4">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Cari Siswa</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 text-sm"></i>
                    <input type="text" id="telat-search-input" placeholder="Cari nama siswa atau NISN..." class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400">
                </div>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kelas</label>
                <select name="kelas_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm font-medium text-slate-800">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ $kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Bulan</label>
                <select name="bulan" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm font-medium text-slate-800">
                    @foreach($nama_bulan as $num => $name)
                        <option value="{{ $num }}" {{ (int) $bulan === $num ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-1">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tahun</label>
                <input type="number" name="tahun" value="{{ $tahun }}" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2.5 text-sm font-medium text-slate-800">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm shadow-sm transition">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
            </div>
        </form>
    </div>

    @if($terlambat->isEmpty())
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mx-auto mb-3"><i class="fa-solid fa-award"></i></div>
            <h3 class="text-lg font-bold text-slate-800">Tidak Ada Keterlambatan</h3>
            <p class="text-sm text-slate-500 mt-1">Semua siswa pada periode ini hadir tepat waktu.</p>
        </div>
    @else
        <div class="panel-card p-0 overflow-hidden">
            <div class="overflow-x-auto max-h-[480px] overflow-y-auto custom-scrollbar">
                <table class="min-w-full border-collapse">
                    <thead class="sticky top-0 z-10 shadow-sm">
                        <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                            <th class="py-3.5 px-5 text-left font-bold">No</th>
                            <th class="py-3.5 px-5 text-left font-bold">Tanggal</th>
                            <th class="py-3.5 px-5 text-left font-bold">Siswa</th>
                            <th class="py-3.5 px-5 text-left font-bold">Kelas</th>
                            <th class="py-3.5 px-5 text-left font-bold">Jam Scan</th>
                            <th class="py-3.5 px-5 text-left font-bold">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @foreach($terlambat as $item)
                            @php
                                $nama = $item->siswa->nama_siswa ?? '-';
                                $nisn = $item->siswa->nisn ?? '-';
                            @endphp
                            <tr class="telat-row hover:bg-sky-50/50 transition" data-search="{{ strtolower($nama . ' ' . $nisn) }}">
                                <td class="py-3.5 px-5 font-semibold text-slate-500">{{ $loop->iteration }}</td>
                                <td class="py-3.5 px-5 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</td>
                                <td class="py-3.5 px-5">
                                    <p class="font-bold text-slate-900">{{ $nama }}</p>
                                    <p class="text-xs text-slate-500 font-mono">{{ $nisn }}</p>
                                </td>
                                <td class="py-3.5 px-5"><span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-bold">{{ $item->kelas->nama_kelas ?? '-' }}</span></td>
                                <td class="py-3.5 px-5 font-semibold">{{ $item->waktu_absen ? \Carbon\Carbon::parse($item->waktu_absen)->format('H:i') : '-' }}</td>
                                <td class="py-3.5 px-5"><span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-bold">{{ $item->keterangan }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('telat-search-input');
        const rows = document.querySelectorAll('.telat-row');
        if (input) {
            input.addEventListener('input', () => {
                const q = input.value.trim().toLowerCase();
                rows.forEach(r => {
                    r.style.display = !q || r.dataset.search.includes(q) ? '' : 'none';
                });
            });
        }
    });
</script>
@endsection
