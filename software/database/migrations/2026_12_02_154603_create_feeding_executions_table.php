
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeding_executions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('feeding_schedule_id')
                ->constrained('feeding_schedules')
                ->restrictOnDelete();

            $table->foreignId('pond_id')
                ->constrained()
                ->restrictOnDelete();

            $table->dateTime('scheduled_for');

            $table->enum('status', [
                'pending',
                'command_sent',
                'completed',
                'failed',
            ])->default('pending');

            $table->decimal('quantity_kg', 8, 3);

            $table->dateTime('executed_at')->nullable();

            $table->text('failure_reason')->nullable();

            $table->timestamps();

            // Prevent duplicate executions for the same schedule and time.
            $table->unique(
                ['feeding_schedule_id', 'scheduled_for'],
                'feeding_execution_schedule_time_unique'
            );

            $table->index(['pond_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeding_executions');
    }
};
