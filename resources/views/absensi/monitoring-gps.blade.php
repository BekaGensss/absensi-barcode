@extends('layouts.app')

@section('title', 'Monitoring Absen GPS')

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection

@section('content')
@php
    $schoolLat = (float) ($settings['gps_latitude'] ?? -6.200000);
    $schoolLng = (float) ($settings['gps_longitude'] ?? 106.816666);
@endphp

<div class="max-w-7xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-emerald-500 via-teal-500 to-sky-500 p-6 sm:p-8 text-white shadow-lg shadow-emerald-500/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 shrink-0 text-2xl">
                <i class="fas fa-map-location-dot"></i>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Monitoring Absen GPS</h1>
                <p class="text-emerald-50 text-sm mt-1">Pantau posisi murid pada peta radius sekolah, jarak meter, alamat IP, dan deteksi keluar lingkaran.</p>
            </div>
        </div>
        @if(auth()->user()?->role === 'admin')
            <a href="{{ route('pengaturan-gps') }}" class="px-4 py-2.5 rounded-2xl bg-white text-emerald-700 font-extrabold text-xs whitespace-nowrap shadow-sm self-start sm:self-center">
                <i class="fas fa-sliders mr-1.5"></i> Pengaturan GPS &amp; Radius
            </a>
        @endif
    </div>

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('absensi.monitoring-gps') }}" class="flex flex-wrap items-center gap-2.5">
            <label class="text-xs font-bold text-slate-500 uppercase">Tanggal:</label>
            <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700">
        </form>
        <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
            <span class="inline-flex items-center gap-1.5 text-emerald-700"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Di Dalam Radius (&le; {{ $maxRadius }} m)</span>
            <span class="inline-flex items-center gap-1.5 text-rose-600"><span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span> Di Luar Lingkaran (Terindikasi Bolos)</span>
        </div>
    </div>

    <!-- Peta Sebaran GPS -->
    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm p-4 sm:p-5 space-y-2">
        <div id="mapMonitoringGps" class="w-full h-80 sm:h-96 rounded-2xl border border-slate-200 z-10"></div>
    </div>

    <div class="bg-white/95 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3.5">Siswa</th>
                        <th class="px-4 py-3.5">Kelas</th>
                        <th class="px-4 py-3.5">Waktu Masuk</th>
                        <th class="px-4 py-3.5">Jarak</th>
                        <th class="px-4 py-3.5">Alamat IP</th>
                        <th class="px-4 py-3.5">Keterangan</th>
                        <th class="px-4 py-3.5 text-right">Lokasi Peta</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($absensis as $ab)
                        @php $isLuar = ((int) ($ab->jarak_meter ?? 0)) > $maxRadius; @endphp
                        <tr class="hover:bg-sky-50/40 {{ $isLuar ? 'bg-rose-50/40' : '' }}">
                            <td class="px-4 py-3">
                                <div class="font-extrabold text-slate-800">{{ $ab->siswa?->nama_siswa ?? '-' }}</div>
                                <div class="text-[11px] font-mono text-slate-400">{{ $ab->siswa?->nisn ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 font-bold text-slate-700">{{ $ab->kelas?->nama_kelas ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-slate-700">{{ $ab->waktu_absen ? \Carbon\Carbon::parse($ab->waktu_absen)->format('H:i:s') . ' WIB' : '-' }}</td>
                            <td class="px-4 py-3">
                                @if($isLuar)
                                    <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 font-extrabold">{{ $ab->jarak_meter ?? 0 }} m (Luar Radius)</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-extrabold">{{ $ab->jarak_meter ?? 0 }} m</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-slate-600">{{ $ab->ip_address ?: '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $ab->keterangan }}</td>
                            <td class="px-4 py-3 text-right">
                                @if($ab->latitude && $ab->longitude)
                                    <a href="https://maps.google.com/?q={{ $ab->latitude }},{{ $ab->longitude }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-sky-50 text-sky-700 font-bold hover:bg-sky-100">
                                        <i class="fas fa-location-dot"></i> Google Maps
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400 font-semibold">
                                Belum ada data absensi GPS pada tanggal {{ formatTanggalId($tanggal) }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($absensis->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 flex justify-center">
                @include('components.compact-pagination', ['paginator' => $absensis])
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sLat = {{ $schoolLat }};
        const sLng = {{ $schoolLng }};
        const maxR = {{ $maxRadius }};
        const points = @json($mapPoints);

        const map = L.map('mapMonitoringGps').setView([sLat, sLng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.marker([sLat, sLng]).addTo(map).bindPopup('<strong>Titik Sekolah</strong><br>Radius: ' + maxR + ' m');
        L.circle([sLat, sLng], {
            color: '#10b981',
            fillColor: '#10b981',
            fillOpacity: 0.14,
            radius: maxR
        }).addTo(map);

        const bounds = [[sLat, sLng]];
        points.forEach((p) => {
            const color = p.di_luar ? '#e11d48' : '#059669';
            L.circleMarker([p.lat, p.lng], {
                radius: 8,
                color: '#ffffff',
                weight: 2,
                fillColor: color,
                fillOpacity: 0.92
            }).addTo(map).bindPopup(
                `<strong>${p.nama}</strong> (${p.kelas})<br>` +
                `Jarak: <b>${p.jarak} m</b> ${p.di_luar ? '<span style="color:#e11d48;">(Luar Lingkaran!)</span>' : '<span style="color:#059669;">(Dalam Radius)</span>'}<br>` +
                `Waktu: ${p.waktu} WIB | IP: ${p.ip}`
            );
            bounds.push([p.lat, p.lng]);
        });

        if (points.length > 0) {
            map.fitBounds(bounds, { padding: [35, 35], maxZoom: 17 });
        }
    });
</script>
@endsection
