
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Register New Sensor
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6">

                @if($ponds->isEmpty())
                    <p class="text-gray-600">
                        No active ponds are available. Register an active pond first.
                    </p>
                @else
                    <form action="{{ route('sensors.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block font-medium mb-2">Assign to Pond</label>
                            <select name="pond_id"
                                    class="w-full border-gray-300 rounded"
                                    required>
                                <option value="">Select Pond</option>
                                @foreach($ponds as $pond)
                                    <option value="{{ $pond->id }}"
                                        @selected(old('pond_id') == $pond->id)>
                                        {{ $pond->pond_name }}
                                        @if(auth()->user()->isAdmin())
                                            — {{ $pond->farmer->name }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('pond_id')
                                <p class="text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-2">Sensor Code</label>
                            <input type="text" name="sensor_code"
                                   value="{{ old('sensor_code') }}"
                                   placeholder="e.g. DO_SENSOR_001"
                                   class="w-full border-gray-300 rounded"
                                   required>
                            @error('sensor_code')
                                <p class="text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-2">Sensor Type</label>
                            <select name="sensor_type"
                                    class="w-full border-gray-300 rounded"
                                    required>
                                <option value="dissolved_oxygen">
                                    Dissolved Oxygen
                                </option>
                                <option value="water_temperature">
                                    Water Temperature
                                </option>
                            </select>
                            @error('sensor_type')
                                <p class="text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-2">Sensor Source</label>
                            <select name="is_simulated"
                                    class="w-full border-gray-300 rounded"
                                    required>
                                <option value="1">Simulated Sensor</option>
                                <option value="0">Physical ESP32 Sensor</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-2">Installation Date</label>
                            <input type="date" name="installed_at"
                                   value="{{ old('installed_at') }}"
                                   class="w-full border-gray-300 rounded">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-2">Description</label>
                            <textarea name="description" rows="3"
                                      class="w-full border-gray-300 rounded">{{ old('description') }}</textarea>
                        </div>

                        <input type="hidden" name="status" value="active">

                        <div style="display:flex; gap:12px; margin-top:24px;">
                            <button type="submit"
                                style="background:#2563eb;color:white;padding:10px 24px;border-radius:6px;border:0;font-weight:600;cursor:pointer;">
                                SAVE SENSOR
                            </button>

                            <a href="{{ route('sensors.index') }}"
                               style="background:#e5e7eb;color:#111827;padding:10px 24px;border-radius:6px;text-decoration:none;">
                                CANCEL
                            </a>
                        </div>
                    </form>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
