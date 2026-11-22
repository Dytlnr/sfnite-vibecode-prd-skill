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

class RingkasanOrderSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithStyles, WithTitle, WithColumnFormatting
{
    public function __construct(private Collection $orders)
    {
    }

    public function title(): string
    {
        return 'Ringkasan Order';
    }

    public function headings(): array
    {
        return [
            'Tanggal Order', 'Kode Order', 'Nama Pelanggan', 'No. WhatsApp', 'Jenis Pesanan',
            'Ringkasan Barang / Jasa', 'Total Kuantitas', 'Total Sebelum Diskon', 'Total Diskon',
            'Total Order Setelah Diskon', 'DP Awal', 'Pembayaran Lanjutan', 'Total Dibayar',
            'Sisa Tagihan', 'Status Pembayaran', 'Metode Pembayaran', 'Tanggal Selesai',
        ];
    }

    public function collection(): Collection
    {
        return $this->orders->map(function ($order) {
            $details = $order->details;
            $gross = (float) $details->sum(fn ($detail) => (float) ($detail->subtotal_kotor ?? $detail->subtotal));
            $discount = (float) ($order->diskon ?? $details->sum('diskon'));
            $net = max(0, $gross - $discount);
            $initialDp = (float) ($order->dp ?? $details->sum('dp'));
            $followupPayments = (float) $order->pembayaran->sum('jumlah_bayar');
            $balance = (float) $order->sisa_tagihan;
            $totalPaid = max(0, $net - $balance);
            $summary = $details->map(function ($detail) {
                $name = $detail->nama_produk ?: ($detail->barang?->nama_barang ?? 'Barang');
                $size = $detail->sizeDewasa?->nama ?? $detail->sizeAnak?->nama;
                return $name . ' × ' . (int) $detail->jumlah . ($size ? ' (' . $size . ')' : '');
            })->implode('; ');
            $hasService = $details->contains(fn ($detail) => filled($detail->nama_produk));
            $hasGoods = $details->contains(fn ($detail) => blank($detail->nama_produk));
            $orderType = $hasGoods && $hasService ? 'Barang dan jasa sablon' : ($hasService ? 'Jasa sablon' : 'Barang');
            $status = match (strtolower((string) $order->status_bayar)) {
                'lunas', 'sudah' => 'Lunas',
                'piutang' => 'Piutang (belum lunas)',
                default => 'Belum lunas',
            };

            return [
                $order->tanggal,
                $order->kode_order,
                $order->nama_pelanggan,
                $order->no_whatsapp,
                $orderType,
                $summary,
                (int) $details->sum('jumlah'),
                $gross,
                $discount,
                $net,
                $initialDp,
                $followupPayments,
                $totalPaid,
                $balance,
                $status,
                $order->pembayaran->pluck('metode')->filter()->unique()->implode(', '),
                $order->tanggal_selesai,
            ];
        });
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');
        $sheet->setAutoFilter($sheet->calculateWorksheetDimension());

        return [1 => [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '047857']],
            'alignment' => ['vertical' => 'center', 'wrapText' => true],
        ]];
    }

    public function columnFormats(): array
    {
        return array_fill_keys(['H', 'I', 'J', 'K', 'L', 'M', 'N'], '#,##0');
    }
}
