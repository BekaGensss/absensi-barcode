<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\JadwalUjian;
use App\Models\Kelas;
use App\Models\PeriodeUjian;
use App\Models\PesertaUjian;
use App\Models\RuangUjian;
use App\Models\Siswa;
use Illuminate\Http\Request;

class UjianKartuController extends Controller
{
    public function index(Request $request)
    {
        $periodes = PeriodeUjian::orderByDesc('is_active')->latest()->get();
        $periodeId = $request->input('periode_ujian_id') ?: PeriodeUjian::where('is_active', true)->value('id') ?: $periodes->first()?->id;
        $kelasId = $request->input('kelas_id');
        $ruangId = $request->input('ruang_ujian_id');

        $pesertas = PesertaUjian::with(['siswa.kelas', 'ruang', 'periode'])
            ->when($periodeId, fn($q) => $q->where('periode_ujian_id', $periodeId))
            ->when($kelasId, fn($q) => $q->whereHas('siswa', fn($s) => $s->where('kelas_id', $kelasId)))
            ->when($ruangId, fn($q) => $q->where('ruang_ujian_id', $ruangId))
            ->orderBy('nomor_peserta')
            ->get();

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $ruangs = RuangUjian::orderBy('kode_ruang')->get();

        return view('ujian.kartu-peserta', compact('periodes', 'periodeId', 'kelasId', 'ruangId', 'pesertas', 'kelas', 'ruangs'));
    }

    public function toggleEligibility(PesertaUjian $peserta)
    {
        $peserta->update(['is_eligible' => !$peserta->is_eligible]);
        $statusText = $peserta->is_eligible ? 'Diaktifkan (Layak)' : 'Ditangguhkan';
        ActivityLog::record('Kelayakan Ujian', "Status kartu {$peserta->nomor_peserta} diubah menjadi {$statusText}.");

        return redirect()->back()->with('success', "Status kelayakan kartu {$peserta->nomor_peserta}: {$statusText}.");
    }

    public function uploadFoto(Request $request, Siswa $siswa)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($siswa->foto && file_exists(public_path($siswa->foto))) {
            @unlink(public_path($siswa->foto));
        }

        $dir = public_path('uploads/foto_siswa');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('foto');
        $filename = 'siswa_' . $siswa->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        $siswa->update(['foto' => 'uploads/foto_siswa/' . $filename]);
        ActivityLog::record('Foto Peserta', "Mengunggah foto peserta untuk {$siswa->nama_siswa}.");

        return redirect()->back()->with('success', "Foto peserta {$siswa->nama_siswa} berhasil diperbarui.");
    }

    public function cetak(Request $request)
    {
        $periodeId = $request->input('periode_ujian_id') ?: PeriodeUjian::where('is_active', true)->value('id');
        $kelasId = $request->input('kelas_id');
        $ruangId = $request->input('ruang_ujian_id');

        $periode = PeriodeUjian::with('tahunAjaran')->find($periodeId);

        $pesertas = PesertaUjian::with(['siswa.kelas', 'ruang'])
            ->where('is_eligible', true)
            ->when($periodeId, fn($q) => $q->where('periode_ujian_id', $periodeId))
            ->when($kelasId, fn($q) => $q->whereHas('siswa', fn($s) => $s->where('kelas_id', $kelasId)))
            ->when($ruangId, fn($q) => $q->where('ruang_ujian_id', $ruangId))
            ->orderBy('nomor_peserta')
            ->get();

        $jadwalsByKelas = JadwalUjian::with('mataPelajaran')
            ->when($periodeId, fn($q) => $q->where('periode_ujian_id', $periodeId))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('kelas_id');

        return view('ujian.cetak-kartu', compact('periode', 'pesertas', 'jadwalsByKelas'));
    }
}
