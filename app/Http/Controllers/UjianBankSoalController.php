<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BankSoal;
use App\Models\JadwalUjian;
use Illuminate\Http\Request;

class UjianBankSoalController extends Controller
{
    public function index(Request $request)
    {
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $jadwals = JadwalUjian::with(['periode', 'kelas', 'mataPelajaran'])
            ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->orderByDesc('tanggal')
            ->get();

        $jadwalId = $request->input('jadwal_ujian_id') ?: $jadwals->first()?->id;
        $selectedJadwal = $jadwalId ? JadwalUjian::with(['periode', 'kelas', 'mataPelajaran'])->find($jadwalId) : null;

        $soals = $jadwalId
            ? BankSoal::where('jadwal_ujian_id', $jadwalId)->orderBy('id')->get()
            : collect();

        return view('ujian.bank-soal', compact('jadwals', 'jadwalId', 'selectedJadwal', 'soals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jadwal_ujian_id' => 'required|exists:jadwal_ujians,id',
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
                return redirect()->back()->withInput()->with('error', 'Soal Pilihan Ganda minimal harus memiliki 2 opsi jawaban.');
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

        BankSoal::create([
            'jadwal_ujian_id' => $data['jadwal_ujian_id'],
            'tipe' => $data['tipe'],
            'pertanyaan' => $data['pertanyaan'],
            'opsi_a' => $opsiJson['A'] ?? null,
            'opsi_b' => $opsiJson['B'] ?? null,
            'opsi_c' => $opsiJson['C'] ?? null,
            'opsi_d' => $opsiJson['D'] ?? null,
            'opsi_e' => $opsiJson['E'] ?? null,
            'opsi_json' => !empty($opsiJson) ? $opsiJson : null,
            'kunci_jawaban' => $data['kunci_jawaban'],
            'bobot' => $data['bobot'],
        ]);

        ActivityLog::record('Bank Soal', "Menambahkan soal {$data['tipe']} pada jadwal ujian #{$data['jadwal_ujian_id']}.");

        return redirect()->route('ujian.bank-soal', ['jadwal_ujian_id' => $data['jadwal_ujian_id']])
            ->with('success', 'Soal berhasil ditambahkan ke Bank Soal.');
    }

    public function updateDurasi(Request $request, JadwalUjian $jadwal)
    {
        $data = $request->validate([
            'durasi_menit' => 'required|integer|min:1|max:360',
        ]);

        $jadwal->update(['durasi_menit' => $data['durasi_menit']]);
        ActivityLog::record('Durasi Ujian', "Mengubah durasi ujian jadwal #{$jadwal->id} menjadi {$data['durasi_menit']} menit.");

        return redirect()->route('ujian.bank-soal', ['jadwal_ujian_id' => $jadwal->id])
            ->with('success', "Durasi ujian berhasil diubah menjadi {$data['durasi_menit']} menit.");
    }

    public function bagiRataBobot(JadwalUjian $jadwal)
    {
        $soals = $jadwal->soals()->orderBy('id')->get();
        $count = $soals->count();
        if ($count === 0) {
            return redirect()->back()->with('error', 'Belum ada soal untuk dibagi rata bobotnya.');
        }

        $bobotPerSoal = round(100 / $count, 2);
        foreach ($soals as $idx => $soal) {
            // Soal terakhir menampung sisa pembulatan agar total pas 100
            $bobot = ($idx === $count - 1) ? round(100 - ($bobotPerSoal * ($count - 1)), 2) : $bobotPerSoal;
            $soal->update(['bobot' => $bobot]);
        }

        ActivityLog::record('Bobot Soal', "Membagi rata bobot {$count} soal jadwal #{$jadwal->id} menjadi total 100 poin.");

        return redirect()->route('ujian.bank-soal', ['jadwal_ujian_id' => $jadwal->id])
            ->with('success', "Bobot {$count} soal otomatis dibagi rata menjadi total 100 poin (" . formatNilai($bobotPerSoal) . " poin/soal).");
    }

    public function copyFromJadwal(Request $request, JadwalUjian $jadwal)
    {
        $request->validate([
            'source_jadwal_id' => 'required|exists:jadwal_ujians,id|different:' . $jadwal->id,
        ]);

        $sourceSoals = BankSoal::where('jadwal_ujian_id', $request->input('source_jadwal_id'))->orderBy('id')->get();
        if ($sourceSoals->isEmpty()) {
            return redirect()->back()->with('error', 'Jadwal sumber belum memiliki soal untuk disalin.');
        }

        foreach ($sourceSoals as $src) {
            BankSoal::create([
                'jadwal_ujian_id' => $jadwal->id,
                'tipe' => $src->tipe,
                'pertanyaan' => $src->pertanyaan,
                'opsi_a' => $src->opsi_a,
                'opsi_b' => $src->opsi_b,
                'opsi_c' => $src->opsi_c,
                'opsi_d' => $src->opsi_d,
                'opsi_e' => $src->opsi_e,
                'opsi_json' => $src->opsi_json,
                'kunci_jawaban' => $src->kunci_jawaban,
                'bobot' => $src->bobot,
            ]);
        }

        ActivityLog::record('Salin Soal', "Menyalin {$sourceSoals->count()} soal dari jadwal #{$request->input('source_jadwal_id')} ke jadwal #{$jadwal->id}.");

        return redirect()->route('ujian.bank-soal', ['jadwal_ujian_id' => $jadwal->id])
            ->with('success', "Berhasil menyalin {$sourceSoals->count()} soal ke jadwal ini.");
    }

    public function destroy(BankSoal $soal)
    {
        $jadwalId = $soal->jadwal_ujian_id;
        $soal->delete();
        ActivityLog::record('Bank Soal', "Menghapus soal #{$soal->id} dari jadwal #{$jadwalId}.");

        return redirect()->route('ujian.bank-soal', ['jadwal_ujian_id' => $jadwalId])
            ->with('success', 'Soal berhasil dihapus.');
    }
}
