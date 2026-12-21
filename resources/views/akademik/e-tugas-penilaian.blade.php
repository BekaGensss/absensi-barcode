@extends('layouts.app')

@section('title', 'Pengumpulan & Nilai e-Tugas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-check-to-slot"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Pengumpulan &amp; Nilai e-Tugas</h1>
                    <p class="text-sky-100 text-sm mt-1">Lihat jawaban/file kiriman siswa, skor PG otomatis, dan simpan nilai tugas kelas.</p>
                </div>
            </div>
            @if($selectedTugas)
                <button type="button" onclick="navigator.clipboard.writeText('{{ route('akademik.e-tugas.portal', $selectedTugas->id) }}'); this.textContent='Link Tersalin!';"
                    class="px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs whitespace-nowrap shadow-sm">
                    <i class="fas fa-link mr-1.5"></i> Salin Link Murid
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif

    <!-- Pilih Tugas -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-5">
        <form method="GET" action="{{ route('akademik.e-tugas.penilaian') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
            <label class="text-xs font-bold text-slate-500 uppercase shrink-0">Pilih Tugas:</label>
            <select name="tugas_id" onchange="this.form.submit()" class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50 font-semibold">
                @forelse($tugasList as $tg)
                    <option value="{{ $tg->id }}" {{ (string)$tugasId === (string)$tg->id ? 'selected' : '' }}>
                        {{ $tg->judul }} — {{ $tg->kelas?->nama_kelas }} ({{ $tg->mataPelajaran?->nama_mapel }} &bull; {{ $tg->nilai_list_count }} Data)
                    </option>
                @empty
                    <option value="">Belum ada tugas</option>
                @endforelse
            </select>
        </form>
    </div>

    @if($selectedTugas)
        <form action="{{ route('akademik.e-tugas.nilai', $selectedTugas->id) }}" method="POST" class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            @csrf
            <div class="overflow-x-auto max-h-[560px] overflow-y-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 sticky top-0 text-xs font-bold text-slate-500 uppercase z-10">
                        <tr>
                            <th class="px-5 py-3.5">Siswa</th>
                            <th class="px-5 py-3.5">Status &amp; Kiriman Jawaban</th>
                            <th class="px-5 py-3.5">Nilai (0–100)</th>
                            <th class="px-5 py-3.5">Catatan Guru</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($siswas as $s)
                            @php $nt = $nilaiMap->get($s->id); @endphp
                            <tr class="hover:bg-sky-50/40">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <div class="font-bold text-slate-800">{{ $s->nama_siswa }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ $s->nisn }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-xs space-y-1">
                                    @if($nt)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Sudah Ada Data</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-500">Belum Mengumpulkan</span>
                                    @endif
                                    @if($nt?->jawaban_siswa)
                                        <div class="text-slate-700"><strong>Teks:</strong> {{ $nt->jawaban_siswa }}</div>
                                    @endif
                                    @if($nt?->file_jawaban)
                                        <div><a href="{{ asset($nt->file_jawaban) }}" target="_blank" class="text-sky-600 font-bold underline">Download File Lampiran</a></div>
                                    @endif
                                    @if(is_array($nt?->jawaban_tugas_json))
                                        <details class="mt-1">
                                            <summary class="cursor-pointer text-indigo-700 font-bold hover:underline">
                                                Lihat Detail Jawaban ({{ count($nt->jawaban_tugas_json) }} butir)
                                            </summary>
                                            <div class="mt-2 space-y-1.5 bg-slate-50 border border-slate-200 rounded-xl p-2.5 max-w-md">
                                                @foreach($selectedTugas->soals as $sIdx => $soalItem)
                                                    @php
                                                        $ansVal = $nt->jawaban_tugas_json[$soalItem->id] ?? '-';
                                                        $isBenar = $soalItem->tipe === 'pg' && strtoupper(trim((string)$ansVal)) === strtoupper(trim((string)$soalItem->kunci_jawaban));
                                                    @endphp
                                                    <div class="text-[11px] leading-snug border-b border-slate-200/70 last:border-0 pb-1 last:pb-0">
                                                        <span class="font-bold text-slate-700">No. {{ $sIdx + 1 }} ({{ strtoupper($soalItem->tipe) }}):</span>
                                                        @if($soalItem->tipe === 'pg')
                                                            <span class="font-extrabold {{ $isBenar ? 'text-emerald-600' : 'text-rose-600' }}">{{ $ansVal }}</span>
                                                            <span class="text-slate-400">(Kunci: {{ $soalItem->kunci_jawaban }})</span>
                                                        @else
                                                            <div class="text-slate-700 mt-0.5 whitespace-pre-line">{{ $ansVal }}</div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </details>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <input type="number" name="nilai[{{ $s->id }}]" value="{{ formatNilai($nt?->nilai ?? 0) }}" min="0" max="100" step="0.5"
                                        class="w-24 rounded-xl border border-slate-200 px-3 py-1.5 text-sm font-extrabold text-sky-700 bg-slate-50 text-center">
                                </td>
                                <td class="px-5 py-3.5">
                                    <textarea name="catatan[{{ $s->id }}]" rows="2" placeholder="Tulis catatan guru..."
                                        class="w-full min-w-[240px] rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none leading-relaxed">{{ $nt?->catatan }}</textarea>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-slate-400">Belum ada siswa di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($siswas->isNotEmpty())
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-md">
                        Simpan Semua Nilai Tugas
                    </button>
                </div>
            @endif
        </form>
    @endif
</div>
@endsection
