<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuk';

    protected $fillable = [
        'barang_id',
        'kode_masuk',
        'nama_barang',
        'jenis_penerimaan',
        'jumlah',
        'harga_modal',
        'supplier',
        'tanggal_masuk',
        'keterangan',
        'stok_diterapkan',
    ];

    protected $casts = [
        'stok_diterapkan' => 'boolean',
        'tanggal_masuk' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
