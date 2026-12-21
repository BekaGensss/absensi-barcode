<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use App\Models\Siswa;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PortalMuridAuthMiddleware
{
    public function handle(Request $request, Closure $next, ?string $menuKey = null): Response
    {
        $portalSiswaId = session('portal_siswa_id');
        $portalSiswaNisn = session('portal_siswa_nisn');
        $isStaff = auth()->check();

        if (!$portalSiswaId && !$isStaff) {
            return redirect()->route('siswa.login')
                ->withErrors(['nisn' => 'Silakan login sebagai murid terlebih dahulu untuk mengakses layanan ini.']);
        }

        // Jika login sebagai murid (bukan Admin/Guru), lakukan pengecekan status, kepemilikan & saklar menu
        if ($portalSiswaId && !$isStaff) {
            $siswaSession = Siswa::with('kelas')->find($portalSiswaId);
            if (!$siswaSession) {
                session()->forget(['portal_siswa_id', 'portal_siswa_nisn', 'portal_siswa_nama']);
                return redirect()->route('siswa.login');
            }

            if ($siswaSession->status_siswa === 'lulus') {
                $blokirAlumni = (Setting::where('key', 'kelulusan_blokir_login_alumni')->value('value') ?? '1') === '1';
                if ($blokirAlumni) {
                    session()->forget(['portal_siswa_id', 'portal_siswa_nisn', 'portal_siswa_nama']);
                    $thn = $siswaSession->tahun_lulus ?: date('Y');
                    return redirect()->route('siswa.login')
                        ->withErrors(['nisn' => "Akun Anda sudah berstatus Alumni (Lulus Tahun {$thn}). Layanan Portal Murid aktif telah ditutup."]);
                }

                // Alumni yang diizinkan login sementara hanya boleh mengakses Kelulusan & SKL
                if ($menuKey !== null && $menuKey !== 'kelulusan') {
                    $menuLabel = 'Layanan Murid Aktif';
                    $siswa = $siswaSession;
                    $settings = Setting::pluck('value', 'key')->toArray();
                    return response()->view('murid.terkunci', compact('menuLabel', 'siswa', 'settings'), 200);
                }
            }

            $routeNisn = $request->route('nisn');
            if ($routeNisn !== null && (string) $routeNisn !== (string) $portalSiswaNisn) {
                abort(403, 'Akses ditolak. Anda hanya dapat mengakses data milik Anda sendiri.');
            }

            $routeSiswa = $request->route('siswa');
            if ($routeSiswa !== null) {
                $targetId = $routeSiswa instanceof Siswa ? $routeSiswa->id : $routeSiswa;
                if ((int) $targetId !== (int) $portalSiswaId) {
                    abort(403, 'Akses ditolak. Anda hanya dapat mengakses data milik Anda sendiri.');
                }
            }

            if ($menuKey !== null) {
                $isOpen = (Setting::where('key', 'murid_menu_' . $menuKey)->value('value') ?? '1') === '1';
                if (!$isOpen) {
                    $labels = [
                        'absensi' => 'Absensi & Izin',
                        'ujian' => 'Ujian & CBT',
                        'tugas' => 'e-Tugas',
                        'prakerin' => 'e-Prakerin (PKL)',
                        'kelulusan' => 'Kelulusan & SKL',
                        'profil' => 'Profil Murid',
                    ];
                    $menuLabel = $labels[$menuKey] ?? 'Konten';
                    $siswa = Siswa::with('kelas')->find($portalSiswaId);
                    $settings = Setting::pluck('value', 'key')->toArray();

                    return response()->view('murid.terkunci', compact('menuLabel', 'siswa', 'settings'), 200);
                }
            }
        }

        return $next($request);
    }
}
