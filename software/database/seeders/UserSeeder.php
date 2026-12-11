<?php

namespace Database\Seeders;

use App\Models\Feeder;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $defaultFeeder = Feeder::ensureDefaultFeeder();

        $admin = User::updateOrCreate(
            ['email' => 'admin@feedsense.test'],
            [
                'name' => 'FeedSense Administrator',
                'password' => 'Admin@12345',
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $demoUser = User::updateOrCreate(
            ['email' => 'user@feedsense.test'],
            [
                'name' => 'Demo User',
                'password' => 'User@12345',
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if ($demoUser->feeders()->count() === 0) {
            $demoUser->feeders()->syncWithoutDetaching([
                $defaultFeeder->id => ['nickname' => $defaultFeeder->name],
            ]);
            $demoUser->update(['active_feeder_id' => $defaultFeeder->id]);
        }

        if ($admin->feeders()->count() === 0) {
            $admin->feeders()->syncWithoutDetaching([
                $defaultFeeder->id => ['nickname' => $defaultFeeder->name],
            ]);
            $admin->update(['active_feeder_id' => $defaultFeeder->id]);
        }
    }
}
