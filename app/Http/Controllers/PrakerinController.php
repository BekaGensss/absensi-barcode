<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Dudi;
use App\Models\Kelas;
use App\Models\PrakerinJurnal;
use App\Models\PrakerinNilai;
use App\Models\PrakerinPenempatan;
use App\Models\Setting;
use App\Models\Siswa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PrakerinController extends Controller
{
    public function dudiIndex()
    {
        $dudis = Dudi::withCount(['penempatans as aktif_count' => fn ($q) => $q->where('status', 'aktif')])
            ->orderBy('nama_dudi')
            ->get();

        return view('prakerin.dudi', compact('dudis'));
    }

    public function dudiStore(Request $request)
    {
        $data = $request->validate([
            'nama_dudi' => 'required|string|max:200',
            'bidang_usaha' => 'nullable|string|max:150',
            'alamat' => 'nullable|string|max:500',
            'kontak' => 'nullable|string|max:100',
            'pembimbing_dudi' => 'nullable|string|max:150',
            'kuota' => 'required|integer|min:1|max:500',
        ]);
        $data['is_active'] = true;

        $dudi = Dudi::create($data);
        ActivityLog::record('e-Prakerin', "Menambahkan mitra DUDI '{$dudi->nama_dudi}'.");

        return redirect()->route('prakerin.dudi')->with('success', "Mitra DUDI '{$dudi->nama_dudi}' berhasil ditambahkan.");
    }

    public function dudiUpdate(Request $request, Dudi $dudi)
    {
        $data = $request->validate([
            'nama_dudi' => 'required|string|max:200',
            'bidang_usaha' => 'nullable|string|max:150',
            'alamat' => 'nullable|string|max:500',
            'kontak' => 'nullable|string|max:100',
            'pembimbing_dudi' => 'nullable|string|max:150',
            'kuota' => 'required|integer|min:1|max:500',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $dudi->update($data);
        ActivityLog::record('e-Prakerin', "Memperbarui data DUDI '{$dudi->nama_dudi}'.");

        return redirect()->route('prakerin.dudi')->with('success', "Data DUDI '{$dudi->nama_dudi}' berhasil diperbarui.");
    }

    public function dudiDestroy(Dudi $dudi)
    {
        $nama = $dudi->nama_dudi;
        $dudi->delete();
        ActivityLog::record('e-Prakerin', "Menghapus mitra DUDI '{$nama}'.");

        return redirect()->route('prakerin.dudi')->with('success', "Mitra DUDI '{$nama}' berhasil dihapus.");
    }

    public function penempatanIndex(Request $request)
    {
        $user = auth()->user();
        $isGuru = $user && $user->role !== 'admin';
        $scope = $request->input('scope', $isGuru ? 'bimbingan' : 'semua');
        $statusFilter = $request->input('status');
        $kelasFilter = $request->input('kelas_id');

        $penempatans = PrakerinPenempatan::with(['siswa.kelas', 'dudi', 'pembimbing'])
            ->when($scope === 'bimbingan' && $user, fn ($q) => $q->where(fn ($sub) => $sub->where('pembimbing_id', $user->id)->orWhere('status', 'pengajuan')))
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter))
            ->when($kelasFilter, fn ($q) => $q->whereHas('siswa', fn ($sq) => $sq->where('kelas_id', $kelasFilter)))
            ->latest()
            ->get();

        $kelasIds = $user?->getAccessibleKelasIds();
        $siswas = Siswa::with('kelas')->when($kelasIds !== null, fn ($q) => $q->whereIn('kelas_id', $kelasIds))->orderBy('nama_siswa')->get();
        $dudis = Dudi::where('is_active', true)->orderBy('nama_dudi')->get();
        $pembimbings = User::whereIn('role', ['admin', 'wali_kelas', 'guru'])->orderBy('name')->get();
        $kelasList = Kelas::when($kelasIds !== null, fn ($q) => $q->whereIn('id', $kelasIds))->orderBy('nama_kelas')->get();

        return view('prakerin.penempatan', compact(
            'penempatans', 'siswas', 'dudis', 'pembimbings', 'kelasList', 'statusFilter', 'kelasFilter', 'scope', 'isGuru'
        ));
    }

    public function penempatanStore(Request $request)
    {
        $data = $request->validate([
            'siswa_ids' => 'required|array|min:1',
            'siswa_ids.*' => 'exists:siswa,id',
            'dudi_id' => 'required|exists:dudis,id',
            'pembimbing_id' => 'nullable|exists:users,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'catatan' => 'nullable|string|max:500',
        ]);

        $count = 0;
        foreach (array_unique($data['siswa_ids']) as $siswaId) {
            PrakerinPenempatan::create([
                'siswa_id' => $siswaId,
                'dudi_id' => $data['dudi_id'],
                'pembimbing_id' => $data['pembimbing_id'] ?? auth()->id(),
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'status' => 'aktif',
                'catatan' => $data['catatan'] ?? null,
            ]);
            $count++;
        }

        ActivityLog::record('e-Prakerin', "Menempatkan {$count} siswa ke DUDI #{$data['dudi_id']}.");

        return redirect()->route('prakerin.penempatan')->with('success', "{$count} siswa berhasil ditempatkan ke PKL.");
    }

    public function penempatanUpdateStatus(Request $request, PrakerinPenempatan $penempatan)
    {
        $data = $request->validate([
            'status' => 'required|in:pengajuan,aktif,selesai,ditolak,dibatalkan',
        ]);
        if ($data['status'] === 'aktif' && !$penempatan->pembimbing_id) {
            $data['pembimbing_id'] = auth()->id();
        }
        $penempatan->update($data);

        return redirect()->route('prakerin.penempatan')->with('success', 'Status penempatan PKL diperbarui.');
    }

    public function penempatanDestroy(PrakerinPenempatan $penempatan)
    {
        $penempatan->delete();
        return redirect()->route('prakerin.penempatan')->with('success', 'Data penempatan PKL berhasil dihapus.');
    }

    public function cetakSuratPengantar(PrakerinPenempatan $penempatan)
    {
        $penempatan->load(['siswa.kelas', 'dudi', 'pembimbing']);
        $settings = Setting::pluck('value', 'key')->toArray();

        $pdf = Pdf::loadView('prakerin.surat-pengantar-pdf', compact('penempatan', 'settings'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Surat_Pengantar_PKL_' . ($penempatan->siswa?->nisn ?? $penempatan->id) . '.pdf');
    }

    public function pengaturanSurat()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('prakerin.pengaturan-surat', compact('settings'));
    }

    public function updatePengaturanSurat(Request $request)
    {
        $data = $request->validate([
            'surat_pkl_kop_atas' => 'nullable|string|max:200',
            'surat_pkl_kop_nama' => 'required|string|max:200',
            'surat_pkl_kop_sub' => 'nullable|string|max:300',
            'surat_pkl_kota' => 'nullable|string|max:100',
            'surat_pkl_nomor_prefix' => 'nullable|string|max:100',
            'surat_pkl_lampiran' => 'nullable|string|max:100',
            'surat_pkl_perihal' => 'required|string|max:250',
            'surat_pkl_pembuka' => 'required|string|max:3000',
            'surat_pkl_penutup' => 'required|string|max:3000',
            'surat_pkl_jabatan_ttd' => 'nullable|string|max:150',
            'surat_pkl_nama_ttd' => 'nullable|string|max:150',
            'surat_pkl_nip_ttd' => 'nullable|string|max:100',
            'surat_pkl_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->boolean('hapus_logo')) {
            $old = Setting::where('key', 'surat_pkl_logo')->value('value');
            if ($old && file_exists(public_path($old))) {
                @unlink(public_path($old));
            }
            Setting::where('key', 'surat_pkl_logo')->delete();
        } elseif ($request->hasFile('surat_pkl_logo')) {
            $dir = public_path('uploads/surat');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file = $request->file('surat_pkl_logo');
            $filename = 'logo_surat_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            Setting::updateOrCreate(['key' => 'surat_pkl_logo'], ['value' => 'uploads/surat/' . $filename]);
        }

        unset($data['surat_pkl_logo']);
        foreach ($data as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val ?? '']);
        }

        ActivityLog::record('e-Prakerin', 'Memperbarui pengaturan template Surat Pengantar PKL.');

        return redirect()->route('prakerin.pengaturan-surat')->with('success', 'Pengaturan Surat PKL berhasil disimpan.');
    }

    public function jurnalIndex(Request $request)
    {
        $user = auth()->user();
        $isGuru = $user && $user->role !== 'admin';
        $scope = $request->input('scope', $isGuru ? 'bimbingan' : 'semua');
        $statusFilter = $request->input('status');
        $penempatanId = $request->input('penempatan_id');

        $baseQuery = PrakerinJurnal::with(['penempatan.siswa.kelas', 'penempatan.dudi'])
            ->when($scope === 'bimbingan' && $user, fn ($q) => $q->whereHas('penempatan', fn ($pq) => $pq->where('pembimbing_id', $user->id)))
            ->when($penempatanId, fn ($q) => $q->where('penempatan_id', $penempatanId));

        $menungguCount = (clone $baseQuery)->where('status_verifikasi', 'menunggu')->count();

        $jurnals = (clone $baseQuery)
            ->when($statusFilter, fn ($q) => $q->where('status_verifikasi', $statusFilter))
            ->orderByDesc('tanggal')
            ->latest()
            ->get();

        $penempatans = PrakerinPenempatan::with(['siswa.kelas', 'dudi'])
            ->when($scope === 'bimbingan' && $user, fn ($q) => $q->where('pembimbing_id', $user->id))
            ->orderByDesc('id')
            ->get();

        return view('prakerin.jurnal', compact('jurnals', 'penempatans', 'statusFilter', 'penempatanId', 'scope', 'isGuru', 'menungguCount'));
    }

    public function jurnalVerifikasi(Request $request, PrakerinJurnal $jurnal)
    {
        $data = $request->validate([
            'status_verifikasi' => 'required|in:disetujui,revisi',
            'catatan_pembimbing' => 'nullable|string|max:500',
        ]);

        $jurnal->update($data);
        ActivityLog::record('e-Prakerin', "Verifikasi jurnal #{$jurnal->id}: {$data['status_verifikasi']}.");

        return redirect()->back()->with('success', 'Status verifikasi jurnal PKL berhasil disimpan.');
    }

    public function jurnalAccSemua(Request $request)
    {
        $user = auth()->user();
        $isGuru = $user && $user->role !== 'admin';
        $scope = $request->input('scope', $isGuru ? 'bimbingan' : 'semua');
        $penempatanId = $request->input('penempatan_id');

        $query = PrakerinJurnal::where('status_verifikasi', 'menunggu')
            ->when($scope === 'bimbingan' && $user, fn ($q) => $q->whereHas('penempatan', fn ($pq) => $pq->where('pembimbing_id', $user->id)))
            ->when($penempatanId, fn ($q) => $q->where('penempatan_id', $penempatanId));

        $updated = $query->update(['status_verifikasi' => 'disetujui']);
        ActivityLog::record('e-Prakerin', "ACC massal {$updated} jurnal PKL.");

        return redirect()->back()->with('success', "{$updated} jurnal berstatus Menunggu berhasil di-ACC sekaligus.");
    }

    public function nilaiIndex(Request $request)
    {
        $user = auth()->user();
        $isGuru = $user && $user->role !== 'admin';
        $scope = $request->input('scope', $isGuru ? 'bimbingan' : 'semua');

        $penempatans = PrakerinPenempatan::with(['siswa.kelas', 'dudi', 'pembimbing', 'nilai'])
            ->whereIn('status', ['aktif', 'selesai'])
            ->when($scope === 'bimbingan' && $user, fn ($q) => $q->where('pembimbing_id', $user->id))
            ->latest()
            ->get();

        return view('prakerin.nilai', compact('penempatans', 'scope', 'isGuru'));
    }

    public function nilaiSimpan(Request $request, PrakerinPenempatan $penempatan)
    {
        $data = $request->validate([
            'nilai_sikap' => 'required|numeric|min:0|max:100',
            'nilai_kompetensi' => 'required|numeric|min:0|max:100',
            'nilai_laporan' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string|max:500',
        ]);

        $akhir = round(($data['nilai_sikap'] * 0.30) + ($data['nilai_kompetensi'] * 0.50) + ($data['nilai_laporan'] * 0.20), 2);
        $predikat = match (true) {
            $akhir >= 90 => 'A',
            $akhir >= 80 => 'B',
            $akhir >= 70 => 'C',
            default => 'D',
        };

        $nomor = 'PKL/' . date('Y') . '/' . str_pad((string) $penempatan->id, 4, '0', STR_PAD_LEFT);

        PrakerinNilai::updateOrCreate(
            ['penempatan_id' => $penempatan->id],
            [
                'nilai_sikap' => $data['nilai_sikap'],
                'nilai_kompetensi' => $data['nilai_kompetensi'],
                'nilai_laporan' => $data['nilai_laporan'],
                'nilai_akhir' => $akhir,
                'predikat' => $predikat,
                'catatan' => $data['catatan'] ?? null,
                'nomor_sertifikat' => $nomor,
                'tanggal_sertifikat' => now()->toDateString(),
            ]
        );

        $penempatan->update(['status' => 'selesai']);
        ActivityLog::record('e-Prakerin', "Menyimpan nilai PKL penempatan #{$penempatan->id} (Akhir: {$akhir}).");

        return redirect()->route('prakerin.nilai')->with('success', 'Nilai PKL berhasil disimpan dan sertifikat siap dicetak.');
    }

    public function cetakSertifikat(PrakerinPenempatan $penempatan)
    {
        $penempatan->load(['siswa.kelas', 'dudi', 'pembimbing', 'nilai']);
        $settings = Setting::pluck('value', 'key')->toArray();

        $pdf = Pdf::loadView('prakerin.sertifikat-pdf', compact('penempatan', 'settings'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Sertifikat_PKL_' . ($penempatan->siswa?->nisn ?? $penempatan->id) . '.pdf');
    }

    public function verifikasiSertifikat(PrakerinPenempatan $penempatan)
    {
        $penempatan->load(['siswa.kelas', 'dudi', 'pembimbing', 'nilai']);
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('prakerin.verifikasi-sertifikat', compact('penempatan', 'settings'));
    }

    public function pengaturanSertifikat()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('prakerin.pengaturan-sertifikat', compact('settings'));
    }

    public function updatePengaturanSertifikat(Request $request)
    {
        $data = $request->validate([
            'sertifikat_motif' => 'required|in:batik_emas,batik_emerald,eksklusif_royal,royal_gold,sky_modern,emerald_batik,crimson_prestasi,indigo_tech,minimal_slate',
            'sertifikat_instansi' => 'required|string|max:200',
            'sertifikat_judul' => 'required|string|max:200',
            'sertifikat_subjudul' => 'nullable|string|max:300',
            'sertifikat_pembuka' => 'nullable|string|max:150',
            'sertifikat_keterangan' => 'required|string|max:1000',
            'sertifikat_kota' => 'nullable|string|max:100',
            'sertifikat_tampil_nilai' => 'nullable|boolean',
            'sertifikat_jabatan_kepsek' => 'nullable|string|max:150',
            'sertifikat_nama_kepsek' => 'nullable|string|max:150',
            'sertifikat_nip_kepsek' => 'nullable|string|max:100',
            'sertifikat_jabatan_pembimbing' => 'nullable|string|max:150',
            'sertifikat_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'sertifikat_ttd_kepsek' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'sertifikat_ttd_canvas' => 'nullable|string',
        ]);

        if ($request->boolean('hapus_logo')) {
            $old = Setting::where('key', 'sertifikat_logo')->value('value');
            if ($old && file_exists(public_path($old))) {
                @unlink(public_path($old));
            }
            Setting::where('key', 'sertifikat_logo')->delete();
        } elseif ($request->hasFile('sertifikat_logo')) {
            $dir = public_path('uploads/sertifikat');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file = $request->file('sertifikat_logo');
            $filename = 'logo_sertifikat_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            Setting::updateOrCreate(['key' => 'sertifikat_logo'], ['value' => 'uploads/sertifikat/' . $filename]);
        }

        if ($request->boolean('hapus_ttd_kepsek')) {
            $oldTtd = Setting::where('key', 'sertifikat_ttd_kepsek')->value('value');
            if ($oldTtd && file_exists(public_path($oldTtd))) {
                @unlink(public_path($oldTtd));
            }
            Setting::where('key', 'sertifikat_ttd_kepsek')->delete();
        } elseif ($request->hasFile('sertifikat_ttd_kepsek')) {
            $dir = public_path('uploads/ttd');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file = $request->file('sertifikat_ttd_kepsek');
            $filename = 'ttd_kepsek_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            Setting::updateOrCreate(['key' => 'sertifikat_ttd_kepsek'], ['value' => 'uploads/ttd/' . $filename]);
        } elseif (!empty($request->sertifikat_ttd_canvas) && str_starts_with($request->sertifikat_ttd_canvas, 'data:image/png;base64,')) {
            $dir = public_path('uploads/ttd');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $pngData = base64_decode(substr($request->sertifikat_ttd_canvas, strlen('data:image/png;base64,')));
            if ($pngData !== false) {
                $filename = 'ttd_kepsek_' . time() . '.png';
                file_put_contents($dir . '/' . $filename, $pngData);
                Setting::updateOrCreate(['key' => 'sertifikat_ttd_kepsek'], ['value' => 'uploads/ttd/' . $filename]);
            }
        }

        $data['sertifikat_tampil_nilai'] = $request->boolean('sertifikat_tampil_nilai') ? '1' : '0';
        unset($data['sertifikat_logo'], $data['sertifikat_ttd_kepsek'], $data['sertifikat_ttd_canvas']);

        foreach ($data as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val ?? '']);
        }

        ActivityLog::record('e-Prakerin', "Memperbarui pengaturan Sertifikat Sekolah (Motif: {$data['sertifikat_motif']}).");

        return redirect()->route('prakerin.pengaturan-sertifikat')->with('success', 'Pengaturan Sertifikat Sekolah berhasil disimpan.');
    }

    public function portalSiswa(Request $request)
    {
        $nisn = trim((string) $request->input('nisn', ''));
        $siswa = null;
        $penempatan = null;
        $dudis = Dudi::where('is_active', true)->orderBy('nama_dudi')->get();

        if ($nisn !== '') {
            $siswa = Siswa::with('kelas')
                ->where('nisn', $nisn)
                ->orWhere('nama_siswa', 'like', '%' . $nisn . '%')
                ->first();
            if ($siswa) {
                $penempatan = PrakerinPenempatan::with(['dudi', 'pembimbing', 'jurnals', 'nilai'])
                    ->where('siswa_id', $siswa->id)
                    ->whereIn('status', ['pengajuan', 'aktif', 'selesai', 'ditolak'])
                    ->latest()
                    ->first();
            }
        }

        return view('prakerin.portal-siswa', compact('nisn', 'siswa', 'penempatan', 'dudis'));
    }

    public function portalAjukanPenempatan(Request $request)
    {
        $data = $request->validate([
            'nisn' => 'required|string',
            'dudi_id' => 'nullable|exists:dudis,id',
            'nama_dudi_baru' => 'nullable|string|max:200',
            'bidang_usaha_baru' => 'nullable|string|max:150',
            'alamat_dudi_baru' => 'nullable|string|max:500',
            'kontak_dudi_baru' => 'nullable|string|max:100',
            'pembimbing_dudi_baru' => 'nullable|string|max:150',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'catatan' => 'nullable|string|max:500',
        ]);

        $siswa = Siswa::where('nisn', trim($data['nisn']))->firstOrFail();

        $dudiId = $data['dudi_id'] ?? null;
        if (!$dudiId) {
            if (empty(trim((string) ($data['nama_dudi_baru'] ?? '')))) {
                return redirect()->back()->withInput()->with('error', 'Pilih mitra DUDI yang tersedia atau isi Nama PT / Instansi baru.');
            }
            $dudi = Dudi::create([
                'nama_dudi' => trim($data['nama_dudi_baru']),
                'bidang_usaha' => $data['bidang_usaha_baru'] ?? null,
                'alamat' => $data['alamat_dudi_baru'] ?? null,
                'kontak' => $data['kontak_dudi_baru'] ?? null,
                'pembimbing_dudi' => $data['pembimbing_dudi_baru'] ?? null,
                'kuota' => 10,
                'is_active' => true,
            ]);
            $dudiId = $dudi->id;
        }

        PrakerinPenempatan::create([
            'siswa_id' => $siswa->id,
            'dudi_id' => $dudiId,
            'pembimbing_id' => null,
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'status' => 'pengajuan',
            'catatan' => $data['catatan'] ?? 'Pengajuan mandiri oleh siswa',
        ]);

        return redirect()->route('prakerin.siswa.portal', ['nisn' => $siswa->nisn])
            ->with('success', 'Pengajuan tempat PKL & Surat Pengantar berhasil dikirim! Tunggu persetujuan Guru Pembimbing / Admin.');
    }

    public function portalSimpanJurnal(Request $request)
    {
        $data = $request->validate([
            'nisn' => 'required|string',
            'penempatan_id' => 'required|exists:prakerin_penempatans,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_pulang' => 'nullable|date_format:H:i',
            'kegiatan' => 'required|string|max:2000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        $siswa = Siswa::where('nisn', trim($data['nisn']))->firstOrFail();
        $penempatan = PrakerinPenempatan::where('id', $data['penempatan_id'])
            ->where('siswa_id', $siswa->id)
            ->firstOrFail();

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $dir = public_path('uploads/prakerin_jurnal');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $file = $request->file('foto');
            $filename = 'jurnal_' . $siswa->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $fotoPath = 'uploads/prakerin_jurnal/' . $filename;
        }

        PrakerinJurnal::create([
            'penempatan_id' => $penempatan->id,
            'tanggal' => $data['tanggal'],
            'jam_masuk' => $data['jam_masuk'] ?? null,
            'jam_pulang' => $data['jam_pulang'] ?? null,
            'kegiatan' => $data['kegiatan'],
            'foto' => $fotoPath,
            'status_verifikasi' => 'menunggu',
        ]);

        return redirect()->route('prakerin.siswa.portal', ['nisn' => $siswa->nisn])
            ->with('success', 'Absen & jurnal harian PKL berhasil dikirim dan menunggu ACC pembimbing.');
    }
}
