<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kode_jenis_cotton', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        DB::table('kode_jenis_cotton')->insert([
            'kode' => 'COT1',
            'nama' => 'Cotton Combed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!Schema::hasColumn('orderan_details', 'kd_cotton')) {
            Schema::table('orderan_details', function (Blueprint $table) {
                $table->unsignedBigInteger('kd_cotton')->nullable()->after('kd_gramasi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orderan_details', 'kd_cotton')) {
            Schema::table('orderan_details', function (Blueprint $table) {
                $table->dropColumn('kd_cotton');
            });
        }

        Schema::dropIfExists('kode_jenis_cotton');
    }
};
