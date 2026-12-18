<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\PeriodeUjian;
use App\Models\PesertaUjian;
use App\Models\RuangUjian;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class UjianPeriodeController extends Controller
{
    public function index()
    {
        $periodes = PeriodeUjian::with('tahunAjaran')->withCount(['jadwals', 'pesertas'])->latest()->get();
        $ruangs = RuangUjian::orderBy('kode_ruang')->get();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('tahun_mulai')->get();
        $periodeAktif = PeriodeUjian::where('is_active', true)->first();

        return view('ujian.periode-ruang', compact('periodes', 'ruangs', 'tahunAjarans', 'periodeAktif'));
    }

    public function storePeriode(Request $request)
    {
        $data = $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'nama_periode' => 'required|string|max:150',
            'jenis' => 'required|string|max:50',
            'jenis_custom' => 'nullable|string|max:50',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'is_active' => 'nullable|boolean',
        ]);

        $jenisFinal = $data['jenis'] === '__custom__'
            ? trim((string) ($data['jenis_custom'] ?? 'Ujian'))
            : trim($data['jenis']);
        if ($jenisFinal === '') {
            $jenisFinal = 'Ujian';
        }

        $activate = $request->boolean('is_active');
        if ($activate) {
            PeriodeUjian::query()->update(['is_active' => false]);
        }

        $periode = PeriodeUjian::create([
            'tahun_ajaran_id' => $data['tahun_ajaran_id'],
            'nama_periode' => $data['nama_periode'],
            'jenis' => $jenisFinal,
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'is_active' => $activate,
        ]);

        ActivityLog::record('Periode Ujian', "Membuat periode ujian {$periode->nama_periode} ({$periode->jenis}).");

        return redirect()->route('ujian.periode-ruang')->with('success', "Periode ujian {$periode->nama_periode} berhasil ditambahkan.");
    }

    public function activatePeriode(PeriodeUjian $periode)
    {
        PeriodeUjian::query()->update(['is_active' => false]);
        $periode->update(['is_active' => true]);

        ActivityLog::record('Periode Ujian', "Mengaktifkan periode ujian {$periode->nama_periode}.");

        return redirect()->route('ujian.periode-ruang')->with('success', "Periode {$periode->nama_periode} sekarang aktif.");
    }

    public function destroyPeriode(PeriodeUjian $periode)
    {
        $nama = $periode->nama_periode;
        $periode->delete();
        ActivityLog::record('Periode Ujian', "Menghapus periode ujian {$nama}.");

        return redirect()->route('ujian.periode-ruang')->with('success', "Periode ujian {$nama} berhasil dihapus.");
    }

    public function storeRuang(Request $request)
    {
        $data = $request->validate([
            'kode_ruang' => 'required|string|max:30|unique:ruang_ujians,kode_ruang',
            'nama_ruang' => 'required|string|max:120',
            'kapasitas' => 'required|integer|min:1|max:200',
        ]);

        $ruang = RuangUjian::create($data);
        ActivityLog::record('Ruang Ujian', "Menambahkan ruang ujian {$ruang->kode_ruang} - {$ruang->nama_ruang}.");

        return redirect()->route('ujian.periode-ruang')->with('success', "Ruang ujian {$ruang->nama_ruang} berhasil ditambahkan.");
    }

    public function destroyRuang(RuangUjian $ruang)
    {
        $nama = $ruang->nama_ruang;
        $ruang->delete();
        ActivityLog::record('Ruang Ujian', "Menghapus ruang ujian {$nama}.");

        return redirect()->route('ujian.periode-ruang')->with('success', "Ruang ujian {$nama} berhasil dihapus.");
    }

    public function generatePeserta(PeriodeUjian $periode)
    {
        $ruangs = RuangUjian::orderBy('kode_ruang')->get();
        if ($ruangs->isEmpty()) {
            return redirect()->back()->with('error', 'Tambahkan minimal 1 Ruang Ujian terlebih dahulu sebelum generate peserta.');
        }

        $siswas = Siswa::with('kelas')->orderBy('kelas_id')->orderBy('nama_siswa')->get();
        if ($siswas->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada data siswa untuk digenerate.');
        }

        $existingCount = PesertaUjian::where('periode_ujian_id', $periode->id)->count();
        $seq = $existingCount + 1;
        $tahun = date('Y', strtotime((string) $periode->tanggal_mulai));

        // Hitung pemakaian kursi per ruang saat ini
        $ruangUsage = [];
        foreach ($ruangs as $r) {
            $ruangUsage[$r->id] = PesertaUjian::where('periode_ujian_id', $periode->id)
                ->where('ruang_ujian_id', $r->id)
                ->count();
        }

        $created = 0;
        foreach ($siswas as $siswa) {
            $already = PesertaUjian::where('periode_ujian_id', $periode->id)
                ->where('siswa_id', $siswa->id)
                ->exists();
            if ($already) {
                continue;
            }

            // Cari ruang yang masih punya kursi kosong; jika semua penuh, bagi merata ke ruang pertama
            $targetRuang = $ruangs->first(fn($r) => ($ruangUsage[$r->id] ?? 0) < $r->kapasitas) ?? $ruangs->first();
            $kursi = ($ruangUsage[$targetRuang->id] ?? 0) + 1;
            $ruangUsage[$targetRuang->id] = $kursi;

            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $periode->jenis) ?: 'UJN', 0, 8));
            $nomor = sprintf('%s-%s-%04d', $prefix, $tahun, $seq++);

            PesertaUjian::create([
                'periode_ujian_id' => $periode->id,
                'siswa_id' => $siswa->id,
                'ruang_ujian_id' => $targetRuang->id,
                'nomor_peserta' => $nomor,
                'nomor_kursi' => $kursi,
                'is_eligible' => true,
            ]);
            $created++;
        }

        ActivityLog::record('Generate Peserta', "Generate {$created} peserta ujian untuk {$periode->nama_periode}.");

        return redirect()->route('ujian.periode-ruang')->with('success', "Berhasil generate {$created} peserta baru untuk {$periode->nama_periode}.");
    }
}
