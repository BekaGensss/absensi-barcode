@extends('layouts.murid')

@section('title', 'Absensi & Izin Murid')

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection

@section('content')
@php
    $gpsMode = $settings['gps_mode_absen'] ?? 'both';
    $schoolLat = $settings['gps_latitude'] ?? '-6.200000';
    $schoolLng = $settings['gps_longitude'] ?? '106.816666';
    $schoolRadius = (int) ($settings['gps_radius_meter'] ?? 100);
@endphp

<div class="max-w-6xl mx-auto space-y-5">
    <div class="rounded-3xl bg-gradient-to-r from-emerald-500 via-teal-500 to-sky-500 p-6 text-white shadow-lg shadow-emerald-500/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-extrabold">Absensi Harian &amp; Pengajuan Izin</h1>
            <p class="text-emerald-50 text-xs mt-1">
                {{ formatTanggalId(now('Asia/Jakarta')) }} &middot; {{ $siswa->nama_siswa }} ({{ $siswa->kelas?->nama_kelas }})
            </p>
        </div>
        <div class="px-4 py-2 rounded-2xl bg-white/20 border border-white/30 text-xs font-extrabold">
            Status Hari Ini:
            @if($absensiHariIni)
                <span class="ml-1 underline">{{ strtoupper($absensiHariIni->status) }}</span>
            @else
                <span class="ml-1 underline">BELUM ABSEN</span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-bold">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Kiri: Pilihan Absensi (GPS Radius & QR Code) -->
        <div class="lg:col-span-6 space-y-5">
            @if(in_array($gpsMode, ['both', 'gps'], true))
                <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="font-display text-base font-extrabold text-slate-800">
                                <i class="fas fa-location-dot text-emerald-500 mr-1.5"></i> Absensi GPS (Radius {{ $schoolRadius }} m)
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">Aktifkan GPS lalu pastikan posisi Anda berada di dalam lingkaran sekolah.</p>
                        </div>
                        <button type="button" onclick="cekLokasiGps()" class="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-extrabold shrink-0">
                            <i class="fas fa-crosshairs mr-1"></i> Cek Lokasi
                        </button>
                    </div>

                    <div id="mapMuridGps" class="w-full h-56 rounded-2xl border border-slate-200 z-10"></div>

                    <div id="gpsStatusBox" class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-600">
                        Klik <strong>Cek Lokasi</strong> untuk membaca posisi GPS Anda saat ini.
                    </div>

                    @if(!$absensiHariIni)
                        <form id="gpsAbsenForm" action="{{ route('absensi.absenGps', $siswa->nisn) }}" method="POST">
                            @csrf
                            <input type="hidden" name="latitude" id="muridLat">
                            <input type="hidden" name="longitude" id="muridLng">
                            <button id="btnAbsenGps" type="submit" disabled class="w-full py-3 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-extrabold text-sm shadow-lg shadow-emerald-500/25 disabled:opacity-40 disabled:cursor-not-allowed transition">
                                <i class="fas fa-location-crosshairs mr-1.5"></i> Absen Hadir via GPS
                            </button>
                        </form>
                    @else
                        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold text-center">
                            <i class="fas fa-circle-check mr-1"></i> Anda sudah tercatat <strong>{{ $absensiHariIni->status }}</strong> hari ini.
                        </div>
                    @endif
                </div>
            @endif

            @if(in_array($gpsMode, ['both', 'qr'], true))
                <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4 text-center">
                    <div>
                        <h2 class="font-display text-base font-extrabold text-slate-800">
                            <i class="fas fa-qrcode text-sky-600 mr-1.5"></i> QR Code Absensi Sekolah
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">Tunjukkan QR Code ini ke kamera scanner di sekolah.</p>
                    </div>

                    <div class="inline-block p-4 rounded-3xl bg-white border border-slate-200 shadow-sm">
                        @php
                            $qrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(150)->margin(1)->generate($siswa->nisn);
                        @endphp
                        {!! $qrSvg !!}
                        <div class="font-mono text-xs font-bold text-slate-700 mt-2">{{ $siswa->nisn }}</div>
                    </div>

                    @if(!$absensiHariIni)
                        <form action="{{ route('absensi.absenMandiri', $siswa->nisn) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2.5 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs shadow-sm transition">
                                <i class="fas fa-fingerprint mr-1.5"></i> Absen Hadir (QR / Mandiri)
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <!-- Kanan: Form Pengajuan Izin / Sakit & Riwayat -->
        <div class="lg:col-span-6 space-y-5">
            <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
                <h2 class="font-display text-base font-extrabold text-slate-800">Ajukan Izin / Sakit</h2>
                <form action="{{ route('absensi.ajukanAbsen', $siswa->nisn) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jenis Pengajuan</label>
                            <select name="status" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50">
                                <option value="Izin">Izin</option>
                                <option value="Sakit">Sakit</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Bukti Surat / Foto</label>
                            <input type="file" name="attachment" accept="image/*,.pdf" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-slate-50">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Keterangan / Alasan</label>
                        <textarea name="keterangan" rows="2" required placeholder="Contoh: Sakit demam, ada surat dokter..."
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-slate-50"></textarea>
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs shadow-sm transition">
                        <i class="fas fa-paper-plane mr-1.5"></i> Kirim Pengajuan Izin
                    </button>
                </form>
            </div>

            <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6">
                <h2 class="font-display text-base font-extrabold text-slate-800 mb-3">Riwayat Kehadiran Terbaru</h2>
                <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                    @forelse($riwayatAbsensi as $ab)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                            <div>
                                <div class="font-bold text-slate-800">{{ formatTanggalId($ab->tanggal) }}</div>
                                <div class="text-slate-400">
                                    {{ $ab->keterangan ?: '-' }}
                                    @if($ab->latitude && $ab->longitude)
                                        &middot; <a href="https://maps.google.com/?q={{ $ab->latitude }},{{ $ab->longitude }}" target="_blank" class="text-sky-600 underline">Lihat Peta</a>
                                    @endif
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full font-extrabold {{ $ab->status === 'Hadir' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $ab->status }}
                            </span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-xs text-slate-500">Belum ada riwayat absensi.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@if(in_array($gpsMode, ['both', 'gps'], true))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sLat = {{ (float) $schoolLat }};
        const sLng = {{ (float) $schoolLng }};
        const maxR = {{ (int) $schoolRadius }};

        const map = L.map('mapMuridGps').setView([sLat, sLng], 17);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.marker([sLat, sLng]).addTo(map).bindPopup('Lokasi Sekolah');
        L.circle([sLat, sLng], { color: '#10b981', fillColor: '#10b981', fillOpacity: 0.16, radius: maxR }).addTo(map);

        let userMarker = null;
        const statusBox = document.getElementById('gpsStatusBox');
        const latField = document.getElementById('muridLat');
        const lngField = document.getElementById('muridLng');
        const btnGps = document.getElementById('btnAbsenGps');

        function haversine(lat1, lon1, lat2, lon2) {
            const R = 6371000;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
            return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
        }

        window.cekLokasiGps = function () {
            if (!navigator.geolocation) {
                statusBox.innerHTML = '<span class="text-rose-600">Browser tidak mendukung GPS.</span>';
                return;
            }
            statusBox.textContent = 'Membaca koordinat GPS Anda...';
            navigator.geolocation.getCurrentPosition((pos) => {
                const uLat = pos.coords.latitude;
                const uLng = pos.coords.longitude;
                const dist = haversine(sLat, sLng, uLat, uLng);

                if (userMarker) map.removeLayer(userMarker);
                userMarker = L.marker([uLat, uLng]).addTo(map).bindPopup('Posisi Anda').openPopup();
                map.setView([uLat, uLng], 17);

                if (latField) latField.value = uLat.toFixed(7);
                if (lngField) lngField.value = uLng.toFixed(7);

                if (dist <= maxR) {
                    statusBox.className = 'p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-700';
                    statusBox.textContent = `Di dalam radius sekolah! Jarak Anda: ${dist} meter (maks ${maxR} m).`;
                    if (btnGps) btnGps.disabled = false;
                } else {
                    statusBox.className = 'p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs font-bold text-rose-700';
                    statusBox.textContent = `Di luar radius sekolah! Jarak Anda: ${dist} meter (maks ${maxR} m).`;
                    if (btnGps) btnGps.disabled = true;
                }
            }, () => {
                statusBox.className = 'p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs font-bold text-rose-700';
                statusBox.textContent = 'Gagal membaca GPS. Pastikan izin lokasi browser diizinkan.';
            }, { enableHighAccuracy: true, timeout: 10000 });
        };

        cekLokasiGps();
    });
</script>
@endif
@endsection
