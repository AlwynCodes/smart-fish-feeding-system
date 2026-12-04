<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sensor extends Model
{
    protected $fillable = [
        'pond_id',
        'sensor_code',
        'sensor_type',
        'status',
        'is_simulated',
        'installed_at',
        'last_reading_at',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_simulated' => 'boolean',
            'installed_at' => 'datetime',
            'last_reading_at' => 'datetime',
        ];
    }

    public function pond(): BelongsTo
    {
        return $this->belongsTo(Pond::class);
    }

    public function readings(): HasMany
    {
        return $this->hasMany(SensorReading::class);
    }

    public function latestReading(): HasOne
    {
        return $this->hasOne(SensorReading::class)->latestOfMany('measured_at');
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }
}
