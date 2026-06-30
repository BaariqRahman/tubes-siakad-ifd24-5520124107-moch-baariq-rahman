<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dosen')->insert([
            [
                'nidn' => '0410078901',
                'nama' => 'Dr. Ahmad Sanusi, M.T.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nidn' => '0422058502',
                'nama' => 'Rina Wijaya, M.Kom.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}