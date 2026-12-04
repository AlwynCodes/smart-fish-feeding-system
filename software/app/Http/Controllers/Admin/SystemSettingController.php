<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SystemSettingController extends Controller
{
    /**
     * Display system settings.
     */
    public function index(): View
    {
        $settings = [
            'system_name' => SystemSetting::getValue('system_name', 'FeedSense'),
            'system_description' => SystemSetting::getValue(
                'system_description',
                'Smart Fishpond Monitoring and Management System'
            ),
            'contact_email' => SystemSetting::getValue('contact_email', ''),

            'warning_notifications' => SystemSetting::getValue(
                'warning_notifications',
                '1'
            ),
            'critical_notifications' => SystemSetting::getValue(
                'critical_notifications',
                '1'
            ),

            'sensor_simulation_enabled' => SystemSetting::getValue(
                'sensor_simulation_enabled',
                '1'
            ),
            'simulation_interval' => SystemSetting::getValue(
                'simulation_interval',
                '1'
            ),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update system settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'system_name' => ['required', 'string', 'max:100'],
            'system_description' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email', 'max:255'],

            'warning_notifications' => ['required', 'boolean'],
            'critical_notifications' => ['required', 'boolean'],

            'sensor_simulation_enabled' => ['required', 'boolean'],
            'simulation_interval' => [
                'required',
                'integer',
                'min:1',
                'max:60',
            ],
        ]);

        SystemSetting::setValue(
            'system_name',
            $validated['system_name'],
            'general'
        );

        SystemSetting::setValue(
            'system_description',
            $validated['system_description'] ?? '',
            'general'
        );

        SystemSetting::setValue(
            'contact_email',
            $validated['contact_email'] ?? '',
            'general'
        );

        SystemSetting::setValue(
            'warning_notifications',
            $validated['warning_notifications'],
            'notifications'
        );

        SystemSetting::setValue(
            'critical_notifications',
            $validated['critical_notifications'],
            'notifications'
        );

        SystemSetting::setValue(
            'sensor_simulation_enabled',
            $validated['sensor_simulation_enabled'],
            'operations'
        );

        SystemSetting::setValue(
            'simulation_interval',
            $validated['simulation_interval'],
            'operations'
        );

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'System settings updated successfully.');
    }
}
