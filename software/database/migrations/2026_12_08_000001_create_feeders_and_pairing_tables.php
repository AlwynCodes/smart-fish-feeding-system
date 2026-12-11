<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeders', function (Blueprint $table) {
            $table->id();
            $table->string('device_id', 64)->unique();
            $table->string('name', 80)->default('Tilapia Pond 1');
            $table->text('passcode_encrypted');
            $table->decimal('milliseconds_per_gram', 8, 2)->default(28.22);
            $table->decimal('default_portion_g', 8, 2)->default(20.00);
            $table->boolean('is_sleeping')->default(false);
            $table->boolean('night_sleep_enabled')->default(false);
            $table->string('night_sleep_start', 5)->default('19:00');
            $table->string('night_sleep_end', 5)->default('06:00');
            $table->timestamps();
        });

        Schema::create('feeder_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('feeder_id')->constrained('feeders')->cascadeOnDelete();
            $table->string('nickname', 80)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'feeder_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('active_feeder_id')->nullable()->constrained('feeders')->nullOnDelete();
            $table->decimal('preferred_portion_g', 8, 2)->default(20.00);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('active_feeder_id');
            $table->dropColumn('preferred_portion_g');
        });

        Schema::dropIfExists('feeder_user');
        Schema::dropIfExists('feeders');
    }
};
