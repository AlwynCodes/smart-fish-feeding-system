
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ponds', function (Blueprint $table) {
            $table->id();

            $table->foreignId('farmer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('pond_name');
            $table->string('location')->nullable();
            $table->string('fish_species')->nullable();

            $table->decimal('size', 10, 2)->nullable();
            $table->string('size_unit', 20)->default('sqm');

            $table->unsignedInteger('stocking_capacity')->nullable();

            $table->text('description')->nullable();

            $table->enum('status', [
                'active',
                'inactive',
                'maintenance'
            ])->default('active');

            $table->timestamps();

            $table->unique(['farmer_id', 'pond_name']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ponds');
    }
};
