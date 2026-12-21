<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa e-Prakerin (PKL)</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekolah.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image:
                linear-gradient(180deg, rgba(236, 254, 255, 0.86) 0%, rgba(240, 249, 255, 0.92) 100%),
                url('{{ asset('images/bg_sekolah.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #0f172a;
        }
    </style>
</head>
<body class="min-h-screen p-4 sm:p-8 flex items-center justify-center">
    <div class="w-full max-w-5xl bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl border border-cyan-100 overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <div class="md:col-span-4 bg-gradient-to-br from-cyan-400 via-sky-500 to-blue-600 p-6 text-white flex flex-col justify-between gap-5">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sekolah.jpg') }}" alt="Logo" class="w-11 h-11 rounded-full object-cover shadow-md shrink-0">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-sky-100">SMK TEKNIK INFORMATIKA</div>
                        <div class="text-sm font-extrabold">Portal e-Prakerin (PKL)</div>
                    </div>
                </div>

                <form method="GET" action="{{ route('prakerin.siswa.portal') }}" class="space-y-2">
                    <label class="block text-[11px] font-bold uppercase text-sky-100">Cari NISN atau Nama Siswa</label>
                    <div class="flex gap-2">
                        <input type="text" name="nisn" value="{{ $nisn }}" required placeholder="NISN / Nama Siswa..."
                            class="flex-1 rounded-xl px-3 py-2 text-xs text-slate-800 outline-none">
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-white text-sky-700 text-xs font-extrabold">Cek</button>
                    </div>
                </form>

                @if($siswa)
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 border border-white/25 text-xs space-y-1.5">
                        <div class="font-extrabold text-sm">{{ $siswa->nama_siswa }}</div>
                        <div class="text-sky-100">{{ $siswa->kelas?->nama_kelas }} &bull; NISN {{ $siswa->nisn }}</div>
                        @if($penempatan)
                            <hr class="border-white/20 my-2">
                            <div><strong>DUDI:</strong> {{ $penempatan->dudi?->nama_dudi }}</div>
                            <div><strong>Periode:</strong> {{ $penempatan->tanggal_mulai?->format('d M Y') }} – {{ $penempatan->tanggal_selesai?->format('d M Y') }}</div>
                            <div><strong>Pembimbing:</strong> {{ $penempatan->pembimbing?->name ?? 'Menunggu Penetapan' }}</div>
                            <div><strong>Status:</strong> {{ strtoupper($penempatan->status) }}</div>
                        @endif
                    </div>

                    @if($penempatan && in_array($penempatan->status, ['aktif', 'selesai']))
                        <a href="{{ route('prakerin.penempatan.surat', $penempatan->id) }}" target="_blank"
                            class="block text-center py-2.5 rounded-xl bg-white text-sky-700 text-xs font-extrabold shadow-sm">
                            <i class="fas fa-file-pdf mr-1"></i> Unduh Surat Pengantar PKL
                        </a>
                    @endif

                    @if($penempatan?->nilai)
                        <a href="{{ route('prakerin.nilai.sertifikat', $penempatan->id) }}" target="_blank"
                            class="block text-center py-2.5 rounded-xl bg-emerald-400 text-white text-xs font-extrabold shadow-sm">
                            <i class="fas fa-certificate mr-1"></i> Unduh Sertifikat PKL ({{ number_format($penempatan->nilai->nilai_akhir, 1) }})
                        </a>
                    @endif
                @endif
            </div>
            <div class="text-[11px] text-sky-100">SISKO (Sistem Informasi Sekolah)</div>
        </div>

        <div class="md:col-span-8 p-6 sm:p-7 space-y-5">
            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">{{ $errors->first() }}</div>
            @endif

            @if($nisn !== '' && !$siswa)
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-bold">Siswa dengan NISN / nama "{{ $nisn }}" tidak ditemukan.</div>
            @elseif($siswa && (!$penempatan || $penempatan->status === 'ditolak'))
                @if($penempatan?->status === 'ditolak')
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">
                        Pengajuan PKL Anda sebelumnya di <strong>{{ $penempatan->dudi?->nama_dudi }}</strong> ditolak. Silakan ajukan ulang di bawah ini.
                    </div>
                @endif

                <div>
                    <h2 class="text-lg font-extrabold text-slate-800">Ajukan Tempat PKL &amp; Surat Pengantar</h2>
                    <p class="text-xs text-slate-500">Sudah dapat tempat PKL? Ajukan di sini sesuai data <strong>{{ $siswa->nama_siswa }} ({{ $siswa->kelas?->nama_kelas }} • {{ $siswa->nisn }})</strong>.</p>
                </div>

                <form action="{{ route('prakerin.siswa.ajukan') }}" method="POST" class="space-y-3 bg-slate-50/70 p-5 rounded-2xl border border-slate-200">
                    @csrf
                    <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilih Mitra DUDI (Jika Sudah Terdaftar)</label>
                        <select name="dudi_id" id="dudiSelect" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold bg-white">
                            <option value="">-- Atau Ketik PT / Instansi Baru di Bawah --</option>
                            @foreach($dudis as $d)
                                <option value="{{ $d->id }}">{{ $d->nama_dudi }} ({{ $d->bidang_usaha ?: 'Mitra' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="dudiBaruBox" class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-2.5">
                        <div class="text-[11px] font-extrabold text-sky-700 uppercase">Atau Isi Data PT / Instansi Baru</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <input type="text" name="nama_dudi_baru" placeholder="Nama PT / Instansi (mis. PT Maju Jaya)" class="rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                            <input type="text" name="bidang_usaha_baru" placeholder="Bidang Usaha (mis. IT / Jaringan)" class="rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                            <input type="text" name="pembimbing_dudi_baru" placeholder="Nama Pembimbing / HRD PT" class="rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                            <input type="text" name="kontak_dudi_baru" placeholder="No. HP / Telp PT" class="rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                        </div>
                        <input type="text" name="alamat_dudi_baru" placeholder="Alamat lengkap PT / Instansi..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal Mulai PKL</label>
                            <input type="date" name="tanggal_mulai" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal Selesai PKL</label>
                            <input type="date" name="tanggal_selesai" value="{{ date('Y-m-d', strtotime('+3 months')) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-white">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-xs shadow-md">
                        <i class="fas fa-paper-plane mr-1"></i> Kirim Pengajuan PKL &amp; Minta Surat Pengantar
                    </button>
                </form>
            @elseif($penempatan && $penempatan->status === 'pengajuan')
                <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 space-y-2">
                    <div class="font-extrabold text-base"><i class="fas fa-clock mr-1.5"></i> Pengajuan Sedang Menunggu Persetujuan</div>
                    <p class="text-xs leading-relaxed">
                        Pengajuan PKL Anda di <strong>{{ $penempatan->dudi?->nama_dudi }}</strong> ({{ $penempatan->tanggal_mulai?->format('d M Y') }} – {{ $penempatan->tanggal_selesai?->format('d M Y') }}) sedang diperiksa oleh Guru Pembimbing / Admin.
                        Setelah disetujui, tombol <strong>Unduh Surat Pengantar PKL (PDF)</strong> dan form <strong>Jurnal Harian</strong> akan otomatis terbuka di halaman ini.
                    </p>
                </div>
            @elseif($penempatan)
                <div>
                    <h2 class="text-lg font-extrabold text-slate-800">Isi Absen &amp; Jurnal Harian PKL</h2>
                    <p class="text-xs text-slate-500">Catat kehadiran dan kegiatan harian PKL Anda di {{ $penempatan->dudi?->nama_dudi }}.</p>
                </div>

                <form action="{{ route('prakerin.siswa.jurnal') }}" method="POST" enctype="multipart/form-data" class="space-y-3 bg-slate-50/70 p-4 rounded-2xl border border-slate-200">
                    @csrf
                    <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">
                    <input type="hidden" name="penempatan_id" value="{{ $penempatan->id }}">

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jam Masuk</label>
                            <input type="time" name="jam_masuk" value="08:00" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jam Pulang</label>
                            <input type="time" name="jam_pulang" value="16:00" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Uraian Kegiatan Hari Ini</label>
                        <textarea name="kegiatan" rows="3" required placeholder="Jelaskan pekerjaan/tugas PKL yang Anda kerjakan hari ini..."
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-sky-400"></textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <input type="file" name="foto" accept=".jpg,.jpeg,.png" class="text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-xs shadow-md">
                            <i class="fas fa-paper-plane mr-1"></i> Kirim Jurnal PKL
                        </button>
                    </div>
                </form>

                <div class="space-y-2">
                    <h3 class="text-xs font-extrabold uppercase text-slate-500">Riwayat Jurnal PKL ({{ $penempatan->jurnals->count() }})</h3>
                    <div class="max-h-56 overflow-y-auto space-y-2 pr-1">
                        @forelse($penempatan->jurnals as $j)
                            <div class="p-3 rounded-xl border border-slate-200 bg-white text-xs flex items-start justify-between gap-3">
                                <div>
                                    <div class="font-bold text-slate-800">{{ $j->tanggal?->format('d M Y') }} ({{ $j->jam_masuk ? substr($j->jam_masuk, 0, 5) : '--:--' }} – {{ $j->jam_pulang ? substr($j->jam_pulang, 0, 5) : '--:--' }})</div>
                                    <p class="text-slate-600 mt-0.5">{{ $j->kegiatan }}</p>
                                    @if($j->catatan_pembimbing)
                                        <div class="text-amber-700 font-semibold mt-0.5">Catatan: {{ $j->catatan_pembimbing }}</div>
                                    @endif
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $j->status_verifikasi === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : ($j->status_verifikasi === 'revisi' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ ucfirst($j->status_verifikasi) }}
                                </span>
                            </div>
                        @empty
                            <div class="text-xs text-slate-400">Belum ada riwayat jurnal harian.</div>
                        @endforelse
                    </div>
                </div>
            @else
                <div class="py-16 text-center space-y-2 text-slate-500">
                    <i class="fas fa-briefcase text-4xl text-sky-400"></i>
                    <div class="font-extrabold text-slate-700">Selamat Datang di Portal e-Prakerin</div>
                    <p class="text-xs max-w-md mx-auto">Masukkan <strong>NISN atau Nama</strong> Anda di sebelah kiri untuk mengajukan tempat PKL, mengunduh Surat Pengantar PDF, atau mengisi jurnal harian.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        (function () {
            const dudiSel = document.getElementById('dudiSelect');
            const dudiBaruBox = document.getElementById('dudiBaruBox');
            if (dudiSel && dudiBaruBox) {
                const toggleBox = () => dudiBaruBox.classList.toggle('hidden', dudiSel.value !== '');
                dudiSel.addEventListener('change', toggleBox);
                toggleBox();
            }
        })();
    </script>
</body>
</html>
