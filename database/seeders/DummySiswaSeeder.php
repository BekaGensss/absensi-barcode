<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DummySiswaSeeder extends Seeder
{
    public function run(): void
    {
        if (!Storage::disk('public')->exists('qrcodes')) {
            Storage::disk('public')->makeDirectory('qrcodes');
        }

        // Pastikan ada Tahun Ajaran aktif
        $tahunAjaran = TahunAjaran::where('is_active', 1)->first();
        if (!$tahunAjaran) {
            $tahunAjaran = TahunAjaran::first() ?? TahunAjaran::create([
                'tahun_mulai' => 2026,
                'tahun_selesai' => 2027,
                'is_active' => 1,
            ]);
        }

        // Pastikan ada minimal 3 kelas
        $kelasList = Kelas::all();
        if ($kelasList->isEmpty()) {
            foreach (['X IPA 1', 'X IPA 2', 'XI IPS 1'] as $namaKelas) {
                Kelas::create([
                    'nama_kelas' => $namaKelas,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                ]);
            }
            $kelasList = Kelas::all();
        }

        $firstNames = [
            'Ahmad', 'Aisyah', 'Bagas', 'Budi', 'Citra', 'Dewi', 'Dimas', 'Eka', 'Fajar', 'Fitri',
            'Galih', 'Hana', 'Ilham', 'Intan', 'Joko', 'Kartika', 'Lutfi', 'Maya', 'Naufal', 'Putri',
            'Rafi', 'Rina', 'Sandi', 'Siti', 'Tari', 'Umar', 'Vina', 'Wahyu', 'Yusuf', 'Zahra',
        ];
        $lastNames = [
            'Pratama', 'Saputra', 'Wijaya', 'Lestari', 'Kusuma', 'Hidayat', 'Nugroho', 'Rahmawati',
            'Santoso', 'Permata', 'Setiawan', 'Anggraini', 'Ramadhan', 'Maulana', 'Puspita',
        ];

        $today = Carbon::today();
        $statuses = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Alfa'];

        for ($i = 1; $i <= 50; $i++) {
            $nisn = sprintf('2026%06d', $i);
            $nama = $firstNames[($i - 1) % count($firstNames)] . ' ' . $lastNames[(($i * 3) - 1) % count($lastNames)];
            $kelas = $kelasList[($i - 1) % $kelasList->count()];

            $siswa = Siswa::updateOrCreate(
                ['nisn' => $nisn],
                [
                    'nama_siswa' => $nama,
                    'kelas_id' => $kelas->id,
                ]
            );

            $fileName = 'qrcodes/' . $siswa->nisn . '.svg';
            $absensiUrl = url(route('absensi.mandiri', ['nisn' => $siswa->nisn], false));

            QrCode::size(200)
                ->style('round')
                ->margin(1)
                ->format('svg')
                ->generate($absensiUrl, storage_path('app/public/' . $fileName));

            $siswa->qr_code_path = $fileName;
            $siswa->save();

            // Buat data absensi 6 hari terakhir (termasuk hari ini) untuk rekap bulanan yang realistis
            for ($d = 0; $d < 6; $d++) {
                if ($d === 0 && $i > 42) {
                    continue; // Sisakan 8 siswa belum absen hari ini
                }
                $tanggal = $today->copy()->subDays($d);
                $status = $statuses[($i + $d - 1) % count($statuses)];
                Absensi::updateOrCreate(
                    [
                        'siswa_id' => $siswa->id,
                        'tanggal' => $tanggal->toDateString(),
                    ],
                    [
                        'kelas_id' => $kelas->id,
                        'status' => $status,
                        'waktu_absen' => $tanggal->copy()->setTime(7, ($i * 2 + $d * 3) % 45, 0),
                    ]
                );
            }
        }
    }
}
