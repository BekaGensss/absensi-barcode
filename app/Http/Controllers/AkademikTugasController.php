<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiTugas;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\TugasSoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AkademikTugasController extends Controller
{
    public function index(Request $request)
    {
        $kelasIds = Auth::user()?->getAccessibleKelasIds();
        $kelasList = Kelas::when($kelasIds !== null, fn ($q) => $q->whereIn('id', $kelasIds))
            ->orderBy('nama_kelas')
            ->get();
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();

        $kelasId = $request->input('kelas_id') ?: $kelasList->first()?->id;
        $mapelId = $request->input('mata_pelajaran_id');

        $tugasList = Tugas::with(['kelas', 'mataPelajaran', 'guru'])
            ->withCount('nilaiList')
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->when($kelasId, fn($q) => $q->where('kelas_id', $kelasId))
            ->when($mapelId, fn($q) => $q->where('mata_pelajaran_id', $mapelId))
            ->latest()
            ->get();

        $selectedTugasId = $request->input('tugas_id') ?: $tugasList->first()?->id;
        $selectedTugas = $selectedTugasId ? Tugas::with(['kelas', 'mataPelajaran', 'soals'])->find($selectedTugasId) : null;

        $siswas = $selectedTugas
            ? Siswa::where('kelas_id', $selectedTugas->kelas_id)->orderBy('nama_siswa')->get()
            : collect();

        $nilaiMap = $selectedTugas
            ? NilaiTugas::where('tugas_id', $selectedTugas->id)->get()->keyBy('siswa_id')
            : collect();

        return view('akademik.e-tugas', compact(
            'kelasList',
            'mapelList',
            'kelasId',
            'mapelId',
            'tugasList',
            'selectedTugas'
        ));
    }

    public function soalIndex(Request $request)
    {
        $kelasIds = Auth::user()?->getAccessibleKelasIds();
        $tugasList = Tugas::with(['kelas', 'mataPelajaran'])
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->withCount('soals')
            ->latest()
            ->get();
        $tugasId = $request->input('tugas_id') ?: $tugasList->first()?->id;
        $selectedTugas = $tugasId ? Tugas::with(['kelas', 'mataPelajaran', 'soals'])->find($tugasId) : null;

        return view('akademik.e-tugas-soal', compact('tugasList', 'tugasId', 'selectedTugas'));
    }

    public function penilaianIndex(Request $request)
    {
        $kelasIds = Auth::user()?->getAccessibleKelasIds();
        $tugasList = Tugas::with(['kelas', 'mataPelajaran'])
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->withCount('nilaiList')
            ->latest()
            ->get();
        $tugasId = $request->input('tugas_id') ?: $tugasList->first()?->id;
        $selectedTugas = $tugasId ? Tugas::with(['kelas', 'mataPelajaran', 'soals'])->find($tugasId) : null;

        $siswas = $selectedTugas
            ? Siswa::where('kelas_id', $selectedTugas->kelas_id)->orderBy('nama_siswa')->get()
            : collect();

        $nilaiMap = $selectedTugas
            ? NilaiTugas::where('tugas_id', $selectedTugas->id)->get()->keyBy('siswa_id')
            : collect();

        return view('akademik.e-tugas-penilaian', compact('tugasList', 'tugasId', 'selectedTugas', 'siswas', 'nilaiMap'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string|max:2000',
            'deadline' => 'nullable|date',
        ]);

        $data['user_id'] = Auth::id();
        $tugas = Tugas::create($data);

        ActivityLog::record('e-Tugas', "Membuat tugas '{$tugas->judul}' untuk kelas #{$tugas->kelas_id}.");

        return redirect()->route('akademik.e-tugas', ['kelas_id' => $tugas->kelas_id, 'tugas_id' => $tugas->id])
            ->with('success', "Tugas '{$tugas->judul}' berhasil dibuat.");
    }

    public function simpanNilai(Request $request, Tugas $tugas)
    {
        $nilaiArr = $request->input('nilai', []);
        $catatanArr = $request->input('catatan', []);

        foreach ($nilaiArr as $siswaId => $val) {
            $skor = max(0, min(100, (float) ($val ?? 0)));
            NilaiTugas::updateOrCreate(
                ['tugas_id' => $tugas->id, 'siswa_id' => $siswaId],
                ['nilai' => $skor, 'catatan' => $catatanArr[$siswaId] ?? null]
            );
        }

        ActivityLog::record('Nilai e-Tugas', "Menyimpan nilai tugas '{$tugas->judul}'.");

        return redirect()->route('akademik.e-tugas.penilaian', ['tugas_id' => $tugas->id])
            ->with('success', "Nilai untuk tugas '{$tugas->judul}' berhasil disimpan.");
    }

    public function destroy(Tugas $tugas)
    {
        $judul = $tugas->judul;
        $kelasId = $tugas->kelas_id;
        $tugas->delete();

        ActivityLog::record('e-Tugas', "Menghapus tugas '{$judul}'.");

        return redirect()->route('akademik.e-tugas', ['kelas_id' => $kelasId])
            ->with('success', "Tugas '{$judul}' berhasil dihapus.");
    }

    public function portalSiswa(Tugas $tugas)
    {
        $tugas->load(['kelas', 'mataPelajaran', 'guru', 'soals']);
        return view('akademik.tugas-portal', compact('tugas'));
    }

    public function storeSoal(Request $request, Tugas $tugas)
    {
        $data = $request->validate([
            'tipe' => 'required|in:pg,esai',
            'pertanyaan' => 'required|string',
            'opsi' => 'nullable|array',
            'opsi.*' => 'nullable|string|max:500',
            'kunci_jawaban' => 'nullable|string|max:5',
            'bobot' => 'required|numeric|min:1|max:100',
        ]);

        $opsiJson = [];
        if ($data['tipe'] === 'pg') {
            $letters = range('A', 'J');
            $rawOpsi = array_values(array_filter(array_map(fn($v) => trim((string) $v), $request->input('opsi', [])), fn($v) => $v !== ''));
            if (count($rawOpsi) < 2) {
                return redirect()->back()->withInput()->with('error', 'Soal Pilihan Ganda minimal harus memiliki 2 opsi.');
            }
            foreach ($rawOpsi as $idx => $teks) {
                if (isset($letters[$idx])) {
                    $opsiJson[$letters[$idx]] = $teks;
                }
            }
            $kunci = strtoupper(trim((string) ($data['kunci_jawaban'] ?? '')));
            if (!array_key_exists($kunci, $opsiJson)) {
                return redirect()->back()->withInput()->with('error', 'Kunci jawaban harus sesuai dengan opsi yang tersedia.');
            }
            $data['kunci_jawaban'] = $kunci;
        } else {
            $data['kunci_jawaban'] = null;
        }

        TugasSoal::create([
            'tugas_id' => $tugas->id,
            'tipe' => $data['tipe'],
            'pertanyaan' => $data['pertanyaan'],
            'opsi_json' => !empty($opsiJson) ? $opsiJson : null,
            'kunci_jawaban' => $data['kunci_jawaban'],
            'bobot' => $data['bobot'],
        ]);

        return redirect()->route('akademik.e-tugas.soal', ['tugas_id' => $tugas->id])
            ->with('success', 'Soal e-Tugas berhasil ditambahkan.');
    }

    public function destroySoal(TugasSoal $soal)
    {
        $tugas = $soal->tugas;
        $soal->delete();

        return redirect()->route('akademik.e-tugas.soal', ['tugas_id' => $tugas->id])
            ->with('success', 'Soal e-Tugas berhasil dihapus.');
    }

    public function submitSiswa(Request $request, Tugas $tugas)
    {
        $tugas->load('soals');
        $data = $request->validate([
            'nisn' => 'required|string',
            'jawaban_siswa' => 'nullable|string|max:5000',
            'file_jawaban' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,jpeg,png|max:5120',
        ]);

        $siswa = Siswa::where('nisn', trim($data['nisn']))->first();
        if (!$siswa) {
            return redirect()->back()->withInput()->with('error', 'NISN tidak ditemukan.');
        }

        if ((int) $siswa->kelas_id !== (int) $tugas->kelas_id) {
            return redirect()->back()->withInput()->with('error', 'Tugas ini khusus untuk ' . ($tugas->kelas?->nama_kelas ?? 'kelas lain') . '.');
        }

        $jawabanSoals = $request->input('soal_jawaban', []);
        if ($tugas->soals->isEmpty() && empty($data['jawaban_siswa']) && !$request->hasFile('file_jawaban')) {
            return redirect()->back()->withInput()->with('error', 'Isi jawaban teks atau unggah file tugas Anda.');
        }

        $filePath = null;
        if ($request->hasFile('file_jawaban')) {
            $dir = public_path('uploads/tugas_siswa');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file = $request->file('file_jawaban');
            $filename = 'tugas_' . $tugas->id . '_siswa_' . $siswa->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $filePath = 'uploads/tugas_siswa/' . $filename;
        }

        $existing = NilaiTugas::firstOrNew(['tugas_id' => $tugas->id, 'siswa_id' => $siswa->id]);
        if (!empty($data['jawaban_siswa'])) $existing->jawaban_siswa = $data['jawaban_siswa'];
        if ($filePath) $existing->file_jawaban = $filePath;

        if ($tugas->soals->isNotEmpty()) {
            $skorPg = 0;
            $hasEsai = $tugas->soals->contains('tipe', 'esai');
            $rekapJawaban = [];
            foreach ($tugas->soals as $soal) {
                $ans = $jawabanSoals[$soal->id] ?? null;
                $rekapJawaban[$soal->id] = $ans;
                if ($soal->tipe === 'pg' && $ans !== null && strtoupper(trim((string) $ans)) === strtoupper(trim((string) $soal->kunci_jawaban))) {
                    $skorPg += (float) $soal->bobot;
                }
            }
            $existing->jawaban_tugas_json = $rekapJawaban;
            $existing->nilai = $skorPg;
            $existing->catatan = $hasEsai ? "Skor PG otomatis: " . formatNilai($skorPg) . " (menunggu koreksi esai)" : "Nilai PG otomatis: " . formatNilai($skorPg);
        } else {
            $existing->catatan = $existing->catatan ?: 'Dikumpulkan siswa';
        }

        $existing->save();

        return redirect()->back()->with('success', "Tugas '{$tugas->judul}' atas nama {$siswa->nama_siswa} berhasil dikumpulkan dan menunggu penilaian guru.");
    }
}
