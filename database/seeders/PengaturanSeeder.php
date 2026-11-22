<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pengaturan::firstOrCreate(
            ['nama_perusahaan' => 'SFINATE INDUSTRIES'],
            [
                'alamat_1' => 'Professional Clothing Maker',
                'alamat_2' => 'Sablon & Konveksi',
                'logo' => '686df0b42de99.jpg',
                'logo_bank' => '686df0b42df75.png',
            ]
        );
    }
}
