<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class RincianItemSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithStyles, WithTitle, WithColumnFormatting
{
    private Collection $colorNames;

    public function __construct(private Collection $orders)
    {
        $allDetails = $orders->flatMap(fn ($order) => $order->details);
        $colorIds = $allDetails->pluck('warna')->filter()
            ->flatMap(fn ($ids) => explode(',', (string) $ids))
            ->filter()->unique()->values();
        $this->colorNames = DB::table('kode_jenis_warna')->whereIn('id', $colorIds)->pluck('nama', 'id');
    }

    public function title(): string
    {
        return 'Rincian Item';
    }

    public function headings(): array
    {
        return [
            'Tanggal Order', 'Kode Order', 'Pelanggan', 'Jenis Pesanan', 'Nama Barang / Jasa',
            'Ukuran', 'Kategori Ukuran', 'Gramasi', 'Cotton', 'Tinta', 'Warna',
            'Jenis dan Varian Tambahan', 'Jumlah', 'Harga Satuan', 'Subtotal Kotor',
            'Diskon Item', 'Subtotal Setelah Diskon',
        ];
    }

    public function collection(): Collection
    {
        return $this->orders->flatMap(function ($order) {
            return $order->details->map(function ($detail) use ($order) {
                $variants = collect($detail->jenis_barang_variants ?? [])
                    ->map(fn ($variant) => ($variant['category_name'] ?? 'Jenis') . ': ' . ($variant['variant_name'] ?? '-'))
                    ->implode('; ');
                $colorIds = array_filter(explode(',', (string) $detail->warna));
                $colors = collect($colorIds)->map(fn ($id) => $this->colorNames->get($id))->filter()->implode(', ');
                $gross = (float) ($detail->subtotal_kotor ?? $detail->subtotal);
                $discount = (float) ($detail->diskon ?? 0);
                $sizeName = $detail->sizeDewasa?->nama ?? $detail->sizeAnak?->nama;
                $sizeType = $detail->sizeDewasa ? 'Dewasa' : ($detail->sizeAnak ? 'Anak' : '');

                return [
                    $order->tanggal,
                    $order->kode_order,
                    $order->nama_pelanggan,
                    $detail->nama_produk ? 'Jasa sablon' : 'Barang',
                    $detail->nama_produk ?: ($detail->barang?->nama_barang ?? 'Barang'),
                    $sizeName,
                    $sizeType,
                    $detail->gramasi?->nama,
                    $detail->cotton?->nama,
                    $detail->tinta?->nama,
                    $colors,
                    $variants,
                    (int) $detail->jumlah,
                    (float) $detail->harga_satuan,
                    $gross,
                    $discount,
                    (float) $detail->subtotal,
                ];
            });
        })->values();
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');
        $sheet->setAutoFilter($sheet->calculateWorksheetDimension());

        return [1 => [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4338CA']],
            'alignment' => ['vertical' => 'center', 'wrapText' => true],
        ]];
    }

    public function columnFormats(): array
    {
        return array_fill_keys(['N', 'O', 'P', 'Q'], '#,##0');
    }
}
