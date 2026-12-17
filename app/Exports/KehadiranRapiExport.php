<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KehadiranRapiExport implements FromArray, ShouldAutoSize, WithStyles
{
    private array $data;
    private int $headerRow;
    private int $totalRows;

    public function __construct(array $data, int $headerRow = 5)
    {
        $this->data = $data;
        $this->headerRow = $headerRow;
        $this->totalRows = count($data);
    }

    public function array(): array
    {
        return $this->data;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastCol = 'F';

        // Judul Utama
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '0F172A']],
        ]);

        // Info Kelas & Tanggal
        $sheet->getStyle('A2:A3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '334155']],
        ]);

        // Header Tabel
        $sheet->getStyle("A{$this->headerRow}:{$lastCol}{$this->headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0EA5E9'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension($this->headerRow)->setRowHeight(24);

        // Border seluruh tabel & perataan isi
        if ($this->totalRows >= $this->headerRow) {
            $tableRange = "A{$this->headerRow}:{$lastCol}{$this->totalRows}";
            $sheet->getStyle($tableRange)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CBD5E1'],
                    ],
                ],
            ]);

            $dataStart = $this->headerRow + 1;
            if ($this->totalRows >= $dataStart) {
                $sheet->getStyle("A{$dataStart}:A{$this->totalRows}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("E{$dataStart}:F{$this->totalRows}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }
        }

        return [];
    }
}
