<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Database\Seeders\DemoDataSeeder;
use Database\Seeders\PengaturanSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('bismillah'),
            'role' => 'admin',
        ]);

        $this->call([
            PengaturanSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
