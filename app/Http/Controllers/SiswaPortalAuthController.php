<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaPortalAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('portal_siswa_id')) {
            return redirect()->route('murid.dashboard');
        }

        $settings = Setting::pluck('value', 'key')->toArray();

        return view('kelulusan.login-murid', compact('settings'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nisn' => 'required|string|max:30',
            'tanggal_lahir' => 'required|date',
        ], [
            'nisn.required' => 'NISN wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
        ]);

        $siswa = Siswa::with('kelas')
            ->where('nisn', trim($credentials['nisn']))
            ->first();

        if (!$siswa) {
            return back()
                ->withInput($request->only('nisn'))
                ->withErrors(['nisn' => 'NISN tidak terdaftar di sistem sekolah.']);
        }

        if (!$siswa->tanggal_lahir) {
            return back()
                ->withInput($request->only('nisn'))
                ->withErrors(['tanggal_lahir' => 'Tanggal lahir Anda belum diatur oleh sekolah. Silakan hubungi admin/wali kelas.']);
        }

        if ((string) $siswa->tanggal_lahir !== (string) $credentials['tanggal_lahir']) {
            return back()
                ->withInput($request->only('nisn'))
                ->withErrors(['tanggal_lahir' => 'Tanggal lahir tidak sesuai dengan data sekolah.']);
        }

        if ($siswa->status_siswa === 'lulus') {
            $blokirAlumni = (Setting::where('key', 'kelulusan_blokir_login_alumni')->value('value') ?? '1') === '1';
            if ($blokirAlumni) {
                $thn = $siswa->tahun_lulus ?: date('Y');
                return back()
                    ->withInput($request->only('nisn'))
                    ->withErrors(['nisn' => "Akun Anda sudah berstatus Alumni (Lulus Tahun {$thn}). Layanan Portal Murid aktif telah ditutup."]);
            }
        } elseif ($siswa->status_siswa !== 'aktif') {
            return back()
                ->withInput($request->only('nisn'))
                ->withErrors(['nisn' => 'Akun siswa ini tidak aktif. Silakan hubungi pihak sekolah.']);
        }

        $request->session()->regenerateToken();
        session([
            'portal_siswa_id' => $siswa->id,
            'portal_siswa_nisn' => $siswa->nisn,
            'portal_siswa_nama' => $siswa->nama_siswa,
        ]);

        return redirect()->route('murid.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['portal_siswa_id', 'portal_siswa_nisn', 'portal_siswa_nama']);

        return redirect()->route('siswa.login')->with('success', 'Anda telah keluar dari Portal Murid.');
    }
}
