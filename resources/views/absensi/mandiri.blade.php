<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Mandiri — {{ $siswa->nama_siswa }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekolah.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image:
                linear-gradient(180deg, rgba(236, 254, 255, 0.85) 0%, rgba(240, 249, 255, 0.92) 100%),
                url('{{ asset('images/bg_sekolah.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #0f172a;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-4xl bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl shadow-cyan-500/15 border border-cyan-100 overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <!-- Panel Kiri: Identitas Siswa & Status Hari Ini -->
        <div class="md:col-span-5 bg-gradient-to-br from-cyan-400 via-sky-400 to-teal-400 p-7 sm:p-8 text-white flex flex-col justify-between gap-6">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sekolah.jpg') }}" alt="Logo Sekolah" class="w-12 h-12 rounded-full object-cover shadow-md shrink-0">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-cyan-50">Presensi Mandiri Siswa</div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/25 text-[11px] font-extrabold mt-0.5">{{ $siswa->kelas?->nama_kelas }}</span>
                    </div>
                </div>

                <div>
                    <h1 class="text-2xl font-extrabold leading-snug">{{ $siswa->nama_siswa }}</h1>
                    <p class="text-xs text-cyan-50 font-mono mt-1">NISN: {{ $siswa->nisn }}</p>
                </div>

                <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 border border-white/30 space-y-1">
                    <div class="text-[11px] uppercase tracking-wider font-bold text-cyan-50">Waktu Sekarang (WIB)</div>
                    <div id="liveClock" class="text-2xl font-black font-mono">--:--:--</div>
                    <div class="text-xs text-cyan-50">{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</div>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('absensi.siswa.dashboard', $siswa->nisn) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white text-sky-600 hover:bg-sky-50 text-xs font-extrabold shadow-sm transition">
                    <i class="fas fa-arrow-left"></i> Kembali ke Portal Siswa
                </a>
            </div>
        </div>

        <!-- Panel Kanan: Aksi Absen / Pengajuan Izin -->
        <div class="md:col-span-7 p-7 sm:p-8 flex flex-col justify-center space-y-5">
            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2.5">
                    <i class="fas fa-circle-check text-emerald-500 text-base shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center gap-2.5">
                    <i class="fas fa-circle-exclamation text-rose-500 text-base shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($sudahAbsen)
                <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 space-y-2 text-center">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl mx-auto">
                        <i class="fas fa-check"></i>
                    </div>
                    <h2 class="font-extrabold text-base">Presensi Hari Ini Sudah Tercatat</h2>
                    <p class="text-xs text-emerald-700">Anda sudah melakukan absen atau pengajuan izin/sakit untuk hari ini.</p>
                </div>
                <a href="{{ route('absensi.siswa.dashboard', $siswa->nisn) }}" class="w-full py-3 rounded-2xl bg-gradient-to-r from-cyan-500 to-sky-500 text-white font-extrabold text-sm text-center shadow-md hover:opacity-95 transition">
                    <i class="fas fa-house mr-1.5"></i> Buka Portal Siswa
                </a>
            @else
                <!-- Absen Hadir Cepat -->
                <div class="p-4 rounded-2xl bg-sky-50/70 border border-sky-100 space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="font-extrabold text-sm text-slate-800"><i class="fas fa-clipboard-check text-sky-500 mr-1.5"></i> Catat Kehadiran Hari Ini</h2>
                        <span class="text-[11px] font-bold text-sky-600 bg-sky-100 px-2.5 py-0.5 rounded-full">1x Sehari</span>
                    </div>
                    <form action="{{ route('absensi.absenMandiri', $siswa->nisn) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-sky-500 text-white font-extrabold text-sm shadow-md shadow-cyan-500/20 hover:opacity-95 transition">
                            <i class="fas fa-check-circle mr-1.5"></i> Absen Hadir Hari Ini
                        </button>
                    </form>
                </div>

                <!-- Pengajuan Izin / Sakit -->
                <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-100 space-y-3">
                    <h2 class="font-extrabold text-sm text-slate-800"><i class="fas fa-file-medical text-amber-500 mr-1.5"></i> Atau Ajukan Izin / Sakit</h2>
                    <form action="{{ route('absensi.ajukanAbsen', $siswa->nisn) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Keterangan</label>
                                <select name="status" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 outline-none">
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Bukti Surat (JPG/PNG/PDF)</label>
                                <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" required
                                    class="w-full text-[11px] text-slate-600 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-amber-100 file:text-amber-800">
                            </div>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white font-extrabold text-xs shadow-sm hover:opacity-95 transition">
                            <i class="fas fa-paper-plane mr-1.5"></i> Kirim Pengajuan Izin / Sakit
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById('liveClock').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
        }
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>
</html>
