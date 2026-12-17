@extends('layouts.app')

@section('title', 'Daftar Pengumuman')

@section('content')
<style>
    .pengumuman-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .pengumuman-hero::after {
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

    {{-- Top Cheerful Hero --}}
    <div class="pengumuman-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Daftar Pengumuman</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Pengumuman aktif tampil di Welcome, Dashboard, &amp; Portal Siswa, serta bisa dikirim via Email.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 relative z-20">
                <form id="send-all-form" action="{{ route('pengumuman.send-all') }}" method="POST">
                    @csrf
                    <button type="submit" id="send-all-btn" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 text-white border border-white/30 text-sm font-semibold backdrop-blur-sm transition cursor-pointer">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Kirim Semua ke Email</span>
                    </button>
                </form>
                <a href="{{ route('pengumuman.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-sm font-bold shadow-sm transition">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Pengumuman</span>
                </a>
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

    {{-- Card Search & Filter --}}
    <div class="panel-card">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="relative flex-1 max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 text-sm"></i>
                <input
                    type="text"
                    id="pengumuman-search-input"
                    placeholder="Cari judul atau isi pengumuman..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                >
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" class="pengumuman-status-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-sky-600 text-white transition" data-status="all">Semua</button>
                <button type="button" class="pengumuman-status-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition" data-status="1">Aktif</button>
                <button type="button" class="pengumuman-status-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition" data-status="0">Non-aktif</button>
            </div>
        </div>
    </div>

    {{-- Tabel Pengumuman --}}
    @if($pengumuman->isEmpty())
        <div class="panel-card text-center py-12">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mx-auto mb-3">
                <i class="fas fa-bullhorn"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Belum Ada Pengumuman</h3>
            <p class="text-sm text-slate-500 mt-1">Silakan tambahkan pengumuman baru untuk dibagikan ke sekolah.</p>
        </div>
    @else
        <div class="panel-card p-0 overflow-hidden">
            <div class="overflow-x-auto max-h-[480px] overflow-y-auto custom-scrollbar">
                <table class="min-w-full border-collapse">
                    <thead class="sticky top-0 z-10 shadow-sm">
                        <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                            <th class="py-3.5 px-5 text-left font-bold">No</th>
                            <th class="py-3.5 px-5 text-left font-bold">Judul &amp; Ringkasan</th>
                            <th class="py-3.5 px-5 text-left font-bold">Status</th>
                            <th class="py-3.5 px-5 text-center font-bold">Kelola</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @foreach($pengumuman as $item)
                            <tr class="pengumuman-row hover:bg-sky-50/50 transition" data-search="{{ strtolower($item->judul . ' ' . $item->isi) }}" data-status="{{ $item->is_active ? '1' : '0' }}">
                                <td class="py-3.5 px-5 font-semibold text-slate-500 whitespace-nowrap">{{ $loop->iteration }}</td>
                                <td class="py-3.5 px-5">
                                    <p class="font-bold text-slate-900">{{ $item->judul }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 100) }}</p>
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
                                        <a href="{{ route('pengumuman.edit', $item->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-bold transition">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                        <button type="button" onclick="openMultipleSendModal({{ $item->id }}, @json($item->judul))" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-100 hover:bg-sky-200 text-sky-800 text-xs font-bold transition" title="Kirim via Email">
                                            <i class="fas fa-envelope"></i> Kirim
                                        </button>
                                        <form action="{{ route('pengumuman.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?');">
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

{{-- Modal Kirim Pengumuman via Email --}}
<div id="multiple-send-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-sky-500 to-blue-600 text-white flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold">Kirim Pengumuman via Email</h3>
                <p id="modal-pengumuman-title" class="text-xs text-sky-100 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeMultipleSendModal()" class="w-8 h-8 rounded-xl bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="multiple-send-form" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="emails" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Alamat Email Tujuan</label>
                    <button type="button" onclick="fillAllUserEmails()" class="text-[11px] font-bold text-sky-600 hover:text-sky-700">
                        + Isi Semua Email User
                    </button>
                </div>
                <textarea name="emails" id="emails" rows="4" placeholder="contoh1@gmail.com, contoh2@gmail.com" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 p-3 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400" required></textarea>
                <p class="text-[11px] text-slate-400 mt-1">Pisahkan beberapa alamat email dengan tanda koma (,).</p>
            </div>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeMultipleSendModal()" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold shadow-sm transition inline-flex items-center gap-1.5">
                    <i class="fas fa-paper-plane"></i> Kirim Email
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const validUserEmails = @json($validUserEmails ?? []);

    function fillAllUserEmails() {
        const el = document.getElementById('emails');
        if (el) {
            el.value = validUserEmails.join(', ');
        }
    }

    function openMultipleSendModal(id, judul) {
        const modal = document.getElementById('multiple-send-modal');
        const form = document.getElementById('multiple-send-form');
        const titleEl = document.getElementById('modal-pengumuman-title');
        form.action = `{{ url('pengumuman') }}/${id}/send-multiple`;
        titleEl.textContent = judul || '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeMultipleSendModal() {
        const modal = document.getElementById('multiple-send-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('pengumuman-search-input');
        const statusBtns = document.querySelectorAll('.pengumuman-status-btn');
        const rows = document.querySelectorAll('.pengumuman-row');
        let activeStatus = 'all';

        function filterRows() {
            const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
            rows.forEach(row => {
                const matchText = !q || row.dataset.search.includes(q);
                const matchStatus = activeStatus === 'all' || row.dataset.status === activeStatus;
                row.style.display = (matchText && matchStatus) ? '' : 'none';
            });
        }

        if (searchInput) searchInput.addEventListener('input', filterRows);
        statusBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeStatus = btn.dataset.status;
                statusBtns.forEach(b => {
                    b.classList.remove('bg-sky-600', 'text-white');
                    b.classList.add('bg-slate-100', 'text-slate-600');
                });
                btn.classList.remove('bg-slate-100', 'text-slate-600');
                btn.classList.add('bg-sky-600', 'text-white');
                filterRows();
            });
        });
    });
</script>
@endsection
