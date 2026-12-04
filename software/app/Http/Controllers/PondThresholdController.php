<?php

namespace App\Http\Controllers;

use App\Models\Pond;
use App\Models\PondThreshold;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PondThresholdController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $pondsQuery = Pond::with(['farmer', 'thresholds']);

        if ($user->isFarmer()) {
            $pondsQuery->where('farmer_id', $user->id);
        } elseif (!$user->isAdmin()) {
            abort(403);
        }

        $ponds = $pondsQuery->latest()->get();

        return view('thresholds.index', compact('ponds'));
    }

    public function edit(Request $request, Pond $pond, string $sensorType): View
    {
        $this->authorizePond($pond, $request->user());

        if (!in_array($sensorType, ['dissolved_oxygen', 'water_temperature'], true)) {
            abort(404);
        }

        $threshold = $pond->thresholds()
            ->where('sensor_type', $sensorType)
            ->first();

        return view('thresholds.edit', compact('pond', 'threshold', 'sensorType'));
    }

    public function update(Request $request, Pond $pond): RedirectResponse
    {
        $this->authorizePond($pond, $request->user());

        $data = $request->validate([
            'sensor_type' => [
                'required',
                Rule::in(['dissolved_oxygen', 'water_temperature']),
            ],
            'warning_min' => ['nullable', 'numeric', 'between:-100,1000'],
            'warning_max' => ['nullable', 'numeric', 'between:-100,1000'],
            'critical_min' => ['nullable', 'numeric', 'between:-100,1000'],
            'critical_max' => ['nullable', 'numeric', 'between:-100,1000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $this->validateThresholdOrder($data);

        // Check whether threshold settings already exist.
        $existingThreshold = PondThreshold::where('pond_id', $pond->id)
            ->where('sensor_type', $data['sensor_type'])
            ->first();

        // Capture previous values.
        $oldValues = $existingThreshold
            ? $existingThreshold->only([
                'sensor_type',
                'warning_min',
                'warning_max',
                'critical_min',
                'critical_max',
                'is_active',
            ])
            : null;

        // Save threshold settings.
        $threshold = PondThreshold::updateOrCreate(
            [
                'pond_id' => $pond->id,
                'sensor_type' => $data['sensor_type'],
            ],
            [
                'warning_min' => $data['warning_min'],
                'warning_max' => $data['warning_max'],
                'critical_min' => $data['critical_min'],
                'critical_max' => $data['critical_max'],
                'is_active' => $data['is_active'],
            ]
        );

        // Capture new values.
        $newValues = $threshold->only([
            'sensor_type',
            'warning_min',
            'warning_max',
            'critical_min',
            'critical_max',
            'is_active',
        ]);

        // Record the activity.
        app(AuditLogService::class)->log(
            $existingThreshold ? 'updated' : 'created',
            'Thresholds',
            "Updated {$data['sensor_type']} thresholds for pond '{$pond->pond_name}'.",
            $threshold,
            $oldValues,
            $newValues
        );

        return redirect()
            ->route('thresholds.index')
            ->with('success', 'Pond thresholds updated successfully.');
    }

    private function authorizePond(Pond $pond, $user): void
    {
        if (!$user->isAdmin() && $pond->farmer_id != $user->id) {
            abort(403, 'You cannot manage thresholds for another farmer.');
        }

        if (!$user->isAdmin() && !$user->isFarmer()) {
            abort(403);
        }
    }

    private function validateThresholdOrder(array $data): void
    {
        $warningMin = $data['warning_min'];
        $warningMax = $data['warning_max'];
        $criticalMin = $data['critical_min'];
        $criticalMax = $data['critical_max'];

        if (
            $warningMin !== null &&
            $warningMax !== null &&
            $warningMin >= $warningMax
        ) {
            throw ValidationException::withMessages([
                'warning_max' => 'Warning maximum must be greater than warning minimum.',
            ]);
        }

        if (
            $criticalMin !== null &&
            $criticalMax !== null &&
            $criticalMin >= $criticalMax
        ) {
            throw ValidationException::withMessages([
                'critical_max' => 'Critical maximum must be greater than critical minimum.',
            ]);
        }

        if (
            $criticalMin !== null &&
            $warningMin !== null &&
            $criticalMin > $warningMin
        ) {
            throw ValidationException::withMessages([
                'critical_min' => 'Critical minimum should not exceed warning minimum.',
            ]);
        }

        if (
            $criticalMax !== null &&
            $warningMax !== null &&
            $criticalMax < $warningMax
        ) {
            throw ValidationException::withMessages([
                'critical_max' => 'Critical maximum should not be below warning maximum.',
            ]);
        }

        if ($data['sensor_type'] === 'dissolved_oxygen') {
            if ($warningMax !== null || $criticalMax !== null) {
                throw ValidationException::withMessages([
                    'warning_max' => 'Dissolved oxygen thresholds use minimum limits only.',
                ]);
            }
        }
    }
}
