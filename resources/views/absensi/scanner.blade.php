@extends('layouts.app')

@section('title', 'Pemindai Absensi QR')

@section('content')
<style>
    .qr-hero {
        background: linear-gradient(125deg, #0ea5e9 0%, #2563eb 55%, #06b6d4 100%);
        border-radius: 22px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        position: relative;
        overflow: hidden;
    }

    .qr-hero::after {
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

    .scanner-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 24px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
    }

    .qr-viewport {
        position: relative;
        width: 100%;
        min-height: 320px;
        border-radius: 18px;
        background: linear-gradient(145deg, #f0f9ff 0%, #f8fafc 100%);
        border: 2px dashed #bae6fd;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #qr-reader {
        width: 100%;
    }

    #qr-reader video {
        border-radius: 14px;
    }

    .qr-overlay-msg {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 24px;
        text-align: center;
        background: rgba(248, 250, 252, 0.94);
        backdrop-filter: blur(6px);
        z-index: 10;
        transition: opacity 0.28s ease;
    }

    .manual-card {
        background: linear-gradient(145deg, #f0f9ff 0%, #ffffff 100%);
        border: 1px solid #bae6fd;
        border-radius: 22px;
        padding: 22px 24px;
        box-shadow: 0 6px 20px rgba(14, 165, 233, 0.06);
    }
</style>

<div class="max-w-6xl mx-auto space-y-6">

    {{-- Top Cheerful Header --}}
    <div class="qr-hero">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/Logo_Bk.png') }}" alt="Logo Sekolah" class="w-10 h-10 object-contain rounded-lg" onerror="this.style.display='none'">
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Pemindai Absensi QR</h1>
                    <p class="text-sm text-sky-100 mt-0.5">Arahkan kamera ke kartu QR siswa atau gunakan scanner / input NISN.</p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-white/20 backdrop-blur-sm border border-white/25 text-sm font-bold self-start sm:self-auto">
                <i class="fa-regular fa-clock"></i>
                <span id="scanner-clock">--:--:--</span>
            </div>
        </div>
    </div>

    {{-- Main 2-Column Workspace --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Left: Camera Viewport --}}
        <div class="scanner-card lg:col-span-6 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Kamera Pemindai</h2>
                        <p class="text-xs text-slate-500">Posisikan QR Code di dalam kotak kamera</p>
                    </div>
                </div>
                <button type="button" id="retry-camera-btn" class="px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-bold transition">
                    <i class="fa-solid fa-rotate mr-1"></i> Muat Ulang Kamera
                </button>
            </div>

            <div id="qr-reader-container" class="qr-viewport">
                <div id="qr-reader"></div>
                <div id="qr-reader-message" class="qr-overlay-msg">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl mb-3">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-700">Menyiapkan kamera...</p>
                    <p class="text-xs text-slate-500 mt-1">Izinkan akses kamera pada browser Anda.</p>
                </div>
            </div>
        </div>

        {{-- Right: Scan Result + Manual/USB Scanner Fallback + Session History --}}
        <div class="lg:col-span-6 space-y-5">

            {{-- Result Card --}}
            <div class="scanner-card space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Status Pemindaian</h2>
                            <p class="text-xs text-slate-500">Hasil absensi terbaru akan muncul di sini</p>
                        </div>
                    </div>
                    <button id="rescan-button" type="button" class="hidden px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-sm transition inline-flex items-center gap-1.5">
                        <i class="fas fa-redo-alt"></i>
                        <span>Scan Ulang</span>
                    </button>
                </div>

                <div id="result-message">
                    <div class="p-5 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center">
                        <i class="fa-solid fa-qrcode text-2xl text-slate-400 mb-2"></i>
                        <p class="text-sm font-semibold text-slate-600">Menunggu pemindaian QR Code...</p>
                        <p class="text-xs text-slate-400 mt-0.5">Atau masukkan NISN secara manual di bawah.</p>
                    </div>
                </div>
            </div>

            {{-- Manual / USB Scanner Input Card --}}
            <div class="manual-card space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-sky-500 text-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-keyboard"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Input NISN / Scanner USB</h3>
                        <p class="text-xs text-slate-500">Alternatif cepat jika kamera tidak tersedia</p>
                    </div>
                </div>

                <form id="manual-scan-form" class="flex flex-col sm:flex-row gap-2.5">
                    <input
                        type="text"
                        id="manual-nisn-input"
                        placeholder="Ketik atau scan NISN siswa..."
                        autocomplete="off"
                        required
                        class="flex-1 px-4 py-2.5 rounded-xl bg-white border border-sky-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-400"
                    >
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-sm font-bold shadow-sm transition whitespace-nowrap">
                        <i class="fa-solid fa-check mr-1"></i> Catat Hadir
                    </button>
                </form>
            </div>

            {{-- Session Scan History --}}
            <div class="scanner-card space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Scan Sesi Ini</h3>
                    <span id="scan-count-badge" class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-700 text-xs font-bold">0</span>
                </div>
                <div id="session-history" class="space-y-2 max-h-48 overflow-y-auto">
                    <p id="empty-history-msg" class="text-xs text-slate-400 text-center py-3">Belum ada siswa yang dipindai pada sesi ini.</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Skrip html5-qrcode dari CDN --}}
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const qrReaderMessageDiv = document.getElementById('qr-reader-message');
        const resultMessageDiv = document.getElementById('result-message');
        const rescanButton = document.getElementById('rescan-button');
        const retryCameraBtn = document.getElementById('retry-camera-btn');
        const manualForm = document.getElementById('manual-scan-form');
        const manualInput = document.getElementById('manual-nisn-input');
        const sessionHistory = document.getElementById('session-history');
        const emptyHistoryMsg = document.getElementById('empty-history-msg');
        const scanCountBadge = document.getElementById('scan-count-badge');
        const scannerClock = document.getElementById('scanner-clock');

        let scanCount = 0;
        let isScanning = false;
        const html5QrCode = new Html5Qrcode("qr-reader");

        const config = {
            fps: 10,
            qrbox: { width: 230, height: 230 },
            supportedScanFormats: [Html5QrcodeSupportedFormats.QR_CODE],
        };

        function updateScannerClock() {
            if (!scannerClock) return;
            scannerClock.textContent = new Date().toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }).replace(/\./g, ':');
        }
        updateScannerClock();
        setInterval(updateScannerClock, 1000);

        function addHistoryItem(nama, nisn, statusText, isSuccess) {
            if (emptyHistoryMsg) emptyHistoryMsg.remove();
            scanCount++;
            if (scanCountBadge) scanCountBadge.textContent = scanCount;

            const timeNow = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(/\./g, ':');
            const badgeClass = isSuccess ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white';

            const row = document.createElement('div');
            row.className = 'flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80';
            row.innerHTML = `
                <div class="min-w-0">
                    <p class="text-xs font-bold text-slate-800 truncate">${nama}</p>
                    <p class="text-[11px] text-slate-500">NISN: ${nisn} &bull; ${timeNow}</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold ${badgeClass} shrink-0">${statusText}</span>
            `;
            sessionHistory.prepend(row);
        }

        function submitNisnScan(nisnValue, restartAfter = false) {
            resultMessageDiv.innerHTML = `
                <div class="p-5 rounded-2xl bg-sky-50 border border-sky-200 text-center text-sky-700">
                    <i class="fa-solid fa-spinner fa-spin text-xl mb-2"></i>
                    <p class="text-sm font-bold">Memproses absensi (${nisnValue})...</p>
                </div>
            `;

            fetch('{{ route('absensi-qr.scan') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ nisn: nisnValue })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultMessageDiv.innerHTML = `
                        <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-xl shrink-0">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div>
                                    <p class="font-extrabold text-base">${data.message}</p>
                                    <p class="text-sm text-emerald-700 mt-0.5">${data.siswa.nama_siswa} (${data.siswa.nisn})</p>
                                </div>
                            </div>
                        </div>
                    `;
                    addHistoryItem(data.siswa.nama_siswa, data.siswa.nisn, 'Tercatat', true);
                } else {
                    resultMessageDiv.innerHTML = `
                        <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-rose-500 text-white flex items-center justify-center text-xl shrink-0">
                                    <i class="fas fa-exclamation"></i>
                                </div>
                                <div>
                                    <p class="font-extrabold text-base">Gagal Mencatat Absensi</p>
                                    <p class="text-sm text-rose-700 mt-0.5">${data.message}</p>
                                </div>
                            </div>
                        </div>
                    `;
                }
                if (restartAfter) {
                    rescanButton.classList.remove('hidden');
                }
            })
            .catch(error => {
                resultMessageDiv.innerHTML = `
                    <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900">
                        <p class="font-bold text-sm">Terjadi kesalahan jaringan. Silakan coba lagi.</p>
                    </div>
                `;
                console.error('Error:', error);
                if (restartAfter) {
                    rescanButton.classList.remove('hidden');
                }
            });
        }

        const startScanner = () => {
            qrReaderMessageDiv.innerHTML = `
                <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl mb-3">
                    <i class="fa-solid fa-spinner fa-spin"></i>
                </div>
                <p class="text-sm font-bold text-slate-700">Menyiapkan kamera...</p>
                <p class="text-xs text-slate-500 mt-1">Izinkan akses kamera pada browser Anda.</p>
            `;
            qrReaderMessageDiv.style.opacity = '1';
            qrReaderMessageDiv.style.pointerEvents = 'auto';

            html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback)
                .then(() => {
                    isScanning = true;
                    qrReaderMessageDiv.style.opacity = '0';
                    qrReaderMessageDiv.style.pointerEvents = 'none';
                    rescanButton.classList.add('hidden');
                })
                .catch((err) => {
                    isScanning = false;
                    console.error("Gagal memulai pemindai QR Code.", err);
                    qrReaderMessageDiv.innerHTML = `
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl mb-3">
                            <i class="fa-solid fa-video-slash"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Kamera tidak dapat diakses</p>
                        <p class="text-xs text-slate-500 mt-1 max-w-xs">Pastikan izin kamera diaktifkan di browser, atau gunakan <strong>Input NISN / Scanner USB</strong> di sebelah kanan.</p>
                    `;
                    qrReaderMessageDiv.style.opacity = '1';
                    qrReaderMessageDiv.style.pointerEvents = 'auto';
                });
        };

        const qrCodeSuccessCallback = (decodedText) => {
            isScanning = false;
            html5QrCode.stop().then(() => {
                submitNisnScan(decodedText, true);
            }).catch(err => {
                console.error("Gagal menghentikan pemindai.", err);
                submitNisnScan(decodedText, true);
            });
        };

        startScanner();

        rescanButton.addEventListener('click', () => {
            startScanner();
        });

        retryCameraBtn.addEventListener('click', () => {
            if (isScanning) {
                html5QrCode.stop().then(() => startScanner()).catch(() => startScanner());
            } else {
                startScanner();
            }
        });

        if (manualForm && manualInput) {
            manualForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const val = manualInput.value.trim();
                if (!val) return;
                submitNisnScan(val, false);
                manualInput.value = '';
                manualInput.focus();
            });
        }
    });
</script>
@endsection
