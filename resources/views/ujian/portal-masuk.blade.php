<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Ujian CBT — {{ $jadwal->mataPelajaran?->nama_mapel }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekolah.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image:
                linear-gradient(180deg, rgba(240, 249, 255, 0.85) 0%, rgba(248, 250, 252, 0.92) 100%),
                url('{{ asset('images/bg_sekolah.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #0f172a;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-4xl bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl shadow-sky-500/15 border border-sky-100 overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <!-- Panel Kiri: Informasi Ujian (Horizontal Split) -->
        <div class="md:col-span-5 bg-gradient-to-br from-sky-500 via-blue-600 to-cyan-500 p-7 sm:p-8 text-white flex flex-col justify-between gap-6">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sekolah.jpg') }}" alt="Logo Sekolah" class="w-12 h-12 rounded-full object-cover shadow-md shrink-0">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-sky-100">{{ $jadwal->periode?->nama_periode }}</div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/20 text-[11px] font-extrabold mt-0.5">{{ $jadwal->periode?->jenis }} • {{ $jadwal->kelas?->nama_kelas }}</span>
                    </div>
                </div>

                <div>
                    <h1 class="text-2xl font-extrabold leading-snug">{{ $jadwal->mataPelajaran?->nama_mapel }}</h1>
                    <p class="text-xs text-sky-100 mt-1.5">
                        <i class="far fa-calendar mr-1"></i> {{ $jadwal->tanggal->format('d M Y') }} &bull;
                        {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-2 pt-2">
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-3 text-center border border-white/20">
                        <div class="text-lg font-black">{{ $jumlahSoal }}</div>
                        <div class="text-[10px] uppercase tracking-wider text-sky-100 font-bold">Soal</div>
                    </div>
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-3 text-center border border-white/20">
                        <div class="text-lg font-black">{{ $jadwal->durasi_menit }}</div>
                        <div class="text-[10px] uppercase tracking-wider text-sky-100 font-bold">Menit</div>
                    </div>
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-3 text-center border border-white/20">
                        <div class="text-lg font-black">{{ $jadwal->ruang?->kode_ruang }}</div>
                        <div class="text-[10px] uppercase tracking-wider text-sky-100 font-bold">Ruang</div>
                    </div>
                </div>
            </div>

            <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-3.5 border border-white/20 text-xs text-sky-50 space-y-1">
                <div class="font-bold"><i class="fas fa-shield-halved mr-1.5"></i> Tata Tertib Ujian CBT</div>
                <p class="text-[11px] leading-relaxed text-sky-100">Jawaban tersimpan otomatis. Jangan menutup atau berpindah tab browser selama ujian berlangsung.</p>
            </div>
        </div>

        <!-- Panel Kanan: Form Masuk Peserta -->
        <div class="md:col-span-7 p-7 sm:p-9 flex flex-col justify-center space-y-5">
            <div>
                <h2 class="text-xl font-extrabold text-slate-800">Verifikasi Peserta Ujian</h2>
                <p class="text-xs text-slate-500 mt-1">Masukkan NISN / Nomor Peserta dan Token Ujian dari pengawas ruang.</p>
            </div>

            @if(session('error'))
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center gap-2.5">
                    <i class="fas fa-circle-exclamation text-rose-500 text-base shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold flex items-center gap-2.5">
                    <i class="fas fa-circle-check text-emerald-500 text-base shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('ujian.siswa.mulai', $jadwal->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">NISN / Nomor Peserta Ujian</label>
                    <div class="relative">
                        <i class="fas fa-id-card text-sky-500 absolute left-4 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" required placeholder="Contoh: 2026000038 atau UTS-2026-0039"
                            class="w-full rounded-2xl border border-slate-200 pl-11 pr-4 py-3 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Token Ujian (Dari Pengawas)</label>
                    <div class="relative">
                        <i class="fas fa-key text-amber-500 absolute left-4 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="token_ujian" required placeholder="Masukkan 6 digit token"
                            class="w-full rounded-2xl border border-slate-200 pl-11 pr-4 py-3 text-sm font-mono uppercase tracking-widest bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none transition">
                    </div>
                </div>
                <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-lg shadow-sky-500/25 hover:opacity-95 transition">
                    <i class="fas fa-play mr-1.5"></i> Mulai Kerjakan Ujian
                </button>
            </form>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                <a href="{{ url('/') }}" class="font-semibold text-slate-400 hover:text-sky-600 transition">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Beranda
                </a>
                <span class="text-slate-400 font-medium">SISKO CBT System</span>
            </div>
        </div>
    </div>
</body>
</html>
