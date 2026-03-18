<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@sampah.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'no_hp' => '081234567890',
            'alamat' => 'Kota Ambon'
        ]);

        // Buat Petugas
        User::create([
            'name' => 'Petugas Kebersihan',
            'email' => 'petugas@sampah.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
            'no_hp' => '081234567891',
            'alamat' => 'Kota Ambon'
        ]);

        // Buat Masyarakat
        User::create([
            'name' => 'Masyarakat Umum',
            'email' => 'masyarakat@sampah.com',
            'password' => Hash::make('masyarakat123'),
            'role' => 'masyarakat',
            'no_hp' => '081234567892',
            'alamat' => 'Kota Ambon'
        ]);
    }
}