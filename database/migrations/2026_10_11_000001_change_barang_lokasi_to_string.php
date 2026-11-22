<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('lokasi')->nullable()->change();
        });
    }

    public function down(): void
    {
        throw new LogicException('Kolom lokasi berisi nama lokasi berupa teks, sehingga tidak aman dikembalikan menjadi integer.');
    }
};
