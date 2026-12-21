<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Ekstrakurikuler;
use App\Models\Kelas;
use App\Models\NilaiEkstrakurikuler;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    public function index(Request $request)
    {
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $kelasList = Kelas::when($kelasIds !== null, fn ($q) => $q->whereIn('id', $kelasIds))
            ->orderBy('nama_kelas')
            ->get();

        $kelasId = $request->input('kelas_id') ?: $kelasList->first()?->id;
        $search = trim((string) $request->input('search', ''));
        $perPageInput = $request->input('per_page', '20');
        $perPage = $perPageInput === 'all' ? 500 : max(5, min(100, (int) $perPageInput));

        $ekskuls = Ekstrakurikuler::orderBy('nama_ekskul')->get();
        $siswas = $kelasId
            ? Siswa::where('kelas_id', $kelasId)->orderBy('nama_siswa')->get()
            : collect();

        $nilaiEkskuls = NilaiEkstrakurikuler::with(['siswa.kelas', 'ekstrakurikuler'])
            ->when($ta, fn ($q) => $q->where('tahun_ajaran_id', $ta->id))
            ->when($kelasIds !== null, fn ($q) => $q->whereHas('siswa', fn ($sq) => $sq->whereIn('kelas_id', $kelasIds)))
            ->when($kelasId, fn ($q) => $q->whereHas('siswa', fn ($sq) => $sq->where('kelas_id', $kelasId)))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('predikat', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('siswa', fn ($sq) => $sq->where('nama_siswa', 'like', "%{$search}%")->orWhere('nisn', 'like', "%{$search}%"))
                        ->orWhereHas('ekstrakurikuler', fn ($eq) => $eq->where('nama_ekskul', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('erapor.ekstrakurikuler', compact('ta', 'kelasList', 'kelasId', 'ekskuls', 'siswas', 'nilaiEkskuls', 'search', 'perPageInput'));
    }

    public function storeMaster(Request $request)
    {
        $data = $request->validate([
            'nama_ekskul' => 'required|string|max:150',
            'pembina' => 'nullable|string|max:150',
            'jadwal' => 'nullable|string|max:150',
        ]);
        $data['is_active'] = true;

        $ekskul = Ekstrakurikuler::create($data);
        ActivityLog::record('Ekstrakurikuler', "Menambahkan ekstrakurikuler '{$ekskul->nama_ekskul}'.");

        return redirect()->route('akademik.ekskul')->with('success', "Ekstrakurikuler '{$ekskul->nama_ekskul}' berhasil ditambahkan.");
    }

    public function destroyMaster(Ekstrakurikuler $ekskul)
    {
        $nama = $ekskul->nama_ekskul;
        $ekskul->delete();

        return redirect()->route('akademik.ekskul')->with('success', "Ekstrakurikuler '{$nama}' berhasil dihapus.");
    }

    public function storeNilai(Request $request)
    {
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        if (!$ta) {
            return redirect()->back()->with('error', 'Tahun ajaran aktif belum diatur.');
        }

        $data = $request->validate([
            'siswa_ids' => 'required|array|min:1',
            'siswa_ids.*' => 'exists:siswa,id',
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'predikat' => 'required|in:Sangat Baik,Baik,Cukup,Kurang',
            'keterangan' => 'nullable|string|max:300',
        ]);

        $count = 0;
        $lastKelasId = null;
        foreach (array_unique($data['siswa_ids']) as $siswaId) {
            NilaiEkstrakurikuler::updateOrCreate(
                [
                    'tahun_ajaran_id' => $ta->id,
                    'siswa_id' => $siswaId,
                    'ekstrakurikuler_id' => $data['ekstrakurikuler_id'],
                ],
                [
                    'predikat' => $data['predikat'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]
            );
            $lastKelasId = $lastKelasId ?? Siswa::where('id', $siswaId)->value('kelas_id');
            $count++;
        }

        return redirect()->route('akademik.ekskul', ['kelas_id' => $lastKelasId])
            ->with('success', "Nilai ekstrakurikuler untuk {$count} siswa berhasil disimpan.");
    }

    public function updateNilai(Request $request, NilaiEkstrakurikuler $nilai)
    {
        $data = $request->validate([
            'predikat' => 'required|in:Sangat Baik,Baik,Cukup,Kurang',
            'keterangan' => 'nullable|string|max:300',
        ]);

        $nilai->update($data);

        return redirect()->back()->with('success', 'Perubahan nilai ekstrakurikuler berhasil disimpan.');
    }

    public function destroyNilai(NilaiEkstrakurikuler $nilai)
    {
        $nilai->delete();
        return redirect()->back()->with('success', 'Data nilai ekstrakurikuler dihapus.');
    }

    public function destroyAllNilai(Request $request)
    {
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $kelasId = $request->input('kelas_id');

        $deleted = NilaiEkstrakurikuler::when($ta, fn ($q) => $q->where('tahun_ajaran_id', $ta->id))
            ->when($kelasIds !== null, fn ($q) => $q->whereHas('siswa', fn ($sq) => $sq->whereIn('kelas_id', $kelasIds)))
            ->when($kelasId, fn ($q) => $q->whereHas('siswa', fn ($sq) => $sq->where('kelas_id', $kelasId)))
            ->delete();

        return redirect()->route('akademik.ekskul', ['kelas_id' => $kelasId])
            ->with('success', "Berhasil menghapus {$deleted} data nilai ekstrakurikuler.");
    }
}
