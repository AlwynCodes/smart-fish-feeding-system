<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobileFeedSchedule extends Model
{
    protected $fillable = [
        'user_id', 'device_id', 'name', 'portion_g', 'scheduled_time',
        'days_of_week', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'portion_g' => 'float',
            'days_of_week' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
