<?php

namespace Database\Seeders;

use App\Models\Feeder;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $defaultFeeder = Feeder::ensureDefaultFeeder();

        if (! SystemSetting::getValue('default_mobile_accounts_seeded')) {
            if ((float) $defaultFeeder->milliseconds_per_gram === 80.0) {
                $defaultFeeder->update(['milliseconds_per_gram' => 28.22]);
            }

            $admin = User::firstOrCreate(
                ['email' => 'admin@feedsense.test'],
                [
                    'name' => 'FeedSense Administrator',
                    'password' => 'Admin@12345',
                    'role' => 'admin',
                    'is_active' => true,
                    'active_feeder_id' => $defaultFeeder->id,
                    'preferred_portion_g' => 20.0,
                ]
            );
            $admin->feeders()->syncWithoutDetaching([
                $defaultFeeder->id => ['nickname' => $defaultFeeder->name],
            ]);

            $farmer = User::firstOrCreate(
                ['email' => 'farmer@feedsense.test'],
                [
                    'name' => 'Demo Farmer',
                    'password' => 'Farmer@12345',
                    'role' => 'farmer',
                    'is_active' => true,
                    'active_feeder_id' => $defaultFeeder->id,
                    'preferred_portion_g' => 20.0,
                ]
            );
            $farmer->feeders()->syncWithoutDetaching([
                $defaultFeeder->id => ['nickname' => $defaultFeeder->name],
            ]);

            SystemSetting::setValue('default_mobile_accounts_seeded', '1', 'mobile');
        }
    }
}
