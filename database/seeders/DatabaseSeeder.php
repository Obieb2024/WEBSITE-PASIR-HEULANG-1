<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat Akun Admin
        User::create([
            'name' => 'Admin Pasir Heulang',
            'email' => 'admin@pasirheulang.com',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'admin',
        ]);

        // 2. Membuat Akun Owner (Pemilik)
        User::create([
            'name' => 'Owner Pasir Heulang',
            'email' => 'owner@pasirheulang.com',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'owner',
        ]);

        // 3. Membuat Akun Customer (Contoh Pelanggan)
        User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'customer',
        ]);
    }
}
