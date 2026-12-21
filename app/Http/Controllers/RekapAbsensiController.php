<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapAbsensiExport;
use App\Exports\ArrayExport;
use App\Exports\KehadiranRapiExport;
use Barryvdh\DomPDF\Facade as PDF;

class RekapAbsensiController extends Controller
{
    /**
     * Menampilkan rekap kehadiran harian.
     */
    public function kehadiran(Request $request)
    {
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $kelas_id = $request->input('kelas_id');
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
        $kelas = Kelas::with('siswa')->when($kelasIds !== null, fn ($q) => $q->whereIn('id', $kelasIds))->get();

        $query = Absensi::whereDate('tanggal', $tanggal)
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->with(['siswa', 'kelas']);
        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }
        $absensi = $query->orderBy('waktu_absen', 'desc')->get();

        return view('rekap.kehadiran', compact('kelas', 'kelas_id', 'tanggal', 'absensi'));
    }

    /**
     * Menampilkan rekap absensi bulanan atau per periode.
     */
    public function rekapAbsensi(Request $request)
    {
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $kelas_id = $request->input('kelas_id');
        $bulan = (int) $request->input('bulan', Carbon::today()->month);
        $tahun = (int) $request->input('tahun', Carbon::today()->year);
        $kelas = $kelasIds === null ? Kelas::all() : Kelas::whereIn('id', $kelasIds)->get();

        $query = Absensi::whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
                        ->with(['siswa', 'kelas']);

        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }

        $absensi_rekap = $query->get()->groupBy('siswa_id');

        return view('rekap.rekap-absensi', compact('kelas', 'kelas_id', 'bulan', 'tahun', 'absensi_rekap'));
    }

    /**
     * Mengekspor rekap absensi bulanan ke XLSX (Rapi / Mentah) atau CSV.
     */
    public function export(Request $request)
    {
        $kelas_id = $request->input('kelas_id');
        $bulan = (int) $request->input('bulan', Carbon::today()->month);
        $tahun = (int) $request->input('tahun', Carbon::today()->year);
        $format = $request->input('format', 'xlsx_rapi');

        $query = Absensi::whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->with(['siswa', 'kelas']);

        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }

        $rekap = $query->get()->groupBy('siswa_id');

        if ($rekap->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data absensi untuk kelas dan periode yang dipilih.');
        }

        $namaBulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $namaBulan = $namaBulanList[$bulan] ?? $bulan;
        $namaKelas = $kelas_id
            ? ($rekap->first()->first()->kelas->nama_kelas ?? 'Tidak diketahui')
            : 'Semua Kelas';

        $rows = [];
        $no = 1;
        foreach ($rekap as $items) {
            $first = $items->first();
            $hadir = $items->where('status', 'Hadir')->count();
            $sakit = $items->where('status', 'Sakit')->count();
            $izin = $items->where('status', 'Izin')->count();
            $alfa = $items->where('status', 'Alfa')->count();

            $rows[] = [
                $no++,
                $first->siswa->nama_siswa ?? '-',
                (string) ($first->siswa->nisn ?? '-'),
                $first->kelas->nama_kelas ?? '-',
                $hadir,
                $sakit,
                $izin,
                $alfa,
            ];
        }

        if ($format === 'csv') {
            $csvData = array_merge(
                [['No', 'Nama Siswa', 'NISN', 'Kelas', 'Hadir', 'Sakit', 'Izin', 'Alfa']],
                $rows
            );
            return Excel::download(
                new ArrayExport($csvData),
                "rekap_bulanan_{$bulan}_{$tahun}.csv",
                \Maatwebsite\Excel\Excel::CSV
            );
        }

        $headings = [
            ['Rekapitulasi Absensi Bulanan'],
            ['Kelas: ' . $namaKelas],
            ['Periode: ' . $namaBulan . ' ' . $tahun],
            [],
            ['No', 'Nama Siswa', 'NISN', 'Kelas', 'Hadir', 'Sakit', 'Izin', 'Alfa'],
        ];
        $combinedData = array_merge($headings, $rows);

        if ($format === 'xlsx_mentah') {
            return Excel::download(
                new ArrayExport($combinedData),
                "rekap_bulanan_{$bulan}_{$tahun}_mentah.xlsx"
            );
        }

        return Excel::download(
            new \App\Exports\RekapBulananRapiExport($combinedData, 5),
            "rekap_bulanan_{$bulan}_{$tahun}_rapi.xlsx"
        );
    }

    /**
     * Mengekspor rekap kehadiran harian ke XLSX (Rapi / Mentah) atau CSV.
     */
    public function exportExcel(Request $request)
    {
        $kelas_id = $request->input('kelas_id');
        $tanggal = $request->input('tanggal') ?: Carbon::today()->toDateString();
        $format = $request->input('format', 'xlsx_rapi');

        $query = Absensi::whereDate('tanggal', $tanggal)->with(['siswa', 'kelas']);
        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }

        $absensi = $query->get();

        if ($absensi->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data absensi untuk kelas dan tanggal yang dipilih.');
        }

        $data = $absensi->map(function ($item, $key) {
            return [
                $key + 1,
                $item->siswa->nama_siswa ?? '-',
                (string) ($item->siswa->nisn ?? '-'),
                $item->kelas->nama_kelas ?? '-',
                $item->status,
                $item->waktu_absen ? Carbon::parse($item->waktu_absen)->format('H:i') : '-',
            ];
        })->toArray();

        $namaKelas = $kelas_id
            ? ($absensi->first()->kelas->nama_kelas ?? 'Tidak diketahui')
            : 'Semua Kelas';

        if ($format === 'csv') {
            $csvData = array_merge(
                [['No', 'Nama Siswa', 'NISN', 'Kelas', 'Status', 'Waktu Absen']],
                $data
            );
            return Excel::download(
                new ArrayExport($csvData),
                'rekap_harian_' . $tanggal . '.csv',
                \Maatwebsite\Excel\Excel::CSV
            );
        }

        $headings = [
            ['Rekap Harian Kehadiran'],
            ['Kelas: ' . $namaKelas],
            ['Tanggal: ' . Carbon::parse($tanggal)->format('d F Y')],
            [],
            ['No', 'Nama Siswa', 'NISN', 'Kelas', 'Status', 'Waktu Absen'],
        ];

        $combinedData = array_merge($headings, $data);

        if ($format === 'xlsx_mentah') {
            return Excel::download(
                new ArrayExport($combinedData),
                'rekap_harian_' . $tanggal . '_mentah.xlsx'
            );
        }

        return Excel::download(
            new KehadiranRapiExport($combinedData, 5),
            'rekap_harian_' . $tanggal . '_rapi.xlsx'
        );
    }

    /**
     * Menampilkan laporan siswa yang terlambat berdasarkan jam_masuk.
     */
    public function terlambat(Request $request)
    {
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $kelas = Kelas::when($kelasIds !== null, fn ($q) => $q->whereIn('id', $kelasIds))->orderBy('nama_kelas')->get();
        $kelas_id = $request->input('kelas_id');
        $bulan = (int) $request->input('bulan', Carbon::today()->month);
        $tahun = (int) $request->input('tahun', Carbon::today()->year);

        $query = Absensi::where('keterangan', 'like', 'Terlambat%')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->with(['siswa', 'kelas'])
            ->orderByDesc('tanggal')
            ->orderByDesc('waktu_absen');

        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }

        $terlambat = $query->get();

        return view('rekap.terlambat', compact('kelas', 'kelas_id', 'bulan', 'tahun', 'terlambat'));
    }
}