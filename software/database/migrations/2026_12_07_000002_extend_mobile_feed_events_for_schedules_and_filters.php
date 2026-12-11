<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mobile_feed_events', function (Blueprint $table) {
            $table->string('source', 16)->default('manual')->after('result');
            $table->foreignId('schedule_id')->nullable()->after('source')
                ->constrained('mobile_feed_schedules')->nullOnDelete();
            $table->dateTime('scheduled_for')->nullable()->after('schedule_id');
            $table->unique(['schedule_id', 'scheduled_for'], 'mobile_feed_events_schedule_slot_unique');
            $table->index(['user_id', 'source', 'created_at', 'id'], 'mobile_feed_events_user_source_cursor_idx');
            $table->index(['user_id', 'result', 'created_at', 'id'], 'mobile_feed_events_user_result_cursor_idx');
        });
    }

    public function down(): void
    {
        Schema::table('mobile_feed_events', function (Blueprint $table) {
            $table->dropUnique('mobile_feed_events_schedule_slot_unique');
            $table->dropIndex('mobile_feed_events_user_source_cursor_idx');
            $table->dropIndex('mobile_feed_events_user_result_cursor_idx');
            $table->dropConstrainedForeignId('schedule_id');
            $table->dropColumn(['source', 'scheduled_for']);
        });
    }
};
