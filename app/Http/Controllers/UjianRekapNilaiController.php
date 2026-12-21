<?php

namespace App\Http\Controllers;

use App\Exports\RekapNilaiUjianExport;
use App\Models\JadwalUjian;
use App\Models\Kelas;
use App\Models\PeriodeUjian;
use App\Models\SesiUjian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

class UjianRekapNilaiController extends Controller
{
    private function filteredQuery(Request $request)
    {
        $periodeId = $request->input('periode_ujian_id');
        $kelasId = $request->input('kelas_id');
        $jadwalId = $request->input('jadwal_ujian_id');
        $search = trim((string) $request->input('search', ''));

        return SesiUjian::with(['peserta.siswa', 'jadwal.kelas', 'jadwal.mataPelajaran', 'jadwal.periode'])
            ->when($periodeId, fn($q) => $q->whereHas('jadwal', fn($j) => $j->where('periode_ujian_id', $periodeId)))
            ->when($kelasId, fn($q) => $q->whereHas('jadwal', fn($j) => $j->where('kelas_id', $kelasId)))
            ->when(auth()->user()?->getAccessibleKelasIds() !== null, fn($q) => $q->whereHas('jadwal', fn($j) => $j->whereIn('kelas_id', auth()->user()->getAccessibleKelasIds())))
            ->when($jadwalId, fn($q) => $q->where('jadwal_ujian_id', $jadwalId))
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('peserta', function ($p) use ($search) {
                    $p->where('nomor_peserta', 'like', "%{$search}%")
                      ->orWhereHas('siswa', fn($s) => $s->where('nama_siswa', 'like', "%{$search}%")->orWhere('nisn', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('nilai_akhir');
    }

    public function index(Request $request)
    {
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $periodes = PeriodeUjian::orderByDesc('is_active')->latest()->get();
        $kelas = Kelas::when($kelasIds !== null, fn ($q) => $q->whereIn('id', $kelasIds))->orderBy('nama_kelas')->get();
        $jadwals = JadwalUjian::with(['kelas', 'mataPelajaran', 'periode'])
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->orderByDesc('tanggal')
            ->get();

        $sesis = $this->filteredQuery($request)->get();

        $rataRata = $sesis->count() > 0 ? round($sesis->avg('nilai_akhir'), 2) : 0;
        $tertinggi = $sesis->count() > 0 ? (float) $sesis->max('nilai_akhir') : 0;
        $terendah = $sesis->count() > 0 ? (float) $sesis->min('nilai_akhir') : 0;

        return view('ujian.rekap-nilai', compact(
            'periodes',
            'kelas',
            'jadwals',
            'sesis',
            'rataRata',
            'tertinggi',
            'terendah'
        ));
    }

    public function exportExcel(Request $request)
    {
        $sesis = $this->filteredQuery($request)->get();
        $content = Excel::raw(new RekapNilaiUjianExport($sesis), ExcelFormat::XLSX);
        $filename = 'Rekap_Nilai_Ujian_' . date('Y-m-d') . '.xlsx';

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportCsv(Request $request)
    {
        $sesis = $this->filteredQuery($request)->get();
        $content = Excel::raw(new RekapNilaiUjianExport($sesis), ExcelFormat::CSV);
        $filename = 'Rekap_Nilai_Ujian_' . date('Y-m-d') . '.csv';

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $sesis = $this->filteredQuery($request)->get();
        $rataRata = $sesis->count() > 0 ? round($sesis->avg('nilai_akhir'), 2) : 0;
        $pdf = Pdf::loadView('ujian.rekap-nilai-pdf', compact('sesis', 'rataRata'))->setPaper('a4', 'landscape');
        return $pdf->download('Rekap_Nilai_Ujian_' . date('Y-m-d') . '.pdf');
    }
}
