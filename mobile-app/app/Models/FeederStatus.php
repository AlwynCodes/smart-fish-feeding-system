<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeederStatus extends Model
{
    protected $primaryKey = 'device_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['device_id', 'online', 'payload', 'last_seen_at'];

    protected function casts(): array
    {
        return [
            'online' => 'boolean',
            'payload' => 'array',
            'last_seen_at' => 'datetime',
        ];
    }
}
