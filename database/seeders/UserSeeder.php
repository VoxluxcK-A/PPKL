<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@pkl.com',
            'password' => Hash::make('superadmin123'),
            'role_id' => 1,
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@pkl.com',
            'password' => Hash::make('admin123'),
            'role_id' => 2,
            'phone' => '081234567891',
            'is_active' => true,
        ]);

        // Additional Admin
        User::create([
            'name' => 'Admin Kedua',
            'email' => 'admin2@pkl.com',
            'password' => Hash::make('admin123'),
            'role_id' => 2,
            'phone' => '081234567892',
            'is_active' => true,
        ]);
    }
}