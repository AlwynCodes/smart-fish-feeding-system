<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FarmerApplication extends Model
{
    /**
     * Application status constants.
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_INFORMATION_REQUESTED = 'information_requested';

    /**
     * Available application statuses.
     */
    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
        self::STATUS_INFORMATION_REQUESTED,
    ];

    /**
     * Available packages.
     */
    public const PACKAGE_BASIC = 'basic';

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'farm_name',
        'farm_location',
        'pond_count',
        'fish_species',
        'package',
        'email_verified_at',
        'email_verification_token',
        'email_verification_expires_at',
        'status',
        'reviewed_by',
        'reviewed_at',
        'admin_notes',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'pond_count' => 'integer',
            'email_verified_at' => 'datetime',
            'email_verification_expires_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Administrator who reviewed the application.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Check whether the applicant has verified their email.
     */
    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    /**
     * Check whether the application can be reviewed.
     */
    public function isAwaitingReview(): bool
    {
        return $this->status === self::STATUS_PENDING
            && $this->hasVerifiedEmail();
    }
}
