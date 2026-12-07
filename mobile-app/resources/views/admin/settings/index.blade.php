
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                System Settings
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage FeedSense configuration and system preferences.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div style="background-color: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 14px 18px; border-radius: 8px; font-weight: 500; margin-bottom: 20px;">
                    <span style="margin-right: 8px;">✓</span>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                    <p class="font-semibold">Please check the following:</p>
                    <ul class="list-disc ml-5 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')

                <!-- General Settings -->
                <section class="bg-white shadow-sm rounded-xl border border-gray-200 p-6 mb-6">
                    <div class="mb-5">
                        <h3 class="text-lg font-semibold text-gray-800">
                            General Settings
                        </h3>
                        <p class="text-sm text-gray-500">
                            Basic information about your FeedSense system.
                        </p>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label for="system_name" class="block text-sm font-medium text-gray-700">
                                System Name
                            </label>
                            <input
                                type="text"
                                id="system_name"
                                name="system_name"
                                value="{{ old('system_name', $settings['system_name']) }}"
                                required
                                maxlength="100"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                            >
                        </div>

                        <div>
                            <label for="system_description" class="block text-sm font-medium text-gray-700">
                                System Description
                            </label>
                            <textarea
                                id="system_description"
                                name="system_description"
                                rows="3"
                                maxlength="500"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                            >{{ old('system_description', $settings['system_description']) }}</textarea>
                        </div>

                        <div>
                            <label for="contact_email" class="block text-sm font-medium text-gray-700">
                                Contact Email
                            </label>
                            <input
                                type="email"
                                id="contact_email"
                                name="contact_email"
                                value="{{ old('contact_email', $settings['contact_email']) }}"
                                maxlength="255"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                            >
                        </div>
                    </div>
                </section>

                <!-- Notification Settings -->
                <section class="bg-white shadow-sm rounded-xl border border-gray-200 p-6 mb-6">
                    <div class="mb-5">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Alert Notification Settings
                        </h3>
                        <p class="text-sm text-gray-500">
                            Choose which alert severities can generate farmer notifications.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <label class="flex items-center justify-between gap-4">
                            <div>
                                <span class="block text-sm font-medium text-gray-800">
                                    Warning Notifications
                                </span>
                                <span class="text-sm text-gray-500">
                                    Allow notifications for warning-level pond conditions.
                                </span>
                            </div>

                            <input
                                type="hidden"
                                name="warning_notifications"
                                value="0"
                            >
                            <input
                                type="checkbox"
                                name="warning_notifications"
                                value="1"
                                {{ old('warning_notifications', $settings['warning_notifications']) == '1' ? 'checked' : '' }}
                                class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500"
                            >
                        </label>

                        <hr>

                        <label class="flex items-center justify-between gap-4">
                            <div>
                                <span class="block text-sm font-medium text-gray-800">
                                    Critical Notifications
                                </span>
                                <span class="text-sm text-gray-500">
                                    Allow notifications for critical pond conditions.
                                </span>
                            </div>

                            <input
                                type="hidden"
                                name="critical_notifications"
                                value="0"
                            >
                            <input
                                type="checkbox"
                                name="critical_notifications"
                                value="1"
                                {{ old('critical_notifications', $settings['critical_notifications']) == '1' ? 'checked' : '' }}
                                class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500"
                            >
                        </label>
                    </div>
                </section>

                <!-- Operational Settings -->
                <section class="bg-white shadow-sm rounded-xl border border-gray-200 p-6 mb-6">
                    <div class="mb-5">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Operational Settings
                        </h3>
                        <p class="text-sm text-gray-500">
                            Configure sensor simulation for development and demonstration.
                        </p>
                    </div>

                    <div class="space-y-5">
                        <label class="flex items-center justify-between gap-4">
                            <div>
                                <span class="block text-sm font-medium text-gray-800">
                                    Enable Sensor Simulation
                                </span>
                                <span class="text-sm text-gray-500">
                                    Allow the system to generate simulated sensor readings.
                                </span>
                            </div>

                            <input
                                type="hidden"
                                name="sensor_simulation_enabled"
                                value="0"
                            >
                            <input
                                type="checkbox"
                                name="sensor_simulation_enabled"
                                value="1"
                                {{ old('sensor_simulation_enabled', $settings['sensor_simulation_enabled']) == '1' ? 'checked' : '' }}
                                class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500"
                            >
                        </label>

                        <div>
                            <label for="simulation_interval" class="block text-sm font-medium text-gray-700">
                                Simulation Interval
                            </label>

                            <div class="mt-1 flex items-center gap-3">
                                <input
                                    type="number"
                                    id="simulation_interval"
                                    name="simulation_interval"
                                    min="1"
                                    max="60"
                                    value="{{ old('simulation_interval', $settings['simulation_interval']) }}"
                                    required
                                    class="block w-32 rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                                >
                                <span class="text-sm text-gray-500">minutes</span>
                            </div>

                            <p class="text-xs text-gray-500 mt-2">
                                Allowed interval: 1 to 60 minutes. This setting will be connected to the scheduler in a later step.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Save Button -->
                <div class="flex justify-end">
                   <button
                        type="submit"
                        style="background-color: #15803d; color: white; padding: 12px 24px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer;"
                    >
                        Save System Settings
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
