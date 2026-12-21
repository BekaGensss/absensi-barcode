<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\JadwalUjian;
use App\Models\JawabanSiswa;
use App\Models\SesiUjian;
use Illuminate\Http\Request;

class UjianKoreksiController extends Controller
{
    public function index(Request $request)
    {
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $jadwals = JadwalUjian::with(['periode', 'kelas', 'mataPelajaran'])
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->withCount('sesis')
            ->orderByDesc('sesis_count')
            ->orderByDesc('tanggal')
            ->get();
        $jadwalId = $request->input('jadwal_ujian_id') ?: $jadwals->first()?->id;

        $sesis = $jadwalId
            ? SesiUjian::with(['peserta.siswa', 'jadwal.mataPelajaran'])
                ->where('jadwal_ujian_id', $jadwalId)
                ->orderByDesc('nilai_akhir')
                ->get()
            : collect();

        return view('ujian.koreksi', compact('jadwals', 'jadwalId', 'sesis'));
    }

    public function show(SesiUjian $sesi)
    {
        $sesi->load(['jadwal.mataPelajaran', 'jadwal.kelas', 'peserta.siswa', 'jawabans.soal']);
        return view('ujian.koreksi-detail', compact('sesi'));
    }

    public function simpanNilai(Request $request, SesiUjian $sesi)
    {
        $scores = $request->input('skor_esai', []);
        $totalEsai = 0;

        foreach ($sesi->jawabans()->with('soal')->get() as $jwb) {
            if ($jwb->soal && $jwb->soal->tipe === 'esai') {
                $maxBobot = (float) $jwb->soal->bobot;
                $nilai = max(0, min($maxBobot, (float) ($scores[$jwb->id] ?? $jwb->skor)));
                $jwb->update(['skor' => $nilai]);
                $totalEsai += $nilai;
            }
        }

        $sesi->update([
            'nilai_esai' => $totalEsai,
            'nilai_akhir' => (float) $sesi->nilai_pg + $totalEsai,
            'status' => 'Selesai',
        ]);

        ActivityLog::record('Koreksi Ujian', "Menilai esai sesi #{$sesi->id} ({$sesi->peserta->nomor_peserta}), Nilai Akhir: {$sesi->nilai_akhir}.");

        return redirect()->route('ujian.koreksi', ['jadwal_ujian_id' => $sesi->jadwal_ujian_id])
            ->with('success', "Nilai ujian {$sesi->peserta->siswa->nama_siswa} berhasil disimpan (Nilai Akhir: {$sesi->nilai_akhir}).");
    }
}
