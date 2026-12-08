<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FarmerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'display_name',
        'farm_name',
        'bio',
        'profile_photo_path',
        'cover_photo_path',
        'general_location',
        'experience_years',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'experience_years' => 'integer',
            'is_public' => 'boolean',
        ];
    }

    /**
     * Get the farmer account that owns this profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
