<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // <--- BARIS INI WAJIB ADA

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Langsung eksekusi pembuatannya
        User::create([
            'name' => 'Admin Granthika',
            'email' => 'admin@granthika.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Granthika',
            'email' => 'petugas@granthika.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
        ]);
    }
}