<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil UserSeeder untuk mengisi akun dummy
        $this->call([
            UserSeeder::class,
            DosenSeeder::class,      // Harus duluan
            MahasiswaSeeder::class,  // Membutuhkan data dari DosenSeeder
        ]);
    }
}