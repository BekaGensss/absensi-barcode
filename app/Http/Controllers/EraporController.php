<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\ActivityLog;
use App\Models\BobotNilai;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiRapor;
use App\Models\NilaiTugas;
use App\Models\SesiUjian;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EraporController extends Controller
{
    private function getWeights(): array
    {
        $bobots = BobotNilai::where('is_active', true)->get()->keyBy('kode');
        $wKehadiran = (float) ($bobots->get('kehadiran')?->persentase ?? 0);
        $wTugas = (float) ($bobots->get('tugas')?->persentase ?? 0);
        $wUts = (float) ($bobots->get('uts')?->persentase ?? 0);
        $wUas = (float) ($bobots->get('uas')?->persentase ?? 0);
        $total = $wKehadiran + $wTugas + $wUts + $wUas;

        return [
            'kehadiran' => ['label' => $bobots->get('kehadiran')?->nama_komponen ?? 'Kehadiran', 'pct' => $wKehadiran],
            'tugas' => ['label' => $bobots->get('tugas')?->nama_komponen ?? 'e-Tugas', 'pct' => $wTugas],
            'uts' => ['label' => $bobots->get('uts')?->nama_komponen ?? 'UTS', 'pct' => $wUts],
            'uas' => ['label' => $bobots->get('uas')?->nama_komponen ?? 'UAS', 'pct' => $wUas],
            'total_pct' => $total > 0 ? $total : 100,
        ];
    }

    private function hitungNilaiAkhir(float $kehadiran, float $tugas, float $uts, float $uas, array $weights): float
    {
        $sumWeighted = ($kehadiran * $weights['kehadiran']['pct'])
            + ($tugas * $weights['tugas']['pct'])
            + ($uts * $weights['uts']['pct'])
            + ($uas * $weights['uas']['pct']);

        return round($sumWeighted / $weights['total_pct'], 2);
    }

    public function index(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $kelasList = Kelas::when($kelasIds !== null, fn ($q) => $q->whereIn('id', $kelasIds))->orderBy('nama_kelas')->get();
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();

        $kelasId = $request->input('kelas_id') ?: $kelasList->first()?->id;
        $mapelId = $request->input('mata_pelajaran_id') ?: $mapelList->first()?->id;

        $siswas = $kelasId
            ? Siswa::where('kelas_id', $kelasId)->orderBy('nama_siswa')->get()
            : collect();

        $nilaiMap = ($tahunAjaranAktif && $kelasId && $mapelId)
            ? NilaiRapor::where('tahun_ajaran_id', $tahunAjaranAktif->id)
                ->where('kelas_id', $kelasId)
                ->where('mata_pelajaran_id', $mapelId)
                ->get()
                ->keyBy('siswa_id')
            : collect();

        $weights = $this->getWeights();

        return view('erapor.index', compact(
            'tahunAjaranAktif',
            'kelasList',
            'mapelList',
            'kelasId',
            'mapelId',
            'siswas',
            'nilaiMap',
            'weights'
        ));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
        ]);

        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::firstOrFail();
        $kelasId = $request->input('kelas_id');
        $mapelId = $request->input('mata_pelajaran_id');
        $weights = $this->getWeights();

        $kehadiranArr = $request->input('nilai_kehadiran', []);
        $tugasArr = $request->input('nilai_tugas', []);
        $utsArr = $request->input('nilai_uts', []);
        $uasArr = $request->input('nilai_uas', []);
        $catatanArr = $request->input('catatan_guru', []);

        foreach ($tugasArr as $siswaId => $tugas) {
            $k = max(0, min(100, (float) ($kehadiranArr[$siswaId] ?? 0)));
            $t = max(0, min(100, (float) ($tugas ?? 0)));
            $u1 = max(0, min(100, (float) ($utsArr[$siswaId] ?? 0)));
            $u2 = max(0, min(100, (float) ($uasArr[$siswaId] ?? 0)));

            $akhir = $this->hitungNilaiAkhir($k, $t, $u1, $u2, $weights);
            $predikat = NilaiRapor::hitungPredikat($akhir);

            NilaiRapor::updateOrCreate(
                [
                    'tahun_ajaran_id' => $ta->id,
                    'siswa_id' => $siswaId,
                    'mata_pelajaran_id' => $mapelId,
                ],
                [
                    'kelas_id' => $kelasId,
                    'nilai_kehadiran' => $k,
                    'nilai_tugas' => $t,
                    'nilai_uts' => $u1,
                    'nilai_uas' => $u2,
                    'nilai_akhir' => $akhir,
                    'predikat' => $predikat,
                    'catatan_guru' => $catatanArr[$siswaId] ?? null,
                ]
            );
        }

        ActivityLog::record('e-Rapor', "Menyimpan nilai rapor kelas #{$kelasId} mapel #{$mapelId}.");

        return redirect()->route('erapor.index', ['kelas_id' => $kelasId, 'mata_pelajaran_id' => $mapelId])
            ->with('success', 'Nilai e-Rapor berhasil disimpan dan Nilai Akhir + Predikat dihitung otomatis sesuai bobot aktif.');
    }

    public function tarikDariUjian(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
        ]);

        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::firstOrFail();
        $kelasId = $request->input('kelas_id');
        $mapelId = $request->input('mata_pelajaran_id');
        $weights = $this->getWeights();

        $siswas = Siswa::where('kelas_id', $kelasId)->get();
        $updated = 0;

        // Tarik Kehadiran & Rata-rata e-Tugas per siswa
        foreach ($siswas as $siswa) {
            $totalAbsen = Absensi::where('siswa_id', $siswa->id)->count();
            $hadirCount = Absensi::where('siswa_id', $siswa->id)->where('status', 'Hadir')->count();
            $pctKehadiran = $totalAbsen > 0 ? round(($hadirCount / $totalAbsen) * 100, 2) : 100;

            $avgTugas = NilaiTugas::where('siswa_id', $siswa->id)
                ->whereHas('tugas', fn($q) => $q->where('kelas_id', $kelasId)->where('mata_pelajaran_id', $mapelId))
                ->avg('nilai');

            $sesis = SesiUjian::with('jadwal.periode')
                ->whereHas('peserta', fn($p) => $p->where('siswa_id', $siswa->id))
                ->whereHas('jadwal', fn($q) => $q->where('kelas_id', $kelasId)->where('mata_pelajaran_id', $mapelId))
                ->where('status', '!=', 'Mengerjakan')
                ->get();

            $rapor = NilaiRapor::firstOrNew([
                'tahun_ajaran_id' => $ta->id,
                'siswa_id' => $siswa->id,
                'mata_pelajaran_id' => $mapelId,
            ]);
            $rapor->kelas_id = $kelasId;
            $rapor->nilai_kehadiran = $pctKehadiran;

            if ($avgTugas !== null) {
                $rapor->nilai_tugas = round((float) $avgTugas, 2);
            }

            foreach ($sesis as $sesi) {
                $jenis = strtoupper((string) ($sesi->jadwal?->periode?->jenis ?? 'UTS'));
                if (str_contains($jenis, 'UAS')) {
                    $rapor->nilai_uas = (float) $sesi->nilai_akhir;
                } else {
                    $rapor->nilai_uts = (float) $sesi->nilai_akhir;
                }
            }

            $akhir = $this->hitungNilaiAkhir(
                (float) ($rapor->nilai_kehadiran ?? 0),
                (float) ($rapor->nilai_tugas ?? 0),
                (float) ($rapor->nilai_uts ?? 0),
                (float) ($rapor->nilai_uas ?? 0),
                $weights
            );

            $rapor->nilai_akhir = $akhir;
            $rapor->predikat = NilaiRapor::hitungPredikat($akhir);
            $rapor->save();
            $updated++;
        }

        ActivityLog::record('Tarik Nilai Otomatis', "Menarik nilai Kehadiran, e-Tugas, & CBT untuk {$updated} siswa ke e-Rapor.");

        return redirect()->route('erapor.index', ['kelas_id' => $kelasId, 'mata_pelajaran_id' => $mapelId])
            ->with('success', "Berhasil sinkronisasi nilai Kehadiran, e-Tugas, & CBT untuk {$updated} siswa sesuai bobot aktif.");
    }

    public function cetakSiswa(Request $request, Siswa $siswa)
    {
        $siswa->load(['kelas.waliKelas']);
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        $rapors = NilaiRapor::with('mataPelajaran')
            ->where('siswa_id', $siswa->id)
            ->when($ta, fn($q) => $q->where('tahun_ajaran_id', $ta->id))
            ->get();

        $absen = Absensi::where('siswa_id', $siswa->id)->get();
        $rekapAbsen = [
            'Hadir' => $absen->where('status', 'Hadir')->count(),
            'Izin' => $absen->where('status', 'Izin')->count(),
            'Sakit' => $absen->where('status', 'Sakit')->count(),
            'Alpa' => $absen->where('status', 'Alpa')->count(),
        ];
        $weights = $this->getWeights();
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        $ekskuls = \App\Models\NilaiEkstrakurikuler::with('ekstrakurikuler')
            ->where('siswa_id', $siswa->id)
            ->when($ta, fn($q) => $q->where('tahun_ajaran_id', $ta->id))
            ->get();

        $pdf = Pdf::loadView('erapor.cetak-pdf', compact('siswa', 'ta', 'rapors', 'rekapAbsen', 'weights', 'settings', 'ekskuls'))
            ->setPaper('a4', 'portrait');

        $filename = 'Rapor_' . $siswa->nisn . '.pdf';
        if ($request->input('mode') === 'view') {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }
}
