
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pond_thresholds', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pond_id')
                ->constrained('ponds')
                ->restrictOnDelete();

            $table->enum('sensor_type', [
                'dissolved_oxygen',
                'water_temperature'
            ]);

            $table->decimal('warning_min', 8, 2)->nullable();
            $table->decimal('warning_max', 8, 2)->nullable();

            $table->decimal('critical_min', 8, 2)->nullable();
            $table->decimal('critical_max', 8, 2)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(['pond_id', 'sensor_type']);
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pond_thresholds');
    }
};
