@extends('layouts.app')

@section('title', 'Pengaturan GPS & Radius Absensi')

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-emerald-500 via-teal-500 to-sky-500 p-6 sm:p-8 text-white shadow-lg shadow-emerald-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                    <i class="fas fa-location-crosshairs"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Pengaturan GPS &amp; Radius Absensi</h1>
                    <p class="text-emerald-50 text-sm mt-1">Atur titik koordinat sekolah, batas radius absen murid (meter), serta pilihan metode absensi (QR Code / GPS / Keduanya).</p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">{{ $errors->first() }}</div>
    @endif

    @php
        $lat = $settings['gps_latitude'] ?? '-6.200000';
        $lng = $settings['gps_longitude'] ?? '106.816666';
        $radius = $settings['gps_radius_meter'] ?? '100';
        $mode = $settings['gps_mode_absen'] ?? 'both';
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form action="{{ route('pengaturan-gps.update') }}" method="POST" class="lg:col-span-5 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Pilihan Metode Absensi Murid</label>
                <select name="gps_mode_absen" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-bold text-slate-800">
                    <option value="both" {{ $mode === 'both' ? 'selected' : '' }}>Keduanya (QR Code &amp; GPS Radius)</option>
                    <option value="gps" {{ $mode === 'gps' ? 'selected' : '' }}>GPS Radius Sekolah Saja</option>
                    <option value="qr" {{ $mode === 'qr' ? 'selected' : '' }}>QR Code Sekolah Saja</option>
                </select>
                <p class="text-[11px] text-slate-400 mt-1">Mengatur metode absen yang muncul di Portal Murid (`/portal-murid/absensi`).</p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Latitude Sekolah</label>
                    <input type="text" id="gpsLat" name="gps_latitude" value="{{ $lat }}" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Longitude Sekolah</label>
                    <input type="text" id="gpsLng" name="gps_longitude" value="{{ $lng }}" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Batas Radius Absensi (Meter)</label>
                <input type="number" id="gpsRadius" name="gps_radius_meter" value="{{ $radius }}" min="10" max="5000" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-bold">
                <p class="text-[11px] text-slate-400 mt-1">Rekomendasi sekolah: <strong>50 - 150 meter</strong> dari titik tengah gedung sekolah.</p>
            </div>

            <div class="flex flex-wrap gap-2 pt-2">
                <button type="button" onclick="ambilLokasiAdmin()" class="px-4 py-2.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 font-extrabold text-xs transition">
                    <i class="fas fa-crosshairs mr-1"></i> Pakai Lokasi Saya Sekarang
                </button>
                <button type="submit" class="flex-1 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-extrabold text-xs shadow-md hover:opacity-95 transition">
                    <i class="fas fa-save mr-1"></i> Simpan Pengaturan GPS
                </button>
            </div>
        </form>

        <div class="lg:col-span-7 bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-4 sm:p-5 space-y-3">
            <div class="flex items-center justify-between">
                <div class="text-xs font-extrabold text-slate-700"><i class="fas fa-map-location-dot text-emerald-600 mr-1.5"></i> Klik Peta untuk Memindahkan Titik Lokasi Sekolah</div>
                <a id="gmapsLink" href="https://maps.google.com/?q={{ $lat }},{{ $lng }}" target="_blank" class="text-[11px] font-bold text-sky-600 hover:underline">
                    Buka di Google Maps &rarr;
                </a>
            </div>
            <div id="mapAdminGps" class="w-full h-80 sm:h-96 rounded-2xl border border-slate-200 z-10"></div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const latInput = document.getElementById('gpsLat');
        const lngInput = document.getElementById('gpsLng');
        const radInput = document.getElementById('gpsRadius');
        const gmapsLink = document.getElementById('gmapsLink');

        let lat = parseFloat(latInput.value) || -6.2;
        let lng = parseFloat(lngInput.value) || 106.816666;
        let rad = parseInt(radInput.value) || 100;

        const map = L.map('mapAdminGps').setView([lat, lng], 17);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        const circle = L.circle([lat, lng], {
            color: '#10b981',
            fillColor: '#10b981',
            fillOpacity: 0.18,
            radius: rad
        }).addTo(map);

        function syncMap(newLat, newLng, newRad) {
            latInput.value = Number(newLat).toFixed(7);
            lngInput.value = Number(newLng).toFixed(7);
            marker.setLatLng([newLat, newLng]);
            circle.setLatLng([newLat, newLng]);
            if (newRad) circle.setRadius(newRad);
            gmapsLink.href = `https://maps.google.com/?q=${latInput.value},${lngInput.value}`;
        }

        map.on('click', (e) => syncMap(e.latlng.lat, e.latlng.lng, parseInt(radInput.value) || 100));
        marker.on('dragend', (e) => {
            const pos = e.target.getLatLng();
            syncMap(pos.lat, pos.lng, parseInt(radInput.value) || 100);
        });
        radInput.addEventListener('input', () => circle.setRadius(parseInt(radInput.value) || 100));
        [latInput, lngInput].forEach(el => el.addEventListener('change', () => {
            const a = parseFloat(latInput.value), b = parseFloat(lngInput.value);
            if (!isNaN(a) && !isNaN(b)) {
                syncMap(a, b, parseInt(radInput.value) || 100);
                map.setView([a, b], 17);
            }
        }));

        window.ambilLokasiAdmin = function () {
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung GPS.');
                return;
            }
            navigator.geolocation.getCurrentPosition((pos) => {
                syncMap(pos.coords.latitude, pos.coords.longitude, parseInt(radInput.value) || 100);
                map.setView([pos.coords.latitude, pos.coords.longitude], 17);
            }, () => alert('Gagal membaca GPS. Pastikan izin lokasi diaktifkan.'));
        };
    });
</script>
@endsection
