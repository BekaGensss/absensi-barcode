@extends('layouts.app')

@section('title', 'Cetak Kartu QR Massal')

@section('content')
<style>
    .qr-print-hero {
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

    @media print {
        aside, header, .no-print {
            display: none !important;
        }
        .main-content, .main-content.sidebar-collapsed {
            margin-left: 0 !important;
        }
        main {
            padding: 0 !important;
            background: #ffffff !important;
            background-image: none !important;
        }
        .qr-student-card {
            break-inside: avoid;
            box-shadow: none !important;
            border: 1px solid #94a3b8 !important;
        }
    }
</style>

<div class="max-w-7xl mx-auto space-y-6">
    <div class="qr-print-hero no-print">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-print"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Cetak Kartu QR Siswa</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Cetak kartu QR Code presensi untuk satu kelas atau seluruh siswa sekaligus.</p>
                </div>
            </div>

            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-sm font-bold shadow-sm transition self-start sm:self-auto">
                <i class="fa-solid fa-print"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <div class="panel-card no-print">
        <form action="{{ route('siswa.cetak-qr') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
            <div class="flex-1 w-full">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Filter Kelas</label>
                <select name="kelas_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-800">
                    <option value="">-- Semua Kelas ({{ $siswaList->count() }} Kartu) --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ $kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-bold text-sm shadow-sm transition">
                <i class="fas fa-filter mr-1.5"></i> Tampilkan
            </button>
        </form>
    </div>

    @if($siswaList->isEmpty())
        <div class="panel-card text-center py-12">
            <p class="text-sm font-semibold text-slate-500">Tidak ada siswa dengan QR Code pada filter ini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($siswaList as $s)
                <div class="qr-student-card bg-white rounded-2xl border border-slate-200 p-4 shadow-sm text-center flex flex-col items-center">
                    <div class="w-full pb-2 mb-3 border-b border-sky-100 flex items-center justify-between text-[11px] font-bold text-sky-700">
                        <span>KARTU PRESENSI</span>
                        <span>{{ $s->kelas->nama_kelas ?? '-' }}</span>
                    </div>
                    <img src="{{ asset('storage/' . $s->qr_code_path) }}" alt="QR {{ $s->nama_siswa }}" class="w-32 h-32 object-contain p-1.5 rounded-xl border border-slate-200 bg-white mb-3">
                    <p class="font-extrabold text-sm text-slate-900 leading-snug">{{ $s->nama_siswa }}</p>
                    <p class="text-xs font-mono text-slate-500 mt-0.5">NISN: {{ $s->nisn }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
