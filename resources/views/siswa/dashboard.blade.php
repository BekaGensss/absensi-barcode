<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Ujian Siswa — {{ $siswa->nama_siswa }}</title>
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
<body class="min-h-screen py-6 px-4 sm:px-6 lg:px-8">
    @php
        $periodeUjianAktif = \App\Models\PeriodeUjian::where('is_active', true)->first();
        $pesertaUjianSiswa = $periodeUjianAktif
            ? \App\Models\PesertaUjian::with('ruang')->where('periode_ujian_id', $periodeUjianAktif->id)->where('siswa_id', $siswa->id)->first()
            : null;
        $jadwalUjianKelas = $periodeUjianAktif
            ? \App\Models\JadwalUjian::with(['mataPelajaran', 'ruang'])->where('periode_ujian_id', $periodeUjianAktif->id)->where('kelas_id', $siswa->kelas_id)->orderBy('tanggal')->orderBy('jam_mulai')->get()
            : collect();
        $sesiMap = $pesertaUjianSiswa
            ? \App\Models\SesiUjian::where('peserta_ujian_id', $pesertaUjianSiswa->id)->get()->keyBy('jadwal_ujian_id')
            : collect();
        $absenUjianMap = $pesertaUjianSiswa
            ? \App\Models\AbsensiUjian::where('peserta_ujian_id', $pesertaUjianSiswa->id)->get()->keyBy('jadwal_ujian_id')
            : collect();
    @endphp

    <div class="max-w-6xl mx-auto space-y-5">
        <!-- Header Cerah (Cyan - Sky - Teal) -->
        <header class="rounded-3xl bg-gradient-to-r from-cyan-400 via-sky-400 to-teal-400 p-6 sm:p-7 text-white shadow-xl shadow-cyan-400/25">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <img src="{{ asset('images/logo-sekolah.jpg') }}" alt="Logo Sekolah" class="w-16 h-16 rounded-full object-cover shadow-md shrink-0">
                    <div class="space-y-2">
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight drop-shadow-sm">Halo, {{ $siswa->nama_siswa }}</h1>
                        <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 text-xs font-bold">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/25 backdrop-blur-sm border border-white/25">
                                <i class="fas fa-school shrink-0"></i> <span class="truncate">{{ $siswa->kelas?->nama_kelas ?? 'Siswa' }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/20 backdrop-blur-sm border border-white/20 font-mono">
                                <i class="fas fa-id-card shrink-0"></i> <span class="truncate">{{ $siswa->nisn }}</span>
                            </span>
                            @if($pesertaUjianSiswa)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/20 backdrop-blur-sm border border-white/20 font-mono">
                                    <i class="fas fa-ticket shrink-0"></i> <span class="truncate">{{ $pesertaUjianSiswa->nomor_peserta }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/20 backdrop-blur-sm border border-white/20">
                                    <i class="fas fa-chair shrink-0"></i> <span>Kursi {{ str_pad((string)$pesertaUjianSiswa->nomor_kursi, 2, '0', STR_PAD_LEFT) }}</span>
                                </span>
                                <span class="col-span-2 sm:col-span-1 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/20 backdrop-blur-sm border border-white/20">
                                    <i class="fas fa-door-open shrink-0"></i> <span class="truncate">{{ $pesertaUjianSiswa->ruang?->kode_ruang }} ({{ $pesertaUjianSiswa->ruang?->nama_ruang }})</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="shrink-0 flex flex-wrap items-center gap-2">
                    <a href="{{ route('murid.absensi') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-emerald-500 text-white font-extrabold text-xs shadow-md hover:bg-emerald-600 transition">
                        <i class="fas fa-qrcode"></i> Absen &amp; QR Saya
                    </a>
                    <a href="{{ route('prakerin.siswa.portal', ['nisn' => $siswa->nisn]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white text-sky-700 font-extrabold text-xs shadow-md hover:bg-sky-50 transition">
                        <i class="fas fa-briefcase"></i> Portal e-Prakerin (PKL)
                    </a>
                    <a href="{{ route('siswa.login') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white/20 hover:bg-white/30 border border-white/30 text-white font-extrabold text-xs shadow-sm transition">
                        <i class="fas fa-award"></i> Cek Kelulusan &amp; SKL
                    </a>
                </div>
            </div>
        </header>

        <!-- Notifikasi -->
        @if(session('success'))
            <div data-auto-dismiss="5000" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3 shadow-sm">
                <i class="fas fa-circle-check text-emerald-500 text-lg shrink-0"></i>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div data-auto-dismiss="5000" class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center gap-3 shadow-sm">
                <i class="fas fa-circle-exclamation text-rose-500 text-lg shrink-0"></i>
                <span class="text-sm font-bold">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Grid Horizontal: Ujian CBT (8 Kolom) & Pengumuman Ringkas (4 Kolom, Tinggi Sejajar) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            <!-- Portal Ujian & CBT + Download PDF Hasil -->
            <div class="lg:col-span-8 h-full bg-white/95 backdrop-blur-md rounded-3xl border border-cyan-100 shadow-sm p-6 flex flex-col justify-between gap-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <h2 class="text-lg font-extrabold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-laptop-file text-cyan-500"></i>
                        <span>{{ $periodeUjianAktif ? $periodeUjianAktif->nama_periode . ' (' . $periodeUjianAktif->jenis . ')' : 'Jadwal Ujian (UTS & UAS)' }}</span>
                    </h2>
                    @if($pesertaUjianSiswa)
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $pesertaUjianSiswa->is_eligible ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $pesertaUjianSiswa->is_eligible ? 'Peserta Aktif' : 'Kartu Ditangguhkan' }}
                        </span>
                    @endif
                </div>

                @if($periodeUjianAktif && $pesertaUjianSiswa && $pesertaUjianSiswa->is_eligible)
                    <div class="space-y-3">
                        @forelse($jadwalUjianKelas as $jd)
                            @php
                                $sesiSiswa = $sesiMap->get($jd->id);
                                $absenUjian = $absenUjianMap->get($jd->id);
                            @endphp
                            <div class="p-4 rounded-2xl border border-slate-200 bg-gradient-to-r from-sky-50/50 to-cyan-50/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-extrabold text-slate-800 text-sm">{{ $jd->mataPelajaran?->nama_mapel }}</span>
                                        @if($absenUjian)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                                Absen: {{ $absenUjian->status }}
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                                Belum Absen Ujian
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 flex flex-wrap gap-x-3 gap-y-1">
                                        <span><i class="far fa-calendar mr-1 text-cyan-500"></i>{{ $jd->tanggal->format('d M Y') }}</span>
                                        <span><i class="far fa-clock mr-1 text-cyan-500"></i>{{ substr($jd->jam_mulai, 0, 5) }} - {{ substr($jd->jam_selesai, 0, 5) }} WIB</span>
                                        <span><i class="fas fa-hourglass-half mr-1 text-cyan-500"></i>{{ $jd->durasi_menit }} mnt</span>
                                    </div>
                                </div>

                                @php
                                    $tglJd = $jd->tanggal instanceof \Carbon\CarbonInterface ? $jd->tanggal->format('Y-m-d') : substr((string) $jd->tanggal, 0, 10);
                                    $wMulaiJd = \Carbon\Carbon::parse($tglJd . ' ' . $jd->jam_mulai, 'Asia/Jakarta');
                                    $wSelesaiJd = \Carbon\Carbon::parse($tglJd . ' ' . $jd->jam_selesai, 'Asia/Jakarta');
                                    $nowJd = now('Asia/Jakarta');
                                @endphp
                                @if($sesiSiswa && $sesiSiswa->status !== 'Mengerjakan')
                                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                                        <span class="px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-700 text-xs font-extrabold">
                                            Nilai: {{ formatNilai($sesiSiswa->nilai_akhir) }} ({{ $sesiSiswa->status }})
                                        </span>
                                        <a href="{{ route('ujian.siswa.pdf', $sesiSiswa->id) }}" class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white text-xs font-extrabold shadow-sm hover:opacity-95 transition">
                                            <i class="fas fa-file-pdf mr-1"></i> PDF Hasil &amp; Soal
                                        </a>
                                    </div>
                                @elseif($nowJd->gt($wSelesaiJd))
                                    <span class="px-3.5 py-1.5 rounded-xl bg-rose-100 text-rose-700 text-xs font-extrabold shrink-0">
                                        <i class="fas fa-clock mr-1"></i> Terlewat
                                    </span>
                                @elseif($nowJd->lt($wMulaiJd))
                                    <span class="px-3.5 py-1.5 rounded-xl bg-amber-100 text-amber-700 text-xs font-extrabold shrink-0">
                                        <i class="fas fa-hourglass-start mr-1"></i> Belum Dimulai
                                    </span>
                                @else
                                    <form action="{{ route('ujian.siswa.mulai', $jd->id) }}" method="POST" class="flex items-center gap-2 shrink-0">
                                        @csrf
                                        <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">
                                        <input type="text" name="token_ujian" placeholder="Token..." required
                                            class="w-24 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-mono uppercase tracking-wider focus:ring-2 focus:ring-cyan-400 outline-none">
                                        <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-cyan-500 to-sky-500 text-white text-xs font-bold shadow-sm hover:opacity-95 transition">
                                            {{ $sesiSiswa ? 'Lanjut CBT' : 'Mulai CBT' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-6 text-sm text-slate-400">Belum ada jadwal ujian untuk kelas ini.</div>
                        @endforelse
                    </div>
                @elseif($periodeUjianAktif && $pesertaUjianSiswa && !$pesertaUjianSiswa->is_eligible)
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-semibold">
                        Akses ujian Anda sedang ditangguhkan oleh admin. Silakan hubungi wali kelas atau tata usaha.
                    </div>
                @else
                    <div class="text-center py-6 text-sm text-slate-400">Belum ada periode ujian yang aktif saat ini.</div>
                @endif

                <!-- Ucapan Terima Kasih & Motivasi Ujian -->
                <div class="mt-2 p-4 rounded-2xl bg-gradient-to-r from-cyan-50 via-sky-50 to-teal-50 border border-cyan-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-400 to-teal-400 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <i class="fas fa-award text-base"></i>
                    </div>
                    <div class="space-y-1">
                        <div class="text-xs font-extrabold text-sky-800">Terima Kasih Sudah Mengikuti Ujian!</div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Apresiasi setinggi-tingginya untuk kejujuran dan usaha terbaikmu hari ini. Nilai hanyalah angka, tetapi ilmu dan kerja keras adalah bekal masa depanmu. Teruslah belajar dan jangan pernah menyerah!
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pengumuman Ringkas (Tinggi Sejajar dengan Panel Kiri) -->
            <div class="lg:col-span-4 h-full bg-white/95 backdrop-blur-md rounded-3xl border border-cyan-100 shadow-sm p-6 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                    <h2 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-bullhorn text-amber-500"></i>
                        <span>Pengumuman</span>
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">{{ $pengumuman->count() }}</span>
                </div>

                <div class="space-y-2.5">
                    @forelse($pengumuman->take(2) as $item)
                        <button type="button"
                            onclick='openAnnouncementModal(@json($item->judul), @json($item->isi), @json($item->created_at?->format("d M Y") ?? ""))'
                            class="w-full text-left p-3 rounded-2xl border border-amber-100 bg-amber-50/50 hover:bg-amber-50 hover:border-amber-300 transition space-y-1 cursor-pointer group">
                            <div class="font-bold text-xs text-slate-800 flex items-center justify-between gap-2">
                                <span class="flex items-center gap-1.5 min-w-0">
                                    <i class="fas fa-circle-info text-amber-500 shrink-0"></i>
                                    <span class="truncate">{{ $item->judul }}</span>
                                </span>
                                <span class="text-[10px] font-bold text-amber-600 opacity-80 group-hover:opacity-100 shrink-0">Baca <i class="fas fa-arrow-right ml-0.5"></i></span>
                            </div>
                            <p class="text-[11px] text-slate-600 leading-relaxed line-clamp-2">{{ $item->isi }}</p>
                        </button>
                    @empty
                        <div class="text-center py-4 text-xs text-slate-400">Tidak ada pengumuman aktif.</div>
                    @endforelse
                </div>

                @if($pengumuman->count() > 2)
                    <button type="button" onclick="openAllAnnouncementsModal()" class="w-full py-2 rounded-xl bg-amber-100/80 hover:bg-amber-200/80 text-amber-800 text-xs font-bold transition">
                        Lihat Semua Pengumuman ({{ $pengumuman->count() }})
                    </button>
                @endif
            </div>
        </section>
    </div>

    <!-- Modal Detail Pengumuman -->
    <div id="announcementModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/45 backdrop-blur-sm" onclick="if(event.target===this) closeAnnouncementModal()">
        <div class="w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-amber-100 overflow-hidden animate-fade">
            <div class="bg-gradient-to-r from-amber-400 to-orange-400 px-6 py-4 text-white flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5 min-w-0 flex-1">
                    <i class="fas fa-bullhorn text-lg shrink-0 mt-0.5"></i>
                    <h3 id="modalTitle" class="font-extrabold text-base leading-snug break-words">Pengumuman</h3>
                </div>
                <button type="button" onclick="closeAnnouncementModal()" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white text-sm font-bold shrink-0">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6 space-y-3 max-h-[65vh] overflow-y-auto">
                <div id="modalDate" class="text-[11px] font-bold text-amber-600 uppercase tracking-wider"></div>
                <div id="modalBody" class="text-sm text-slate-700 leading-relaxed whitespace-pre-line"></div>
            </div>
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeAnnouncementModal()" class="px-5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    @if($pengumuman->count() > 2)
        <div id="allAnnouncementsModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/45 backdrop-blur-sm" onclick="if(event.target===this) closeAllAnnouncementsModal()">
            <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-amber-100 overflow-hidden">
                <div class="bg-gradient-to-r from-amber-400 to-orange-400 px-6 py-4 text-white flex items-center justify-between">
                    <h3 class="font-extrabold text-base"><i class="fas fa-bullhorn mr-2"></i> Semua Pengumuman ({{ $pengumuman->count() }})</h3>
                    <button type="button" onclick="closeAllAnnouncementsModal()" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white text-sm font-bold">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-6 space-y-3 max-h-[65vh] overflow-y-auto">
                    @foreach($pengumuman as $item)
                        <div class="p-4 rounded-2xl border border-amber-100 bg-amber-50/40 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-sm text-slate-800">{{ $item->judul }}</span>
                                <span class="text-[11px] font-semibold text-amber-600 shrink-0">{{ $item->created_at?->format('d M Y') }}</span>
                            </div>
                            <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line">{{ $item->isi }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <script>
        function openAnnouncementModal(title, body, dateStr) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalBody').textContent = body;
            document.getElementById('modalDate').textContent = dateStr ? 'Dipublikasikan: ' + dateStr : '';
            const modal = document.getElementById('announcementModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeAnnouncementModal() {
            const modal = document.getElementById('announcementModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openAllAnnouncementsModal() {
            const modal = document.getElementById('allAnnouncementsModal');
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeAllAnnouncementsModal() {
            const modal = document.getElementById('allAnnouncementsModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeAnnouncementModal();
                closeAllAnnouncementsModal();
            }
        });

        setTimeout(() => {
            document.querySelectorAll('[data-auto-dismiss]').forEach(el => {
                el.style.transition = 'opacity 0.4s ease';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 400);
            });
        }, 5000);
    </script>
</body>
</html>
