<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WaliKelasController extends Controller
{
    /**
     * Menampilkan daftar kelas beserta Wali Kelas Pengajar dan Guru Pengajar.
     */
    public function index(Request $request)
    {
        $query = Kelas::with(['waliKelas', 'tahunAjaran', 'guruPengajar'])->withCount('siswa');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kelas', 'like', '%' . $search . '%')
                  ->orWhereHas('waliKelas', function ($uq) use ($search) {
                      $uq->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('guruPengajar', function ($gq) use ($search) {
                      $gq->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $kelas = $query->orderBy('nama_kelas')->get();
        return view('wali-kelas.index', compact('kelas'));
    }

    /**
     * Menampilkan form untuk menunjuk Wali Kelas Pengajar & Guru Pengajar.
     */
    public function create()
    {
        $kelasList = Kelas::with(['waliKelas', 'guruPengajar'])->orderBy('nama_kelas')->get();
        $users = User::whereIn('role', ['guru', 'wali_kelas'])->orderBy('name')->get();
        return view('wali-kelas.create', compact('kelasList', 'users'));
    }

    /**
     * Menyimpan penunjukan Wali Kelas Pengajar & Guru Pengajar.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'wali_kelas_id' => [
                'nullable',
                Rule::exists('users', 'id')->whereIn('role', ['guru', 'wali_kelas']),
            ],
            'guru_pengajar_ids' => 'nullable|array',
            'guru_pengajar_ids.*' => [
                Rule::exists('users', 'id')->whereIn('role', ['guru', 'wali_kelas']),
            ],
        ], [
            'wali_kelas_id.exists' => 'Wali kelas harus berasal dari akun Guru atau Wali Kelas.',
        ]);

        $kelas = Kelas::findOrFail($request->kelas_id);
        $kelas->update(['wali_kelas_id' => $request->wali_kelas_id ?: null]);
        $kelas->guruPengajar()->sync($request->input('guru_pengajar_ids', []));

        return redirect()->route('wali-kelas.index')->with('success', 'Pengajar kelas ' . $kelas->nama_kelas . ' berhasil diperbarui.');
    }

    /**
     * Menampilkan form untuk mengedit Wali Kelas Pengajar & Guru Pengajar.
     */
    public function edit(Kelas $waliKelas)
    {
        $waliKelas->load('guruPengajar');
        $users = User::whereIn('role', ['guru', 'wali_kelas'])->orderBy('name')->get();
        return view('wali-kelas.edit', compact('waliKelas', 'users'));
    }

    /**
     * Memperbarui Wali Kelas Pengajar & Guru Pengajar.
     */
    public function update(Request $request, Kelas $waliKelas)
    {
        $request->validate([
            'wali_kelas_id' => [
                'nullable',
                Rule::exists('users', 'id')->whereIn('role', ['guru', 'wali_kelas']),
            ],
            'guru_pengajar_ids' => 'nullable|array',
            'guru_pengajar_ids.*' => [
                Rule::exists('users', 'id')->whereIn('role', ['guru', 'wali_kelas']),
            ],
        ], [
            'wali_kelas_id.exists' => 'Wali kelas harus berasal dari akun Guru atau Wali Kelas.',
        ]);

        $waliKelas->update(['wali_kelas_id' => $request->wali_kelas_id ?: null]);
        $waliKelas->guruPengajar()->sync($request->input('guru_pengajar_ids', []));

        return redirect()->route('wali-kelas.index')->with('success', 'Wali Kelas & Guru Pengajar berhasil diperbarui.');
    }

    /**
     * Menghapus penunjukan wali kelas (kembali ke Admin Utama).
     */
    public function destroy(Kelas $waliKelas)
    {
        $waliKelas->update(['wali_kelas_id' => null]);
        return redirect()->route('wali-kelas.index')->with('success', 'Wali kelas berhasil dihapus dari kelas ini.');
    }
}
