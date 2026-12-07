<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmer_conversations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('first_farmer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('second_farmer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['first_farmer_id', 'second_farmer_id'],
                'farmer_conversations_unique_pair'
            );

            $table->index('second_farmer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmer_conversations');
    }
};