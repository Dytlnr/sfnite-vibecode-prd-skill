<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_poin', function (Blueprint $table) {
            $table->unsignedBigInteger('nilai_rupiah')->nullable()->after('poin');
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_poin', function (Blueprint $table) {
            $table->dropColumn('nilai_rupiah');
        });
    }
};
