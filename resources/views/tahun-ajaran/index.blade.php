@extends('layouts.app')

@section('title', 'Tahun Ajaran')

@section('content')
<style>
    .ta-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .ta-hero::after {
        content: '';
        position: absolute;
        top: -45%;
        right: -6%;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.22) 0%, transparent 70%);
        pointer-events: none;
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

<div class="max-w-7xl mx-auto space-y-6">

    <div class="ta-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Daftar Tahun Ajaran</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Kelola periode tahun ajaran dan tentukan tahun ajaran yang sedang aktif.</p>
                </div>
            </div>

            <a href="{{ route('tahun-ajaran.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-sm font-bold shadow-sm transition self-start sm:self-auto">
                <i class="fas fa-plus"></i>
                <span>Tambah Tahun Ajaran</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    @if($tahun_ajaran->isEmpty())
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mx-auto mb-3">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Belum Ada Tahun Ajaran</h3>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Silakan tambahkan tahun ajaran baru untuk mulai mengelola kelas.</p>
        </div>
    @else
        <div class="panel-card p-0 overflow-hidden">
            <div class="overflow-x-auto max-h-[480px] overflow-y-auto custom-scrollbar">
                <table class="min-w-full border-collapse">
                    <thead class="sticky top-0 z-10 shadow-sm">
                        <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                            <th class="py-3.5 px-5 text-left font-bold">No</th>
                            <th class="py-3.5 px-5 text-left font-bold">Tahun Ajaran</th>
                            <th class="py-3.5 px-5 text-center font-bold">Jumlah Kelas</th>
                            <th class="py-3.5 px-5 text-left font-bold">Status</th>
                            <th class="py-3.5 px-5 text-center font-bold">Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @foreach($tahun_ajaran as $item)
                            <tr class="hover:bg-sky-50/50 transition">
                                <td class="py-3.5 px-5 font-semibold text-slate-500 whitespace-nowrap">{{ $loop->iteration }}</td>
                                <td class="py-3.5 px-5">
                                    <span class="font-bold text-slate-900">{{ $item->tahun_mulai }} / {{ $item->tahun_selesai }}</span>
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        <i class="fa-solid fa-school text-sky-500 text-[11px]"></i>
                                        {{ $item->kelas_count ?? 0 }} Kelas
                                    </span>
                                </td>
                                <td class="py-3.5 px-5">
                                    @if($item->is_active)
                                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-500 text-white text-xs font-bold shadow-sm">Aktif</span>
                                    @else
                                        <span class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">Non-aktif</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <a href="{{ route('tahun-ajaran.edit', $item->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-bold transition">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                        <form action="{{ route('tahun-ajaran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tahun ajaran ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold transition">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
