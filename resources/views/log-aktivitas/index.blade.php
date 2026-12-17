@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="space-y-6">
    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 p-6 sm:p-8 text-white shadow-lg shadow-blue-500/20">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shadow-inner shrink-0">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Log Aktivitas Sistem</h1>
                    <p class="text-sky-100 text-sm mt-1">Riwayat aktivitas admin, guru, dan proses absensi secara real-time.</p>
                </div>
            </div>
            <div class="bg-white/15 backdrop-blur-md border border-white/25 rounded-2xl px-4 py-2.5 text-sm font-bold shrink-0">
                Total: {{ $logs->total() }} Aktivitas
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white/95 backdrop-blur-md rounded-3xl shadow-sm border border-slate-100 p-5">
        <form method="GET" action="{{ route('log-aktivitas.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama pengguna, aksi, atau deskripsi..."
                    class="w-full pl-11 pr-4 py-2.5 rounded-2xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none text-sm text-slate-700">
            </div>
            <select name="aksi" class="px-4 py-2.5 rounded-2xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none text-sm text-slate-700 bg-white">
                <option value="">Semua Jenis Aksi</option>
                @foreach($aksiList as $itemAksi)
                    <option value="{{ $itemAksi }}" {{ $aksi === $itemAksi ? 'selected' : '' }}>{{ $itemAksi }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white text-sm font-bold shadow-md shadow-sky-500/20 hover:opacity-95 transition">
                    Filter
                </button>
                @if($search !== '' || $aksi !== '')
                    <a href="{{ route('log-aktivitas.index') }}" class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-600 text-sm font-semibold hover:bg-slate-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white/95 backdrop-blur-md rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/90 sticky top-0 z-10 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Waktu</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Pengguna</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($logs as $log)
                        <tr class="hover:bg-sky-50/40 transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-500 text-xs font-medium">
                                {{ $log->created_at?->format('d M Y, H:i:s') ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="font-semibold text-slate-800">{{ $log->user?->name ?? 'Sistem / Tamu' }}</span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @php
                                    $badgeClass = match(true) {
                                        str_contains(strtolower($log->aksi), 'hapus') || str_contains(strtolower($log->aksi), 'tolak') => 'bg-rose-100 text-rose-700',
                                        str_contains(strtolower($log->aksi), 'setuju') || str_contains(strtolower($log->aksi), 'scan') => 'bg-emerald-100 text-emerald-700',
                                        default => 'bg-sky-100 text-sky-700',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $badgeClass }}">
                                    {{ $log->aksi }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">
                                {{ $log->deskripsi }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-400 font-mono">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                                Belum ada catatan aktivitas yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
