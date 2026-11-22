<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KeuanganExport implements FromArray, ShouldAutoSize, WithStyles
{
    public function __construct(private Collection $keuangans, private string $jenis)
    {
    }

    public function array(): array
    {
        $rows = [
            ['LAPORAN KEUANGAN SFNITE INDUSTRIES'],
            ['Jenis laporan: '.ucfirst($this->jenis)],
            [],
            ['Tanggal', 'Keterangan', 'Catatan', 'Sumber', 'Jenis', 'Jumlah (Rp)'],
        ];

        foreach ($this->keuangans as $item) {
            $rows[] = [
                $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '',
                $this->safeText($item->keterangan),
                $this->safeText($item->catatan),
                $this->safeText($item->sumber ? str_replace('_', ' ', $item->sumber) : 'Manual'),
                $item->jenis === 'masuk' ? 'Pemasukan' : 'Pengeluaran',
                (int) $item->jumlah,
            ];
        }

        $totalMasuk = (int) $this->keuangans->where('jenis', 'masuk')->sum('jumlah');
        $totalKeluar = (int) $this->keuangans->where('jenis', 'keluar')->sum('jumlah');
        $rows[] = ['', '', '', '', 'TOTAL PEMASUKAN', $totalMasuk];
        $rows[] = ['', '', '', '', 'TOTAL PENGELUARAN', $totalKeluar];
        $rows[] = ['', '', '', '', 'SALDO BERSIH', $totalMasuk - $totalKeluar];

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();
        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '047857']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getStyle('A2:F2')->getFont()->setItalic(true)->getColor()->setRGB('475569');
        $sheet->getStyle('A4:F4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F172A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getStyle("A".($lastRow - 2).":F{$lastRow}")->getFont()->setBold(true);
        $sheet->getStyle("F5:F{$lastRow}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
        $sheet->freezePane('A5');
        $sheet->setAutoFilter('A4:F'.max(4, $lastRow - 3));

        return [];
    }

    private function safeText(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@]/', $value) ? "'".$value : $value;
    }
}
