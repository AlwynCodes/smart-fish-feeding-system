<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PondThreshold extends Model
{
    protected $fillable = [
        'pond_id',
        'sensor_type',
        'warning_min',
        'warning_max',
        'critical_min',
        'critical_max',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'warning_min' => 'decimal:2',
            'warning_max' => 'decimal:2',
            'critical_min' => 'decimal:2',
            'critical_max' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function pond(): BelongsTo
    {
        return $this->belongsTo(Pond::class);
    }
}
