<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\ActivityLog;
use App\Models\Siswa;
use App\Models\Pengumuman;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Digunakan untuk mengelola file
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /**
     * Menampilkan halaman pemindai QR Code untuk admin/guru.
     * @return \Illuminate\View\View
     */
    public function scanner()
    {
        return view('absensi.scanner');
    }

    /**
     * Menyimpan absensi dari hasil pemindaian oleh admin/guru.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function scan(Request $request)
    {
        // Validasi NISN dari QR Code
        $request->validate([
            'nisn' => 'required|string',
        ]);

        $siswa = Siswa::where('nisn', $request->nisn)->first();

        // Jika siswa tidak ditemukan
        if (!$siswa) {
            return response()->json([
                'success' => false, 
                'message' => 'Siswa tidak ditemukan.'
            ], 404);
        }

        $now = Carbon::now();
        $jamMasuk = Setting::where('key', 'jam_masuk')->value('value') ?: '07:00';

        // Cek apakah siswa sudah absen dengan status 'Hadir' hari ini (cukup 1x scan per hari)
        $sudahAbsen = Absensi::where('siswa_id', $siswa->id)
                             ->whereDate('tanggal', Carbon::today())
                             ->where('status', 'Hadir')
                             ->exists();

        if ($sudahAbsen) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa sudah absen hari ini.'
            ], 409);
        }

        $batasMasuk = Carbon::today()->setTimeFromTimeString($jamMasuk);
        if ($now->gt($batasMasuk)) {
            $menitTelat = $batasMasuk->diffInMinutes($now);
            $keterangan = "Terlambat {$menitTelat} menit";
            $pesan = "Absensi berhasil dicatat ({$keterangan}).";
        } else {
            $keterangan = 'Tepat Waktu';
            $pesan = 'Absensi berhasil dicatat! (Tepat Waktu)';
        }

        Absensi::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $siswa->kelas_id,
            'tanggal' => $now->toDateString(),
            'waktu_absen' => $now,
            'status' => 'Hadir',
            'keterangan' => $keterangan,
        ]);

        ActivityLog::record('Scan QR', "Mencatat kehadiran {$siswa->nama_siswa} ({$keterangan}).");

        return response()->json([
            'success' => true,
            'message' => $pesan,
            'siswa' => $siswa
        ], 200);
    }
    
    /**
     * Menampilkan halaman absensi mandiri untuk siswa.
     *
     * @param  string  $nisn
     * @return \Illuminate\View\View
     */
    public function mandiri($nisn)
    {
        $siswa = Siswa::where('nisn', $nisn)->first();
        if (!$siswa) {
            return redirect()->route('welcome')
                ->with('student_error', "Siswa dengan NISN \"{$nisn}\" tidak ditemukan. Silakan cari menggunakan NISN atau nama siswa.");
        }
        
        // Memeriksa apakah siswa sudah absen hari ini, dengan status 'Hadir'
        $sudahAbsen = Absensi::where('siswa_id', $siswa->id)
                             ->whereDate('tanggal', Carbon::today())
                             ->where('status', 'Hadir')
                             ->exists();
        
        return view('absensi.mandiri', compact('siswa', 'sudahAbsen'));
    }

    /**
     * Mengelola proses absensi mandiri oleh siswa.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $nisn
     * @return \Illuminate\Http\RedirectResponse
     */
    public function absenMandiri(Request $request, $nisn)
    {
        $siswa = Siswa::where('nisn', $nisn)->firstOrFail();
        $now = Carbon::now();
        $jamMasuk = Setting::where('key', 'jam_masuk')->value('value') ?: '07:00';

        $sudahAbsen = Absensi::where('siswa_id', $siswa->id)
                             ->whereDate('tanggal', Carbon::today())
                             ->whereIn('status', ['Hadir', 'Izin', 'Sakit'])
                             ->exists();

        if ($sudahAbsen) {
            return redirect()->route('absensi.siswa.dashboard', $siswa->nisn)
                             ->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        $batasMasuk = Carbon::today()->setTimeFromTimeString($jamMasuk);
        $keterangan = $now->gt($batasMasuk)
            ? 'Terlambat ' . $batasMasuk->diffInMinutes($now) . ' menit'
            : 'Tepat Waktu';

        Absensi::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $siswa->kelas_id,
            'tanggal' => $now->toDateString(),
            'waktu_absen' => $now,
            'status' => 'Hadir',
            'keterangan' => $keterangan,
            'metode_absen' => 'qr_mandiri',
            'ip_address' => $request->ip(),
        ]);

        ActivityLog::record('Scan QR', "Mencatat kehadiran {$siswa->nama_siswa} ({$keterangan}).");

        if (session('portal_siswa_id')) {
            return redirect()->route('murid.absensi')
                ->with('success', "Absensi berhasil dicatat! ({$keterangan})");
        }

        return redirect()->route('absensi.siswa.dashboard', $siswa->nisn)
                         ->with('success', "Absensi berhasil dicatat! ({$keterangan})");
    }

    public function absenGps(Request $request, $nisn)
    {
        $siswa = Siswa::where('nisn', $nisn)->firstOrFail();
        $settings = Setting::pluck('value', 'key')->toArray();
        $mode = $settings['gps_mode_absen'] ?? 'both';

        if (!in_array($mode, ['both', 'gps'], true)) {
            return redirect()->back()->with('error', 'Absensi GPS saat ini tidak diaktifkan oleh sekolah.');
        }

        $data = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'latitude.required' => 'Lokasi GPS tidak terbaca. Aktifkan izin lokasi di browser Anda.',
            'longitude.required' => 'Lokasi GPS tidak terbaca. Aktifkan izin lokasi di browser Anda.',
        ]);

        $schoolLat = (float) ($settings['gps_latitude'] ?? -6.200000);
        $schoolLng = (float) ($settings['gps_longitude'] ?? 106.816666);
        $maxRadius = max(10, (int) ($settings['gps_radius_meter'] ?? 100));

        // Hitung jarak Haversine (meter)
        $earthRadius = 6371000;
        $dLat = deg2rad((float) $data['latitude'] - $schoolLat);
        $dLng = deg2rad((float) $data['longitude'] - $schoolLng);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($schoolLat)) * cos(deg2rad((float) $data['latitude']))
            * sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $jarakMeter = (int) round($earthRadius * $c);

        if ($jarakMeter > $maxRadius) {
            return redirect()->back()
                ->with('error', "Absensi ditolak! Anda berada di luar radius sekolah (jarak {$jarakMeter} meter, maksimal {$maxRadius} meter).");
        }

        $now = Carbon::now('Asia/Jakarta');
        $sudahAbsen = Absensi::where('siswa_id', $siswa->id)
            ->whereDate('tanggal', Carbon::today('Asia/Jakarta'))
            ->whereIn('status', ['Hadir', 'Izin', 'Sakit'])
            ->exists();

        if ($sudahAbsen) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        $jamMasuk = $settings['jam_masuk'] ?? '07:00';
        $batasMasuk = Carbon::today('Asia/Jakarta')->setTimeFromTimeString($jamMasuk);
        $keterangan = $now->gt($batasMasuk)
            ? 'Terlambat ' . $batasMasuk->diffInMinutes($now) . ' menit (GPS ' . $jarakMeter . 'm)'
            : 'Tepat Waktu (GPS ' . $jarakMeter . 'm)';

        Absensi::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $siswa->kelas_id,
            'tanggal' => $now->toDateString(),
            'waktu_absen' => $now,
            'status' => 'Hadir',
            'keterangan' => $keterangan,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'jarak_meter' => $jarakMeter,
            'metode_absen' => 'gps',
            'ip_address' => $request->ip(),
        ]);

        ActivityLog::record('Absen GPS', "Mencatat kehadiran GPS {$siswa->nama_siswa} jarak {$jarakMeter}m ({$keterangan}).");

        return redirect()->route('murid.absensi')
            ->with('success', "Absensi GPS berhasil dicatat! Jarak dari sekolah: {$jarakMeter} meter ({$keterangan}).");
    }

    public function monitoringGps(Request $request)
    {
        $tanggal = $request->input('tanggal', now('Asia/Jakarta')->toDateString());
        $kelasIds = auth()->user()?->getAccessibleKelasIds();

        $baseQuery = Absensi::with(['siswa', 'kelas'])
            ->whereDate('tanggal', $tanggal)
            ->where('metode_absen', 'gps')
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds));

        $absensis = (clone $baseQuery)
            ->orderByDesc('waktu_absen')
            ->paginate(20)
            ->withQueryString();

        $settings = Setting::pluck('value', 'key')->toArray();
        $maxRadius = max(10, (int) ($settings['gps_radius_meter'] ?? 100));

        $mapPoints = (clone $baseQuery)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(fn ($ab) => [
                'nama' => $ab->siswa?->nama_siswa ?? '-',
                'kelas' => $ab->kelas?->nama_kelas ?? '-',
                'lat' => (float) $ab->latitude,
                'lng' => (float) $ab->longitude,
                'jarak' => (int) ($ab->jarak_meter ?? 0),
                'ip' => $ab->ip_address ?: '-',
                'waktu' => $ab->waktu_absen ? \Carbon\Carbon::parse($ab->waktu_absen)->format('H:i') : '-',
                'di_luar' => ((int) ($ab->jarak_meter ?? 0)) > $maxRadius,
            ])
            ->values();

        return view('absensi.monitoring-gps', compact('absensis', 'tanggal', 'settings', 'mapPoints', 'maxRadius'));
    }
    
    /**
     * Menambahkan metode untuk mengajukan absensi (Izin/Sakit) oleh siswa.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $nisn
     * @return \Illuminate\Http\RedirectResponse
     */
    public function ajukanAbsen(Request $request, $nisn)
    {
        $siswa = Siswa::where('nisn', $nisn)->firstOrFail();

        // Validasi input dari form pengajuan absensi
        $request->validate([
            'status' => 'required|in:Izin,Sakit',
            'attachment' => 'required|file|mimes:pdf,jpeg,png,jpg|max:2048', // Batasan file: 2MB, PDF/gambar
        ]);

        // Cek apakah siswa sudah memiliki absensi untuk hari ini
        $sudahAbsen = Absensi::where('siswa_id', $siswa->id)
                             ->whereDate('tanggal', Carbon::today())
                             ->exists();

        if ($sudahAbsen) {
            return redirect()->back()->with('error', 'Anda sudah mengajukan absensi hari ini.');
        }

        // Unggah file lampiran
        $path = $request->file('attachment')->store('attachments', 'public');

        Absensi::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $siswa->kelas_id,
            'tanggal' => Carbon::now()->toDateString(),
            'status' => $request->status,
            'status_verifikasi' => 'Menunggu',
            'attachment' => $path,
        ]);

        return redirect()->route('absensi.siswa.dashboard', $siswa->nisn)
                         ->with('success', 'Pengajuan absensi berhasil dikirim!');
    }

    /**
     * Menampilkan dashboard khusus untuk siswa.
     *
     * @param  string  $nisn
     * @return \Illuminate\View\View
     */
    public function siswaDashboard($nisn)
    {
        $siswa = Siswa::where('nisn', $nisn)->first();
        if (!$siswa) {
            return redirect()->route('welcome')
                ->with('student_error', "Siswa dengan NISN \"{$nisn}\" tidak ditemukan. Silakan cari menggunakan NISN atau nama siswa.");
        }
        $pengumuman = Pengumuman::where('is_active', true)->get();

        return view('siswa.dashboard', compact('siswa', 'pengumuman'));
    }

    /**
     * Mencari data siswa berdasarkan NISN atau nama untuk Portal Cepat di halaman welcome.
     */
    public function cariSiswa(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $results = Siswa::with('kelas:id,nama_kelas')
            ->where(function ($query) use ($q) {
                $query->where('nisn', 'like', "%{$q}%")
                      ->orWhere('nama_siswa', 'like', "%{$q}%");
            })
            ->orderBy('nama_siswa')
            ->limit(6)
            ->get(['id', 'nama_siswa', 'nisn', 'kelas_id'])
            ->map(function ($s) {
                return [
                    'nama' => $s->nama_siswa,
                    'nisn' => $s->nisn,
                    'kelas' => $s->kelas ? $s->kelas->nama_kelas : '-',
                ];
            });

        return response()->json($results);
    }
}
