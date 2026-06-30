<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'npm' => '5520124107',
                'nidn' => '0410078901', // Wali: Dr. Ahmad Sanusi
                'nama' => 'Moch Baariq Rahman',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'npm' => '5520124108',
                'nidn' => '0422058502', // Wali: Rina Wijaya
                'nama' => 'Siti Aminah',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}