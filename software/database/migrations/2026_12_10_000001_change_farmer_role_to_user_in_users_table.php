<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'farmer', 'user') NOT NULL DEFAULT 'user'");
            DB::table('users')->where('role', 'farmer')->update(['role' => 'user']);
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'user') NOT NULL DEFAULT 'user'");
        } else {
            DB::table('users')->where('role', 'farmer')->update(['role' => 'user']);
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'farmer', 'user') NOT NULL DEFAULT 'farmer'");
            DB::table('users')->where('role', 'user')->update(['role' => 'farmer']);
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'farmer') NOT NULL DEFAULT 'farmer'");
        } else {
            DB::table('users')->where('role', 'user')->update(['role' => 'farmer']);
        }
    }
};
