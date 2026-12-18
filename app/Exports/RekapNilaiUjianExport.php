<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapNilaiUjianExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function __construct(private Collection $sesis)
    {
    }

    public function collection(): Collection
    {
        return $this->sesis->values()->map(function ($s, $idx) {
            return [
                $idx + 1,
                $s->peserta?->nomor_peserta ?? '-',
                $s->peserta?->siswa?->nisn ?? '-',
                $s->peserta?->siswa?->nama_siswa ?? '-',
                $s->jadwal?->kelas?->nama_kelas ?? '-',
                $s->jadwal?->mataPelajaran?->nama_mapel ?? '-',
                $s->jadwal?->periode?->nama_periode ?? '-',
                (float) $s->nilai_pg,
                (float) $s->nilai_esai,
                (float) $s->nilai_akhir,
                $s->status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Peserta',
            'NISN',
            'Nama Siswa',
            'Kelas',
            'Mata Pelajaran',
            'Periode Ujian',
            'Nilai PG',
            'Nilai Esai',
            'Nilai Akhir',
            'Status',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
