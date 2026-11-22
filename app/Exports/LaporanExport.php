<?php

namespace App\Exports;

use App\Exports\Sheets\RincianItemSheet;
use App\Exports\Sheets\RincianPembayaranSheet;
use App\Exports\Sheets\RingkasanOrderSheet;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanExport implements WithMultipleSheets
{
    public function __construct(private Collection $orders)
    {
    }

    public function sheets(): array
    {
        return [
            new RingkasanOrderSheet($this->orders),
            new RincianItemSheet($this->orders),
            new RincianPembayaranSheet($this->orders),
        ];
    }
}
