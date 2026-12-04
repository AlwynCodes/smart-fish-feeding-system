<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\SensorReading;
use App\Models\SystemSetting;
use App\Models\User;
use App\Notifications\PondAlertNotification;

class AlertService
{
    public function evaluate(SensorReading $reading): void
    {
        $sensor = $reading->sensor;
        $pond = $reading->pond;

        if (!$sensor || !$pond) {
            return;
        }

        $threshold = $pond->thresholds()
            ->where('sensor_type', $sensor->sensor_type)
            ->where('is_active', true)
            ->first();

        if (!$threshold) {
            return;
        }

        $value = (float) $reading->value;
        $severity = null;
        $thresholdValue = null;
        $condition = null;

        // Evaluate dissolved oxygen.
        if ($sensor->sensor_type === 'dissolved_oxygen') {
            if (
                $threshold->critical_min !== null &&
                $value <= (float) $threshold->critical_min
            ) {
                $severity = 'critical';
                $thresholdValue = (float) $threshold->critical_min;
                $condition = 'below the critical minimum';
            } elseif (
                $threshold->warning_min !== null &&
                $value <= (float) $threshold->warning_min
            ) {
                $severity = 'warning';
                $thresholdValue = (float) $threshold->warning_min;
                $condition = 'below the warning minimum';
            }
        }

        // Evaluate water temperature.
        if ($sensor->sensor_type === 'water_temperature') {
            if (
                $threshold->critical_min !== null &&
                $value <= (float) $threshold->critical_min
            ) {
                $severity = 'critical';
                $thresholdValue = (float) $threshold->critical_min;
                $condition = 'below the critical minimum';
            } elseif (
                $threshold->critical_max !== null &&
                $value >= (float) $threshold->critical_max
            ) {
                $severity = 'critical';
                $thresholdValue = (float) $threshold->critical_max;
                $condition = 'above the critical maximum';
            } elseif (
                $threshold->warning_min !== null &&
                $value <= (float) $threshold->warning_min
            ) {
                $severity = 'warning';
                $thresholdValue = (float) $threshold->warning_min;
                $condition = 'below the warning minimum';
            } elseif (
                $threshold->warning_max !== null &&
                $value >= (float) $threshold->warning_max
            ) {
                $severity = 'warning';
                $thresholdValue = (float) $threshold->warning_max;
                $condition = 'above the warning maximum';
            }
        }

        // Find the existing unresolved alert for this sensor.
        $openAlert = Alert::where('sensor_id', $sensor->id)
            ->where('sensor_type', $sensor->sensor_type)
            ->whereIn('status', ['active', 'acknowledged'])
            ->latest()
            ->first();

        // Resolve only after five consecutive recovered readings.
        if ($severity === null) {
            if (!$openAlert) {
                return;
            }

            if (!$this->hasConsecutiveRecoveredReadings(
                $reading,
                $threshold
            )) {
                return;
            }

            $oldValues = [
                'status' => $openAlert->status,
                'resolved_by' => $openAlert->resolved_by,
                'resolved_at' => $openAlert->resolved_at,
            ];

            $openAlert->update([
                'status' => 'resolved',
                'resolved_at' => now(),
                'resolved_by' => null,
            ]);

            app(AuditLogService::class)->log(
                'auto_resolved',
                'Alerts',
                "Alert #{$openAlert->id} for pond '{$pond->pond_name}' was automatically resolved after five consecutive recovered readings.",
                $openAlert,
                $oldValues,
                [
                    'status' => $openAlert->status,
                    'resolved_by' => $openAlert->resolved_by,
                    'resolved_at' => $openAlert->resolved_at,
                ]
            );

            return;
        }

        $title = ucfirst(str_replace('_', ' ', $sensor->sensor_type))
            . ' ' . ucfirst($severity) . ' Alert';

        $message = sprintf(
            '%s reading is %.2f %s, which is %s (threshold: %.2f %s).',
            ucfirst(str_replace('_', ' ', $sensor->sensor_type)),
            $value,
            $reading->unit,
            $condition,
            $thresholdValue,
            $reading->unit
        );

        $alertData = [
            'pond_id' => $pond->id,
            'sensor_id' => $sensor->id,
            'sensor_reading_id' => $reading->id,
            'sensor_type' => $sensor->sensor_type,
            'severity' => $severity,
            'title' => $title,
            'message' => $message,
            'triggered_value' => $value,
            'threshold_value' => $thresholdValue,
        ];

        // Update an existing unresolved alert instead of creating duplicates.
        if ($openAlert) {
            $wasEscalated = $openAlert->severity !== 'critical'
                && $severity === 'critical';

            $alertData['status'] = $wasEscalated
                ? 'active'
                : $openAlert->status;

            if ($wasEscalated) {
                $alertData['acknowledged_by'] = null;
                $alertData['acknowledged_at'] = null;
            }

            $openAlert->update($alertData);

            // Notify only when severity escalates to critical.
            if (
                $wasEscalated &&
                $this->notificationsEnabled('critical')
            ) {
                $farmer = User::find($pond->farmer_id);

                $farmer?->notify(
                    new PondAlertNotification($openAlert->fresh())
                );
            }

            return;
        }

        // Create a new alert only when no unresolved alert exists.
        $alert = Alert::create(array_merge($alertData, [
            'status' => 'active',
        ]));

        if ($this->notificationsEnabled($severity)) {
            $farmer = User::find($pond->farmer_id);

            $farmer?->notify(
                new PondAlertNotification($alert)
            );
        }
    }

    /**
     * Require five consecutive recovered readings before resolving an alert.
     * Include the current reading even if it has not been persisted yet.
     */
    private function hasConsecutiveRecoveredReadings(
        SensorReading $currentReading,
        $threshold
    ): bool {
        $requiredReadings = 5;

        $query = SensorReading::where(
            'sensor_id',
            $currentReading->sensor_id
        );

        // If the current reading is already saved, avoid counting it twice.
        if ($currentReading->exists) {
            $readings = $query
                ->orderByDesc('measured_at')
                ->orderByDesc('id')
                ->take($requiredReadings)
                ->get();
        } else {
            // Otherwise, combine it with the four latest persisted readings.
            $previousReadings = $query
                ->orderByDesc('measured_at')
                ->orderByDesc('id')
                ->take($requiredReadings - 1)
                ->get();

            $readings = collect([$currentReading])
                ->concat($previousReadings);
        }

        if ($readings->count() < $requiredReadings) {
            return false;
        }

        foreach ($readings as $reading) {
            if (!$this->hasRecovered(
                $currentReading->sensor->sensor_type,
                (float) $reading->value,
                $threshold
            )) {
                return false;
            }
        }

        return true;
    }

    /**
     * Determine whether a reading has safely recovered.
     */
    private function hasRecovered(
        string $sensorType,
        float $value,
        $threshold
    ): bool {
        $recoveryMargin = 0.30;

        if ($sensorType === 'dissolved_oxygen') {
            $minimum = $threshold->warning_min
                ?? $threshold->critical_min;

            if ($minimum === null) {
                return true;
            }

            return $value > ((float) $minimum + $recoveryMargin);
        }

        if ($sensorType === 'water_temperature') {
            $recoveryMargin = 0.50;

            $minimum = $threshold->warning_min
                ?? $threshold->critical_min;

            $maximum = $threshold->warning_max
                ?? $threshold->critical_max;

            $aboveMinimum = $minimum === null
                || $value > ((float) $minimum + $recoveryMargin);

            $belowMaximum = $maximum === null
                || $value < ((float) $maximum - $recoveryMargin);

            return $aboveMinimum && $belowMaximum;
        }

        return true;
    }

    /**
     * Check whether notifications are enabled for a severity.
     */
    private function notificationsEnabled(string $severity): bool
    {
        $settingKey = $severity === 'critical'
            ? 'critical_notifications'
            : 'warning_notifications';

        return SystemSetting::getValue($settingKey, '1') === '1';
    }
}