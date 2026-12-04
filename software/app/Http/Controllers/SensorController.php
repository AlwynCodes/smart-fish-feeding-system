<?php

    namespace App\Http\Controllers;

    use App\Models\Sensor;
    use App\Models\Pond;
    use Illuminate\Http\Request;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\View\View;
    use Illuminate\Validation\Rule;
    use App\Services\AuditLogService;

    class SensorController extends Controller
    {
        private function pondsFor($user)
        {
            if ($user->isAdmin()) {
                return Pond::with('farmer')->where('status', 'active')->get();
            }

            return Pond::where('farmer_id', $user->id)
                ->where('status', 'active')
                ->get();
        }

        private function sensorsFor($user)
        {
            $query = Sensor::with(['pond.farmer']);

            if ($user->isFarmer()) {
                $query->whereHas('pond', function ($pondQuery) use ($user) {
                    $pondQuery->where('farmer_id', $user->id);
                });
            } elseif (!$user->isAdmin()) {
                abort(403);
            }

            return $query;
        }

        private function authorizePond($pond, $user): void
        {
            if (!$user->isAdmin() && $pond->farmer_id != $user->id) {
                abort(403, 'You cannot manage sensors for another farmer.');
            }
        }

        private function findSensor($sensorId, $user): Sensor
        {
            return $this->sensorsFor($user)->findOrFail($sensorId);
        }


    public function index(Request $request): View
    {
        $user = $request->user();

        $pondsQuery = Pond::with([
            'sensors.latestReading'
        ]);

        if ($user->isFarmer()) {
            $pondsQuery->where('farmer_id', $user->id);
        } elseif (!$user->isAdmin()) {
            abort(403);
        }

        $ponds = $pondsQuery->latest()->get();

        return view('sensors.index', compact('ponds'));
    }

        public function create(Request $request): View
        {
            $ponds = $this->pondsFor($request->user());

            return view('sensors.create', compact('ponds'));
        }

        public function store(Request $request): RedirectResponse
        {
            $data = $request->validate([
                'pond_id' => ['required', 'exists:ponds,id'],
                'sensor_code' => ['required', 'string', 'max:100', 'unique:sensors,sensor_code'],
                'sensor_type' => [
                    'required',
                    Rule::in(['dissolved_oxygen', 'water_temperature']),
                ],
                'status' => [
                    'required',
                    Rule::in(['active', 'inactive', 'maintenance']),
                ],
                'is_simulated' => ['required', 'boolean'],
                'installed_at' => ['nullable', 'date'],
                'description' => ['nullable', 'string', 'max:1000'],
            ]);

            $pond = Pond::findOrFail($data['pond_id']);
            $this->authorizePond($pond, $request->user());

            $sensor = Sensor::create($data);

            app(AuditLogService::class)->log(
                'Created',
                'Sensors',
                "Registered sensor '{$sensor->sensor_code}' for pond '{$pond->pond_name}'.",
                $sensor,
                null,
                $sensor->only([
                    'pond_id',
                    'sensor_code',
                    'sensor_type',
                    'status',
                    'is_simulated',
                    'installed_at',
                    'description',
                ])
            );

            return redirect()
                ->route('sensors.index')
                ->with('success', 'Sensor registered successfully.');
        }

        public function show(Request $request, string $sensor): View
        {
            $sensor = $this->findSensor($sensor, $request->user());

            return view('sensors.show', compact('sensor'));
        }

        public function edit(Request $request, string $sensor): View
        {
            $sensor = $this->findSensor($sensor, $request->user());
            $ponds = $this->pondsFor($request->user());

            return view('sensors.edit', compact('sensor', 'ponds'));
        }

        public function update(Request $request, string $sensor): RedirectResponse
        {
            $sensor = $this->findSensor($sensor, $request->user());

            $data = $request->validate([
                'pond_id' => ['required', 'exists:ponds,id'],
                'sensor_code' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('sensors', 'sensor_code')->ignore($sensor->id),
                ],
                'sensor_type' => [
                    'required',
                    Rule::in(['dissolved_oxygen', 'water_temperature']),
                ],
                'status' => [
                    'required',
                    Rule::in(['active', 'inactive', 'maintenance']),
                ],
                'is_simulated' => ['required', 'boolean'],
                'installed_at' => ['nullable', 'date'],
                'description' => ['nullable', 'string', 'max:1000'],
            ]);

            $pond = Pond::findOrFail($data['pond_id']);
            $this->authorizePond($pond, $request->user());

            $oldValues = $sensor->only([
                'pond_id',
                'sensor_code',
                'sensor_type',
                'status',
                'is_simulated',
                'installed_at',
                'description',
            ]);

            $sensor->update($data);

            $newValues = $sensor->only([
                'pond_id',
                'sensor_code',
                'sensor_type',
                'status',
                'is_simulated',
                'installed_at',
                'description',
            ]);

            app(AuditLogService::class)->log(
                'Updated',
                'Sensors',
                "Updated sensor '{$sensor->sensor_code}'.",
                $sensor,
                $oldValues,
                $newValues
            );

            return redirect()
                ->route('sensors.index')
                ->with('success', 'Sensor updated successfully.');
        }


            public function liveData(Request $request)
            {
                $user = $request->user();

                $pondsQuery = Pond::with('sensors.latestReading');

                if ($user->isFarmer()) {
                    $pondsQuery->where('farmer_id', $user->id);
                } elseif (!$user->isAdmin()) {
                    abort(403);
                }

                $ponds = $pondsQuery->get();

                $sensors = $ponds->flatMap(function ($pond) {
                    return $pond->sensors->map(function ($sensor) {
                        $latest = $sensor->latestReading;

                        $connected = $sensor->status === 'active'
                            && $sensor->last_reading_at
                            && $sensor->last_reading_at->greaterThan(now()->subMinutes(2));

                        return [
                            'id' => $sensor->id,
                            'value' => $latest?->value,
                            'unit' => $latest?->unit,
                            'measured_at' => $latest?->measured_at?->toIso8601String(),
                            'status' => $sensor->status,
                            'last_reading_at' => $sensor->last_reading_at?->toIso8601String(),
                            'connected' => (bool) $connected,
                        ];
                    });
                })->values();

                return response()->json([
                    'sensors' => $sensors,
                ]);
            }



            public function deactivate(Request $request, string $sensor): RedirectResponse
            {
                $sensor = $this->findSensor($sensor, $request->user());

                $oldValues = [
                    'status' => $sensor->status,
                ];

                $sensor->update(['status' => 'inactive']);

                app(AuditLogService::class)->log(
                    'Deactivated',
                    'Sensors',
                    "Deactivated sensor '{$sensor->sensor_code}'.",
                    $sensor,
                    $oldValues,
                    ['status' => 'inactive']
                );

                return redirect()
                    ->route('sensors.index')
                    ->with('success', 'Sensor deactivated successfully.');
            }
    }
