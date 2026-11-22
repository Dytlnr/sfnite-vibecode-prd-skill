<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['A2' => 'S', 'A4' => 'M', 'A6' => 'L'] as $oldCode => $size) {
            DB::table('kode_size_anak')->where('kode', $oldCode)->update([
                'kode' => $size,
                'nama' => $size,
                'updated_at' => now(),
            ]);
        }

        foreach (['kode_size_dewasa' => ['XXL'], 'kode_size_anak' => ['XL', 'XXL']] as $table => $sizes) {
            foreach ($sizes as $size) {
                if (! DB::table($table)->where('kode', $size)->exists()) {
                    DB::table($table)->insert([
                        'kode' => $size,
                        'nama' => $size,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Keep standardized labels and preserve any size data added after this migration.
    }
};
