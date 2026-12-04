<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@feedsense.test'],
            [
                'name' => 'FeedSense Administrator',
                'password' => 'Admin@12345',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'farmer@feedsense.test'],
            [
                'name' => 'Demo Farmer',
                'password' => 'Farmer@12345',
                'role' => 'farmer',
                'is_active' => true,
            ]
        );
    }
}
