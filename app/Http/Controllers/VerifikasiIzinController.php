<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\ActivityLog;
use App\Models\Kelas;
use Illuminate\Http\Request;

class VerifikasiIzinController extends Controller
{
    public function index(Request $request)
    {
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $kelas = Kelas::when($kelasIds !== null, fn ($q) => $q->whereIn('id', $kelasIds))->orderBy('nama_kelas')->get();
        $kelas_id = $request->input('kelas_id');
        $status_verifikasi = $request->input('status_verifikasi', 'all');

        $query = Absensi::whereIn('status', ['Izin', 'Sakit'])
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->with(['siswa', 'kelas'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }

        if ($status_verifikasi !== 'all') {
            if ($status_verifikasi === 'Menunggu') {
                $query->where(function ($q) {
                    $q->where('status_verifikasi', 'Menunggu')
                      ->orWhereNull('status_verifikasi');
                });
            } else {
                $query->where('status_verifikasi', $status_verifikasi);
            }
        }

        $pengajuan = $query->get();

        return view('verifikasi-izin.index', compact('pengajuan', 'kelas', 'kelas_id', 'status_verifikasi'));
    }

    public function approve(Absensi $absensi)
    {
        $absensi->update(['status_verifikasi' => 'Disetujui']);
        $nama = $absensi->siswa->nama_siswa ?? 'Siswa';
        ActivityLog::record('Verifikasi Izin', "Menyetujui pengajuan {$absensi->status} untuk {$nama} ({$absensi->tanggal}).");

        return redirect()->back()->with('success', "Pengajuan {$absensi->status} untuk {$nama} berhasil disetujui.");
    }

    public function reject(Absensi $absensi)
    {
        $absensi->update([
            'status_verifikasi' => 'Ditolak',
            'keterangan' => "Pengajuan {$absensi->status} Ditolak",
        ]);
        $nama = $absensi->siswa->nama_siswa ?? 'Siswa';
        ActivityLog::record('Verifikasi Izin', "Menolak pengajuan {$absensi->status} untuk {$nama} ({$absensi->tanggal}).");

        return redirect()->back()->with('success', "Pengajuan {$absensi->status} untuk {$nama} telah ditolak.");
    }
}
