@extends($isModeMurid ? 'layouts.murid' : 'layouts.app')

@section('title', 'Kelulusan & SKL')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    @if(!$isDibuka && !$isAdminOrGuru)
        <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-10 text-center space-y-3">
            <div class="w-16 h-16 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mx-auto">
                <i class="fas fa-lock"></i>
            </div>
            <h1 class="font-display text-xl font-extrabold text-slate-800">Pengumuman Kelulusan Belum Dibuka</h1>
            <p class="text-xs text-slate-500 max-w-md mx-auto">Silakan kembali lagi sesuai jadwal resmi pengumuman kelulusan yang ditetapkan oleh sekolah.</p>
        </div>
    @elseif($siswa && !$kelulusan)
        <div class="bg-white/95 rounded-3xl border border-amber-200 shadow-sm p-8 text-center space-y-2">
            <div class="text-amber-600 text-2xl"><i class="fas fa-hourglass-half"></i></div>
            <h2 class="font-display text-lg font-extrabold text-slate-800">Data Kelulusan Belum Tersedia</h2>
            <p class="text-xs text-slate-500">Data kelulusan untuk <strong>{{ $siswa->nama_siswa }}</strong> ({{ $siswa->kelas?->nama_kelas }}) belum ditetapkan oleh sekolah.</p>
        </div>
    @elseif($kelulusan)
        @php
            $isLulus = $kelulusan->status === 'lulus';
            $ucapanUtama = $isLulus
                ? ($settings['kelulusan_ucapan_lulus'] ?? 'Selamat atas kelulusanmu! Teruslah melangkah dengan ilmu, akhlak mulia, dan semangat berkarya untuk masa depan yang gemilang.')
                : ($settings['kelulusan_ucapan_tunda'] ?? 'Tetap semangat dan jangan menyerah! Silakan segera menghubungi Wali Kelas untuk arahan serta bimbingan lebih lanjut.');
        @endphp

        <div class="p-6 sm:p-8 rounded-3xl {{ $isLulus ? 'bg-gradient-to-r from-emerald-500 via-teal-500 to-sky-500 text-white shadow-lg shadow-emerald-500/20' : 'bg-amber-50 border border-amber-200 text-amber-900' }}">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-extrabold uppercase tracking-widest {{ $isLulus ? 'text-emerald-100' : 'text-amber-700' }}">
                        {{ $siswa->kelas?->nama_kelas }} &bull; NISN {{ $siswa->nisn }}
                    </div>
                    <h1 class="font-display text-2xl sm:text-3xl font-extrabold mt-1">
                        {{ $isLulus ? 'SELAMAT, ' . strtoupper($siswa->nama_siswa) . '!' : strtoupper($siswa->nama_siswa) }}
                    </h1>
                </div>
                <span class="px-4 py-1.5 rounded-full text-xs font-extrabold self-start sm:self-center {{ $isLulus ? 'bg-white text-emerald-700' : 'bg-amber-200 text-amber-900' }}">
                    {{ $isLulus ? 'DINYATAKAN LULUS' : ($kelulusan->status === 'ditunda' ? 'DITUNDA' : 'TIDAK LULUS') }}
                </span>
            </div>

            <p class="mt-4 text-sm leading-relaxed {{ $isLulus ? 'text-white/95' : 'text-amber-900' }}">
                {{ $ucapanUtama }}
            </p>

            @if($kelulusan->catatan)
                <div class="mt-4 p-3.5 rounded-2xl {{ $isLulus ? 'bg-white/15 border border-white/25 text-white' : 'bg-white border border-amber-200 text-amber-900' }} text-xs leading-relaxed">
                    <strong>Pesan Wali Kelas / Sekolah:</strong> {{ $kelulusan->catatan }}
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-2xl bg-white/95 border border-slate-100 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Nomor SKL</div>
                <div class="text-xs font-extrabold font-mono text-slate-800 mt-1">{{ $kelulusan->nomor_skl ?: '-' }}</div>
            </div>
            <div class="p-4 rounded-2xl bg-white/95 border border-slate-100 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Rata-Rata Nilai Akhir</div>
                <div class="font-display text-xl font-extrabold text-sky-700 mt-0.5">{{ formatNilai($kelulusan->nilai_rata_rapor) }}</div>
            </div>
            <div class="p-4 rounded-2xl bg-white/95 border border-slate-100 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Tanggal Penetapan</div>
                <div class="text-xs font-bold text-slate-800 mt-1">{{ formatTanggalId($kelulusan->tanggal_lulus ?? now()) }}</div>
            </div>
        </div>

        @if($isLulus)
            <div class="flex flex-wrap items-center justify-end gap-2.5">
                <a href="{{ route('kelulusan.skl', [$siswa->id, 'mode' => 'view']) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs shadow-md transition">
                    <i class="fas fa-eye"></i> Lihat SKL (PDF)
                </a>
                <a href="{{ route('kelulusan.skl', $siswa->id) }}"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs shadow-md transition">
                    <i class="fas fa-file-arrow-down"></i> Unduh SKL (PDF)
                </a>
            </div>
        @endif
    @else
        <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-8 text-center space-y-2">
            <i class="fas fa-file-circle-check text-4xl text-sky-400"></i>
            <div class="font-display text-lg font-extrabold text-slate-800">Portal Kelulusan</div>
            <p class="text-xs text-slate-500">Pilih siswa dari menu Data Kelulusan untuk melihat pratinjau hasil kelulusan.</p>
        </div>
    @endif
</div>
@endsection
