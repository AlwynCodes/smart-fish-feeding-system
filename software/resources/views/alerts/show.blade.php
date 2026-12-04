
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Alert Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $alert->title }}
                    </h3>
                    <p class="text-gray-600 mt-1">
                        Complete information about this pond alert.
                    </p>
                </div>

                <a href="{{ route('alerts.index') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-semibold">
                    Back to Alerts
                </a>
            </div>

            {{-- Alert status --}}
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex flex-wrap gap-3 mb-4">
                    <span class="px-3 py-1 text-sm font-semibold rounded-full
                        {{ $alert->severity === 'critical'
                            ? 'bg-red-100 text-red-800'
                            : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($alert->severity) }}
                    </span>

                    <span class="px-3 py-1 text-sm font-semibold rounded-full
                        {{ $alert->status === 'active'
                            ? 'bg-red-100 text-red-800'
                            : ($alert->status === 'acknowledged'
                                ? 'bg-yellow-100 text-yellow-800'
                                : 'bg-green-100 text-green-800') }}">
                        {{ ucfirst($alert->status) }}
                    </span>
                </div>

                <h4 class="font-semibold text-gray-800 mb-2">
                    Alert Description
                </h4>

                <p class="text-gray-600">
                    {{ $alert->message }}
                </p>
            </div>

            {{-- Pond and sensor information --}}
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">
                    Pond and Sensor Information
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <p class="text-sm text-gray-500">Pond Name</p>
                        <p class="font-semibold text-gray-800">
                            {{ $alert->pond->pond_name ?? 'Unknown Pond' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Pond Location</p>
                        <p class="font-semibold text-gray-800">
                            {{ $alert->pond->location ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Fish Species</p>
                        <p class="font-semibold text-gray-800">
                            {{ $alert->pond->fish_species ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Sensor Code</p>
                        <p class="font-semibold text-gray-800">
                            {{ $alert->sensor->sensor_code ?? 'Unknown Sensor' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Sensor Type</p>
                        <p class="font-semibold text-gray-800">
                            {{ $alert->sensor_type === 'dissolved_oxygen'
                                ? 'Dissolved Oxygen'
                                : 'Water Temperature' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Sensor Reading</p>
                        <p class="font-semibold text-gray-800">
                            {{ number_format((float) $alert->triggered_value, 3) }}
                            {{ $alert->sensor_type === 'dissolved_oxygen' ? 'mg/L' : '°C' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Threshold information --}}
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">
                    Threshold Information
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <p class="text-sm text-gray-500">Threshold Value at Trigger</p>
                        <p class="text-xl font-bold text-gray-800">
                            {{ number_format((float) $alert->threshold_value, 2) }}
                            {{ $alert->sensor_type === 'dissolved_oxygen' ? 'mg/L' : '°C' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Recorded Sensor Reading</p>
                        <p class="text-xl font-bold text-gray-800">
                            {{ number_format((float) $alert->triggered_value, 3) }}
                            {{ $alert->sensor_type === 'dissolved_oxygen' ? 'mg/L' : '°C' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Alert history --}}
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">
                    Alert History
                </h4>

                <div class="space-y-5">
                    <div>
                        <p class="text-sm text-gray-500">Date Triggered</p>
                        <p class="font-semibold text-gray-800">
                            {{ $alert->created_at->timezone('Asia/Manila')->format('F d, Y - h:i A') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Acknowledged By</p>
                        <p class="font-semibold text-gray-800">
                            {{ $alert->acknowledgedBy->name ?? 'Not yet acknowledged' }}
                        </p>
                        @if ($alert->acknowledged_at)
                            <p class="text-sm text-gray-500">
                                {{ $alert->acknowledged_at->timezone('Asia/Manila')->format('F d, Y - h:i A') }}
                            </p>
                        @endif
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Resolved By</p>
                        <p class="font-semibold text-gray-800">
                            {{ $alert->resolvedBy->name ?? 'Not yet resolved' }}
                        </p>
                        @if ($alert->resolved_at)
                            <p class="text-sm text-gray-500">
                                {{ $alert->resolved_at->timezone('Asia/Manila')->format('F d, Y - h:i A') }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Related sensor reading --}}
            @if ($alert->sensorReading)
                <div class="bg-white rounded-lg shadow p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">
                        Linked Sensor Reading
                    </h4>

                    <p class="text-sm text-gray-500">Measurement Time</p>
                    <p class="font-semibold text-gray-800">
                        {{ $alert->sensorReading->measured_at->timezone('Asia/Manila')->format('F d, Y - h:i:s A') }}
                    </p>

                    <p class="text-sm text-gray-500 mt-3">Recorded Value</p>
                    <p class="font-semibold text-gray-800">
                        {{ number_format((float) $alert->sensorReading->value, 3) }}
                        {{ $alert->sensorReading->unit }}
                    </p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
