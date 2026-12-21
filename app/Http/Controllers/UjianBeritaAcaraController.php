<?php

namespace App\Http\Controllers;

use App\Models\AbsensiUjian;
use App\Models\ActivityLog;
use App\Models\BeritaAcaraUjian;
use App\Models\JadwalUjian;
use App\Models\PesertaUjian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UjianBeritaAcaraController extends Controller
{
    public function index()
    {
        $kelasIds = Auth::user()?->getAccessibleKelasIds();
        $jadwals = JadwalUjian::with(['periode', 'kelas', 'mataPelajaran', 'ruang', 'pengawas', 'beritaAcara'])
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->orderByDesc('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('ujian.berita-acara', compact('jadwals'));
    }

    public function show(JadwalUjian $jadwal)
    {
        $jadwal->load(['periode', 'kelas', 'mataPelajaran', 'ruang', 'pengawas', 'beritaAcara']);

        $pesertas = PesertaUjian::with('siswa')
            ->where('periode_ujian_id', $jadwal->periode_ujian_id)
            ->whereHas('siswa', fn($q) => $q->where('kelas_id', $jadwal->kelas_id))
            ->orderBy('nomor_peserta')
            ->get();

        $absenMap = AbsensiUjian::where('jadwal_ujian_id', $jadwal->id)
            ->get()
            ->keyBy('peserta_ujian_id');

        $jumlahSeharusnya = $pesertas->count();
        $jumlahHadir = $absenMap->where('status', 'Hadir')->count();
        $jumlahTidakHadir = max(0, $jumlahSeharusnya - $jumlahHadir);

        return view('ujian.berita-acara-detail', compact(
            'jadwal',
            'pesertas',
            'absenMap',
            'jumlahSeharusnya',
            'jumlahHadir',
            'jumlahTidakHadir'
        ));
    }

    public function simpanAbsen(Request $request, JadwalUjian $jadwal)
    {
        if ($jadwal->beritaAcara && $jadwal->beritaAcara->status === 'Final') {
            return redirect()->back()->with('error', 'Berita acara sudah berstatus Final dan tidak dapat diubah.');
        }

        // Mode 1: Scan QR cepat (NISN atau Nomor Peserta)
        if ($request->filled('scan_kode')) {
            $kode = trim((string) $request->input('scan_kode'));
            $peserta = PesertaUjian::where('periode_ujian_id', $jadwal->periode_ujian_id)
                ->where(function ($q) use ($kode) {
                    $q->where('nomor_peserta', $kode)
                      ->orWhereHas('siswa', fn($s) => $s->where('nisn', $kode));
                })
                ->first();

            if (!$peserta) {
                return redirect()->back()->with('error', "Peserta dengan kode '{$kode}' tidak ditemukan pada periode ujian ini.");
            }

            AbsensiUjian::updateOrCreate(
                ['jadwal_ujian_id' => $jadwal->id, 'peserta_ujian_id' => $peserta->id],
                ['status' => 'Hadir', 'waktu_scan' => now('Asia/Jakarta'), 'keterangan' => 'Scan QR Ruang Ujian']
            );

            return redirect()->back()->with('success', "Peserta {$peserta->nomor_peserta} tercatat Hadir.");
        }

        // Mode 2: Simpan checklist massal
        $statuses = $request->input('status', []);
        $keterangans = $request->input('keterangan', []);

        foreach ($statuses as $pesertaId => $status) {
            if (!in_array($status, ['Hadir', 'Izin', 'Sakit', 'Alpa'], true)) {
                continue;
            }
            AbsensiUjian::updateOrCreate(
                ['jadwal_ujian_id' => $jadwal->id, 'peserta_ujian_id' => $pesertaId],
                [
                    'status' => $status,
                    'waktu_scan' => $status === 'Hadir' ? now('Asia/Jakarta') : null,
                    'keterangan' => $keterangans[$pesertaId] ?? null,
                ]
            );
        }

        ActivityLog::record('Absen Ujian', "Memperbarui kehadiran peserta ujian jadwal #{$jadwal->id}.");

        return redirect()->back()->with('success', 'Daftar hadir peserta ujian berhasil disimpan.');
    }

    public function simpanBeritaAcara(Request $request, JadwalUjian $jadwal)
    {
        if ($jadwal->beritaAcara && $jadwal->beritaAcara->status === 'Final') {
            return redirect()->back()->with('error', 'Berita acara sudah berstatus Final.');
        }

        $request->validate([
            'catatan_kejadian' => 'nullable|string|max:2000',
            'aksi_status' => 'required|in:Draft,Final',
        ]);

        $pesertas = PesertaUjian::where('periode_ujian_id', $jadwal->periode_ujian_id)
            ->whereHas('siswa', fn($q) => $q->where('kelas_id', $jadwal->kelas_id))
            ->get();

        $jumlahSeharusnya = $pesertas->count();
        $jumlahHadir = AbsensiUjian::where('jadwal_ujian_id', $jadwal->id)->where('status', 'Hadir')->count();
        $jumlahTidakHadir = max(0, $jumlahSeharusnya - $jumlahHadir);

        $status = $request->input('aksi_status');

        BeritaAcaraUjian::updateOrCreate(
            ['jadwal_ujian_id' => $jadwal->id],
            [
                'pengawas_id' => Auth::id() ?? $jadwal->pengawas_id,
                'jumlah_seharusnya' => $jumlahSeharusnya,
                'jumlah_hadir' => $jumlahHadir,
                'jumlah_tidak_hadir' => $jumlahTidakHadir,
                'catatan_kejadian' => $request->input('catatan_kejadian') ?: 'Ujian berjalan dengan tertib dan lancar.',
                'status' => $status,
                'disahkan_pada' => $status === 'Final' ? now('Asia/Jakarta') : null,
            ]
        );

        ActivityLog::record('Berita Acara', "Menyimpan berita acara jadwal #{$jadwal->id} dengan status {$status}.");

        return redirect()->back()->with('success', $status === 'Final' ? 'Berita Acara berhasil disahkan (Final).' : 'Draft Berita Acara tersimpan.');
    }

    public function cetak(JadwalUjian $jadwal)
    {
        $jadwal->load(['periode.tahunAjaran', 'kelas', 'mataPelajaran', 'ruang', 'pengawas', 'beritaAcara']);
        $pesertas = PesertaUjian::with('siswa')
            ->where('periode_ujian_id', $jadwal->periode_ujian_id)
            ->whereHas('siswa', fn($q) => $q->where('kelas_id', $jadwal->kelas_id))
            ->orderBy('nomor_peserta')
            ->get();

        $absenMap = AbsensiUjian::where('jadwal_ujian_id', $jadwal->id)->get()->keyBy('peserta_ujian_id');

        return view('ujian.berita-acara-cetak', compact('jadwal', 'pesertas', 'absenMap'));
    }
}
