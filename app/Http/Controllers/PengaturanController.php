<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PengaturanController extends Controller
{
    /**
     * Menampilkan halaman pengaturan umum.
     */
    public function pengaturanUmum()
    {
        $settings = Setting::pluck('value', 'key');
        return view('pengaturan.umum', compact('settings'));
    }

    /**
     * Memperbarui pengaturan umum.
     */
    public function updatePengaturanUmum(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'keterangan_aplikasi' => 'nullable|string|max:255',
            'alamat_sekolah' => 'nullable|string|max:500',
            'jam_masuk' => 'nullable|string|max:10',
            'jam_pulang' => 'nullable|string|max:10',
            'logo_sekolah' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
        ]);

        foreach (['nama_sekolah', 'keterangan_aplikasi', 'alamat_sekolah', 'jam_masuk', 'jam_pulang'] as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key, '') ?? '']
            );
        }

        if ($request->boolean('hapus_logo')) {
            $oldLogo = Setting::where('key', 'logo_sekolah')->value('value');
            if ($oldLogo && file_exists(public_path($oldLogo))) {
                @unlink(public_path($oldLogo));
            }
            Setting::updateOrCreate(['key' => 'logo_sekolah'], ['value' => '']);
        } elseif ($request->hasFile('logo_sekolah')) {
            $oldLogo = Setting::where('key', 'logo_sekolah')->value('value');
            if ($oldLogo && file_exists(public_path($oldLogo))) {
                @unlink(public_path($oldLogo));
            }
            $dir = public_path('uploads/logo');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('logo_sekolah');
            $filename = 'logo_sekolah_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            Setting::updateOrCreate(
                ['key' => 'logo_sekolah'],
                ['value' => 'uploads/logo/' . $filename]
            );
        }

        foreach (['absensi', 'ujian', 'tugas', 'prakerin', 'kelulusan', 'profil'] as $menuKey) {
            Setting::updateOrCreate(
                ['key' => 'murid_menu_' . $menuKey],
                ['value' => $request->boolean('murid_menu_' . $menuKey) ? '1' : '0']
            );
        }

        return redirect()->route('pengaturan-umum')->with('success', 'Pengaturan umum berhasil diperbarui.');
    }

    public function pengaturanGps()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('pengaturan.gps', compact('settings'));
    }

    public function updatePengaturanGps(Request $request)
    {
        $data = $request->validate([
            'gps_mode_absen' => 'required|in:both,gps,qr',
            'gps_latitude' => 'required|numeric|between:-90,90',
            'gps_longitude' => 'required|numeric|between:-180,180',
            'gps_radius_meter' => 'required|integer|min:10|max:5000',
        ]);

        foreach ($data as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $val]);
        }

        return redirect()->route('pengaturan-gps')->with('success', 'Pengaturan GPS & Radius Absensi berhasil disimpan.');
    }

    /**
     * Menampilkan halaman pengumuman.
     */
    public function pengumuman()
    {
        return view('pengaturan.pengumuman');
    }

    /**
     * Menampilkan halaman profil.
     */
    public function profil()
    {
        $user = Auth::user();
        return view('pengaturan.profil', compact('user'));
    }

    /**
     * Memperbarui data profil user.
     */
    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'ttd_file' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'ttd_canvas' => 'nullable|string',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->boolean('hapus_ttd')) {
            if ($user->ttd_digital && file_exists(public_path($user->ttd_digital))) {
                @unlink(public_path($user->ttd_digital));
            }
            $user->ttd_digital = null;
        } elseif ($request->hasFile('ttd_file')) {
            $dir = public_path('uploads/ttd');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file = $request->file('ttd_file');
            $filename = 'ttd_user_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $user->ttd_digital = 'uploads/ttd/' . $filename;
        } elseif (!empty($request->ttd_canvas) && str_starts_with($request->ttd_canvas, 'data:image/png;base64,')) {
            $dir = public_path('uploads/ttd');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $pngData = base64_decode(substr($request->ttd_canvas, strlen('data:image/png;base64,')));
            if ($pngData !== false) {
                $filename = 'ttd_user_' . $user->id . '_' . time() . '.png';
                file_put_contents($dir . '/' . $filename, $pngData);
                $user->ttd_digital = 'uploads/ttd/' . $filename;
            }
        }

        $user->save();

        return redirect()->route('profil')->with('success', 'Profil berhasil diperbarui.');
    }
}