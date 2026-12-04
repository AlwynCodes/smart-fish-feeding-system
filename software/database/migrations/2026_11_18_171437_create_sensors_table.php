<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensors', function (Blueprint $table) {
            $table->id();

            // Pond assigned to this sensor
            $table->foreignId('pond_id')
                ->constrained('ponds')
                ->restrictOnDelete();

            // Unique sensor identification code
            $table->string('sensor_code')->unique();

            // Supported sensor types
            $table->enum('sensor_type', [
                'dissolved_oxygen',
                'water_temperature',
            ]);

            // Sensor operating status
            $table->enum('status', [
                'active',
                'inactive',
                'maintenance',
            ])->default('active');

            // True for simulated sensors, false for physical sensors
            $table->boolean('is_simulated')->default(true);

            $table->timestamp('installed_at')->nullable();
            $table->timestamp('last_reading_at')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['pond_id', 'sensor_type']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensors');
    }
};