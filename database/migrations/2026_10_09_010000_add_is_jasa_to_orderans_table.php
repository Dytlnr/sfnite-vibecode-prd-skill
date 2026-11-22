<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orderans', 'is_jasa')) {
            Schema::table('orderans', function (Blueprint $table) {
                $table->boolean('is_jasa')->default(false)->after('status_bayar');
            });
        }

        DB::table('orderans')->where('kode_order', 'like', 'JASA-%')->update(['is_jasa' => true]);

        $orderIdsJasa = DB::table('orderan_details')
            ->join('barangs', 'barangs.id', '=', 'orderan_details.barang_id')
            ->where('barangs.nama_barang', 'Jasa Sablon')
            ->distinct()
            ->pluck('orderan_details.orderan_id');

        if ($orderIdsJasa->isNotEmpty()) {
            DB::table('orderans')->whereIn('id', $orderIdsJasa)->update(['is_jasa' => true]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orderans', 'is_jasa')) {
            Schema::table('orderans', function (Blueprint $table) {
                $table->dropColumn('is_jasa');
            });
        }
    }
};
