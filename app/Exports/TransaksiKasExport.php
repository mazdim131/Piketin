<?php

namespace App\Exports;

use App\Models\TransaksiKasKeluar;
use App\Models\TransaksiKasMasuk;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransaksiKasExport implements FromCollection, WithColumnFormatting, WithColumnWidths, WithHeadings, WithMapping, WithStyles
{
    private int $rowNumber = 0;

    public function collection(): Collection
    {
        $masuk = TransaksiKasMasuk::with(['user', 'TotalKas'])->get()->map(function ($item) {
            $item->jenis = 'masuk';

            return $item;
        });

        $keluar = TransaksiKasKeluar::with(['user', 'TotalKas'])->get()->map(function ($item) {
            $item->jenis = 'keluar';

            return $item;
        });

        return $masuk->concat($keluar)->sortByDesc('created_at')->values();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Username',
            'Note',
            'Transaksi Masuk',
            'Transaksi Keluar',
            'Total Kas',
        ];
    }

    public function map($item): array
    {
        $this->rowNumber++;

        $totalKas = $item->TotalKas->first();

        return [
            $this->rowNumber,
            $item->created_at,
            $item->user?->full_name ?? '-',
            $item->note ?? '-',
            $item->jenis === 'masuk' ? (float) $item->nominal_masuk : null,
            $item->jenis === 'keluar' ? (float) $item->nominal_keluar : null,
            $totalKas ? (float) $totalKas->jumlah_total_kas : null,
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 20,
            'C' => 20,
            'D' => 30,
            'E' => 18,
            'F' => 18,
            'G' => 18,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => 'dd/mm/yyyy hh:mm',
            'E' => '#,##0',
            'F' => '#,##0',
            'G' => '#,##0',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '039855'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
            ],
        ]);

        if ($lastRow > 1) {
            $sheet->getStyle("A2:G{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'D9D9D9'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet->getStyle("A2:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E2:G{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        return [];
    }
}
