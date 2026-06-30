<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Dummy
        User::create([
            'name' => 'Moch Baariq Admin',
            'email' => 'admin@siakad.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Mahasiswa Dummy
        User::create([
            'name' => 'Moch Baariq Mahasiswa',
            'email' => 'mahasiswa@siakad.com',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);
    }
}