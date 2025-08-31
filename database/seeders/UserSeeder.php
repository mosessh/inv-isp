<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@dev.local'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'), // change later in .env
            ]
        );

        // Manager user
        User::updateOrCreate(
            ['email' => 'manager@dev.local'],
            [
                'name' => 'Manager User',
                'password' => Hash::make('password'),
            ]
        );

        // Staff user
        User::updateOrCreate(
            ['email' => 'staff@dev.local'],
            [
                'name' => 'Staff User',
                'password' => Hash::make('password'),
            ]
        );
    }
}
