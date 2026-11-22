<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_barang_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('jenis_barang_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('jenis_barang_categories')->cascadeOnDelete();
            $table->string('kode', 20);
            $table->string('nama');
            $table->unsignedBigInteger('harga')->nullable();
            $table->timestamps();
            $table->unique(['category_id', 'kode']);
            $table->unique(['category_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_barang_variants');
        Schema::dropIfExists('jenis_barang_categories');
    }
};
