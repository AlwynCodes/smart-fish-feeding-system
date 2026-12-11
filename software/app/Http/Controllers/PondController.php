<?php

namespace App\Http\Controllers;

use App\Models\Feeder;
use App\Models\FeederStatus;
use App\Models\MobileFeedEvent;
use App\Models\Pond;
use App\Models\User;
use App\Models\Sensor;
use App\Models\PondThreshold;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Throwable;

class PondController extends Controller
{
    private function pondsFor($user)
    {
        return $user->isAdmin()
            ? Pond::with('farmer')
            : $user->ponds()->with('farmer');
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $ponds = $this->pondsFor($user)
            ->latest()
            ->paginate(10);

        $feeders = $user->isAdmin()
            ? Feeder::with('users')->latest()->get()
            : $user->feeders()->orderBy('feeder_user.id')->get();

        $statuses = FeederStatus::whereIn('device_id', $feeders->pluck('device_id'))
            ->get()
            ->keyBy('device_id');

        $activeFeederPonds = $feeders->map(function (Feeder $feeder) use ($statuses, $user) {
            $status = $statuses->get($feeder->device_id);
            $online = $status
                && $status->online
                && $status->last_seen_at?->greaterThan(now()->subSeconds(60));
            $lastFeed = MobileFeedEvent::where('device_id', $feeder->device_id)
                ->latest()
                ->first();
            $owner = $user->isAdmin() ? $feeder->users->first() : $user;
            $pondName = $user->isAdmin()
                ? ($owner?->pivot?->nickname ?: $feeder->name)
                : ($feeder->pivot?->nickname ?: $feeder->name);

            return (object) [
                'id' => $feeder->id,
                'device_id' => $feeder->device_id,
                'pond_name' => $pondName,
                'owner_name' => $owner?->name ?? 'Unassigned',
                'mac' => $status?->payload['mac'] ?? null,
                'wifi_ssid' => $status?->payload['wifi_ssid'] ?? null,
                'ip' => $status?->payload['ip'] ?? null,
                'online' => (bool) $online,
                'sleeping' => (bool) ($status?->payload['sleeping'] ?? $feeder->is_sleeping),
                'feeding' => (bool) ($status?->payload['feeding'] ?? false),
                'last_seen_at' => $status?->last_seen_at,
                'last_feed' => $lastFeed,
            ];
        });

        return view('ponds.index', compact('ponds', 'activeFeederPonds'));
    }

    public function create(): View
    {
        $farmers = User::where('role', 'user')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('ponds.create', compact('farmers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'pond_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ponds', 'pond_name')
                    ->where(fn ($query) => $query->where(
                        'farmer_id',
                        $user->isAdmin()
                            ? $request->input('farmer_id')
                            : $user->id
                    )),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'fish_species' => ['nullable', 'string', 'max:255'],
            'size' => ['nullable', 'numeric', 'gt:0'],
            'size_unit' => ['required', Rule::in(['sqm', 'hectare', 'acre'])],
            'stocking_capacity' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive', 'maintenance'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];

        if ($user->isAdmin()) {
            $rules['farmer_id'] = [
                'required',
                Rule::exists('users', 'id')->where('role', 'user'),
            ];
        }

        $validated = $request->validate($rules);

        $validated['farmer_id'] = $user->isAdmin()
            ? $validated['farmer_id']
            : $user->id;

        $uploadedImagePath = null;

        if ($request->hasFile('image')) {
            $uploadedImagePath = $request->file('image')
                ->store('ponds', 'public');
        }

        unset($validated['image']);

        $validated['image_path'] = $uploadedImagePath;

        try {
            DB::transaction(function () use ($validated) {

                // Register the pond.
                $pond = Pond::create($validated);

                // Automatically create the two supported sensors.
                $sensors = [
                    [
                        'sensor_code' => 'POND_' . $pond->id . '_DO',
                        'sensor_type' => 'dissolved_oxygen',
                        'description' => 'Dissolved Oxygen Sensor',
                    ],
                    [
                        'sensor_code' => 'POND_' . $pond->id . '_TEMP',
                        'sensor_type' => 'water_temperature',
                        'description' => 'Water Temperature Sensor',
                    ],
                ];

                foreach ($sensors as $sensor) {
                    Sensor::create([
                        'pond_id' => $pond->id,
                        'sensor_code' => $sensor['sensor_code'],
                        'sensor_type' => $sensor['sensor_type'],
                        'status' => 'active',
                        'is_simulated' => true,
                        'description' => $sensor['description'],
                    ]);

                    app(AuditLogService::class)->log(
                        action: 'created',
                        module: 'Ponds',
                        description: "Registered pond '{$pond->pond_name}' and automatically assigned two sensors.",
                        subject: $pond,
                        newValues: $pond->only([
                            'farmer_id',
                            'pond_name',
                            'location',
                            'fish_species',
                            'size',
                            'size_unit',
                            'stocking_capacity',
                            'status',
                            'image_path',
                        ])
                    );
                }

                
                // Automatically assign dissolved oxygen thresholds.
                PondThreshold::create([
                    'pond_id' => $pond->id,
                    'sensor_type' => 'dissolved_oxygen',
                    'warning_min' => 5.20,
                    'warning_max' => null,
                    'critical_min' => 3.00,
                    'critical_max' => null,
                    'is_active' => true,
                ]);

                // Automatically assign water temperature thresholds.
                PondThreshold::create([
                    'pond_id' => $pond->id,
                    'sensor_type' => 'water_temperature',
                    'warning_min' => 24,
                    'warning_max' => 32,
                    'critical_min' => 20,
                    'critical_max' => 35,
                    'is_active' => true,
                ]);

            });

        } catch (Throwable $exception) {
            if ($uploadedImagePath) {
                Storage::disk('public')->delete($uploadedImagePath);
            }

            throw $exception;
        }

        return redirect()->route('ponds.index')
            ->with(
                'success',
                'Pond registered successfully. Two sensors and automatic thresholds were assigned.'
            );
    }

    public function show(Request $request, Pond $pond): View
    {
        $this->authorizePond($request, $pond);

        return view('ponds.show', compact('pond'));
    }

    public function edit(Request $request, Pond $pond): View
    {
        $this->authorizePond($request, $pond);

        $farmers = User::where('role', 'user')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('ponds.edit', compact('pond', 'farmers'));
    }

    public function update(Request $request, Pond $pond): RedirectResponse
    {
        $user = $request->user();

        $this->authorizePond($request, $pond);

        $farmerId = $user->isAdmin()
            ? $request->input('farmer_id')
            : $user->id;

        $rules = [
            'pond_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ponds', 'pond_name')
                    ->where(fn ($query) => $query->where('farmer_id', $farmerId))
                    ->ignore($pond->id),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'fish_species' => ['nullable', 'string', 'max:255'],
            'size' => ['nullable', 'numeric', 'gt:0'],
            'size_unit' => ['required', Rule::in(['sqm', 'hectare', 'acre'])],
            'stocking_capacity' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive', 'maintenance'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
        ];

        if ($user->isAdmin()) {
            $rules['farmer_id'] = [
                'required',
                Rule::exists('users', 'id')->where('role', 'user'),
            ];
        }

        $validated = $request->validate($rules);

        $validated['farmer_id'] = $farmerId;

        $oldValues = $pond->only([
            'farmer_id',
            'pond_name',
            'location',
            'fish_species',
            'size',
            'size_unit',
            'stocking_capacity',
            'status',
            'image_path',
        ]);

        $oldImagePath = $pond->image_path;
        $newImagePath = null;

        unset($validated['image'], $validated['remove_image']);

        // A newly uploaded photo takes priority over the remove checkbox.
        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')
                ->store('ponds', 'public');

            $validated['image_path'] = $newImagePath;
        } elseif ($request->boolean('remove_image')) {
            $validated['image_path'] = null;
        }

        try {
            DB::transaction(function () use ($pond, $validated) {
                $pond->update($validated);
            });
        } catch (Throwable $exception) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        app(AuditLogService::class)->log(
            action: 'updated',
            module: 'Ponds',
            description: "Updated pond '{$pond->pond_name}'.",
            subject: $pond,
            oldValues: $oldValues,
            newValues: $pond->only([
                'farmer_id',
                'pond_name',
                'location',
                'fish_species',
                'size',
                'size_unit',
                'stocking_capacity',
                'status',
                'image_path',
            ])
        );

        // Delete the previous photo only after the database update succeeds.
        if (
            $oldImagePath
            && $oldImagePath !== $pond->image_path
        ) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('ponds.index')
            ->with('success', 'Pond updated successfully.');
    }

    public function deactivate(Request $request, Pond $pond): RedirectResponse
    {
        $this->authorizePond($request, $pond);

        $oldValues = ['status' => $pond->status];

        $pond->update(['status' => 'inactive']);

        app(AuditLogService::class)->log(
            action: 'deactivated',
            module: 'Ponds',
            description: "Deactivated pond '{$pond->pond_name}'.",
            subject: $pond,
            oldValues: $oldValues,
            newValues: ['status' => 'inactive']
        );

        return redirect()->route('ponds.index')
            ->with('success', 'Pond deactivated successfully.');
    }

    /**
     * Permanently delete a pond and its associated records.
     * Only administrators may perform this operation.
     */
    public function destroy(Request $request, Pond $pond): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $imagePath = $pond->image_path;

        try {
            DB::transaction(function () use ($pond) {

                // Lock the pond while deleting its associated records.
                $pond = Pond::whereKey($pond->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $pondId = $pond->id;

                // Preserve the pond details in the audit log.
                $oldValues = $pond->getAttributes();

                /*
                 * 1. Delete notifications associated with this pond's alerts.
                 * Notifications must be deleted before alerts because
                 * they may have a foreign key pointing to alerts.
                 */
                if (
                    Schema::hasTable('notifications')
                    && Schema::hasTable('alerts')
                ) {
                    $alertIds = DB::table('alerts')
                        ->where('pond_id', $pondId)
                        ->pluck('id');

                    if (
                        $alertIds->isNotEmpty()
                        && Schema::hasColumn('notifications', 'alert_id')
                    ) {
                        DB::table('notifications')
                            ->whereIn('alert_id', $alertIds)
                            ->delete();
                    }
                }

                /*
                 * 2. Delete alerts.
                 * Alerts may reference sensors and sensor readings.
                 */
                if (Schema::hasTable('alerts')) {
                    DB::table('alerts')
                        ->where('pond_id', $pondId)
                        ->delete();
                }

                /*
                 * 3. Delete feeding executions, if the table exists.
                 * These must be removed before feeding records and schedules.
                 */
                if (
                    Schema::hasTable('feeding_executions')
                    && Schema::hasColumn('feeding_executions', 'pond_id')
                ) {
                    DB::table('feeding_executions')
                        ->where('pond_id', $pondId)
                        ->delete();
                }

                /*
                 * 4. Delete feeding records before schedules.
                 * Feeding records may reference feeding schedules.
                 */
                if (Schema::hasTable('feeding_records')) {
                    DB::table('feeding_records')
                        ->where('pond_id', $pondId)
                        ->delete();
                }

                /*
                 * 5. Delete feeding schedules.
                 */
                if (Schema::hasTable('feeding_schedules')) {
                    DB::table('feeding_schedules')
                        ->where('pond_id', $pondId)
                        ->delete();
                }

                /*
                 * 6. Delete sensor readings.
                 * These must be deleted before sensors.
                 */
                if (Schema::hasTable('sensor_readings')) {
                    DB::table('sensor_readings')
                        ->where('pond_id', $pondId)
                        ->delete();
                }

                /*
                 * 7. Delete automatic pond thresholds.
                 */
                if (Schema::hasTable('pond_thresholds')) {
                    DB::table('pond_thresholds')
                        ->where('pond_id', $pondId)
                        ->delete();
                }

                /*
                 * 8. Delete sensors.
                 */
                if (Schema::hasTable('sensors')) {
                    DB::table('sensors')
                        ->where('pond_id', $pondId)
                        ->delete();
                }

                /*
                 * 9. Record the permanent deletion.
                 * Audit logs are intentionally preserved.
                 */
                app(AuditLogService::class)->log(
                    action: 'deleted',
                    module: 'Ponds',
                    description: "Permanently deleted pond '{$pond->pond_name}' and its associated sensor, alert, and feeding records.",
                    subject: $pond,
                    oldValues: $oldValues
                );

                /*
                 * 10. Delete the pond itself.
                 */
                $pond->delete();
            });

        } catch (QueryException $exception) {

            report($exception);

            return redirect()->route('ponds.index')
                ->with(
                    'error',
                    'The pond could not be deleted because other database records still depend on it. No records were deleted.'
                );
        }

        // Delete the pond photo only after the database transaction succeeds.
        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('ponds.index')
            ->with(
                'success',
                'Pond and its associated records were permanently deleted successfully.'
            );
    }

    private function authorizePond(Request $request, Pond $pond): void
    {
        if (
            !$request->user()->isAdmin()
            && $pond->farmer_id !== $request->user()->id
        ) {
            abort(403, 'You are not authorized to access this pond.');
        }
    }
}
