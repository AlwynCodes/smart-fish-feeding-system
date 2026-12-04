
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();

            // Related pond and sensor
            $table->foreignId('pond_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('sensor_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('sensor_reading_id')
                ->nullable()
                ->constrained('sensor_readings')
                ->nullOnDelete();

            // Alert information
            $table->enum('sensor_type', [
                'dissolved_oxygen',
                'water_temperature',
            ]);

            $table->enum('severity', [
                'warning',
                'critical',
            ]);

            $table->string('title');
            $table->text('message');

            // Snapshot of the reading and applicable threshold
            $table->decimal('triggered_value', 10, 3);
            $table->decimal('threshold_value', 10, 3);

            // Alert status
            $table->enum('status', [
                'active',
                'acknowledged',
                'resolved',
            ])->default('active');

            // Farmer acknowledgment
            $table->foreignId('acknowledged_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('acknowledged_at')->nullable();

            // Administrator resolution
            $table->foreignId('resolved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            // Indexes for alert filtering
            $table->index(['pond_id', 'status']);
            $table->index(['sensor_id', 'status']);
            $table->index(['severity', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
