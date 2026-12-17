@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<style>
    .users-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .users-hero::after {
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

    /* Switch ON/OFF */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #cbd5e1;
        transition: 0.25s;
        border-radius: 999px;
    }

    .toggle-slider::before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: #ffffff;
        transition: 0.25s;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }

    .toggle-switch input:checked + .toggle-slider {
        background-color: #0ea5e9;
    }

    .toggle-switch input:checked + .toggle-slider::before {
        transform: translateX(20px);
    }
</style>

@php
    $totalUsers = $users->count();
    $countAdmin = $users->where('role', 'admin')->count();
    $countWali = $users->where('role', 'wali_kelas')->count();
    $countGuru = $users->where('role', 'guru')->count();
    $totalMenuCount = count($availableMenus);
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Cheerful Hero --}}
    <div class="users-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-users-gear"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Kelola User &amp; Hak Akses</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Atur akun pengguna, role, dan saklar ON/OFF akses menu masing-masing akun.</p>
                </div>
            </div>

            <a href="{{ route('users.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-sky-700 hover:bg-sky-50 text-sm font-bold shadow-sm transition self-start sm:self-auto">
                <i class="fas fa-user-plus"></i>
                <span>Tambah User</span>
            </a>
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

    {{-- 4 Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-sky-50 border border-sky-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-sky-700">Total User</p>
                <p class="text-2xl font-extrabold text-sky-900 mt-0.5">{{ $totalUsers }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sky-500 text-white flex items-center justify-center text-lg">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="rounded-2xl bg-indigo-50 border border-indigo-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-indigo-700">Admin</p>
                <p class="text-2xl font-extrabold text-indigo-900 mt-0.5">{{ $countAdmin }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-indigo-500 text-white flex items-center justify-center text-lg">
                <i class="fa-solid fa-crown"></i>
            </div>
        </div>

        <div class="rounded-2xl bg-cyan-50 border border-cyan-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-cyan-700">Wali Kelas</p>
                <p class="text-2xl font-extrabold text-cyan-900 mt-0.5">{{ $countWali }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-cyan-500 text-white flex items-center justify-center text-lg">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
        </div>

        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase text-emerald-700">Guru</p>
                <p class="text-2xl font-extrabold text-emerald-900 mt-0.5">{{ $countGuru }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-lg">
                <i class="fa-solid fa-user-tie"></i>
            </div>
        </div>
    </div>

    {{-- Card Search, Filter Role & Per-Page --}}
    <div class="panel-card">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="relative flex-1 max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500 text-sm"></i>
                <input
                    type="text"
                    id="user-search-input"
                    placeholder="Cari nama atau email user..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                >
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" class="role-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-sky-600 text-white transition" data-role="all">Semua</button>
                <button type="button" class="role-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition" data-role="admin">Admin</button>
                <button type="button" class="role-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-cyan-50 hover:text-cyan-700 transition" data-role="wali_kelas">Wali Kelas</button>
                <button type="button" class="role-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition" data-role="guru">Guru</button>

                <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                    <label for="user-per-page" class="text-xs font-semibold text-slate-500">Tampilkan:</label>
                    <select id="user-per-page" class="rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-400 cursor-pointer">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel User --}}
    <div class="panel-card p-0 overflow-hidden">
        <div class="overflow-x-auto max-h-[500px] overflow-y-auto custom-scrollbar">
            <table class="min-w-full border-collapse">
                <thead class="sticky top-0 z-10 shadow-sm">
                    <tr class="bg-sky-50 border-b border-sky-100 text-sky-900 uppercase text-xs tracking-wider">
                        <th class="py-3.5 px-5 text-left font-bold">No</th>
                        <th class="py-3.5 px-5 text-left font-bold">Pengguna</th>
                        <th class="py-3.5 px-5 text-left font-bold">Role</th>
                        <th class="py-3.5 px-5 text-left font-bold">Hak Akses Menu</th>
                        <th class="py-3.5 px-5 text-center font-bold">Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @foreach($users as $item)
                        @php
                            $role = strtolower(trim($item->role));
                            $effectiveMenus = $item->getEffectiveMenuPermissions();
                            $activeCount = count($effectiveMenus);
                            switch ($role) {
                                case 'admin':
                                    $roleBadge = 'bg-indigo-600 text-white';
                                    $roleIcon = 'fa-crown';
                                    $roleText = 'Admin';
                                    break;
                                case 'wali_kelas':
                                    $roleBadge = 'bg-cyan-600 text-white';
                                    $roleIcon = 'fa-chalkboard-user';
                                    $roleText = 'Wali Kelas';
                                    break;
                                default:
                                    $roleBadge = 'bg-emerald-600 text-white';
                                    $roleIcon = 'fa-user-tie';
                                    $roleText = 'Guru';
                                    break;
                            }
                        @endphp
                        <tr class="user-row hover:bg-sky-50/50 transition" data-search="{{ strtolower($item->name . ' ' . $item->email) }}" data-role="{{ $role }}">
                            <td class="py-3.5 px-5 font-semibold text-slate-500 whitespace-nowrap">{{ $loop->iteration }}</td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $item->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold shadow-sm {{ $roleBadge }}">
                                    <i class="fas {{ $roleIcon }} text-[11px]"></i>
                                    {{ $roleText }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5">
                                @if($role === 'admin')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-bold">
                                        <i class="fa-solid fa-shield-halved"></i> Full Akses ({{ $totalMenuCount }}/{{ $totalMenuCount }})
                                    </span>
                                @else
                                    <button
                                        type="button"
                                        onclick='openPermissionsModal({{ $item->id }}, @json($item->name), @json($roleText), @json($effectiveMenus))'
                                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition"
                                    >
                                        <i class="fa-solid fa-toggle-on text-sky-600"></i>
                                        <span>{{ $activeCount }} / {{ $totalMenuCount }} Menu ON</span>
                                    </button>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-center">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <a href="{{ route('users.edit', $item->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-bold transition">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    @if(auth()->id() !== $item->id)
                                        <form action="{{ route('users.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold transition">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p id="user-pagination-info" class="text-xs font-semibold text-slate-500">Menampilkan data...</p>
            <div id="user-pagination-controls" class="flex items-center gap-1.5 flex-wrap"></div>
        </div>
    </div>
</div>

{{-- Modal Atur Hak Akses Menu (ON/OFF) --}}
<div id="permissions-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-sky-500 to-blue-600 text-white flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold">Atur Hak Akses Menu (ON/OFF)</h3>
                <p id="modal-user-subtitle" class="text-xs text-sky-100 mt-0.5"></p>
            </div>
            <button type="button" onclick="closePermissionsModal()" class="w-8 h-8 rounded-xl bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="permissions-form" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-100">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Daftar Menu</span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="toggleAllModalMenus(true)" class="px-2.5 py-1 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-bold transition">ON Semua</button>
                        <button type="button" onclick="toggleAllModalMenus(false)" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">OFF Semua</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-72 overflow-y-auto pr-1 custom-scrollbar">
                    @foreach($availableMenus as $key => $label)
                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-xs font-bold text-slate-700">{{ $label }}</span>
                            <label class="toggle-switch">
                                <input type="checkbox" name="menu_permissions[]" value="{{ $key }}" class="modal-menu-checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closePermissionsModal()" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold shadow-sm transition">
                    <i class="fas fa-save mr-1"></i> Simpan Akses
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openPermissionsModal(userId, userName, roleLabel, activeMenus) {
        const modal = document.getElementById('permissions-modal');
        const form = document.getElementById('permissions-form');
        const subtitle = document.getElementById('modal-user-subtitle');

        form.action = `{{ url('users') }}/${userId}/permissions`;
        subtitle.textContent = `${userName} (${roleLabel})`;

        document.querySelectorAll('.modal-menu-checkbox').forEach(cb => {
            cb.checked = activeMenus.includes(cb.value);
        });

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePermissionsModal() {
        const modal = document.getElementById('permissions-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function toggleAllModalMenus(state) {
        document.querySelectorAll('.modal-menu-checkbox').forEach(cb => {
            cb.checked = state;
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('user-search-input');
        const roleBtns = document.querySelectorAll('.role-filter-btn');
        const perPageSelect = document.getElementById('user-per-page');
        const paginationInfo = document.getElementById('user-pagination-info');
        const paginationControls = document.getElementById('user-pagination-controls');
        const rows = Array.from(document.querySelectorAll('.user-row'));
        let activeRole = 'all';
        let currentPage = 1;

        function renderPagination(totalItems, totalPages, startIdx, endIdx) {
            if (!paginationInfo || !paginationControls) return;
            if (totalItems === 0) {
                paginationInfo.textContent = 'Tidak ada user yang cocok.';
                paginationControls.innerHTML = '';
                return;
            }
            paginationInfo.textContent = `Menampilkan ${startIdx + 1}–${endIdx} dari ${totalItems} user`;

            if (totalPages <= 1) {
                paginationControls.innerHTML = '';
                return;
            }

            let html = `<button type="button" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''} class="user-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&lt;</button>`;
            for (let p = 1; p <= totalPages; p++) {
                const activeClass = p === currentPage
                    ? 'bg-sky-600 text-white border-sky-600'
                    : 'bg-white text-slate-600 border-slate-200 hover:bg-sky-50';
                html += `<button type="button" data-page="${p}" class="user-page-btn min-w-[32px] px-2.5 py-1.5 rounded-lg text-xs font-bold border ${activeClass} transition">${p}</button>`;
            }
            html += `<button type="button" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''} class="user-page-btn px-2.5 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed">&gt;</button>`;
            paginationControls.innerHTML = html;

            paginationControls.querySelectorAll('.user-page-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetPage = parseInt(btn.dataset.page, 10);
                    if (targetPage >= 1 && targetPage <= totalPages) {
                        currentPage = targetPage;
                        filterAndPaginate();
                    }
                });
            });
        }

        function filterAndPaginate() {
            const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
            const perPageVal = perPageSelect ? perPageSelect.value : '10';

            const filtered = rows.filter(row => {
                const matchText = !q || row.dataset.search.includes(q);
                const matchRole = activeRole === 'all' || row.dataset.role === activeRole;
                return matchText && matchRole;
            });

            const totalItems = filtered.length;
            const perPage = perPageVal === 'all' ? Math.max(1, totalItems) : parseInt(perPageVal, 10);
            const totalPages = Math.max(1, Math.ceil(totalItems / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * perPage;
            const endIdx = Math.min(startIdx + perPage, totalItems);
            const visibleSet = new Set(filtered.slice(startIdx, endIdx));

            rows.forEach(row => {
                row.style.display = visibleSet.has(row) ? '' : 'none';
            });

            renderPagination(totalItems, totalPages, startIdx, endIdx);
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                currentPage = 1;
                filterAndPaginate();
            });
        }

        if (perPageSelect) {
            perPageSelect.addEventListener('change', () => {
                currentPage = 1;
                filterAndPaginate();
            });
        }

        roleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeRole = btn.dataset.role;
                currentPage = 1;
                roleBtns.forEach(b => {
                    b.classList.remove('bg-sky-600', 'text-white');
                    b.classList.add('bg-slate-100', 'text-slate-600');
                });
                btn.classList.remove('bg-slate-100', 'text-slate-600');
                btn.classList.add('bg-sky-600', 'text-white');
                filterAndPaginate();
            });
        });

        filterAndPaginate();
    });
</script>
@endsection
