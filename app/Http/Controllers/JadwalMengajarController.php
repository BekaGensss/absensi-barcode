<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\JadwalMengajar;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;

class JadwalMengajarController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mapels = MataPelajaran::orderBy('nama_mapel')->get();
        $gurus = User::whereIn('role', ['guru', 'wali_kelas'])->orderBy('name')->get();

        $kelas_id = $request->input('kelas_id');
        $hari = $request->input('hari');

        $query = JadwalMengajar::with(['kelas', 'mataPelajaran', 'guru'])
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai');

        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }
        if ($hari) {
            $query->where('hari', $hari);
        }

        $jadwals = $query->get();

        return view('jadwal.index', compact('kelas', 'mapels', 'gurus', 'jadwals', 'kelas_id', 'hari'));
    }

    public function storeMapel(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:30|unique:mata_pelajarans,kode_mapel',
            'nama_mapel' => 'required|string|max:255',
        ]);

        $mapel = MataPelajaran::create($request->only('kode_mapel', 'nama_mapel'));
        ActivityLog::record('Tambah Mapel', "Menambahkan mata pelajaran {$mapel->nama_mapel} ({$mapel->kode_mapel}).");

        return redirect()->route('jadwal-mengajar.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function destroyMapel(MataPelajaran $mapel)
    {
        $nama = $mapel->nama_mapel;
        $mapel->delete();
        ActivityLog::record('Hapus Mapel', "Menghapus mata pelajaran {$nama}.");

        return redirect()->route('jadwal-mengajar.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    public function storeJadwal(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'user_id' => 'required|exists:users,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        $jadwal = JadwalMengajar::create($request->only(
            'kelas_id',
            'mata_pelajaran_id',
            'user_id',
            'hari',
            'jam_mulai',
            'jam_selesai'
        ));

        ActivityLog::record('Tambah Jadwal', "Menambahkan jadwal {$jadwal->hari} ({$jadwal->jam_mulai}-{$jadwal->jam_selesai}).");

        return redirect()->route('jadwal-mengajar.index')->with('success', 'Jadwal mengajar berhasil ditambahkan.');
    }

    public function destroyJadwal(JadwalMengajar $jadwal)
    {
        $info = "{$jadwal->hari} ({$jadwal->jam_mulai}-{$jadwal->jam_selesai})";
        $jadwal->delete();
        ActivityLog::record('Hapus Jadwal', "Menghapus jadwal {$info}.");

        return redirect()->route('jadwal-mengajar.index')->with('success', 'Jadwal mengajar berhasil dihapus.');
    }
}
