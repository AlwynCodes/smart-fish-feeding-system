<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FarmerConversation extends Model
{
    protected $fillable = [
        'first_farmer_id',
        'second_farmer_id',
    ];

    public function firstFarmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'first_farmer_id');
    }

    public function secondFarmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'second_farmer_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(FarmerMessage::class, 'conversation_id');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(FarmerMessage::class, 'conversation_id')
            ->latestOfMany();
    }
}