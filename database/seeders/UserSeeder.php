<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@resto.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Kasir User
        User::create([
            'name' => 'Kasir',
            'email' => 'kasir@resto.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);
    }
}
