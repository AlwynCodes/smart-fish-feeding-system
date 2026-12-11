<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'active_feeder_id',
        'preferred_portion_g',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'preferred_portion_g' => 'float',
        ];
    }

    public function feeders(): BelongsToMany
    {
        return $this->belongsToMany(Feeder::class)
            ->withPivot('nickname')
            ->withTimestamps();
    }

    public function activeFeeder(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Feeder::class, 'active_feeder_id');
    }

    public function resolveActiveFeeder(): ?Feeder
    {
        $feeders = $this->feeders()->orderBy('feeder_user.id')->get();
        if ($feeders->isEmpty()) {
            if ($this->active_feeder_id !== null) {
                $this->forceFill(['active_feeder_id' => null])->saveQuietly();
            }

            return null;
        }

        $current = $feeders->firstWhere('id', $this->active_feeder_id);
        if ($current) {
            return $current;
        }

        $first = $feeders->first();
        $this->forceFill(['active_feeder_id' => $first->id])->saveQuietly();

        return $first;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isFarmer(): bool
    {
        return $this->role === 'user' || $this->role === 'farmer';
    }

    /**
     * Get the farmer's public profile.
     */
    public function farmerProfile(): HasOne
    {
        return $this->hasOne(FarmerProfile::class);
    }

    /**
     * Get the farmers this user follows.
     */
    public function followingFarmers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'farmer_follows',
            'follower_id',
            'followed_id'
        )->withTimestamps();
    }

    /**
     * Get the farmers who follow this user.
     */
    public function farmerFollowers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'farmer_follows',
            'followed_id',
            'follower_id'
        )->withTimestamps();
    }

    public function ponds(): HasMany
    {
        return $this->hasMany(Pond::class, 'farmer_id');
    }

    public function acknowledgedAlerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'acknowledged_by');
    }

    public function resolvedAlerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'resolved_by');
    }

    public function feedingRecords(): HasMany
    {
        return $this->hasMany(FeedingRecord::class, 'recorded_by');
    }
}
