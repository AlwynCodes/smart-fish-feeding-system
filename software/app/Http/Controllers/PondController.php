<?php

namespace App\Http\Controllers;

use App\Models\Pond;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Sensor;
use Illuminate\Support\Facades\DB;
use App\Services\AuditLogService;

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
        $ponds = $this->pondsFor($request->user())
            ->latest()
            ->paginate(10);

        return view('ponds.index', compact('ponds'));
    }

    public function create(): View
    {
        $farmers = User::where('role', 'farmer')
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
    ];

    if ($user->isAdmin()) {
        $rules['farmer_id'] = [
            'required',
            Rule::exists('users', 'id')->where('role', 'farmer'),
        ];
    }

    $validated = $request->validate($rules);

    $validated['farmer_id'] = $user->isAdmin()
        ? $validated['farmer_id']
        : $user->id;

    DB::transaction(function () use ($validated) {

        // Register the pond
        $pond = Pond::create($validated);

        // Automatically create the two supported sensors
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
            ])
        );
        }
    });

    return redirect()->route('ponds.index')
        ->with('success', 'Pond registered successfully. Two sensors were automatically assigned.');
}

    public function show(Request $request, Pond $pond): View
    {
        $this->authorizePond($request, $pond);

        return view('ponds.show', compact('pond'));
    }

    public function edit(Request $request, Pond $pond): View
    {
        $this->authorizePond($request, $pond);

        $farmers = User::where('role', 'farmer')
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
        ];

        if ($user->isAdmin()) {
            $rules['farmer_id'] = [
                'required',
                Rule::exists('users', 'id')->where('role', 'farmer'),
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
    ]);

    $pond->update($validated);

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
        ])
    );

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
