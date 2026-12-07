<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('farmer_follows', function (Blueprint $table) {
            $table->id();

            // The farmer who initiates the follow.
            $table->foreignId('follower_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // The farmer being followed.
            $table->foreignId('followed_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            // Prevent duplicate follow relationships.
            $table->unique(
                ['follower_id', 'followed_id'],
                'farmer_follows_unique_pair'
            );

            // Optimize queries for retrieving followers.
            $table->index(
                'followed_id',
                'farmer_follows_followed_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmer_follows');
    }
};
