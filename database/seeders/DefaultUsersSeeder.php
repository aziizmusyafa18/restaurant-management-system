<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DefaultUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin
        User::updateOrCreate(
            ['email' => 'admin@adminresto.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Create default kasir
        User::updateOrCreate(
            ['email' => 'kasir@cashierman.com'],
            [
                'name' => 'Kasir 1',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
            ]
        );
    }
}
