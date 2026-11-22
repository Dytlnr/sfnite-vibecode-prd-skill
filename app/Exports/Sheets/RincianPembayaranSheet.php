<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class RincianPembayaranSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithStyles, WithTitle, WithColumnFormatting
{
    public function __construct(private Collection $orders)
    {
    }

    public function title(): string
    {
        return 'Rincian Pembayaran';
    }

    public function headings(): array
    {
        return ['Tanggal Pembayaran', 'Kode Order', 'No. Nota', 'Pelanggan', 'Jenis Pembayaran', 'Metode', 'Jumlah Dibayar', 'Jatuh Tempo', 'Keterangan'];
    }

    public function collection(): Collection
    {
        return $this->orders->flatMap(function ($order) {
            return $order->pembayaran->map(fn ($payment) => [
                $payment->tanggal_pembayaran,
                $order->kode_order,
                $payment->no_nota,
                $order->nama_pelanggan,
                ucfirst((string) ($payment->jenis_pembayaran ?? 'pembayaran')),
                strtoupper((string) $payment->metode),
                (float) $payment->jumlah_bayar,
                $payment->jatuh_tempo,
                $payment->keterangan,
            ]);
        })->values();
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');
        $sheet->setAutoFilter($sheet->calculateWorksheetDimension());

        return [1 => [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'B45309']],
            'alignment' => ['vertical' => 'center', 'wrapText' => true],
        ]];
    }

    public function columnFormats(): array
    {
        return ['G' => '#,##0'];
    }
}
