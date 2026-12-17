<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('kode_jenis_barang')->updateOrInsert(
            ['nama' => 'Kain'],
            ['kode' => 'KAIN', 'created_at' => now(), 'updated_at' => now()]
        );
    }

    public function down(): void
    {
        DB::table('kode_jenis_barang')->where('nama', 'Kain')->delete();
    }
};
