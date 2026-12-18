@extends('layouts.app')

@section('title', 'Detail Koreksi Jawaban')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-extrabold">{{ $sesi->peserta?->siswa?->nama_siswa }} ({{ $sesi->peserta?->nomor_peserta }})</h1>
                <p class="text-sky-100 text-xs mt-1">{{ $sesi->jadwal?->mataPelajaran?->nama_mapel }} &bull; {{ $sesi->jadwal?->kelas?->nama_kelas }}</p>
            </div>
            <a href="{{ route('ujian.koreksi', ['jadwal_ujian_id' => $sesi->jadwal_ujian_id]) }}" class="px-4 py-2 rounded-xl bg-white/20 text-white text-xs font-bold">Kembali</a>
        </div>
    </div>

    <form action="{{ route('ujian.koreksi.simpan', $sesi) }}" method="POST" class="space-y-4">
        @csrf
        @foreach($sesi->jawabans as $idx => $jwb)
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-700">Soal #{{ $idx + 1 }} ({{ strtoupper($jwb->soal?->tipe) }})</span>
                    <span class="text-xs font-bold text-slate-500">Bobot Maks: {{ formatNilai($jwb->soal?->bobot) }}</span>
                </div>
                <p class="text-sm font-bold text-slate-800">{{ $jwb->soal?->pertanyaan }}</p>
                <div class="p-3 rounded-xl bg-slate-50 text-sm text-slate-700">
                    <strong>Jawaban Siswa:</strong> {{ $jwb->jawaban ?? '(Tidak dijawab)' }}
                </div>
                @if($jwb->soal?->tipe === 'pg')
                    <div class="text-xs font-bold {{ $jwb->is_benar ? 'text-emerald-600' : 'text-rose-600' }}">
                        Kunci: {{ $jwb->soal->kunci_jawaban }} &bull; Skor Otomatis: {{ formatNilai($jwb->skor) }}
                    </div>
                @else
                    <div class="flex items-center gap-3 pt-1">
                        <label class="text-xs font-bold text-slate-600">Beri Skor Esai:</label>
                        <input type="number" name="skor_esai[{{ $jwb->id }}]" value="{{ $jwb->skor }}" min="0" max="{{ $jwb->soal?->bobot }}" step="0.5"
                            class="w-28 rounded-xl border border-slate-200 px-3 py-1.5 text-sm font-bold">
                    </div>
                @endif
            </div>
        @endforeach

        <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-md">
            Simpan Nilai Akhir
        </button>
    </form>
</div>
@endsection
