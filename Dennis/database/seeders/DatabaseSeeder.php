<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@hotelxyz.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+6281234567890',
        ]);

        // Create default staff user
        User::create([
            'name' => 'Staff',
            'email' => 'staff@hotelxyz.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'phone' => '+6281234567891',
        ]);

        // Create sample guest user
        User::create([
            'name' => 'Guest User',
            'email' => 'guest@hotelxyz.com',
            'password' => Hash::make('password'),
            'role' => 'guest',
            'phone' => '+6281234567892',
        ]);
    }
}

