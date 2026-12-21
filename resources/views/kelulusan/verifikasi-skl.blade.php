<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi SKL Digital — {{ $kelulusan->siswa?->nama_siswa }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekolah.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image:
                linear-gradient(135deg, rgba(224, 242, 254, 0.88) 0%, rgba(236, 254, 255, 0.92) 100%),
                url('{{ asset('images/bg_sekolah.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #0f172a;
        }
        .font-display { font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif; }
        .font-code { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="min-h-screen p-4 sm:p-6 flex items-center justify-center">
    <div class="w-full max-w-4xl bg-white/95 backdrop-blur-xl rounded-[28px] shadow-2xl border border-white overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <div class="md:col-span-4 bg-gradient-to-br from-sky-600 via-blue-700 to-teal-500 p-6 sm:p-7 text-white flex flex-col justify-between gap-5">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sekolah-circle.png') }}" alt="Logo" class="w-12 h-12 object-contain shrink-0">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-widest text-sky-100">{{ !empty($settings['nama_sekolah']) ? $settings['nama_sekolah'] : 'SMK TEKNIK INFORMATIKA' }}</div>
                        <div class="font-display text-base font-extrabold">Verifikasi SKL Resmi</div>
                    </div>
                </div>
                <div class="bg-white/15 rounded-2xl p-4 border border-white/25 space-y-1.5">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-circle-check text-emerald-300 text-lg"></i>
                        <span class="font-display text-sm font-extrabold">SKL TERVERIFIKASI ASLI</span>
                    </div>
                    <div class="font-code text-[11px] text-sky-100">{{ $kelulusan->nomor_skl }}</div>
                </div>
            </div>
            <div class="text-[11px] text-sky-100">Sistem Informasi Sekolah (SISKO)</div>
        </div>

        <div class="md:col-span-8 p-6 sm:p-7 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h1 class="font-display text-xl font-extrabold text-slate-900">{{ $kelulusan->siswa?->nama_siswa }}</h1>
                    <p class="font-code text-xs text-slate-500 mt-0.5">NISN {{ $kelulusan->siswa?->nisn }} &mdash; {{ $kelulusan->siswa?->kelas?->nama_kelas ?? $kelulusan->siswa?->kelas_terakhir ?? '-' }} @if($kelulusan->siswa?->tahun_lulus) (Angkatan {{ $kelulusan->siswa->tahun_lulus }}) @endif</p>
                </div>
                <span class="px-3.5 py-1 rounded-full text-xs font-extrabold {{ $kelulusan->status === 'lulus' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                    {{ $kelulusan->status === 'lulus' ? 'DINYATAKAN LULUS' : strtoupper($kelulusan->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Program / Konsentrasi Keahlian</div>
                    <div class="text-sm font-bold text-slate-800 mt-1">{{ $kelulusan->siswa?->program_keahlian ?: ($settings['skl_program_keahlian_default'] ?? 'Teknik Komputer dan Jaringan') }}</div>
                </div>
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Tahun Ajaran Lulus</div>
                    <div class="text-sm font-bold text-slate-800 mt-1">{{ $kelulusan->tahunAjaran?->tahun_mulai }}/{{ $kelulusan->tahunAjaran?->tahun_selesai }}</div>
                </div>
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 sm:col-span-2">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Tanggal Penetapan Kelulusan</div>
                    <div class="text-sm font-bold text-slate-800 mt-1">{{ $settings['skl_kota'] ?? 'Jakarta' }}, {{ formatTanggalId($kelulusan->tanggal_lulus ?? now()) }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
