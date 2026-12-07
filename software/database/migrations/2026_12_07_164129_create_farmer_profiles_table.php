<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmer_profiles', function (Blueprint $table) {
            $table->id();

            // Each farmer can have only one public profile.
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Public identity
            $table->string('display_name')->nullable();
            $table->string('farm_name')->nullable();
            $table->text('bio')->nullable();

            // Profile images
            $table->string('profile_photo_path')->nullable();
            $table->string('cover_photo_path')->nullable();

            // Publicly displayed general location only.
            $table->string('general_location')->nullable();

            // Aquaculture experience
            $table->unsignedSmallInteger('experience_years')->nullable();

            // Profiles are private until farmers explicitly publish them.
            $table->boolean('is_public')->default(false);

            $table->timestamps();

            $table->index(['is_public', 'display_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmer_profiles');
    }
};
