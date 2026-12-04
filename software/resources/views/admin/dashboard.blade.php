
<x-app-layout>
    <style>
        :root {
            --fs-ocean: #142D4A;
            --fs-primary: #2585C7;
            --fs-sky: #62B6E8;
            --fs-bg: #F1F6FC;
            --fs-card: #FFFFFF;
            --fs-text: #1D2B3A;
            --fs-muted: #718399;
            --fs-border: #E1EAF3;
            --fs-shadow: 0 8px 24px rgba(20, 45, 74, .055);
        }

        .dashboard-wrapper {
            min-height: 100vh;
            padding: 34px 24px 48px;
            background: var(--fs-bg);
            color: var(--fs-text);
        }

        .dashboard-container { max-width: 1480px; margin: 0 auto; }
        .dashboard-header {
            display: flex; justify-content: space-between; align-items: flex-start;
            flex-wrap: wrap; gap: 16px; margin-bottom: 30px;
        }
        .dashboard-title {
            margin: 0; color: var(--fs-ocean); font-size: clamp(24px, 3vw, 30px);
            font-weight: 800; letter-spacing: -.035em; line-height: 1.2;
        }
        .dashboard-subtitle { margin: 9px 0 0; color: var(--fs-muted); font-size: 14px; line-height: 1.6; }
        .refresh-label {
            display: inline-flex; align-items: center; gap: 7px; margin: 12px 0 0;
            padding: 6px 10px; border: 1px solid var(--fs-border); border-radius: 999px;
            background: rgba(255,255,255,.72); color: var(--fs-muted); font-size: 11px;
        }
        .section-title {
            display: flex; align-items: center; gap: 10px; margin: 28px 0 14px;
            color: var(--fs-ocean); font-size: 16px; font-weight: 800; letter-spacing: -.01em;
        }
        .section-title::before { content: ''; width: 4px; height: 19px; border-radius: 8px; background: var(--fs-primary); }
        .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 25px; }
        .sensor-stats-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 14px; margin-bottom: 28px; }
        .stat-card {
            position: relative; min-width: 0; overflow: hidden; padding: 20px 21px;
            border: 1px solid var(--fs-border); border-radius: 16px; background: var(--fs-card);
            box-shadow: var(--fs-shadow); transition: transform .18s ease, box-shadow .18s ease;
        }
        .stat-card::after {
            position: absolute; right: -22px; bottom: -32px; width: 92px; height: 92px;
            border-radius: 50%; background: rgba(98,182,232,.09); content: '';
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(20,45,74,.09); }
        .stat-label { position: relative; z-index: 1; margin: 0; color: var(--fs-muted); font-size: 12px; font-weight: 600; }
        .stat-value { position: relative; z-index: 1; margin: 9px 0 0; font-size: clamp(25px, 2.4vw, 31px); font-weight: 800; line-height: 1.15; letter-spacing: -.04em; }
        .stat-dark { color: var(--fs-ocean); }
        .stat-blue { color: var(--fs-primary); }
        .stat-purple { color: #7357B8; }
        .stat-green { color: #16845B; }
        .stat-red { color: #D34E58; }
        .stat-orange { color: #C77A25; }
        .stat-yellow { color: #B58A19; }
        .stat-gray { color: #718399; }

        .dashboard-panel {
            overflow: hidden; margin-bottom: 22px; border: 1px solid var(--fs-border);
            border-radius: 17px; background: var(--fs-card); box-shadow: var(--fs-shadow);
        }
        .panel-header {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
            gap: 12px; padding: 19px 22px; border-bottom: 1px solid var(--fs-border);
            background: linear-gradient(110deg, #FFFFFF 0%, #F9FCFF 100%);
        }
        .panel-title { margin: 0; color: var(--fs-ocean); font-size: 16px; font-weight: 800; letter-spacing: -.015em; }
        .panel-description { margin: 5px 0 0; color: var(--fs-muted); font-size: 12px; line-height: 1.5; }
        .panel-link {
            display: inline-flex; align-items: center; gap: 5px; padding: 8px 12px;
            border: 1px solid #D7EAF8; border-radius: 9px; background: #F1F8FE;
            color: var(--fs-primary); font-size: 12px; font-weight: 700; text-decoration: none;
            transition: background .18s ease, border-color .18s ease;
        }
        .panel-link:hover { border-color: #B9DDF4; background: #E6F3FC; color: var(--fs-ocean); }
        .table-scroll { width: 100%; overflow-x: auto; }
        .dashboard-table { width: 100%; min-width: 650px; border-collapse: collapse; text-align: left; }
        .dashboard-table th {
            padding: 13px 17px; background: #F5F9FD; color: #718399; font-size: 10px;
            font-weight: 800; letter-spacing: .075em; white-space: nowrap;
        }
        .dashboard-table td { padding: 15px 17px; border-top: 1px solid #EDF2F7; color: #46596D; font-size: 12px; }
        .dashboard-table tbody tr { transition: background .15s ease; }
        .dashboard-table tbody tr:hover { background: #F8FBFE; }
        .table-primary { color: var(--fs-ocean) !important; font-weight: 700; }
        .table-muted { color: var(--fs-muted) !important; }
        .status-badge {
            display: inline-flex; align-items: center; padding: 5px 10px; border-radius: 999px;
            font-size: 10px; font-weight: 800; letter-spacing: .01em; white-space: nowrap;
        }
        .status-active { background: #E5F6EE; color: #16734F; }
        .status-inactive { background: #EEF2F6; color: #637386; }
        .status-maintenance { background: #FFF3DD; color: #98621A; }
        .severity-warning { background: #FFF3DD; color: #98621A; }
        .severity-critical { background: #FDEBEC; color: #B93845; }
        .alert-row, .activity-row {
            display: flex; justify-content: space-between; align-items: center; gap: 15px;
            padding: 17px 22px; border-bottom: 1px solid #EDF2F7; transition: background .15s ease;
        }
        .alert-row:last-child, .activity-row:last-child { border-bottom: none; }
        .alert-row:hover, .activity-row:hover { background: #F8FBFE; }
        .alert-title, .activity-title { margin: 0; color: var(--fs-ocean); font-size: 13px; font-weight: 750; }
        .alert-details, .activity-details { margin: 5px 0 0; color: var(--fs-muted); font-size: 11px; line-height: 1.6; }
        .alert-meta, .activity-meta { margin: 5px 0 0; color: #91A1B2; font-size: 10px; }
        .alert-right { display: flex; align-items: center; gap: 9px; flex-shrink: 0; }
        .empty-state { padding: 30px 20px; color: #91A1B2; font-size: 12px; text-align: center; }

        @media (max-width: 1100px) { .sensor-stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 760px) {
            .dashboard-wrapper { padding: 24px 14px 36px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .sensor-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .stat-card { padding: 16px; border-radius: 13px; }
            .stat-value { font-size: 25px; }
            .panel-header { align-items: flex-start; padding: 17px; }
            .alert-row, .activity-row { align-items: flex-start; flex-direction: column; padding: 16px 17px; }
            .alert-right { align-self: flex-start; }
        }
        @media (max-width: 390px) {
            .dashboard-wrapper { padding-right: 10px; padding-left: 10px; }
            .stats-grid, .sensor-stats-grid { grid-template-columns: 1fr; }
            .dashboard-title { font-size: 23px; }
        }
    </style>

    <div class="dashboard-wrapper">
        <div class="dashboard-container">

            {{-- Dashboard Header --}}
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Administrator Dashboard</h1>
                    <p class="dashboard-subtitle">
                        Monitor your FeedSense system, ponds, sensors, and user activities.
                    </p>
                    <p class="refresh-label">
                        Last page refresh: {{ now()->format('F d, Y h:i A') }}
                    </p>
                </div>
            </div>

            {{-- User Overview --}}
            <h2 class="section-title">User Overview</h2>

            <div class="stats-grid">
                @foreach ([
                    ['Total Users', $totalUsers, 'stat-dark'],
                    ['Farmers', $totalFarmers, 'stat-blue'],
                    ['Administrators', $totalAdmins, 'stat-purple'],
                    ['Active Users', $activeUsers, 'stat-green'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Pond Overview --}}
            <h2 class="section-title">Pond Overview</h2>

            <div class="stats-grid">
                @foreach ([
                    ['Total Ponds', $totalPonds, 'stat-dark'],
                    ['Active Ponds', $activePonds, 'stat-green'],
                    ['Inactive Ponds', $inactivePonds, 'stat-gray'],
                    ['Maintenance', $maintenancePonds, 'stat-orange'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Sensor and Alert Overview --}}
            <h2 class="section-title">Sensor and Alert Monitoring</h2>

            <div class="sensor-stats-grid">
                @foreach ([
                    ['Total Sensors', $totalSensors, 'stat-dark'],
                    ['Online Sensors', $onlineSensors, 'stat-green'],
                    ['Offline Sensors', $offlineSensors, 'stat-red'],
                    ['Active Alerts', $activeAlerts, 'stat-orange'],
                    ['Warning Alerts', $warningAlerts, 'stat-yellow'],
                    ['Critical Alerts', $criticalAlerts, 'stat-red'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Pond Monitoring --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Pond Monitoring Overview</h2>
                        <p class="panel-description">
                            Latest sensor readings for registered ponds.
                        </p>
                    </div>

                    <a href="{{ route('ponds.index') }}" class="panel-link">
                        View All Ponds →
                    </a>
                </div>

                <div class="table-scroll">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>POND</th>
                                <th>FARMER</th>
                                <th>DISSOLVED OXYGEN</th>
                                <th>TEMPERATURE</th>
                                <th>POND STATUS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($ponds as $pond)
                                @php
                                    $doSensor = $pond->sensors->firstWhere('sensor_type', 'dissolved_oxygen');
                                    $tempSensor = $pond->sensors->firstWhere('sensor_type', 'water_temperature');

                                    $doReading = $doSensor?->latestReading;
                                    $tempReading = $tempSensor?->latestReading;
                                @endphp

                                <tr>
                                    <td class="table-primary">{{ $pond->pond_name }}</td>

                                    <td>{{ $pond->farmer?->name ?? 'Unassigned' }}</td>

                                    <td>
                                        @if ($doReading)
                                            <strong>{{ number_format((float) $doReading->value, 2) }}</strong>
                                            {{ $doReading->unit }}
                                        @else
                                            <span class="table-muted">No readings</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($tempReading)
                                            <strong>{{ number_format((float) $tempReading->value, 2) }}</strong>
                                            {{ $tempReading->unit }}
                                        @else
                                            <span class="table-muted">No readings</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="status-badge
                                            {{ $pond->status === 'active' ? 'status-active' : ($pond->status === 'maintenance' ? 'status-maintenance' : 'status-inactive') }}">
                                            {{ ucfirst($pond->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty-state">
                                        No ponds have been registered.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent Alerts --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Recent Alerts</h2>
                        <p class="panel-description">
                            Latest pond monitoring alerts and their current status.
                        </p>
                    </div>

                    <a href="{{ route('alerts.index') }}" class="panel-link">
                        View All Alerts →
                    </a>
                </div>

                @forelse ($recentAlerts as $alert)
                    <div class="alert-row">
                        <div>
                            <p class="alert-title">{{ $alert->title }}</p>

                            <p class="alert-details">
                                {{ $alert->pond?->pond_name ?? 'Unknown pond' }}
                                · {{ ucfirst(str_replace('_', ' ', $alert->sensor_type)) }}
                                · {{ $alert->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <div class="alert-right">
                            <span class="status-badge {{ $alert->severity === 'critical' ? 'severity-critical' : 'severity-warning' }}">
                                {{ ucfirst($alert->severity) }}
                            </span>

                            <span class="table-muted" style="font-size: 12px;">
                                {{ ucfirst($alert->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        No alerts recorded yet.
                    </div>
                @endforelse
            </div>

            {{-- Latest Sensor Readings --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Latest Sensor Readings</h2>
                        <p class="panel-description">
                            Most recent measurements received from pond sensors.
                        </p>
                    </div>

                    <a href="{{ route('sensors.index') }}" class="panel-link">
                        View Sensors →
                    </a>
                </div>

                <div class="table-scroll">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>POND</th>
                                <th>SENSOR TYPE</th>
                                <th>READING</th>
                                <th>DATE & TIME</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($recentReadings as $reading)
                                <tr>
                                    <td class="table-primary">
                                        {{ $reading->pond?->pond_name ?? 'Unknown pond' }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $reading->sensor?->sensor_type ?? 'Unknown')) }}
                                    </td>

                                    <td class="table-primary">
                                        {{ number_format((float) $reading->value, 2) }}
                                        {{ $reading->unit }}
                                    </td>

                                    <td class="table-muted">
                                        {{ $reading->measured_at->format('M d, Y h:i A') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-state">
                                        No sensor readings available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent System Activities --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Recent System Activities</h2>
                        <p class="panel-description">
                            Latest recorded actions performed across FeedSense.
                        </p>
                    </div>

                    <a href="{{ route('admin.audit-logs.index') }}" class="panel-link">
                        View Audit Logs →
                    </a>
                </div>

                @forelse ($recentActivities as $activity)
                    <div class="activity-row">
                        <div>
                            <p class="activity-title">
                                {{ $activity->user?->name ?? 'System' }}
                                <span style="font-weight: 400; color: #6b7280;">
                                    · {{ ucfirst(str_replace('_', ' ', $activity->action)) }}
                                </span>
                            </p>

                            <p class="activity-details">
                                {{ $activity->description }}
                            </p>

                            <p class="activity-meta">
                                {{ $activity->created_at->format('M d, Y h:i A') }}
                                · {{ $activity->module }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        No system activities recorded.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
