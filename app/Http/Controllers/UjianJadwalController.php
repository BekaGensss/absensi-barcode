<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\JadwalUjian;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PeriodeUjian;
use App\Models\RuangUjian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UjianJadwalController extends Controller
{
    public function index(Request $request)
    {
        $periodes = PeriodeUjian::orderByDesc('is_active')->latest()->get();
        $periodeId = $request->input('periode_ujian_id') ?: PeriodeUjian::where('is_active', true)->value('id') ?: $periodes->first()?->id;

        $jadwals = JadwalUjian::with(['periode', 'kelas', 'mataPelajaran', 'ruang', 'pengawas'])
            ->withCount('soals')
            ->when($periodeId, fn($q) => $q->where('periode_ujian_id', $periodeId))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mapels = MataPelajaran::orderBy('nama_mapel')->get();
        $ruangs = RuangUjian::orderBy('kode_ruang')->get();
        $pengawasList = User::whereIn('role', ['guru', 'wali_kelas', 'admin'])->orderBy('name')->get();

        return view('ujian.jadwal', compact('periodes', 'periodeId', 'jadwals', 'kelas', 'mapels', 'ruangs', 'pengawasList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'periode_ujian_id' => 'required|exists:periode_ujians,id',
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'ruang_ujian_id' => 'required|exists:ruang_ujians,id',
            'pengawas_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'durasi_menit' => 'required|integer|min:10|max:360',
        ]);

        // Validasi anti-bentrok Ruang Ujian pada tanggal & jam overlap
        $ruangBentrok = JadwalUjian::where('tanggal', $data['tanggal'])
            ->where('ruang_ujian_id', $data['ruang_ujian_id'])
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();

        if ($ruangBentrok) {
            return redirect()->back()->withInput()->with('error', 'Ruang ujian tersebut sudah terpakai di tanggal dan jam yang bentrok.');
        }

        // Validasi anti-bentrok Pengawas pada tanggal & jam overlap
        $pengawasBentrok = JadwalUjian::where('tanggal', $data['tanggal'])
            ->where('pengawas_id', $data['pengawas_id'])
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();

        if ($pengawasBentrok) {
            return redirect()->back()->withInput()->with('error', 'Guru pengawas tersebut sudah terjadwal mengawas di ruang lain pada jam yang sama.');
        }

        $data['token_ujian'] = strtoupper(Str::random(6));
        $jadwal = JadwalUjian::create($data);

        ActivityLog::record('Jadwal Ujian', "Menambahkan jadwal ujian ID #{$jadwal->id} pada {$data['tanggal']}.");

        return redirect()->route('ujian.jadwal', ['periode_ujian_id' => $data['periode_ujian_id']])
            ->with('success', "Jadwal ujian berhasil ditambahkan. Token Ujian: {$data['token_ujian']}");
    }

    public function refreshToken(JadwalUjian $jadwal)
    {
        $newToken = strtoupper(Str::random(6));
        $jadwal->update(['token_ujian' => $newToken]);

        ActivityLog::record('Token Ujian', "Memperbarui token ujian jadwal #{$jadwal->id} menjadi {$newToken}.");

        return redirect()->back()->with('success', "Token ujian diperbarui menjadi: {$newToken}");
    }

    public function destroy(JadwalUjian $jadwal)
    {
        $jadwal->delete();
        ActivityLog::record('Jadwal Ujian', "Menghapus jadwal ujian #{$jadwal->id}.");

        return redirect()->back()->with('success', 'Jadwal ujian berhasil dihapus.');
    }
}
