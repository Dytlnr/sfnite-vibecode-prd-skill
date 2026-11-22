<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kode_jenis_barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        $defaults = [
            ['LP', 'Lengan Pendek'],
            ['LL', 'Lengan Panjang'],
            ['TN', 'Tunik'],
            ['RG', 'Reglan'],
            ['KB', 'Kombinasi'],
            ['L34', 'Lengan 3/4'],
            ['L78', 'Lengan 7/8'],
        ];
        $now = now();
        $rows = collect($defaults)->map(fn ($item) => [
            'kode' => $item[0], 'nama' => $item[1], 'created_at' => $now, 'updated_at' => $now,
        ])->all();
        DB::table('kode_jenis_barang')->insert($rows);

        if (Schema::hasTable('barangs') && Schema::hasColumn('barangs', 'jenis_kaos')) {
            $knownNames = collect($defaults)->pluck(1)->map(fn ($name) => mb_strtolower($name))->all();
            $customTypes = DB::table('barangs')->whereNotNull('jenis_kaos')->where('jenis_kaos', '!=', 'Jasa')
                ->distinct()->pluck('jenis_kaos')->filter(fn ($name) => !in_array(mb_strtolower($name), $knownNames, true))->values();

            foreach ($customTypes as $index => $name) {
                DB::table('kode_jenis_barang')->insert([
                    'kode' => 'JB' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                    'nama' => $name,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kode_jenis_barang');
    }
};
