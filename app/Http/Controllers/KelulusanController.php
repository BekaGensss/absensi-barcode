<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Kelulusan;
use App\Models\Kelas;
use App\Models\NilaiRapor;
use App\Models\Setting;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KelulusanController extends Controller
{
    public function index(Request $request)
    {
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        $kelasIds = auth()->user()?->getAccessibleKelasIds();
        $kelasList = Kelas::when($kelasIds !== null, fn ($q) => $q->whereIn('id', $kelasIds))
            ->orderBy('nama_kelas')
            ->get();

        $defaultKelas = $kelasList->firstWhere('nama_kelas', 'Kelas XII') ?? $kelasList->first();
        $kelasId = $request->input('kelas_id') ?: $defaultKelas?->id;
        $search = trim((string) $request->input('search', ''));
        $perPageInput = $request->input('per_page', '20');
        $perPage = $perPageInput === 'all' ? 500 : max(5, min(100, (int) $perPageInput));

        $siswas = $kelasId
            ? Siswa::aktif()->where('kelas_id', $kelasId)
                ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama_siswa', 'like', "%{$search}%")->orWhere('nisn', 'like', "%{$search}%")))
                ->orderBy('nama_siswa')
                ->paginate($perPage)
                ->withQueryString()
            : collect();

        $kelulusanMap = ($ta && $kelasId)
            ? Kelulusan::where('tahun_ajaran_id', $ta->id)
                ->whereIn('siswa_id', $siswas instanceof \Illuminate\Pagination\AbstractPaginator ? $siswas->pluck('id') : [])
                ->get()
                ->keyBy('siswa_id')
            : collect();

        $settings = Setting::pluck('value', 'key')->toArray();

        return view('kelulusan.index', compact(
            'ta', 'kelasList', 'kelasId', 'siswas', 'kelulusanMap', 'search', 'perPageInput', 'settings'
        ));
    }

    public function tarikRapor(Request $request)
    {
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        $kelasId = $request->input('kelas_id');
        if (!$ta || !$kelasId) {
            return redirect()->back()->with('error', 'Pilih kelas dan pastikan tahun ajaran aktif tersedia.');
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        $prefix = $settings['skl_nomor_prefix'] ?? '421.5/SKL-SMK';
        $tglLulus = $settings['skl_tanggal_lulus'] ?? now()->toDateString();

        $siswas = Siswa::where('kelas_id', $kelasId)->orderBy('nama_siswa')->get();
        $count = 0;

        foreach ($siswas as $idx => $s) {
            $avg = NilaiRapor::where('tahun_ajaran_id', $ta->id)
                ->where('siswa_id', $s->id)
                ->avg('nilai_akhir');
            $rata = $avg !== null ? round((float) $avg, 2) : 0;
            $status = $rata >= 70 || $rata === 0.0 ? 'lulus' : 'ditunda';

            Kelulusan::updateOrCreate(
                ['tahun_ajaran_id' => $ta->id, 'siswa_id' => $s->id],
                [
                    'nomor_skl' => $prefix . '/' . str_pad((string) ($s->id), 4, '0', STR_PAD_LEFT) . '/' . date('Y'),
                    'nilai_rata_rapor' => $rata,
                    'status' => $status,
                    'tanggal_lulus' => $tglLulus,
                ]
            );
            $count++;
        }

        ActivityLog::record('Kelulusan', "Menarik nilai e-Rapor & sinkronisasi kelulusan {$count} siswa.");

        return redirect()->route('kelulusan.index', ['kelas_id' => $kelasId])
            ->with('success', "Berhasil sinkronisasi data kelulusan & rata-rata rapor untuk {$count} siswa.");
    }

    public function updateSiswa(Request $request, Siswa $siswa)
    {
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        if (!$ta) {
            return redirect()->back()->with('error', 'Tahun ajaran aktif belum diatur.');
        }

        $data = $request->validate([
            'status' => 'required|in:lulus,tidak_lulus,ditunda',
            'nomor_skl' => 'nullable|string|max:100',
            'nilai_rata_rapor' => 'nullable|numeric|min:0|max:100',
            'catatan' => 'nullable|string|max:500',
        ]);

        $settings = Setting::pluck('value', 'key')->toArray();
        $prefix = $settings['skl_nomor_prefix'] ?? '421.5/SKL-SMK';
        $tglLulus = $settings['skl_tanggal_lulus'] ?? now()->toDateString();

        Kelulusan::updateOrCreate(
            ['tahun_ajaran_id' => $ta->id, 'siswa_id' => $siswa->id],
            [
                'status' => $data['status'],
                'nomor_skl' => $data['nomor_skl'] ?: ($prefix . '/' . str_pad((string) $siswa->id, 4, '0', STR_PAD_LEFT) . '/' . date('Y')),
                'nilai_rata_rapor' => $data['nilai_rata_rapor'] ?? 0,
                'tanggal_lulus' => $tglLulus,
                'catatan' => $data['catatan'] ?? null,
            ]
        );

        return redirect()->back()->with('success', "Status kelulusan {$siswa->nama_siswa} berhasil diperbarui.");
    }

    public function luluskanSemua(Request $request)
    {
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        $kelasId = $request->input('kelas_id');
        if (!$ta || !$kelasId) {
            return redirect()->back()->with('error', 'Pilih kelas terlebih dahulu.');
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        $prefix = $settings['skl_nomor_prefix'] ?? '421.5/SKL-SMK';
        $tglLulus = $settings['skl_tanggal_lulus'] ?? now()->toDateString();

        $siswas = Siswa::where('kelas_id', $kelasId)->get();
        foreach ($siswas as $s) {
            $existing = Kelulusan::where('tahun_ajaran_id', $ta->id)->where('siswa_id', $s->id)->first();
            Kelulusan::updateOrCreate(
                ['tahun_ajaran_id' => $ta->id, 'siswa_id' => $s->id],
                [
                    'status' => 'lulus',
                    'nomor_skl' => $existing?->nomor_skl ?: ($prefix . '/' . str_pad((string) $s->id, 4, '0', STR_PAD_LEFT) . '/' . date('Y')),
                    'nilai_rata_rapor' => $existing?->nilai_rata_rapor ?? 0,
                    'tanggal_lulus' => $tglLulus,
                ]
            );
        }

        ActivityLog::record('Kelulusan', "Meluluskan seluruh siswa kelas #{$kelasId}.");

        return redirect()->route('kelulusan.index', ['kelas_id' => $kelasId])
            ->with('success', "Seluruh siswa ({$siswas->count()} anak) berhasil ditetapkan LULUS.");
    }

    public function pengaturanSkl()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('kelulusan.pengaturan-skl', compact('settings'));
    }

    public function updatePengaturanSkl(Request $request)
    {
        $data = $request->validate([
            'npsn_sekolah' => 'nullable|string|max:30',
            'skl_program_keahlian_default' => 'nullable|string|max:150',
            'skl_nomor_prefix' => 'required|string|max:100',
            'skl_tanggal_lulus' => 'required|date',
            'skl_kota' => 'required|string|max:100',
            'skl_judul' => 'required|string|max:200',
            'skl_isi_pembuka' => 'required|string|max:2000',
            'skl_isi_penutup' => 'required|string|max:2000',
            'kelulusan_ucapan_lulus' => 'required|string|max:1000',
            'kelulusan_ucapan_tunda' => 'required|string|max:1000',
        ]);

        $data['kelulusan_pengumuman_dibuka'] = $request->boolean('kelulusan_pengumuman_dibuka') ? '1' : '0';
        $data['kelulusan_blokir_login_alumni'] = $request->boolean('kelulusan_blokir_login_alumni') ? '1' : '0';
        $data['skl_tampilkan_nilai'] = $request->boolean('skl_tampilkan_nilai') ? '1' : '0';

        foreach ($data as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val ?? '']);
        }

        ActivityLog::record('Kelulusan', 'Memperbarui pengaturan SKL & ucapan pengumuman kelulusan.');

        return redirect()->route('kelulusan.pengaturan-skl')->with('success', 'Pengaturan SKL & pengumuman kelulusan berhasil disimpan.');
    }

    public function portalCek(Request $request)
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $isDibuka = ($settings['kelulusan_pengumuman_dibuka'] ?? '1') === '1';
        $portalSiswaId = session('portal_siswa_id');
        $isAdminOrGuru = auth()->check();

        if (!$portalSiswaId && !$isAdminOrGuru) {
            return redirect()->route('siswa.login');
        }

        $siswa = null;
        $kelulusan = null;
        $isModeMurid = (bool) $portalSiswaId;

        if ($portalSiswaId) {
            $siswa = Siswa::with('kelas')->find($portalSiswaId);
            if (!$siswa) {
                session()->forget(['portal_siswa_id', 'portal_siswa_nisn', 'portal_siswa_nama']);
                return redirect()->route('siswa.login');
            }
        } elseif ($isAdminOrGuru) {
            $cari = trim((string) $request->input('cari', ''));
            $kelasIds = auth()->user()?->getAccessibleKelasIds();
            if ($cari !== '') {
                $siswa = Siswa::with('kelas')
                    ->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))
                    ->where(fn ($q) => $q->where('nisn', $cari)->orWhere('nama_siswa', 'like', '%' . $cari . '%'))
                    ->first();
            }
        }

        if ($siswa && ($isDibuka || $isAdminOrGuru)) {
            $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
            $kelulusan = Kelulusan::where('siswa_id', $siswa->id)
                ->when($ta, fn ($q) => $q->where('tahun_ajaran_id', $ta->id))
                ->latest()
                ->first();
        }

        return view('kelulusan.portal-cek', compact('settings', 'isDibuka', 'siswa', 'kelulusan', 'isModeMurid', 'isAdminOrGuru'));
    }

    public function cetakSkl(Request $request, Siswa $siswa)
    {
        $portalSiswaId = session('portal_siswa_id');
        $user = auth()->user();

        $allowedByStudent = $portalSiswaId && ((int) $portalSiswaId === (int) $siswa->id);
        $allowedByStaff = false;

        if ($user && ($user->hasMenuAccess('kelulusan_data') || $user->hasMenuAccess('kelulusan_skl') || $user->role === 'admin')) {
            $kelasIds = $user->getAccessibleKelasIds();
            $isAlumni = $siswa->status_siswa === 'lulus' || $siswa->kelas_id === null;
            $allowedByStaff = ($kelasIds === null) || $isAlumni || in_array((int) $siswa->kelas_id, array_map('intval', $kelasIds), true);
        }

        if (!$allowedByStudent && !$allowedByStaff) {
            if (!$user && !$portalSiswaId) {
                return redirect()->route('siswa.login');
            }
            abort(403, 'Anda tidak memiliki izin mengakses SKL peserta didik ini.');
        }

        $siswa->load('kelas.waliKelas');
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        $kelulusan = Kelulusan::where('siswa_id', $siswa->id)
            ->when($ta, fn ($q) => $q->where('tahun_ajaran_id', $ta->id))
            ->latest()
            ->firstOrFail();

        $rawRapors = NilaiRapor::with('mataPelajaran')
            ->where('siswa_id', $siswa->id)
            ->when($ta, fn ($q) => $q->where('tahun_ajaran_id', $ta->id))
            ->get();

        // Pastikan daftar mata pelajaran bersifat DISTINCT (tidak ganda)
        $rapors = $rawRapors
            ->filter(fn ($r) => $r->mataPelajaran !== null)
            ->groupBy('mata_pelajaran_id')
            ->map(function ($items) {
                $first = $items->first();
                $avgNilai = round((float) $items->avg('nilai_akhir'), 2);
                $predikat = $avgNilai >= 90 ? 'A' : ($avgNilai >= 80 ? 'B' : ($avgNilai >= 70 ? 'C' : 'D'));

                return (object) [
                    'mataPelajaran' => $first->mataPelajaran,
                    'nilai_akhir' => $avgNilai,
                    'predikat' => $predikat,
                ];
            })
            ->sortBy(fn ($r) => $r->mataPelajaran->nama_mapel)
            ->values();

        $settings = Setting::pluck('value', 'key')->toArray();

        $pdf = Pdf::loadView('kelulusan.skl-pdf', compact('siswa', 'ta', 'kelulusan', 'rapors', 'settings'))
            ->setPaper('a4', 'portrait');

        $filename = 'SKL_' . $siswa->nisn . '.pdf';
        if ($request->input('mode') === 'view') {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    public function verifikasiSkl(Kelulusan $kelulusan)
    {
        $kelulusan->load(['siswa.kelas', 'tahunAjaran']);
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('kelulusan.verifikasi-skl', compact('kelulusan', 'settings'));
    }

    public function arsipkanAlumni(Request $request)
    {
        $ta = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
        $kelasId = $request->input('kelas_id');
        if (!$ta || !$kelasId) {
            return redirect()->back()->with('error', 'Pilih kelas yang akan diarsipkan ke Data Alumni.');
        }

        $kelas = Kelas::find($kelasId);
        $tahunLulus = (int) ($request->input('tahun_lulus') ?: ($ta->tahun_selesai ?: date('Y')));

        $lulusIds = Kelulusan::where('tahun_ajaran_id', $ta->id)
            ->where('status', 'lulus')
            ->pluck('siswa_id');

        $siswas = Siswa::where('kelas_id', $kelasId)
            ->where('status_siswa', 'aktif')
            ->whereIn('id', $lulusIds)
            ->get();

        if ($siswas->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada siswa berstatus LULUS di kelas ini yang siap diarsipkan.');
        }

        foreach ($siswas as $s) {
            $s->update([
                'status_siswa' => 'lulus',
                'tahun_lulus' => $tahunLulus,
                'kelas_terakhir' => $kelas?->nama_kelas ?? 'Kelas XII',
                'kelas_id' => null,
            ]);
        }

        ActivityLog::record('Kelulusan', "Mengarsipkan {$siswas->count()} siswa lulusan {$tahunLulus} ke Data Alumni.");

        return redirect()->route('kelulusan.alumni', ['tahun_lulus' => $tahunLulus])
            ->with('success', "{$siswas->count()} siswa lulus berhasil diarsipkan ke Data Alumni Angkatan {$tahunLulus}. Kelas aktif kini bersih untuk tahun ajaran baru.");
    }

    public function alumni(Request $request)
    {
        $tahunList = Siswa::alumni()
            ->whereNotNull('tahun_lulus')
            ->distinct()
            ->orderByDesc('tahun_lulus')
            ->pluck('tahun_lulus');

        $tahunFilter = $request->input('tahun_lulus');
        $search = trim((string) $request->input('search', ''));

        $alumnis = Siswa::alumni()
            ->when($tahunFilter, fn ($q) => $q->where('tahun_lulus', $tahunFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_siswa', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%")
                        ->orWhere('program_keahlian', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('tahun_lulus')
            ->orderBy('nama_siswa')
            ->paginate(20)
            ->withQueryString();

        $kelulusanMap = Kelulusan::whereIn('siswa_id', $alumnis->pluck('id'))
            ->orderByDesc('id')
            ->get()
            ->unique('siswa_id')
            ->keyBy('siswa_id');

        return view('kelulusan.alumni', compact('alumnis', 'tahunList', 'tahunFilter', 'search', 'kelulusanMap'));
    }
}
