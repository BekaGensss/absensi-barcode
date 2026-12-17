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
        ]);

        ActivityLog::record('Scan QR', "Mencatat kehadiran {$siswa->nama_siswa} ({$keterangan}).");

        return redirect()->route('absensi.siswa.dashboard', $siswa->nisn)
                         ->with('success', "Absensi berhasil dicatat! ({$keterangan})");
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
