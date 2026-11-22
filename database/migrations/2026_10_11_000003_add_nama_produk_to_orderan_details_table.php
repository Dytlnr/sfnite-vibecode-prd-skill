<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orderan_details', 'nama_produk')) {
            Schema::table('orderan_details', function (Blueprint $table) {
                $table->string('nama_produk')->nullable()->after('barang_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orderan_details', 'nama_produk')) {
            Schema::table('orderan_details', function (Blueprint $table) {
                $table->dropColumn('nama_produk');
            });
        }
    }
};
