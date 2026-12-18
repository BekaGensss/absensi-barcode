<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BobotNilai;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AkademikBobotController extends Controller
{
    public function index()
    {
        $bobots = BobotNilai::orderBy('urutan')->orderBy('id')->get();
        $totalPersen = (float) $bobots->where('is_active', true)->sum('persentase');

        return view('akademik.bobot-nilai', compact('bobots', 'totalPersen'));
    }

    public function updateAll(Request $request)
    {
        $namaArr = $request->input('nama_komponen', []);
        $persenArr = $request->input('persentase', []);
        $activeArr = $request->input('is_active', []);

        foreach ($namaArr as $id => $nama) {
            $bobot = BobotNilai::find($id);
            if (!$bobot) continue;
            $bobot->update([
                'nama_komponen' => trim((string) $nama) ?: $bobot->nama_komponen,
                'persentase' => max(0, min(100, (float) ($persenArr[$id] ?? 0))),
                'is_active' => isset($activeArr[$id]),
            ]);
        }

        ActivityLog::record('Bobot Nilai', 'Memperbarui konfigurasi persentase komponen bobot nilai.');

        return redirect()->route('akademik.bobot-nilai')->with('success', 'Pengaturan bobot nilai berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_komponen' => 'required|string|max:100',
            'persentase' => 'required|numeric|min:0|max:100',
        ]);

        $kode = Str::slug($data['nama_komponen'], '_');
        if (BobotNilai::where('kode', $kode)->exists()) {
            $kode .= '_' . rand(10, 99);
        }

        BobotNilai::create([
            'kode' => $kode,
            'nama_komponen' => $data['nama_komponen'],
            'persentase' => $data['persentase'],
            'is_active' => true,
            'urutan' => (int) BobotNilai::max('urutan') + 1,
        ]);

        ActivityLog::record('Bobot Nilai', "Menambahkan komponen bobot baru: {$data['nama_komponen']} ({$data['persentase']}%).");

        return redirect()->route('akademik.bobot-nilai')->with('success', "Komponen '{$data['nama_komponen']}' berhasil ditambahkan.");
    }

    public function destroy(BobotNilai $bobot)
    {
        if (BobotNilai::count() <= 1) {
            return redirect()->back()->with('error', 'Minimal harus ada 1 komponen bobot nilai.');
        }

        $nama = $bobot->nama_komponen;
        $bobot->delete();
        ActivityLog::record('Bobot Nilai', "Menghapus komponen bobot '{$nama}'.");

        return redirect()->route('akademik.bobot-nilai')->with('success', "Komponen '{$nama}' berhasil dihapus.");
    }

    public function kalkulator()
    {
        $bobots = BobotNilai::where('is_active', true)->orderBy('urutan')->orderBy('id')->get();
        return view('akademik.kalkulator', compact('bobots'));
    }
}
