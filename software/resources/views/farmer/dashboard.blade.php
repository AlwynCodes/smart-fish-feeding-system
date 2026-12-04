
<x-app-layout>
    <style>
        .farmer-dashboard {
            --fs-navy: #142D4A;
            --fs-blue: #2585C7;
            --fs-sky: #62B6E8;
            --fs-bg: #F1F6FC;
            --fs-text: #1D2B3A;
            --fs-muted: #718399;
            background: var(--fs-bg);
            min-height: 100vh;
            padding: 32px 28px;
            color: var(--fs-text);
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .dashboard-header {
            margin-bottom: 25px;
        }

        .dashboard-title {
            font-size: 28px;
            font-weight: 750;
            letter-spacing: -0.035em;
            color: var(--fs-navy);
            line-height: 1.2;
        }

        .dashboard-subtitle {
            color: var(--fs-muted);
            font-size: 14px;
            margin-top: 7px;
            line-height: 1.6;
        }

        .section-title {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 700;
            color: var(--fs-navy);
            margin: 27px 0 14px;
        }

        .section-title::before {
            content: "";
            display: block;
            width: 4px;
            height: 19px;
            border-radius: 999px;
            background: var(--fs-blue);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 26px;
        }

        .sensor-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 26px;
        }

        .stat-card {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid #DFE9F3;
            border-radius: 15px;
            padding: 20px 21px;
            box-shadow: 0 5px 18px rgba(28, 65, 101, 0.045);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            z-index: -1;
            width: 92px;
            height: 92px;
            right: -27px;
            bottom: -45px;
            border-radius: 50%;
            background: #EFF8FD;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            border-color: #C9DFEF;
            box-shadow: 0 9px 24px rgba(28, 65, 101, 0.08);
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--fs-muted);
            letter-spacing: .01em;
        }

        .stat-value {
            font-size: 29px;
            font-weight: 750;
            margin-top: 8px;
            line-height: 1.15;
            letter-spacing: -0.035em;
        }

        .dark { color: var(--fs-navy); }
        .blue { color: var(--fs-blue); }
        .green { color: #168765; }
        .red { color: #D6535B; }
        .orange { color: #C98228; }
        .purple { color: #795BB4; }
        .gray { color: #7B8A9B; }

        .dashboard-panel {
            background: #FFFFFF;
            border: 1px solid #DFE9F3;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 23px;
            box-shadow: 0 5px 18px rgba(28, 65, 101, 0.045);
        }

        .panel-header {
            padding: 18px 21px;
            border-bottom: 1px solid #E7EEF5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--fs-navy);
        }

        .panel-description {
            font-size: 12px;
            color: var(--fs-muted);
            margin-top: 5px;
            line-height: 1.5;
        }

        .panel-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #247DB8;
            background: #F1F8FD;
            border: 1px solid #D8EAF7;
            border-radius: 8px;
            padding: 8px 11px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background .18s ease, border-color .18s ease;
        }

        .panel-link:hover {
            background: #E5F2FB;
            border-color: #BFDDF1;
            text-decoration: none;
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 650px;
        }

        .dashboard-table th {
            background: #F5F9FC;
            color: #718399;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .065em;
            padding: 13px 16px;
            white-space: nowrap;
        }

        .dashboard-table td {
            padding: 15px 16px;
            border-top: 1px solid #EAF0F5;
            font-size: 12px;
            color: #526579;
            vertical-align: middle;
        }

        .dashboard-table tbody tr {
            transition: background .15s ease;
        }

        .dashboard-table tbody tr:hover {
            background: #F8FBFE;
        }

        .table-primary {
            font-weight: 700;
            color: var(--fs-navy) !important;
        }

        .table-muted {
            color: #8A9AAC !important;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
        }

        .status-active {
            background: #E5F6EF;
            color: #187B59;
        }

        .status-inactive {
            background: #EEF2F6;
            color: #647487;
        }

        .status-maintenance {
            background: #FFF4DF;
            color: #98651A;
        }

        .severity-warning {
            background: #FFF4DF;
            color: #98651A;
        }

        .severity-critical {
            background: #FDEBEC;
            color: #B83E48;
        }

        .alert-row {
            padding: 16px 21px;
            border-bottom: 1px solid #EDF2F6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            transition: background .15s ease;
        }

        .alert-row:last-child {
            border-bottom: none;
        }

        .alert-row:hover {
            background: #F8FBFE;
        }

        .alert-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--fs-navy);
        }

        .alert-details {
            font-size: 11px;
            color: var(--fs-muted);
            margin-top: 5px;
            line-height: 1.5;
        }

        .alert-right {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .empty-state {
            padding: 30px 20px;
            text-align: center;
            color: #8A9AAC;
            font-size: 13px;
        }

        .welcome-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, #FFFFFF 0%, #F4FAFE 100%);
            border: 1px solid #DCEAF5;
            border-left: 4px solid var(--fs-blue);
            border-radius: 15px;
            padding: 22px 24px;
            margin-bottom: 27px;
            box-shadow: 0 5px 18px rgba(28, 65, 101, 0.045);
        }

        .welcome-card::after {
            content: "";
            position: absolute;
            width: 145px;
            height: 145px;
            right: -45px;
            top: -78px;
            border-radius: 50%;
            background: rgba(98, 182, 232, .10);
            pointer-events: none;
        }

        .welcome-card h2,
        .welcome-card p {
            position: relative;
            z-index: 1;
        }

        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .farmer-dashboard {
                padding: 23px 15px;
            }

            .dashboard-title {
                font-size: 24px;
            }

            .sensor-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stat-card {
                padding: 17px;
            }

            .stat-value {
                font-size: 26px;
            }

            .panel-header {
                padding: 16px;
            }

            .alert-row {
                align-items: flex-start;
                flex-direction: column;
                padding: 16px;
            }

            .alert-right {
                align-self: flex-start;
            }

            .welcome-card {
                padding: 19px;
            }
        }

        @media (max-width: 420px) {
            .stats-grid,
            .sensor-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="farmer-dashboard">
        <div class="dashboard-container">

            {{-- Dashboard Header --}}
            <div class="dashboard-header">
                <h1 class="dashboard-title">Farmer Dashboard</h1>
                <p class="dashboard-subtitle">
                    Monitor your fishponds, water quality, sensors, and alerts.
                </p>
            </div>

            {{-- Welcome Card --}}
            <div class="welcome-card">
                <h2 style="font-size: 20px; font-weight: 700; color: #111827;">
                    Welcome, {{ $farmer->name }}!
                </h2>

                <p style="font-size: 14px; color: #6b7280; margin-top: 7px;">
                    Here's an overview of your fishpond monitoring system.
                </p>
            </div>

            {{-- Pond Overview --}}
            <h2 class="section-title">My Pond Overview</h2>

            <div class="stats-grid">
                @foreach ([
                    ['Total Ponds', $totalPonds, 'dark'],
                    ['Active Ponds', $activePonds, 'green'],
                    ['Inactive Ponds', $inactivePonds, 'gray'],
                    ['Maintenance', $maintenancePonds, 'orange'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Sensor Overview --}}
            <h2 class="section-title">Sensor Monitoring</h2>

            <div class="sensor-grid">
                @foreach ([
                    ['Total Sensors', $totalSensors, 'dark'],
                    ['Online Sensors', $onlineSensors, 'green'],
                    ['Offline Sensors', $offlineSensors, 'red'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Alert Overview --}}
            
            {{-- Alert Overview --}}
            <h2 class="section-title">Alert Summary</h2>

            <div class="stats-grid">
                @foreach ([
                    ['Active Alerts', $activeAlerts, 'orange'],
                    ['Acknowledged Alerts', $acknowledgedAlerts, 'blue'],
                    ['Warning Alerts', $warningAlerts, 'orange'],
                    ['Critical Alerts', $criticalAlerts, 'red'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>


            {{-- My Ponds --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">My Fishponds</h2>
                        <p class="panel-description">
                            Latest water quality measurements from your ponds.
                        </p>
                    </div>

                    <a href="{{ route('ponds.index') }}" class="panel-link">
                        View My Ponds →
                    </a>
                </div>

                <div class="table-scroll">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>POND NAME</th>
                                <th>FISH SPECIES</th>
                                <th>DISSOLVED OXYGEN</th>
                                <th>TEMPERATURE</th>
                                <th>STATUS</th>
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
                                    <td class="table-primary">
                                        {{ $pond->pond_name }}
                                    </td>

                                    <td>
                                        {{ $pond->fish_species }}
                                    </td>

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
                                        You haven't registered any fishponds yet.
                                        <a href="{{ route('ponds.create') }}"
                                           style="color: #2563eb; font-weight: 600;">
                                            Add your first pond
                                        </a>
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
                            Latest alerts generated by your pond sensors.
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
                            <span class="status-badge
                                {{ $alert->severity === 'critical' ? 'severity-critical' : 'severity-warning' }}">
                                {{ ucfirst($alert->severity) }}
                            </span>

                            <span style="font-size: 12px; color: #6b7280;">
                                {{ ucfirst($alert->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        No alerts have been recorded for your ponds.
                    </div>
                @endforelse
            </div>

            {{-- Latest Sensor Readings --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Latest Sensor Readings</h2>
                        <p class="panel-description">
                            Your ten most recent sensor measurements.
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
                            @forelse ($latestReadings as $reading)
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
                                        No sensor readings are available yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
