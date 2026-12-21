<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Tampilkan dashboard dengan data dinamis.
     */
    public function dashboard()
    {
        // Ambil semua pengumuman yang aktif
        $pengumuman = Pengumuman::where('is_active', true)->get();
        $kelasIds = auth()->user()?->getAccessibleKelasIds();

        // Data dinamis untuk kartu ringkasan
        $siswaBase = Siswa::when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds));
        $absensiBase = Absensi::when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds));

        $totalSiswa = (clone $siswaBase)->count();
        $kehadiranHariIni = (clone $absensiBase)->whereDate('tanggal', Carbon::today())
                                   ->where('status', 'Hadir')
                                   ->count();
        $izinSakitHariIni = (clone $absensiBase)->whereDate('tanggal', Carbon::today())
                                   ->whereIn('status', ['Izin', 'Sakit'])
                                   ->count();
        $tidakHadirHariIni = max(0, $totalSiswa - ($kehadiranHariIni + $izinSakitHariIni));
        
        // Data dinamis untuk grafik
        $labels = [];
        $hadirData = [];
        $izinSakitData = [];
        $tidakHadirData = [];

        // Mengambil data untuk 7 hari terakhir
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D'); // e.g., "Mon", "Tue"
            
            $hadirData[] = (clone $absensiBase)->whereDate('tanggal', $date)->where('status', 'Hadir')->count();
            $izinSakitData[] = (clone $absensiBase)->whereDate('tanggal', $date)->whereIn('status', ['Izin', 'Sakit'])->count();
            $tidakHadirData[] = max(0, $totalSiswa - ((clone $absensiBase)->whereDate('tanggal', $date)->whereIn('status', ['Hadir', 'Izin', 'Sakit'])->count()));
        }

        // Mengambil siswa sesuai kelas binaan/ajaran dan absensi mereka hari ini
        $siswaHariIni = (clone $siswaBase)->with(['kelas', 'absensis' => function ($query) {
                                   $query->whereDate('tanggal', Carbon::today());
                               }])
                               ->get();

        return view('dashboard', compact(
            'pengumuman',
            'totalSiswa',
            'kehadiranHariIni',
            'izinSakitHariIni',
            'tidakHadirHariIni',
            'labels',
            'hadirData',
            'izinSakitData',
            'tidakHadirData',
            'siswaHariIni' // Pastikan nama variabel ini sesuai
        ));
    }
}