@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<style>
    .profil-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .profil-hero::after {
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
        padding: 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }
</style>

@php
    $roleLabel = match ($user->role) {
        'admin' => 'Admin Utama',
        'wali_kelas' => 'Wali Kelas',
        default => 'Guru',
    };
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Top Cheerful Hero --}}
    <div class="profil-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-2xl font-extrabold shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Profil Pengguna</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Perbarui informasi akun dan kata sandi Anda.</p>
                </div>
            </div>

            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 backdrop-blur-sm border border-white/25 text-xs font-bold self-start sm:self-auto">
                <i class="fa-solid fa-shield-halved"></i>
                <span>{{ $roleLabel }}</span>
            </span>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Form Edit Profil --}}
        <div class="panel-card lg:col-span-8">
            <form action="{{ route('profil.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                        <div class="relative">
                            <i class="fas fa-user-circle absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $user->name) }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition @error('name') border-rose-400 @enderror"
                                required
                            >
                        </div>
                        @error('name')
                            <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $user->email) }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition @error('email') border-rose-400 @enderror"
                                required
                            >
                        </div>
                        @error('email')
                            <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 space-y-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-800">Ubah Kata Sandi</h2>
                        <p class="text-xs text-slate-500">Kosongkan jika tidak ingin mengubah kata sandi saat ini.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kata Sandi Baru</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Minimal 8 karakter"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition @error('password') border-rose-400 @enderror"
                                >
                            </div>
                            @error('password')
                                <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Konfirmasi Kata Sandi</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-sky-500"></i>
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    placeholder="Ulangi kata sandi baru"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-4 py-2.5 text-sm font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-sky-400 transition"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-sm transition inline-flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        <span>Perbarui Profil</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Ringkasan Akun --}}
        <div class="panel-card lg:col-span-4 space-y-4 text-center">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-sky-500 to-blue-600 text-white text-3xl font-extrabold flex items-center justify-center mx-auto shadow-md">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">{{ $user->name }}</h3>
                <p class="text-xs text-slate-500">{{ $user->email }}</p>
            </div>
            <div class="pt-2 border-t border-slate-100 space-y-2 text-left text-xs">
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-sky-50">
                    <span class="font-semibold text-slate-600">Role Akun</span>
                    <span class="font-bold text-sky-700">{{ $roleLabel }}</span>
                </div>
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-emerald-50">
                    <span class="font-semibold text-slate-600">Akses Menu</span>
                    <span class="font-bold text-emerald-700">{{ $user->role === 'admin' ? 'Full Akses' : count($user->getEffectiveMenuPermissions()) . ' Menu Aktif' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
