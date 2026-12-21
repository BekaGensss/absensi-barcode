<?php

namespace App\Http\Controllers;

use App\Models\AbsensiUjian;
use App\Models\BankSoal;
use App\Models\JadwalUjian;
use App\Models\JawabanSiswa;
use App\Models\PeriodeUjian;
use App\Models\PesertaUjian;
use App\Models\SesiUjian;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class UjianSiswaController extends Controller
{
    public function kartu($nisn)
    {
        $siswa = Siswa::with('kelas')->where('nisn', $nisn)->firstOrFail();
        $periode = PeriodeUjian::with('tahunAjaran')->where('is_active', true)->first();

        if (!$periode) {
            return redirect()->route('absensi.siswa.dashboard', $nisn)->with('error', 'Belum ada periode ujian yang aktif saat ini.');
        }

        $peserta = PesertaUjian::with('ruang')
            ->where('periode_ujian_id', $periode->id)
            ->where('siswa_id', $siswa->id)
            ->where('is_eligible', true)
            ->first();

        if (!$peserta) {
            return redirect()->route('absensi.siswa.dashboard', $nisn)->with('error', 'Kartu ujian belum tersedia atau sedang ditangguhkan oleh admin.');
        }

        $pesertas = collect([$peserta]);
        $jadwalsByKelas = JadwalUjian::with('mataPelajaran')
            ->where('periode_ujian_id', $periode->id)
            ->where('kelas_id', $siswa->kelas_id)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('kelas_id');

        return view('ujian.cetak-kartu', compact('periode', 'pesertas', 'jadwalsByKelas'));
    }

    public function portalJadwal(JadwalUjian $jadwal)
    {
        $jadwal->load(['periode', 'kelas', 'mataPelajaran', 'ruang']);
        $jumlahSoal = $jadwal->soals()->count();

        return view('ujian.portal-masuk', compact('jadwal', 'jumlahSoal'));
    }

    public function mulai(Request $request, JadwalUjian $jadwal)
    {
        $tglStr = $jadwal->tanggal instanceof \Carbon\CarbonInterface ? $jadwal->tanggal->format('Y-m-d') : substr((string) $jadwal->tanggal, 0, 10);
        $waktuMulai = \Carbon\Carbon::parse($tglStr . ' ' . $jadwal->jam_mulai, 'Asia/Jakarta');
        $waktuSelesai = \Carbon\Carbon::parse($tglStr . ' ' . $jadwal->jam_selesai, 'Asia/Jakarta');
        $nowWib = now('Asia/Jakarta');

        if ($nowWib->gt($waktuSelesai)) {
            return redirect()->back()->withInput()->with('error', 'Jadwal ujian ini sudah terlewat (berakhir pada ' . $waktuSelesai->format('H:i') . ' WIB).');
        }
        if ($nowWib->lt($waktuMulai)) {
            return redirect()->back()->withInput()->with('error', 'Ujian belum dimulai. Jadwal dibuka pukul ' . $waktuMulai->format('H:i') . ' WIB.');
        }

        $data = $request->validate([
            'nisn' => 'required|string',
            'token_ujian' => 'required|string',
        ]);

        $identitas = trim($data['nisn']);
        $siswa = Siswa::where('nisn', $identitas)->first();

        if (!$siswa) {
            $pesertaByNo = PesertaUjian::with('siswa')
                ->where('periode_ujian_id', $jadwal->periode_ujian_id)
                ->where('nomor_peserta', $identitas)
                ->first();
            $siswa = $pesertaByNo?->siswa;
        }

        if (!$siswa) {
            return redirect()->back()->withInput()->with('error', 'NISN atau Nomor Peserta tidak ditemukan.');
        }

        if ((int) $siswa->kelas_id !== (int) $jadwal->kelas_id) {
            return redirect()->back()->withInput()->with('error', 'Jadwal ujian ini khusus untuk ' . ($jadwal->kelas?->nama_kelas ?? 'kelas lain') . '.');
        }

        $peserta = PesertaUjian::where('periode_ujian_id', $jadwal->periode_ujian_id)
            ->where('siswa_id', $siswa->id)
            ->where('is_eligible', true)
            ->first();

        if (!$peserta) {
            return redirect()->back()->with('error', 'Anda belum terdaftar sebagai peserta layak pada periode ujian ini.');
        }

        if (strtoupper(trim($data['token_ujian'])) !== strtoupper($jadwal->token_ujian)) {
            return redirect()->back()->with('error', 'Token ujian tidak sesuai. Minta token aktif dari pengawas ruang.');
        }

        if ($jadwal->soals()->count() === 0) {
            return redirect()->back()->with('error', 'Soal ujian untuk mata pelajaran ini belum tersedia.');
        }

        $sesi = SesiUjian::firstOrCreate(
            ['jadwal_ujian_id' => $jadwal->id, 'peserta_ujian_id' => $peserta->id],
            ['waktu_mulai' => now('Asia/Jakarta'), 'status' => 'Mengerjakan']
        );

        // Otomatis catat hadir di absensi ruang ujian (Berita Acara) saat mulai CBT
        AbsensiUjian::updateOrCreate(
            ['jadwal_ujian_id' => $jadwal->id, 'peserta_ujian_id' => $peserta->id],
            [
                'status' => 'Hadir',
                'waktu_scan' => now('Asia/Jakarta'),
                'keterangan' => 'Hadir (Masuk CBT)',
            ]
        );

        return redirect()->route('ujian.siswa.kerjakan', $sesi->id);
    }

    public function kerjakan(SesiUjian $sesi)
    {
        $sesi->load(['jadwal.mataPelajaran', 'jadwal.kelas', 'peserta.siswa']);

        if ($sesi->status !== 'Mengerjakan') {
            return redirect()->route('absensi.siswa.dashboard', $sesi->peserta->siswa->nisn)
                ->with('success', "Ujian {$sesi->jadwal->mataPelajaran->nama_mapel} sudah dikumpulkan. Nilai sementara/akhir: {$sesi->nilai_akhir}");
        }

        $soals = BankSoal::where('jadwal_ujian_id', $sesi->jadwal_ujian_id)->orderBy('id')->get();
        $jawabanMap = JawabanSiswa::where('sesi_ujian_id', $sesi->id)->pluck('jawaban', 'bank_soal_id');

        return view('ujian.cbt-runner', compact('sesi', 'soals', 'jawabanMap'));
    }

    public function simpanJawaban(Request $request, SesiUjian $sesi)
    {
        if ($sesi->status !== 'Mengerjakan') {
            return response()->json(['ok' => false, 'message' => 'Sesi ujian sudah selesai.'], 403);
        }

        $data = $request->validate([
            'bank_soal_id' => 'required|exists:bank_soals,id',
            'jawaban' => 'nullable|string|max:5000',
        ]);

        JawabanSiswa::updateOrCreate(
            ['sesi_ujian_id' => $sesi->id, 'bank_soal_id' => $data['bank_soal_id']],
            ['jawaban' => $data['jawaban']]
        );

        return response()->json(['ok' => true]);
    }

    public function catatTab(SesiUjian $sesi)
    {
        if ($sesi->status === 'Mengerjakan') {
            $sesi->increment('tab_switch_count');
        }
        return response()->json(['tab_switch_count' => $sesi->tab_switch_count]);
    }

    public function selesai(SesiUjian $sesi)
    {
        if ($sesi->status !== 'Mengerjakan') {
            return redirect()->route('absensi.siswa.dashboard', $sesi->peserta->siswa->nisn);
        }

        $soals = BankSoal::where('jadwal_ujian_id', $sesi->jadwal_ujian_id)->get();
        $hasEsai = $soals->contains('tipe', 'esai');
        $nilaiPg = 0;

        foreach ($soals as $soal) {
            $jwb = JawabanSiswa::firstOrCreate(
                ['sesi_ujian_id' => $sesi->id, 'bank_soal_id' => $soal->id],
                ['jawaban' => null]
            );

            if ($soal->tipe === 'pg') {
                $benar = $jwb->jawaban !== null && strtoupper(trim($jwb->jawaban)) === strtoupper(trim((string) $soal->kunci_jawaban));
                $skor = $benar ? (float) $soal->bobot : 0;
                $jwb->update(['is_benar' => $benar, 'skor' => $skor]);
                $nilaiPg += $skor;
            }
        }

        $sesi->update([
            'waktu_selesai' => now('Asia/Jakarta'),
            'nilai_pg' => $nilaiPg,
            'nilai_akhir' => $nilaiPg,
            'status' => $hasEsai ? 'Menunggu Koreksi' : 'Selesai',
        ]);

        return redirect()->route('absensi.siswa.dashboard', $sesi->peserta->siswa->nisn)
            ->with('success', $hasEsai
                ? "Ujian selesai dikumpulkan! Skor PG otomatis: {$nilaiPg} (menunggu koreksi esai guru)."
                : "Ujian selesai dikumpulkan! Nilai Akhir Anda: {$nilaiPg}");
    }

    public function downloadHasilPdf(SesiUjian $sesi)
    {
        $sesi->load(['jadwal.periode', 'jadwal.mataPelajaran', 'jadwal.kelas', 'peserta.siswa', 'jawabans.soal']);

        $pdf = Pdf::loadView('ujian.hasil-pdf', compact('sesi'))->setPaper('a4', 'portrait');
        $filename = 'Hasil_Ujian_' . ($sesi->peserta?->nomor_peserta ?? $sesi->id) . '.pdf';

        return $pdf->download($filename);
    }
}
