<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class Feeder extends Model
{
    protected $fillable = [
        'device_id',
        'name',
        'passcode_encrypted',
        'milliseconds_per_gram',
        'default_portion_g',
        'is_sleeping',
        'night_sleep_enabled',
        'night_sleep_start',
        'night_sleep_end',
    ];

    protected $hidden = [
        'passcode_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'passcode_encrypted' => 'encrypted',
            'milliseconds_per_gram' => 'float',
            'default_portion_g' => 'float',
            'is_sleeping' => 'boolean',
            'night_sleep_enabled' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('nickname')
            ->withTimestamps();
    }

    public static function ensureDefaultFeeder(): self
    {
        $defaultDeviceId = (string) config('services.feedsense.device_id', 'pond-feeder-01');

        return static::firstOrCreate(
            ['device_id' => $defaultDeviceId],
            [
                'name' => 'Tilapia Pond 1',
                'passcode_encrypted' => (string) config('services.feedsense.default_passcode', '123456'),
                'milliseconds_per_gram' => (float) config('services.feedsense.milliseconds_per_gram', 28.22),
                'default_portion_g' => 20.0,
                'is_sleeping' => false,
                'night_sleep_enabled' => false,
                'night_sleep_start' => '19:00',
                'night_sleep_end' => '06:00',
            ]
        );
    }

    public function verifyPasscode(string $plain): bool
    {
        $stored = (string) $this->passcode_encrypted;

        return $stored !== '' && hash_equals($stored, $plain);
    }

    public function passcodePlain(): string
    {
        return (string) $this->passcode_encrypted;
    }

    public function durationForGrams(float $grams): int
    {
        $rate = $this->milliseconds_per_gram > 0
            ? $this->milliseconds_per_gram
            : (float) config('services.feedsense.milliseconds_per_gram', 28.22);

        return min(60_000, max(100, (int) round($grams * $rate)));
    }

    public function isCurrentlyInNightWindow(?Carbon $now = null): bool
    {
        if (! $this->night_sleep_enabled) {
            return false;
        }

        $clock = ($now ?? Carbon::now('Asia/Manila'))->copy()->setTimezone('Asia/Manila');
        $currentMinutes = ((int) $clock->format('H')) * 60 + (int) $clock->format('i');
        $startMinutes = self::parseMinutes($this->night_sleep_start, 19 * 60);
        $endMinutes = self::parseMinutes($this->night_sleep_end, 6 * 60);

        if ($startMinutes === $endMinutes) {
            return false;
        }

        if ($startMinutes < $endMinutes) {
            return $currentMinutes >= $startMinutes && $currentMinutes < $endMinutes;
        }

        return $currentMinutes >= $startMinutes || $currentMinutes < $endMinutes;
    }

    private static function parseMinutes(?string $hhmm, int $fallback): int
    {
        if (! $hhmm || ! preg_match('/^(\d{2}):(\d{2})$/', $hhmm, $m)) {
            return $fallback;
        }

        $h = (int) $m[1];
        $min = (int) $m[2];
        if ($h < 0 || $h > 23 || $min < 0 || $min > 59) {
            return $fallback;
        }

        return $h * 60 + $min;
    }
}
