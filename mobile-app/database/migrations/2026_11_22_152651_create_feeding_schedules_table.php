
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeding_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pond_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('schedule_name');
            $table->string('feed_type');
            $table->decimal('feed_amount_kg', 8, 3);

            $table->time('scheduled_time');
            $table->json('days_of_week')->nullable();

            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['pond_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeding_schedules');
    }
};
