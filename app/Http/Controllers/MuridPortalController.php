<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\AbsensiUjian;
use App\Models\JadwalUjian;
use App\Models\Kelulusan;
use App\Models\NilaiTugas;
use App\Models\PeriodeUjian;
use App\Models\PesertaUjian;
use App\Models\SesiUjian;
use App\Models\Setting;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Tugas;
use Illuminate\Http\Request;

class MuridPortalController extends Controller
{
    protected function getLoggedInSiswa(): ?Siswa
    {
        $id = session('portal_siswa_id');
        if (!$id) {
            return null;
        }

        $siswa = Siswa::with('kelas')->find($id);
        if (!$siswa) {
            session()->forget(['portal_siswa_id', 'portal_siswa_nisn', 'portal_siswa_nama']);
            return null;
        }

        return $siswa;
    }

    public function dashboard()
    {
        $siswa = $this->getLoggedInSiswa();
        if (!$siswa) {
            return redirect()->route('siswa.login');
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();

        $hadirCount = Absensi::where('siswa_id', $siswa->id)->where('status', 'Hadir')->count();
        $izinSakitCount = Absensi::where('siswa_id', $siswa->id)->whereIn('status', ['Izin', 'Sakit'])->count();

        $tugasCount = Tugas::where('kelas_id', $siswa->kelas_id)->count();
        $tugasSelesaiCount = NilaiTugas::where('siswa_id', $siswa->id)->count();

        $periodeUjianAktif = PeriodeUjian::where('is_active', true)->first();
        $jadwalCount = $periodeUjianAktif
            ? JadwalUjian::where('periode_ujian_id', $periodeUjianAktif->id)->where('kelas_id', $siswa->kelas_id)->count()
            : 0;

        $kelulusan = Kelulusan::where('siswa_id', $siswa->id)
            ->when($ta, fn ($q) => $q->where('tahun_ajaran_id', $ta->id))
            ->latest()
            ->first();

        $absensiTerbaru = Absensi::where('siswa_id', $siswa->id)
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        return view('murid.dashboard', compact(
            'siswa', 'settings', 'ta', 'hadirCount', 'izinSakitCount',
            'tugasCount', 'tugasSelesaiCount', 'jadwalCount', 'kelulusan', 'absensiTerbaru'
        ));
    }

    public function absensi()
    {
        $siswa = $this->getLoggedInSiswa();
        if (!$siswa) {
            return redirect()->route('siswa.login');
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        $today = now('Asia/Jakarta')->toDateString();
        $absensiHariIni = Absensi::where('siswa_id', $siswa->id)
            ->whereDate('tanggal', $today)
            ->first();

        $riwayatAbsensi = Absensi::where('siswa_id', $siswa->id)
            ->orderByDesc('tanggal')
            ->limit(15)
            ->get();

        return view('murid.absensi', compact('siswa', 'settings', 'absensiHariIni', 'riwayatAbsensi'));
    }

    public function ujian()
    {
        $siswa = $this->getLoggedInSiswa();
        if (!$siswa) {
            return redirect()->route('siswa.login');
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        $periodeUjianAktif = PeriodeUjian::where('is_active', true)->first();
        $pesertaUjianSiswa = $periodeUjianAktif
            ? PesertaUjian::with('ruang')->where('periode_ujian_id', $periodeUjianAktif->id)->where('siswa_id', $siswa->id)->first()
            : null;
        $jadwalUjianKelas = $periodeUjianAktif
            ? JadwalUjian::with(['mataPelajaran', 'ruang'])->where('periode_ujian_id', $periodeUjianAktif->id)->where('kelas_id', $siswa->kelas_id)->orderBy('tanggal')->orderBy('jam_mulai')->get()
            : collect();
        $sesiMap = $pesertaUjianSiswa
            ? SesiUjian::where('peserta_ujian_id', $pesertaUjianSiswa->id)->get()->keyBy('jadwal_ujian_id')
            : collect();
        $absenUjianMap = $pesertaUjianSiswa
            ? AbsensiUjian::where('peserta_ujian_id', $pesertaUjianSiswa->id)->get()->keyBy('jadwal_ujian_id')
            : collect();

        return view('murid.ujian', compact(
            'siswa', 'settings', 'periodeUjianAktif', 'pesertaUjianSiswa', 'jadwalUjianKelas', 'sesiMap', 'absenUjianMap'
        ));
    }

    public function tugas()
    {
        $siswa = $this->getLoggedInSiswa();
        if (!$siswa) {
            return redirect()->route('siswa.login');
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        $tugasList = Tugas::with(['mataPelajaran', 'guru'])
            ->where('kelas_id', $siswa->kelas_id)
            ->orderByDesc('created_at')
            ->get();

        $submissionMap = NilaiTugas::where('siswa_id', $siswa->id)
            ->get()
            ->keyBy('tugas_id');

        return view('murid.tugas', compact('siswa', 'settings', 'tugasList', 'submissionMap'));
    }

    public function profil()
    {
        $siswa = $this->getLoggedInSiswa();
        if (!$siswa) {
            return redirect()->route('siswa.login');
        }

        $settings = Setting::pluck('value', 'key')->toArray();

        return view('murid.profil', compact('siswa', 'settings'));
    }

    public function updateProfil(Request $request)
    {
        $siswa = $this->getLoggedInSiswa();
        if (!$siswa) {
            return redirect()->route('siswa.login');
        }

        $data = $request->validate([
            'email' => 'nullable|email|max:120',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'nama_orang_tua' => 'nullable|string|max:120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $dir = public_path('uploads/siswa');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('foto');
            $filename = 'foto_' . $siswa->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['foto'] = 'uploads/siswa/' . $filename;
        }

        $siswa->update($data);

        return redirect()->route('murid.profil')->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
