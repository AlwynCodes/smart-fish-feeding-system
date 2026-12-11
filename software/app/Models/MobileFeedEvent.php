<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobileFeedEvent extends Model
{
    protected $fillable = [
        'user_id', 'device_id', 'portion_g', 'result', 'command_id',
        'source', 'schedule_id', 'scheduled_for',
    ];

    protected function casts(): array
    {
        return [
            'portion_g' => 'float',
            'scheduled_for' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
