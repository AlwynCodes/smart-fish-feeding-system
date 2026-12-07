<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmer_profiles', function (Blueprint $table) {
            $table->foreignId('featured_pond_id')
                ->nullable()
                ->after('is_public')
                ->constrained('ponds')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('farmer_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('featured_pond_id');
        });
    }
};