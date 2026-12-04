
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeding_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pond_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('feeding_schedule_id')
                ->nullable()
                ->constrained('feeding_schedules')
                ->nullOnDelete();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('feed_type');
            $table->decimal('quantity_kg', 8, 3);

            $table->dateTime('fed_at');

            $table->enum('feeding_method', [
                'manual',
                'automatic',
            ])->default('manual');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['pond_id', 'fed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeding_records');
    }
};
