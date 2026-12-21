<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Sertifikat Digital PKL — {{ $penempatan->siswa?->nama_siswa }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekolah.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image:
                linear-gradient(135deg, rgba(224, 242, 254, 0.88) 0%, rgba(236, 254, 255, 0.90) 50%, rgba(240, 253, 250, 0.92) 100%),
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
    <div class="w-full max-w-5xl bg-white/95 backdrop-blur-xl rounded-[28px] shadow-2xl shadow-sky-900/10 border border-white overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <!-- Kiri: Identitas Sekolah & Status Valid -->
        <div class="md:col-span-4 bg-gradient-to-br from-sky-600 via-blue-700 to-teal-500 p-6 sm:p-7 text-white flex flex-col justify-between gap-5">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sekolah-circle.png') }}" alt="Logo" class="w-12 h-12 object-contain shrink-0">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.18em] text-sky-100">
                            {{ $settings['sertifikat_instansi'] ?? ($settings['nama_sekolah'] ?? 'SMK TEKNIK INFORMATIKA') }}
                        </div>
                        <div class="font-display text-base font-extrabold leading-tight">Verifikasi Sertifikat</div>
                    </div>
                </div>

                @if($penempatan->nilai)
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 border border-white/25 space-y-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-emerald-400 text-white flex items-center justify-center text-lg shrink-0 shadow">
                                <i class="fas fa-circle-check"></i>
                            </div>
                            <div>
                                <div class="font-display text-sm font-extrabold">TERVERIFIKASI ASLI</div>
                                <div class="font-code text-[11px] text-sky-100 font-bold">{{ $penempatan->nilai->nomor_sertifikat }}</div>
                            </div>
                        </div>
                        <div class="pt-2 border-t border-white/20 flex items-center justify-between text-xs">
                            <span class="text-sky-100 font-semibold">Predikat Kelulusan</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white text-sky-700 font-extrabold">
                                {{ $penempatan->nilai->predikat }} ({{ formatNilai($penempatan->nilai->nilai_akhir) }})
                            </span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="text-[11px] text-sky-100/90 leading-relaxed">
                Sistem Informasi Sekolah (SISKO)<br>
                Halaman resmi pengecekan keaslian sertifikat PKL.
            </div>
        </div>

        <!-- Kanan: Detail Data Terverifikasi (Horizontal 3 Kolom) -->
        <div class="md:col-span-8 p-6 sm:p-7 flex flex-col justify-between gap-4">
            @if($penempatan->nilai)
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h1 class="font-display text-xl font-extrabold text-slate-900">{{ $penempatan->siswa?->nama_siswa }}</h1>
                        <p class="font-code text-xs text-slate-500 mt-0.5">NISN {{ $penempatan->siswa?->nisn }} &mdash; {{ $penempatan->siswa?->kelas?->nama_kelas }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-extrabold">
                        <i class="fas fa-check mr-1"></i> Dokumen Sah
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Lokasi PKL (Mitra DUDI)</div>
                        <div class="text-sm font-extrabold text-sky-700 mt-1">{{ $penempatan->dudi?->nama_dudi }}</div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Periode Pelaksanaan</div>
                        <div class="text-xs font-bold text-slate-800 mt-1.5">
                            {{ formatTanggalId($penempatan->tanggal_mulai) }} – {{ formatTanggalId($penempatan->tanggal_selesai) }}
                        </div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Guru Pembimbing Sekolah</div>
                        <div class="text-sm font-bold text-slate-800 mt-1">{{ $penempatan->pembimbing?->name ?? '-' }}</div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanggal Pengesahan</div>
                        <div class="text-sm font-bold text-slate-800 mt-1">
                            {{ $settings['sertifikat_kota'] ?? 'Jakarta' }}, {{ formatTanggalId($penempatan->nilai->tanggal_sertifikat ?? now()) }}
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2.5 pt-2 border-t border-slate-100 text-center">
                    <div class="p-2.5 rounded-xl bg-sky-50 border border-sky-100">
                        <div class="text-[10px] font-bold text-sky-600 uppercase">Sikap (30%)</div>
                        <div class="font-display text-base font-extrabold text-sky-800">{{ formatNilai($penempatan->nilai->nilai_sikap) }}</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-indigo-50 border border-indigo-100">
                        <div class="text-[10px] font-bold text-indigo-600 uppercase">Kompetensi (50%)</div>
                        <div class="font-display text-base font-extrabold text-indigo-800">{{ formatNilai($penempatan->nilai->nilai_kompetensi) }}</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-teal-50 border border-teal-100">
                        <div class="text-[10px] font-bold text-teal-600 uppercase">Jurnal Harian (20%)</div>
                        <div class="font-display text-base font-extrabold text-teal-800">{{ formatNilai($penempatan->nilai->nilai_laporan) }}</div>
                    </div>
                </div>
            @else
                <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-bold text-center my-auto">
                    Sertifikat untuk penempatan ini belum diterbitkan / belum dinilai.
                </div>
            @endif
        </div>
    </div>
</body>
</html>
