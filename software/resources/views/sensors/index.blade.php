<x-app-layout>
    <style>
        .sensor-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            width: 100%;
        }

        .sensor-page-header h2 {
            margin: 0;
            color: #1d2b3a;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .sensor-page-header p {
            margin: 5px 0 0;
            color: #718399;
            font-size: 13px;
        }

        .sensor-header-link,
        .sensor-primary-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border-radius: 10px;
            padding: 11px 17px;
            background: #2585c7;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 5px 12px rgba(37, 133, 199, .16);
            transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
        }

        .sensor-header-link:hover,
        .sensor-primary-link:hover {
            background: #1c70ad;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 7px 16px rgba(37, 133, 199, .22);
        }

        .sensor-page {
            min-height: 100vh;
            padding: 30px 20px 44px;
            background: #f1f6fc;
        }

        .sensor-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .sensor-page-intro {
            margin-bottom: 25px;
        }

        .sensor-page-title {
            margin: 0;
            color: #1d2b3a;
            font-size: 25px;
            font-weight: 750;
            letter-spacing: -0.035em;
        }

        .sensor-page-subtitle {
            margin: 6px 0 0;
            color: #718399;
            font-size: 13px;
        }

        .sensor-success {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #bce8d1;
            border-radius: 12px;
            background: #effaf4;
            color: #18794e;
            font-size: 13px;
            font-weight: 600;
        }

        .sensor-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 27px;
        }

        .sensor-summary-card {
            position: relative;
            min-height: 126px;
            overflow: hidden;
            padding: 20px 21px;
            border: 1px solid #e1eaf2;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 5px 16px rgba(23, 55, 83, .045);
        }

        .sensor-summary-card::after {
            position: absolute;
            right: -23px;
            bottom: -43px;
            width: 105px;
            height: 105px;
            border-radius: 50%;
            background: #edf7fc;
            content: "";
        }

        .sensor-summary-label {
            position: relative;
            z-index: 1;
            color: #718399;
            font-size: 12px;
            font-weight: 600;
        }

        .sensor-summary-value {
            position: relative;
            z-index: 1;
            margin-top: 8px;
            color: #1d2b3a;
            font-size: 30px;
            font-weight: 750;
            line-height: 1.1;
            letter-spacing: -0.04em;
        }

        .sensor-summary-note {
            position: relative;
            z-index: 1;
            margin-top: 7px;
            color: #8797a9;
            font-size: 11px;
        }

        .sensor-pond-panel {
            overflow: hidden;
            margin-bottom: 22px;
            border: 1px solid #e0e9f1;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(23, 55, 83, .045);
        }

        .sensor-pond-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding: 19px 22px;
            border-bottom: 1px solid #e7eef4;
            background: linear-gradient(110deg, #fff 0%, #f5faff 100%);
        }

        .sensor-pond-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .sensor-pond-icon {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: #e8f4fb;
            color: #2585c7;
        }

        .sensor-pond-name {
            margin: 0;
            color: #1d2b3a;
            font-size: 16px;
            font-weight: 750;
        }

        .sensor-pond-location {
            margin: 4px 0 0;
            color: #718399;
            font-size: 12px;
        }

        .sensor-pond-body {
            padding: 20px 22px 22px;
        }

        .sensor-pond-body-heading {
            margin: 0 0 14px;
            color: #31465b;
            font-size: 13px;
            font-weight: 700;
        }

        .sensor-cards-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .sensor-device-card {
            min-width: 0;
            padding: 19px;
            border: 1px solid #e3ebf2;
            border-radius: 13px;
            background: #fff;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .sensor-device-card:hover {
            border-color: #c9e1f1;
            box-shadow: 0 5px 15px rgba(37, 133, 199, .07);
        }

        .sensor-device-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .sensor-device-title-wrap {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-width: 0;
        }

        .sensor-device-icon {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            width: 37px;
            height: 37px;
            border-radius: 10px;
            background: #edf6fc;
            color: #2585c7;
        }

        .sensor-device-title {
            margin: 1px 0 0;
            color: #1d2b3a;
            font-size: 14px;
            font-weight: 750;
        }

        .sensor-device-description {
            margin: 5px 0 0;
            color: #8190a1;
            font-size: 11px;
            line-height: 1.55;
        }

        .sensor-status-pill {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 750;
            line-height: 1;
            white-space: nowrap;
        }

        .sensor-status-pill::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .sensor-status--connected {
            background: #e7f7ef;
            color: #18845b;
        }

        .sensor-status--offline {
            background: #fff0f0;
            color: #c84d57;
        }

        .sensor-status--warning {
            background: #fff7e6;
            color: #a86b12;
        }

        .sensor-status--neutral {
            background: #eef2f6;
            color: #68798a;
        }

        .sensor-reading-box {
            margin-top: 19px;
            padding: 15px 16px;
            border: 1px solid #e7f0f7;
            border-radius: 11px;
            background: #f6faff;
        }

        .sensor-reading-label {
            color: #718399;
            font-size: 11px;
            font-weight: 600;
        }

        .sensor-reading-value-row {
            display: flex;
            align-items: baseline;
            gap: 7px;
            margin-top: 5px;
        }

        .sensor-reading-value {
            color: #1d2b3a;
            font-size: 31px;
            font-weight: 750;
            line-height: 1.1;
            letter-spacing: -0.04em;
            overflow-wrap: anywhere;
        }

        .sensor-reading-unit {
            color: #718399;
            font-size: 12px;
            font-weight: 600;
        }

        .sensor-reading-time {
            margin: 7px 0 0;
            color: #8797a9;
            font-size: 10px;
        }

        .sensor-info-list {
            margin-top: 16px;
            padding-top: 13px;
            border-top: 1px solid #edf1f5;
        }

        .sensor-info-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 6px 0;
            font-size: 11px;
        }

        .sensor-info-label {
            flex: 0 0 auto;
            color: #8190a1;
        }

        .sensor-info-value {
            color: #35495e;
            font-weight: 650;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .sensor-setup-warning {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 16px;
            padding: 12px 14px;
            border: 1px solid #f2dfb3;
            border-radius: 10px;
            background: #fff9eb;
            color: #946316;
            font-size: 11px;
            line-height: 1.55;
        }

        .sensor-empty-state {
            padding: 52px 24px;
            border: 1px solid #e0e9f1;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(23, 55, 83, .045);
            text-align: center;
        }

        .sensor-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin-bottom: 15px;
            border-radius: 16px;
            background: #eaf5fc;
            color: #2585c7;
        }

        .sensor-empty-title {
            margin: 0;
            color: #1d2b3a;
            font-size: 17px;
            font-weight: 750;
        }

        .sensor-empty-description {
            max-width: 470px;
            margin: 8px auto 0;
            color: #718399;
            font-size: 12px;
            line-height: 1.6;
        }

        .sensor-empty-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 19px;
            padding: 10px 16px;
            border-radius: 9px;
            background: #2585c7;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .sensor-empty-action:hover {
            background: #1c70ad;
            color: #fff;
        }

        @media (max-width: 760px) {
            .sensor-page {
                padding: 22px 13px 34px;
            }

            .sensor-page-title {
                font-size: 22px;
            }

            .sensor-summary-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .sensor-summary-card {
                min-height: 108px;
                padding: 17px;
            }

            .sensor-pond-header,
            .sensor-pond-body {
                padding-right: 16px;
                padding-left: 16px;
            }

            .sensor-cards-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 430px) {
            .sensor-page-header {
                align-items: flex-start;
            }

            .sensor-header-link {
                width: 100%;
            }

            .sensor-device-top {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <x-slot name="header">
        <div class="sensor-page-header">
            <div>
                <h2>Sensor Monitoring</h2>
                <p>Monitor the dissolved oxygen and water temperature sensors assigned to your ponds.</p>
            </div>

            <a href="{{ route('sensors.reports.index') }}" class="sensor-header-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6M8 13h8M8 17h8"/>
                </svg>
                Sensor Reports &amp; Analytics
            </a>
        </div>
    </x-slot>

    <div class="sensor-page">
        <div class="sensor-container">
            <div class="sensor-page-intro">
                <h1 class="sensor-page-title">Sensor Overview</h1>
                <p class="sensor-page-subtitle">Review sensor assignments, connection status, and the latest pond measurements.</p>
            </div>

            @if(session('success'))
                <div class="sensor-success" role="status">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="sensor-summary-grid">
                <div class="sensor-summary-card">
                    <p class="sensor-summary-label">Total Ponds</p>
                    <p class="sensor-summary-value">{{ $ponds->count() }}</p>
                    <p class="sensor-summary-note">Ponds available in your account</p>
                </div>

                <div class="sensor-summary-card">
                    <p class="sensor-summary-label">Registered Sensors</p>
                    <p class="sensor-summary-value">{{ $ponds->sum(fn ($pond) => $pond->sensors->count()) }}</p>
                    <p class="sensor-summary-note">Assigned sensor records across your ponds</p>
                </div>

                <div class="sensor-summary-card">
                    <p class="sensor-summary-label">Expected Sensors per Pond</p>
                    <p class="sensor-summary-value">2</p>
                    <p class="sensor-summary-note">Dissolved Oxygen + Water Temperature</p>
                </div>
            </div>

            @forelse($ponds as $pond)
                <section class="sensor-pond-panel">
                    <div class="sensor-pond-header">
                        <div class="sensor-pond-heading">
                            <span class="sensor-pond-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 12s3.2-6 9-6 9 6 9 6-3.2 6-9 6-9-6-9-6Z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="sensor-pond-name">{{ $pond->pond_name }}</h3>
                                <p class="sensor-pond-location">{{ $pond->location ?: 'No location specified' }}</p>
                            </div>
                        </div>

                        @php
                            $pondStatusClass = match ($pond->status) {
                                'active' => 'sensor-status--connected',
                                'maintenance' => 'sensor-status--warning',
                                default => 'sensor-status--neutral',
                            };
                        @endphp
                        <span class="sensor-status-pill {{ $pondStatusClass }}">
                            Pond {{ ucfirst($pond->status) }}
                        </span>
                    </div>

                    <div class="sensor-pond-body">
                        <h4 class="sensor-pond-body-heading">Assigned Sensors</h4>

                        <div class="sensor-cards-grid">
                            @foreach([
                                'dissolved_oxygen' => [
                                    'name' => 'Dissolved Oxygen',
                                    'unit' => 'mg/L',
                                    'description' => 'Measures the amount of oxygen dissolved in pond water.',
                                ],
                                'water_temperature' => [
                                    'name' => 'Water Temperature',
                                    'unit' => '°C',
                                    'description' => 'Measures the temperature of the pond water.',
                                ],
                            ] as $type => $details)
                                @php
                                    $sensor = $pond->sensors->firstWhere('sensor_type', $type);
                                    $sensorId = $sensor?->id;

                                    $connected = $sensor
                                        && $sensor->last_reading_at
                                        && $sensor->last_reading_at->greaterThan(now()->subMinutes(2))
                                        && $sensor->status === 'active';

                                    $statusText = !$sensor
                                        ? 'Not Assigned'
                                        : ($sensor->status === 'inactive'
                                            ? 'Inactive'
                                            : ($sensor->status === 'maintenance'
                                                ? 'Maintenance'
                                                : ($connected
                                                    ? 'Connected'
                                                    : ($sensor->last_reading_at ? 'Offline' : 'Not Connected'))));

                                    $statusClass = match ($statusText) {
                                        'Connected' => 'sensor-status--connected',
                                        'Offline' => 'sensor-status--offline',
                                        'Maintenance' => 'sensor-status--warning',
                                        default => 'sensor-status--neutral',
                                    };
                                @endphp

                                <article class="sensor-device-card">
                                    <div class="sensor-device-top">
                                        <div class="sensor-device-title-wrap">
                                            <span class="sensor-device-icon" aria-hidden="true">
                                                @if($type === 'dissolved_oxygen')
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 3v3M6.5 5.5l2 2M17.5 5.5l-2 2M4 12h16M6 16c1.5 2 3.5 3 6 3s4.5-1 6-3"/>
                                                        <circle cx="12" cy="12" r="1.5"/>
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M14 14.76V5a2 2 0 0 0-4 0v9.76a4 4 0 1 0 4 0Z"/>
                                                        <path d="M12 11v7"/>
                                                    </svg>
                                                @endif
                                            </span>
                                            <div>
                                                <h5 class="sensor-device-title">{{ $details['name'] }}</h5>
                                                <p class="sensor-device-description">{{ $details['description'] }}</p>
                                            </div>
                                        </div>

                                        <span
                                            @if($sensorId)
                                                id="sensor-status-{{ $sensorId }}"
                                            @endif
                                            class="sensor-status-pill {{ $statusClass }}"
                                        >
                                            {{ $statusText }}
                                        </span>
                                    </div>

                                    <div class="sensor-reading-box">
                                        <p class="sensor-reading-label">Latest Reading</p>
                                        <div class="sensor-reading-value-row">
                                            <span
                                                @if($sensorId)
                                                    id="sensor-value-{{ $sensorId }}"
                                                @endif
                                                class="sensor-reading-value"
                                            >{{ $sensor?->latestReading?->value ?? '--' }}</span>
                                            <span class="sensor-reading-unit">{{ $details['unit'] }}</span>
                                        </div>
                                        <p
                                            @if($sensorId)
                                                id="sensor-time-{{ $sensorId }}"
                                            @endif
                                            class="sensor-reading-time"
                                        >
                                            @if($sensor?->latestReading)
                                                Recorded: {{ $sensor->latestReading->measured_at->format('M d, Y h:i:s A') }}
                                            @else
                                                Awaiting first sensor reading
                                            @endif
                                        </p>
                                    </div>

                                    <div class="sensor-info-list">
                                        <div class="sensor-info-row">
                                            <span class="sensor-info-label">Sensor Code</span>
                                            <span class="sensor-info-value">{{ $sensor?->sensor_code ?? 'Not assigned' }}</span>
                                        </div>

                                        <div class="sensor-info-row">
                                            <span class="sensor-info-label">Source</span>
                                            <span class="sensor-info-value">{{ $sensor ? ($sensor->is_simulated ? 'Simulation' : 'ESP32 Hardware') : 'Not assigned' }}</span>
                                        </div>

                                        <div class="sensor-info-row">
                                            <span class="sensor-info-label">Last Communication</span>
                                            <span
                                                @if($sensorId)
                                                    id="sensor-communication-{{ $sensorId }}"
                                                @endif
                                                class="sensor-info-value"
                                            >{{ $sensor?->last_reading_at?->format('M d, Y h:i A') ?? 'No communication yet' }}</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        @if($pond->sensors->count() !== 2)
                            <div class="sensor-setup-warning" role="status">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m10.3 3.9-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0Z"/>
                                    <path d="M12 9v4M12 17h.01"/>
                                </svg>
                                <span>This pond does not currently have both expected sensor records. Please check its sensor setup.</span>
                            </div>
                        @endif
                    </div>
                </section>
            @empty
                <div class="sensor-empty-state">
                    <span class="sensor-empty-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12s3.2-6 9-6 9 6 9 6-3.2 6-9 6-9-6-9-6Z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                    </span>
                    <h3 class="sensor-empty-title">No Ponds Available</h3>
                    <p class="sensor-empty-description">Register a pond first. FeedSense will automatically assign its two supported sensors.</p>
                    <a href="{{ route('ponds.create') }}" class="sensor-empty-action">Register a Pond</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Live Sensor Updates -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const liveDataUrl = @json(route('sensors.live-data'));

            async function updateSensorReadings() {
                try {
                    const response = await fetch(liveDataUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Unable to retrieve sensor readings.');
                    }

                    const data = await response.json();

                    data.sensors.forEach(sensor => {
                        const valueElement = document.getElementById(`sensor-value-${sensor.id}`);
                        const timeElement = document.getElementById(`sensor-time-${sensor.id}`);
                        const statusElement = document.getElementById(`sensor-status-${sensor.id}`);
                        const communicationElement = document.getElementById(`sensor-communication-${sensor.id}`);

                        if (valueElement) {
                            valueElement.textContent = sensor.value ?? '--';
                        }

                        if (timeElement) {
                            timeElement.textContent = sensor.measured_at
                                ? 'Recorded: ' + new Date(sensor.measured_at).toLocaleString('en-PH', {
                                    timeZone: 'Asia/Manila',
                                    dateStyle: 'medium',
                                    timeStyle: 'medium'
                                })
                                : 'Awaiting first sensor reading';
                        }

                        if (statusElement) {
                            let statusText;
                            let statusClass;

                            if (sensor.status === 'inactive') {
                                statusText = 'Inactive';
                                statusClass = 'sensor-status--neutral';
                            } else if (sensor.status === 'maintenance') {
                                statusText = 'Maintenance';
                                statusClass = 'sensor-status--warning';
                            } else if (sensor.connected) {
                                statusText = 'Connected';
                                statusClass = 'sensor-status--connected';
                            } else if (sensor.last_reading_at) {
                                statusText = 'Offline';
                                statusClass = 'sensor-status--offline';
                            } else {
                                statusText = 'Not Connected';
                                statusClass = 'sensor-status--neutral';
                            }

                            statusElement.textContent = statusText;
                            statusElement.className = 'sensor-status-pill ' + statusClass;
                        }

                        if (communicationElement) {
                            communicationElement.textContent = sensor.last_reading_at
                                ? new Date(sensor.last_reading_at).toLocaleString('en-PH', {
                                    timeZone: 'Asia/Manila',
                                    dateStyle: 'medium',
                                    timeStyle: 'short'
                                })
                                : 'No communication yet';
                        }
                    });
                } catch (error) {
                    console.error('FeedSense live update error:', error);
                }
            }

            updateSensorReadings();
            setInterval(updateSensorReadings, 10000);
        });
    </script>
</x-app-layout>
