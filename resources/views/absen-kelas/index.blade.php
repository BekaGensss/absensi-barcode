@extends('layouts.app')

@section('title', 'Absensi Manual')

@section('content')
<style>
    .absen-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .absen-hero::after {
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

    .radio-badge input[type="radio"] {
        display: none;
    }

    .radio-badge input[type="radio"] + span {
        transition: all 0.18s ease;
        cursor: pointer;
        padding: 0.38rem 0.85rem;
        border-radius: 9999px;
        font-weight: 700;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        color: #64748b;
    }

    .radio-badge input[type="radio"]:hover + span {
        border-color: #cbd5e1;
        background-color: #f1f5f9;
    }

    .radio-badge input[type="radio"][value="Hadir"]:checked + span {
        background-color: #10b981;
        border-color: #10b981;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);
    }

    .radio-badge input[type="radio"][value="Sakit"]:checked + span {
        background-color: #f59e0b;
        border-color: #f59e0b;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.25);
    }

    .radio-badge input[type="radio"][value="Izin"]:checked + span {
        background-color: #0ea5e9;
        border-color: #0ea5e9;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(14, 165, 233, 0.25);
    }

    .radio-badge input[type="radio"][value="Alfa"]:checked + span {
        background-color: #f43f5e;
        border-color: #f43f5e;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(244, 63, 94, 0.25);
    }

    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 999px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
</style>

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Cheerful Hero --}}
    <div class="absen-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-clipboard-user"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Absensi Manual Per Kelas</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Catat atau perbarui status kehadiran siswa serta lampiran izin/sakit hari ini.</p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 backdrop-blur-sm border border-white/25 text-xs font-bold self-start sm:self-auto">
                <i class="fa-regular fa-calendar"></i>
                <span>{{ \Carbon\Carbon::today()->translatedFormat('d F Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Notifikasi --}}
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

    {{-- Form Pilih Kelas & Cari Siswa --}}
    <div class="panel-card">
        <form action="{{ route('absen-kelas.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label for="kelas_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Kelas</label>
                <div class="relative">
                    <i class="fas fa-chalkboard-teacher absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 pointer-events-none"></i>
                    <select name="kelas_id" id="kelas_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 cursor-pointer focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ $selected_kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="md:col-span-4">
                <label for="search" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Cari Nama Siswa</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 pointer-events-none"></i>
                    <input type="text" name="search" id="search" placeholder="Ketik nama siswa..." value="{{ $search }}" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition">
                </div>
            </div>

            <div class="md:col-span-3">
                <button type="submit" class="w-full px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition inline-flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i>
                    <span>Tampilkan Siswa</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Tabel Absensi Siswa --}}
    @if($selected_kelas_id && $siswa_list->isNotEmpty())
        <form action="{{ route('absen-kelas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ $selected_kelas_id }}">

            {{-- Quick Actions Bar --}}
            <div class="panel-card flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="px-3 py-1 rounded-full bg-sky-100 text-sky-700 text-xs font-bold">
                        {{ $siswa_list->count() }} Siswa
                    </span>
                    <span class="text-xs text-slate-500">Pilih status kehadiran untuk masing-masing siswa.</span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="mark-all-hadir" class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-check-double"></i> Tandai Semua Hadir
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold shadow-sm transition inline-flex items-center gap-1.5">
                        <i class="fas fa-save"></i> Simpan Absensi
                    </button>
                </div>
            </div>

            <div class="panel-card p-0 overflow-hidden">
                <div class="overflow-x-auto max-h-[520px] overflow-y-auto custom-scrollbar">
                    <table class="min-w-full border-collapse">
                        <thead class="sticky top-0 z-10 shadow-sm">
                            <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                                <th class="py-3.5 px-5 text-left font-bold">No</th>
                                <th class="py-3.5 px-5 text-left font-bold">Siswa</th>
                                <th class="py-3.5 px-5 text-center font-bold">Kehadiran</th>
                                <th class="py-3.5 px-5 text-center font-bold">Lampiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @foreach($siswa_list as $siswa)
                                @php
                                    $currentStatus = $absensi_hari_ini[$siswa->id]->status ?? 'Hadir';
                                @endphp
                                <tr class="hover:bg-sky-50/40 transition">
                                    <td class="py-3.5 px-5 font-semibold text-slate-500 whitespace-nowrap">{{ $loop->iteration }}</td>
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-sky-100 text-sky-700 font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($siswa->nama_siswa, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900">{{ $siswa->nama_siswa }}</p>
                                                <p class="text-xs text-slate-400 font-mono">{{ $siswa->nisn }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 text-center">
                                        <div class="inline-flex flex-wrap items-center justify-center gap-1.5 radio-badge">
                                            <label>
                                                <input type="radio" name="absensi[{{ $siswa->id }}][status]" value="Hadir" {{ $currentStatus == 'Hadir' ? 'checked' : '' }}>
                                                <span>Hadir</span>
                                            </label>
                                            <label>
                                                <input type="radio" name="absensi[{{ $siswa->id }}][status]" value="Sakit" {{ $currentStatus == 'Sakit' ? 'checked' : '' }}>
                                                <span>Sakit</span>
                                            </label>
                                            <label>
                                                <input type="radio" name="absensi[{{ $siswa->id }}][status]" value="Izin" {{ $currentStatus == 'Izin' ? 'checked' : '' }}>
                                                <span>Izin</span>
                                            </label>
                                            <label>
                                                <input type="radio" name="absensi[{{ $siswa->id }}][status]" value="Alfa" {{ $currentStatus == 'Alfa' ? 'checked' : '' }}>
                                                <span>Alfa</span>
                                            </label>
                                            <input type="hidden" name="absensi[{{ $siswa->id }}][siswa_id]" value="{{ $siswa->id }}">
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 text-center" id="attachment-cell-{{ $siswa->id }}">
                                        <div class="flex flex-col items-center">
                                            @if ($absensi_hari_ini[$siswa->id]->attachment ?? false)
                                                <div class="inline-flex items-center gap-2">
                                                    <a href="{{ asset('storage/' . $absensi_hari_ini[$siswa->id]->attachment) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-bold transition inline-flex items-center gap-1">
                                                        <i class="fas fa-file-alt"></i> Lihat
                                                    </a>
                                                    <button type="button" onclick="deleteAttachment({{ $absensi_hari_ini[$siswa->id]->id }}, {{ $siswa->id }})" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition inline-flex items-center gap-1">
                                                        <i class="fas fa-trash-alt"></i> Hapus
                                                    </button>
                                                </div>
                                            @elseif ($currentStatus !== 'Hadir')
                                                <input type="file" name="absensi[{{ $siswa->id }}][attachment]" class="text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer">
                                            @else
                                                <span class="text-xs text-slate-400">-</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 bg-slate-50/80 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition inline-flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        <span>Simpan Absensi</span>
                    </button>
                </div>
            </div>
        </form>
    @elseif($selected_kelas_id)
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mx-auto mb-3">
                <i class="fas fa-user-slash"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Tidak Ada Siswa Ditemukan</h3>
            <p class="text-sm text-slate-500 mt-1">Belum ada data siswa di kelas ini atau pencarian tidak cocok.</p>
        </div>
    @else
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mx-auto mb-3">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Pilih Kelas Terlebih Dahulu</h3>
            <p class="text-sm text-slate-500 mt-1">Pilih kelas pada panel di atas lalu klik <strong>Tampilkan Siswa</strong> untuk mengisi absensi manual.</p>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const markAllBtn = document.getElementById('mark-all-hadir');
        if (markAllBtn) {
            markAllBtn.addEventListener('click', () => {
                document.querySelectorAll('input[type="radio"][value="Hadir"]').forEach(radio => {
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change'));
                });
            });
        }

        document.querySelectorAll('input[type=radio]').forEach(radio => {
            radio.addEventListener('change', (event) => {
                const match = event.target.name.match(/\[(\d+)\]/);
                if (!match) return;
                const siswaId = match[1];
                const status = event.target.value;
                const attachmentCell = document.getElementById(`attachment-cell-${siswaId}`);
                if (!attachmentCell) return;

                if (status === 'Hadir') {
                    if (attachmentCell.querySelector('input[type="file"]') || attachmentCell.querySelector('span')) {
                        attachmentCell.innerHTML = '<span class="text-xs text-slate-400">-</span>';
                    }
                } else {
                    if (!attachmentCell.querySelector('input[type="file"]') && !attachmentCell.querySelector('a')) {
                        attachmentCell.innerHTML = `<input type="file" name="absensi[${siswaId}][attachment]" class="text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer">`;
                    }
                }
            });
        });
    });

    function deleteAttachment(absensiId, siswaId) {
        if (confirm('Apakah Anda yakin ingin menghapus lampiran ini?')) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`{{ url('absen-kelas') }}/${absensiId}/attachment`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Gagal menghapus lampiran.');
                return response.json();
            })
            .then(data => {
                const cell = document.getElementById(`attachment-cell-${data.siswaId}`);
                if (cell) {
                    cell.innerHTML = `<input type="file" name="absensi[${data.siswaId}][attachment]" class="text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer">`;
                }
                alert(data.message);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus lampiran.');
            });
        }
    }
</script>
@endsection
