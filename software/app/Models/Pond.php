<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pond extends Model
{
    protected $fillable = [
        'farmer_id',
        'pond_name',
        'location',
        'fish_species',
        'size',
        'size_unit',
        'stocking_capacity',
        'description',
        'image_path',
        'status',
    ];

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function readings(): HasMany
    {
        return $this->hasMany(SensorReading::class);
    }

    public function sensors(): HasMany
    {
        return $this->hasMany(Sensor::class);
    }

    public function thresholds(): HasMany
    {
        return $this->hasMany(PondThreshold::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function feedingSchedules(): HasMany
    {
        return $this->hasMany(FeedingSchedule::class);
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
