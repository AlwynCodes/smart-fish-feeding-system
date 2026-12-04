<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedingExecution extends Model
{
    protected $fillable = [
        'feeding_schedule_id',
        'pond_id',
        'scheduled_for',
        'status',
        'quantity_kg',
        'executed_at',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_for' => 'datetime',
            'executed_at' => 'datetime',
            'quantity_kg' => 'decimal:3',
        ];
    }

    public function feedingSchedule(): BelongsTo
    {
        return $this->belongsTo(FeedingSchedule::class);
    }

    public function pond(): BelongsTo
    {
        return $this->belongsTo(Pond::class);
    }
}
