
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_readings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sensor_id')
                ->constrained('sensors')
                ->restrictOnDelete();

            $table->foreignId('pond_id')
                ->constrained('ponds')
                ->restrictOnDelete();

            $table->decimal('value', 10, 3);

            $table->string('unit', 10);

            $table->timestamp('measured_at');

            $table->timestamps();

            $table->index(['sensor_id', 'measured_at']);
            $table->index(['pond_id', 'measured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_readings');
    }
};
