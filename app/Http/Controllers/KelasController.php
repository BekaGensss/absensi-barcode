<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    /**
     * Menampilkan daftar kelas.
     */
    public function index()
    {
        $kelas = Kelas::with(['waliKelas', 'tahunAjaran', 'guruPengajar'])
                      ->withCount('siswa')
                      ->orderBy('nama_kelas')
                      ->get();
        return view('kelas.index', compact('kelas'));
    }

    /**
     * Menampilkan form untuk membuat kelas baru.
     */
    public function create()
    {
        $wali_kelas = User::whereIn('role', ['guru', 'wali_kelas'])->orderBy('name')->get();
        $tahun_ajaran_list = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun_mulai')->get();
        $tahun_ajaran_aktif = TahunAjaran::where('is_active', true)->first();

        return view('kelas.create', compact('wali_kelas', 'tahun_ajaran_list', 'tahun_ajaran_aktif'));
    }

    /**
     * Menyimpan data kelas baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'wali_kelas_id' => ['nullable', Rule::exists('users', 'id')->whereIn('role', ['guru', 'wali_kelas'])],
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        // Membuat data baru
        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'wali_kelas_id' => $request->wali_kelas_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
        ]);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kelas (tidak digunakan di sini).
     */
    public function show(Kelas $kela)
    {
        //
    }

    /**
     * Menampilkan form untuk mengedit kelas.
     */
    public function edit(Kelas $kela)
    {
        $wali_kelas = User::whereIn('role', ['guru', 'wali_kelas'])->orderBy('name')->get();
        $tahun_ajaran_list = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun_mulai')->get();
        $tahun_ajaran_aktif = TahunAjaran::where('is_active', true)->first();

        return view('kelas.edit', compact('kela', 'wali_kelas', 'tahun_ajaran_list', 'tahun_ajaran_aktif'));
    }

    /**
     * Memperbarui data kelas di database.
     */
    public function update(Request $request, Kelas $kela)
    {
        // Validasi data
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'wali_kelas_id' => ['nullable', Rule::exists('users', 'id')->whereIn('role', ['guru', 'wali_kelas'])],
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);
        
        // Memperbarui data
        $kela->update([
            'nama_kelas' => $request->nama_kelas,
            'wali_kelas_id' => $request->wali_kelas_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
        ]);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    /**
     * Menghapus data kelas.
     */
    public function destroy(Kelas $kela)
    {
        $jumlahSiswa = $kela->siswa()->count();
        if ($jumlahSiswa > 0) {
            return redirect()->route('kelas.index')
                ->with('error', "Kelas {$kela->nama_kelas} tidak dapat dihapus karena masih memiliki {$jumlahSiswa} siswa. Pindahkan atau hapus siswa terlebih dahulu.");
        }

        $kela->guruPengajar()->detach();
        $kela->delete();
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}