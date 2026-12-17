@extends('layouts.app')

@section('title', 'Edit User')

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

    .panel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }

    .toggle-switch { position: relative; display: inline-block; width: 42px; height: 22px; flex-shrink: 0; }
    .toggle-switch input { opacity: 0; width: 0; height: 0; }
    .toggle-slider { position: absolute; cursor: pointer; inset: 0; background-color: #cbd5e1; transition: 0.25s; border-radius: 999px; }
    .toggle-slider::before { position: absolute; content: ""; height: 16px; width: 16px; left: 3px; bottom: 3px; background-color: #ffffff; transition: 0.25s; border-radius: 50%; }
    .toggle-switch input:checked + .toggle-slider { background-color: #0ea5e9; }
    .toggle-switch input:checked + .toggle-slider::before { transform: translateX(20px); }
</style>

@php
    $effectiveMenus = old('menu_permissions', $user->getEffectiveMenuPermissions());
@endphp

<div class="max-w-3xl mx-auto space-y-6">
    <div class="users-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Edit User</h1>
                    <p class="text-sm text-sky-100 mt-0.5">{{ $user->name }} ({{ $user->email }})</p>
                </div>
            </div>
            <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 text-white border border-white/30 text-sm font-semibold transition self-start sm:self-auto">
                <i class="fas fa-arrow-left"></i> <span>Kembali</span>
            </a>
        </div>
    </div>

    <div class="panel-card">
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400" required>
                    @error('name') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400" required>
                    @error('email') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Password Baru (Opsional)</label>
                    <input type="password" name="password" id="password" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400">
                    @error('password') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="role" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Role</label>
                    <select name="role" id="role" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-800 cursor-pointer focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400" required>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="guru" {{ old('role', $user->role) == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="wali_kelas" {{ old('role', $user->role) == 'wali_kelas' ? 'selected' : '' }}>Wali Kelas</option>
                    </select>
                    @error('role') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div id="menu-permissions-section" class="space-y-2.5 pt-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Hak Akses Menu (ON/OFF)</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                    @foreach($availableMenus as $key => $label)
                        <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-white border border-slate-200">
                            <span class="text-xs font-bold text-slate-700">{{ $label }}</span>
                            <label class="toggle-switch">
                                <input type="checkbox" name="menu_permissions[]" value="{{ $key }}" {{ in_array($key, $effectiveMenus) ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> <span>Perbarui Data</span>
                </button>
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm transition">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const roleSelect = document.getElementById('role');
        const permSection = document.getElementById('menu-permissions-section');
        function syncPermVisibility() {
            permSection.style.display = roleSelect.value === 'admin' ? 'none' : '';
        }
        roleSelect.addEventListener('change', syncPermVisibility);
        syncPermVisibility();
    });
</script>
@endsection
