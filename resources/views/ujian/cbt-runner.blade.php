<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ujian CBT — {{ $sesi->jadwal?->mataPelajaran?->nama_mapel }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekolah.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image:
                linear-gradient(180deg, rgba(240, 249, 255, 0.88) 0%, rgba(248, 250, 252, 0.94) 100%),
                url('{{ asset('images/bg_sekolah.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #0f172a;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 999px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
    </style>
</head>
<body class="min-h-screen select-none" oncontextmenu="return false;">
    <!-- Top Header -->
    <header class="bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 text-white px-4 sm:px-6 py-3.5 shadow-lg sticky top-0 z-30">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-sekolah.jpg') }}" alt="Logo" class="w-10 h-10 rounded-full object-cover shadow-sm shrink-0">
                <div>
                    <h1 class="font-extrabold text-base sm:text-lg leading-tight">{{ $sesi->jadwal?->mataPelajaran?->nama_mapel }}</h1>
                    <p class="text-xs text-sky-100">{{ $sesi->peserta?->siswa?->nama_siswa }} &bull; {{ $sesi->peserta?->nomor_peserta }}</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="bg-white/15 backdrop-blur-sm border border-white/25 px-3.5 py-2 rounded-2xl text-xs font-bold">
                    Terjawab: <span id="answeredCount">0</span> / {{ $soals->count() }}
                </div>
                <div class="bg-white/20 backdrop-blur-sm border border-white/30 px-4 py-2 rounded-2xl font-mono font-extrabold text-sm">
                    <i class="far fa-clock mr-1.5"></i><span id="timer">--:--</span>
                </div>
                <form id="finishForm" action="{{ route('ujian.siswa.selesai', $sesi->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengumpulkan seluruh jawaban ujian sekarang?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs sm:text-sm shadow-md transition">
                        <i class="fas fa-paper-plane mr-1.5"></i> Selesai &amp; Kumpulkan
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Workspace 2 Kolom Horizontal -->
    <main class="max-w-6xl mx-auto p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri: Soal Aktif (1 Soal per Tampilan) -->
        <section class="lg:col-span-8 bg-white/95 backdrop-blur-md rounded-3xl border border-slate-100 shadow-lg p-6 sm:p-8 space-y-6">
            @forelse($soals as $idx => $s)
                @php $saved = $jawabanMap->get($s->id); @endphp
                <div class="question-slide {{ $idx === 0 ? '' : 'hidden' }}" data-index="{{ $idx }}" data-soal-id="{{ $s->id }}">
                    <!-- Header Soal -->
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="px-3.5 py-1.5 rounded-2xl text-xs font-extrabold bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-sm">
                                Soal No. {{ $idx + 1 }} <span class="font-normal opacity-85">dari {{ $soals->count() }}</span>
                            </span>
                            <span class="px-3 py-1 rounded-2xl text-xs font-bold {{ $s->tipe === 'pg' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $s->tipe === 'pg' ? 'Pilihan Ganda' : 'Esai / Uraian' }} &bull; {{ $s->bobot }} Poin
                            </span>
                        </div>
                        <span class="save-badge text-[11px] font-semibold text-slate-400">
                            <i class="fas fa-cloud-check mr-1 text-emerald-500"></i> Tersimpan otomatis
                        </span>
                    </div>

                    <!-- Pertanyaan -->
                    <div class="py-4">
                        <p class="font-semibold text-slate-800 text-base sm:text-lg leading-relaxed">{{ $s->pertanyaan }}</p>
                    </div>

                    <!-- Opsi Jawaban PG / Esai -->
                    @if($s->tipe === 'pg')
                        <div class="space-y-3">
                            @foreach($s->opsiList() as $lbl => $opt)
                                <label class="option-card flex items-center gap-3.5 p-4 rounded-2xl border-2 cursor-pointer transition {{ $saved === $lbl ? 'border-sky-500 bg-sky-50/80 shadow-sm' : 'border-slate-200 bg-slate-50/50 hover:border-sky-300 hover:bg-sky-50/40' }}">
                                    <input type="radio" name="soal_{{ $s->id }}" value="{{ $lbl }}" {{ $saved === $lbl ? 'checked' : '' }}
                                        onchange="selectOption({{ $idx }}, {{ $s->id }}, '{{ $lbl }}', this)"
                                        class="w-4 h-4 text-sky-600 focus:ring-sky-500 shrink-0">
                                    <span class="w-7 h-7 rounded-xl bg-white border border-slate-200 text-xs font-extrabold text-slate-700 flex items-center justify-center shrink-0">{{ $lbl }}</span>
                                    <span class="text-sm font-medium text-slate-800 leading-snug">{{ $opt }}</span>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <div>
                            <textarea rows="6" placeholder="Ketik jawaban esai Anda di sini..."
                                oninput="markAnswered({{ $idx }}, this.value)"
                                onblur="saveAnswer({{ $s->id }}, this.value)"
                                class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50/60 p-4 text-sm text-slate-800 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-400/20 outline-none transition">{{ $saved }}</textarea>
                        </div>
                    @endif

                    <!-- Navigasi Bawah Soal -->
                    <div class="pt-6 mt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <button type="button" onclick="goToQuestion({{ $idx - 1 }})" {{ $idx === 0 ? 'disabled' : '' }}
                            class="px-4 py-2.5 rounded-2xl border border-slate-200 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition">
                            <i class="fas fa-arrow-left mr-1.5"></i> Sebelumnya
                        </button>

                        <button type="button" onclick="toggleDoubt({{ $idx }})" id="doubtBtn-{{ $idx }}"
                            class="px-4 py-2.5 rounded-2xl bg-amber-100 text-amber-800 hover:bg-amber-200 text-xs font-bold transition">
                            <i class="fas fa-flag mr-1.5"></i> Tandai Ragu-ragu
                        </button>

                        @if($idx < $soals->count() - 1)
                            <button type="button" onclick="goToQuestion({{ $idx + 1 }})"
                                class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white text-xs font-bold shadow-md shadow-sky-500/20 hover:opacity-95 transition">
                                Selanjutnya <i class="fas fa-arrow-right ml-1.5"></i>
                            </button>
                        @else
                            <button type="button" onclick="document.getElementById('finishForm').requestSubmit()"
                                class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs font-bold shadow-md hover:opacity-95 transition">
                                <i class="fas fa-check-double mr-1.5"></i> Kumpulkan Ujian
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-slate-400 text-sm">Belum ada soal pada jadwal ujian ini.</div>
            @endforelse
        </section>

        <!-- Kolom Kanan: Kotak Nomor Soal (Rounded Rapih untuk 30-50+ Soal) -->
        <aside class="lg:col-span-4 bg-white/95 backdrop-blur-md rounded-3xl border border-slate-100 shadow-lg p-6 space-y-5 lg:sticky lg:top-24">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <i class="fas fa-grid-2 text-sky-500"></i> Nomor Soal
                </h2>
                <span class="text-xs font-bold text-slate-400">{{ $soals->count() }} Butir</span>
            </div>

            <!-- Grid Kotak Nomor Membulat (rounded-2xl, tidak lancip) -->
            <div class="grid grid-cols-5 gap-2.5 max-h-[340px] overflow-y-auto custom-scrollbar pr-1">
                @foreach($soals as $idx => $s)
                    @php $isAnswered = !empty($jawabanMap->get($s->id)); @endphp
                    <button type="button"
                        onclick="goToQuestion({{ $idx }})"
                        id="numBox-{{ $idx }}"
                        data-answered="{{ $isAnswered ? '1' : '0' }}"
                        data-doubt="0"
                        class="num-box h-11 rounded-2xl font-extrabold text-sm border-2 transition-all duration-150 flex items-center justify-center shadow-sm">
                        {{ $idx + 1 }}
                    </button>
                @endforeach
            </div>

            <!-- Keterangan Warna -->
            <div class="pt-3 border-t border-slate-100 grid grid-cols-2 gap-2.5 text-[11px] font-semibold text-slate-600">
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded-lg bg-gradient-to-br from-sky-500 to-blue-600 inline-block shrink-0"></span>
                    <span>Sedang Dibuka</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded-lg bg-emerald-500 inline-block shrink-0"></span>
                    <span>Sudah Dijawab</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded-lg bg-amber-400 inline-block shrink-0"></span>
                    <span>Ragu-ragu</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded-lg bg-slate-100 border border-slate-300 inline-block shrink-0"></span>
                    <span>Belum Dijawab</span>
                </div>
            </div>
        </aside>
    </main>

    <script>
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        let currentIndex = 0;

        function refreshNumberGrid() {
            let answered = 0;
            document.querySelectorAll('.num-box').forEach((box, idx) => {
                const isAns = box.dataset.answered === '1';
                const isDoubt = box.dataset.doubt === '1';
                if (isAns) answered++;

                box.className = 'num-box h-11 rounded-2xl font-extrabold text-sm border-2 transition-all duration-150 flex items-center justify-center shadow-sm ';
                if (idx === currentIndex) {
                    box.className += 'bg-gradient-to-br from-sky-500 to-blue-600 text-white border-blue-600 ring-2 ring-sky-300 scale-105';
                } else if (isDoubt) {
                    box.className += 'bg-amber-400 text-amber-950 border-amber-500 hover:bg-amber-500';
                } else if (isAns) {
                    box.className += 'bg-emerald-500 text-white border-emerald-600 hover:bg-emerald-600';
                } else {
                    box.className += 'bg-slate-100 text-slate-600 border-slate-200 hover:border-sky-300 hover:bg-sky-50';
                }
            });
            document.getElementById('answeredCount').textContent = answered;
        }

        function goToQuestion(idx) {
            const slides = document.querySelectorAll('.question-slide');
            if (idx < 0 || idx >= slides.length) return;
            slides[currentIndex].classList.add('hidden');
            slides[idx].classList.remove('hidden');
            currentIndex = idx;
            refreshNumberGrid();
        }

        function selectOption(idx, soalId, jawaban, inputEl) {
            const slide = inputEl.closest('.question-slide');
            slide.querySelectorAll('.option-card').forEach(card => {
                card.classList.remove('border-sky-500', 'bg-sky-50/80', 'shadow-sm');
                card.classList.add('border-slate-200', 'bg-slate-50/50');
            });
            const selectedCard = inputEl.closest('.option-card');
            selectedCard.classList.remove('border-slate-200', 'bg-slate-50/50');
            selectedCard.classList.add('border-sky-500', 'bg-sky-50/80', 'shadow-sm');

            markAnswered(idx, jawaban);
            saveAnswer(soalId, jawaban);
        }

        function markAnswered(idx, val) {
            const box = document.getElementById('numBox-' + idx);
            if (!box) return;
            box.dataset.answered = (val && String(val).trim() !== '') ? '1' : '0';
            refreshNumberGrid();
        }

        function toggleDoubt(idx) {
            const box = document.getElementById('numBox-' + idx);
            const btn = document.getElementById('doubtBtn-' + idx);
            if (!box) return;
            const next = box.dataset.doubt === '1' ? '0' : '1';
            box.dataset.doubt = next;
            if (btn) {
                btn.innerHTML = next === '1'
                    ? '<i class="fas fa-flag mr-1.5"></i> Batal Ragu-ragu'
                    : '<i class="fas fa-flag mr-1.5"></i> Tandai Ragu-ragu';
            }
            refreshNumberGrid();
        }

        function saveAnswer(soalId, jawaban) {
            fetch("{{ route('ujian.siswa.simpan-jawaban', $sesi->id) }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ bank_soal_id: soalId, jawaban: jawaban })
            });
        }

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                fetch("{{ route('ujian.siswa.catat-tab', $sesi->id) }}", {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf }
                });
            }
        });

        let remainingSeconds = {{ max(60, ((int)($sesi->jadwal?->durasi_menit ?? 90) * 60) - now('Asia/Jakarta')->diffInSeconds($sesi->waktu_mulai ?? now('Asia/Jakarta'))) }};
        const timerEl = document.getElementById('timer');
        setInterval(() => {
            if (remainingSeconds <= 0) {
                document.getElementById('finishForm').submit();
                return;
            }
            remainingSeconds--;
            const m = String(Math.floor(remainingSeconds / 60)).padStart(2, '0');
            const s = String(remainingSeconds % 60).padStart(2, '0');
            timerEl.textContent = m + ':' + s;
        }, 1000);

        refreshNumberGrid();
    </script>
</body>
</html>
