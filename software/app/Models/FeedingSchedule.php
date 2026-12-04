<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedingSchedule extends Model
{
    protected $fillable = [
        'pond_id',
        'schedule_name',
        'feed_type',
        'feed_amount_kg',
        'scheduled_time',
        'days_of_week',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'feed_amount_kg' => 'decimal:3',
            'days_of_week' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function pond(): BelongsTo
    {
        return $this->belongsTo(Pond::class);
    }

    public function feedingRecords(): HasMany
    {
        return $this->hasMany(FeedingRecord::class);
    }

        public function feedingExecutions(): HasMany
    {
        return $this->hasMany(FeedingExecution::class);
    }
}
