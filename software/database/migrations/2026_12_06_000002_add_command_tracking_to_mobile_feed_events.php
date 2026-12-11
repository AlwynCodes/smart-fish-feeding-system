<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mobile_feed_events', function (Blueprint $table) {
            $table->uuid('command_id')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('mobile_feed_events', function (Blueprint $table) {
            $table->dropUnique(['command_id']);
            $table->dropColumn('command_id');
        });
    }
};
