<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tugas->soals->isNotEmpty() ? 'Kerjakan e-Tugas' : 'Kumpul e-Tugas' }} — {{ $tugas->judul }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekolah.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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
<body class="min-h-screen flex items-center justify-center p-3 sm:p-6">
    <div class="w-full max-w-5xl bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl border border-cyan-100 overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <!-- Kiri: Info Tugas & Navigator Nomor Soal -->
        <div class="md:col-span-4 bg-gradient-to-br from-cyan-400 via-sky-500 to-blue-600 p-6 text-white flex flex-col justify-between gap-5">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sekolah.jpg') }}" alt="Logo" class="w-11 h-11 rounded-full object-cover shadow-md shrink-0">
                    <div class="min-w-0">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-sky-100 leading-snug">{{ $tugas->mataPelajaran?->nama_mapel }}</div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/25 text-[11px] font-extrabold mt-0.5">{{ $tugas->kelas?->nama_kelas }}</span>
                    </div>
                </div>

                <div>
                    <h1 class="text-xl font-extrabold leading-snug">{{ $tugas->judul }}</h1>
                    @if($tugas->deadline)
                        <p class="text-xs text-sky-100 mt-1"><i class="far fa-calendar mr-1"></i> Batas Kumpul: {{ $tugas->deadline->format('d M Y') }}</p>
                    @endif
                </div>

                <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-3.5 border border-white/25 text-xs text-sky-50 space-y-1">
                    <div class="font-bold">Instruksi Guru:</div>
                    <p class="leading-relaxed whitespace-pre-line">{{ $tugas->deskripsi ?: 'Kerjakan tugas sesuai arahan guru lalu kumpulkan di form sebelah.' }}</p>
                </div>

                @if($tugas->soals->isNotEmpty())
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-3.5 border border-white/25 space-y-2.5">
                        <div class="flex items-center justify-between text-xs font-extrabold">
                            <span>Navigasi Soal</span>
                            <span id="progressBadge" class="px-2 py-0.5 rounded-full bg-white/25 text-[11px]">0/{{ $tugas->soals->count() }} Terjawab</span>
                        </div>
                        <div id="soalNavGrid" class="grid grid-cols-5 gap-2">
                            @foreach($tugas->soals as $idx => $ts)
                                <button type="button" data-goto="{{ $idx }}"
                                    class="soal-nav-btn h-9 rounded-xl font-extrabold text-xs transition flex items-center justify-center border {{ $idx === 0 ? 'bg-white text-sky-700 border-white shadow-sm ring-2 ring-white/50' : 'bg-white/20 text-white border-white/30 hover:bg-white/30' }}">
                                    {{ $idx + 1 }}
                                </button>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-3 text-[10px] text-sky-100 pt-1">
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded bg-white inline-block"></span> Aktif</span>
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded bg-emerald-400 inline-block"></span> Terjawab</span>
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded bg-white/25 inline-block"></span> Belum</span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="text-[11px] text-sky-100 font-semibold">
                Guru Pengampu: {{ $tugas->guru?->name ?? 'Guru Mapel' }}
            </div>
        </div>

        <!-- Kanan: Form Pengerjaan / Pengumpulan -->
        <div class="md:col-span-8 p-6 sm:p-7 flex flex-col justify-between gap-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-800">
                        {{ $tugas->soals->isNotEmpty() ? 'Pengerjaan & Pengumpulan e-Tugas' : 'Pengumpulan e-Tugas Siswa' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $tugas->soals->isNotEmpty()
                            ? 'Isi NISN, pilih nomor soal di sebelah kiri, lalu klik Kirim Jawaban.'
                            : 'Masukkan NISN Anda dan ketik jawaban atau unggah file tugas.' }}
                    </p>
                </div>
                @if($tugas->soals->isNotEmpty())
                    <span class="self-start sm:self-center px-3 py-1 rounded-full bg-sky-50 border border-sky-200 text-sky-700 text-xs font-extrabold whitespace-nowrap">
                        Total: {{ $tugas->soals->count() }} Soal
                    </span>
                @endif
            </div>

            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">{{ session('error') }}</div>
            @endif
            <div id="clientWarn" class="hidden p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold"></div>

            <form id="tugasPortalForm" action="{{ route('akademik.e-tugas.submit', $tugas->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Baris Identitas & Lampiran Sejajar Horizontal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">NISN Siswa</label>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" required placeholder="Contoh: 2026000001"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-mono bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lampiran File (Opsional, Maks 5MB)</label>
                        <input type="file" name="file_jawaban" accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-600 file:mr-2.5 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200">
                    </div>
                </div>

                @if($tugas->soals->isNotEmpty())
                    <!-- Area 1 Soal Aktif per Tampilan -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5 min-h-[250px] flex flex-col justify-between gap-4">
                        @foreach($tugas->soals as $idx => $ts)
                            <div class="soal-slide {{ $idx === 0 ? '' : 'hidden' }} space-y-3" data-idx="{{ $idx }}" data-soal-id="{{ $ts->id }}" data-tipe="{{ $ts->tipe }}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-700 text-xs font-extrabold">
                                        Soal No. {{ $idx + 1 }} dari {{ $tugas->soals->count() }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-500">
                                        {{ $ts->tipe === 'pg' ? 'Pilihan Ganda' : 'Esai / Isian' }}
                                    </span>
                                </div>

                                <div class="text-sm font-bold text-slate-800 leading-relaxed">
                                    {{ $ts->pertanyaan }}
                                </div>

                                @if($ts->tipe === 'pg' && is_array($ts->opsi_json))
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                                        @foreach($ts->opsi_json as $lbl => $optText)
                                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white border border-slate-200 hover:border-sky-400 cursor-pointer text-xs transition has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50">
                                                <input type="radio" name="soal_jawaban[{{ $ts->id }}]" value="{{ $lbl }}" class="soal-input text-sky-600 shrink-0" data-idx="{{ $idx }}">
                                                <span class="font-extrabold text-sky-700 shrink-0">{{ $lbl }}.</span>
                                                <span class="text-slate-700 font-medium">{{ $optText }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @else
                                    <textarea name="soal_jawaban[{{ $ts->id }}]" rows="4" placeholder="Ketik jawaban isian/esai Anda di sini..."
                                        class="soal-input w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-sky-400" data-idx="{{ $idx }}"></textarea>
                                @endif
                            </div>
                        @endforeach

                        <!-- Navigasi Prev / Next -->
                        <div class="flex items-center justify-between gap-3 pt-3 border-t border-slate-200/80">
                            <button type="button" id="btnPrevSoal" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-100 disabled:opacity-40 transition">
                                <i class="fas fa-arrow-left mr-1"></i> Sebelumnya
                            </button>
                            <button type="button" id="btnNextSoal" class="px-4 py-2 rounded-xl bg-sky-100 text-sky-700 text-xs font-extrabold hover:bg-sky-200 disabled:opacity-40 transition">
                                Berikutnya <i class="fas fa-arrow-right ml-1"></i>
                            </button>
                        </div>
                    </div>
                @else
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Jawaban Teks / Link Tugas (Opsional)</label>
                        <textarea name="jawaban_siswa" rows="5" placeholder="Ketik jawaban atau tempel link Google Drive / GitHub..."
                            class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-sky-400 outline-none">{{ old('jawaban_siswa') }}</textarea>
                    </div>
                @endif

                <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-extrabold text-sm shadow-lg shadow-sky-500/25 hover:opacity-95 transition">
                    <i class="fas fa-paper-plane mr-1.5"></i> Kirim Jawaban Tugas
                </button>
            </form>
        </div>
    </div>

    @if($tugas->soals->isNotEmpty())
    <script>
        (function () {
            const slides = Array.from(document.querySelectorAll('.soal-slide'));
            const navBtns = Array.from(document.querySelectorAll('.soal-nav-btn'));
            const btnPrev = document.getElementById('btnPrevSoal');
            const btnNext = document.getElementById('btnNextSoal');
            const progressBadge = document.getElementById('progressBadge');
            const clientWarn = document.getElementById('clientWarn');
            const form = document.getElementById('tugasPortalForm');
            let current = 0;

            function isAnswered(idx) {
                const slide = slides[idx];
                if (!slide) return false;
                const radios = slide.querySelectorAll('input[type="radio"]');
                if (radios.length > 0) {
                    return Array.from(radios).some(r => r.checked);
                }
                const ta = slide.querySelector('textarea');
                return ta ? ta.value.trim().length > 0 : false;
            }

            function refreshNav() {
                let answeredCount = 0;
                navBtns.forEach((btn, idx) => {
                    const answered = isAnswered(idx);
                    if (answered) answeredCount++;
                    btn.className = 'soal-nav-btn h-9 rounded-xl font-extrabold text-xs transition flex items-center justify-center border';
                    if (idx === current) {
                        btn.classList.add('bg-white', 'text-sky-700', 'border-white', 'shadow-sm', 'ring-2', 'ring-white/60');
                    } else if (answered) {
                        btn.classList.add('bg-emerald-400', 'text-white', 'border-emerald-300');
                    } else {
                        btn.classList.add('bg-white/20', 'text-white', 'border-white/30', 'hover:bg-white/30');
                    }
                });
                if (progressBadge) {
                    progressBadge.textContent = answeredCount + '/' + slides.length + ' Terjawab';
                }
                btnPrev.disabled = current === 0;
                btnNext.disabled = current === slides.length - 1;
            }

            function showSlide(idx) {
                if (idx < 0 || idx >= slides.length) return;
                slides.forEach((s, i) => s.classList.toggle('hidden', i !== idx));
                current = idx;
                refreshNav();
            }

            navBtns.forEach(btn => {
                btn.addEventListener('click', () => showSlide(parseInt(btn.dataset.goto, 10)));
            });
            btnPrev.addEventListener('click', () => showSlide(current - 1));
            btnNext.addEventListener('click', () => showSlide(current + 1));

            document.querySelectorAll('.soal-input').forEach(el => {
                el.addEventListener('change', refreshNav);
                el.addEventListener('input', refreshNav);
            });

            form.addEventListener('submit', function (e) {
                const firstEmpty = slides.findIndex((_, idx) => !isAnswered(idx));
                if (firstEmpty !== -1) {
                    e.preventDefault();
                    showSlide(firstEmpty);
                    clientWarn.textContent = 'Soal nomor ' + (firstEmpty + 1) + ' belum dijawab. Silakan lengkapi sebelum mengirim.';
                    clientWarn.classList.remove('hidden');
                    return;
                }
                clientWarn.classList.add('hidden');
            });

            refreshNav();
        })();
    </script>
    @endif
</body>
</html>
