<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orderan_details', 'jenis_barang_variants')) {
            Schema::table('orderan_details', function (Blueprint $table) {
                $table->json('jenis_barang_variants')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orderan_details', 'jenis_barang_variants')) {
            Schema::table('orderan_details', function (Blueprint $table) {
                $table->dropColumn('jenis_barang_variants');
            });
        }
    }
};
