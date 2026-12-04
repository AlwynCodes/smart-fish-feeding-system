
<x-app-layout>
    <style>
        .sensor-report-page {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px;
            color: #1D2B3A;
        }

        .sensor-report-page * {
            box-sizing: border-box;
        }

        .report-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 27px;
        }

        .report-eyebrow {
            color: #2585C7;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .report-page-title {
            color: #1D2B3A;
            font-size: 29px;
            font-weight: 750;
            line-height: 1.3;
        }

        .report-page-subtitle {
            color: #718399;
            font-size: 14px;
            margin-top: 7px;
        }

        .report-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .report-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 48px;
            padding: 12px 18px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 650;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .report-button svg {
            width: 17px;
            height: 17px;
        }

        .report-button-back {
            background: #FFFFFF;
            border-color: #DCE5ED;
            color: #405267;
        }

        .report-button-back:hover {
            background: #F6FAFD;
            border-color: #B8D5E9;
            color: #2585C7;
        }

        .report-button-primary {
            background: #2585C7;
            border-color: #2585C7;
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(37, 133, 199, 0.15);
        }

        .report-button-primary:hover {
            background: #176EA9;
            border-color: #176EA9;
            transform: translateY(-1px);
        }

        .report-panel {
            background: #FFFFFF;
            border: 1px solid #E1EAF2;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow: 0 3px 12px rgba(29, 43, 58, 0.035);
        }

        .report-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 21px 23px;
            border-bottom: 1px solid #E8EEF4;
        }

        .report-panel-title {
            color: #1D2B3A;
            font-size: 17px;
            font-weight: 700;
        }

        .report-panel-description {
            color: #8292A4;
            font-size: 12px;
            margin-top: 5px;
        }

        .report-panel-body {
            padding: 22px 23px;
        }

        .report-filter-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
        }

        .report-field {
            min-width: 0;
        }

        .report-field label {
            display: block;
            color: #405267;
            font-size: 12px;
            font-weight: 650;
            margin-bottom: 8px;
        }

        .report-input,
        .report-select {
            display: block;
            width: 100%;
            min-height: 45px;
            padding: 10px 12px;
            border: 1px solid #DCE5ED;
            border-radius: 9px;
            background: #FFFFFF;
            color: #405267;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .report-input:focus,
        .report-select:focus {
            border-color: #2585C7;
            box-shadow: 0 0 0 3px rgba(37, 133, 199, 0.11);
        }

        .report-select {
            cursor: pointer;
        }

        .report-filter-actions {
            display: flex;
            align-items: flex-end;
            gap: 9px;
            margin-top: 18px;
            flex-wrap: wrap;
        }

        .report-filter-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 42px;
            padding: 10px 17px;
            background: #2585C7;
            color: #FFFFFF;
            border: 1px solid #2585C7;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            text-decoration: none;
        }

        .report-filter-submit:hover {
            background: #176EA9;
        }

        .report-filter-submit svg {
            width: 16px;
            height: 16px;
        }

        .report-filter-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 17px;
            color: #596D82;
            background: #F4F7FA;
            border: 1px solid #E1EAF2;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .report-filter-reset:hover {
            background: #EAF1F7;
        }

        .report-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .report-stat-card {
            position: relative;
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid #E1EAF2;
            border-radius: 16px;
            padding: 21px;
            min-height: 135px;
            box-shadow: 0 3px 12px rgba(29, 43, 58, 0.035);
        }

        .report-stat-card::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            right: -22px;
            bottom: -39px;
            border-radius: 50%;
            background: #EFF7FD;
        }

        .report-stat-top {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .report-stat-label {
            color: #718399;
            font-size: 13px;
            font-weight: 550;
        }

        .report-stat-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            background: #EDF6FD;
            color: #2585C7;
        }

        .report-stat-icon svg {
            width: 19px;
            height: 19px;
        }

        .report-stat-value {
            position: relative;
            z-index: 1;
            margin-top: 12px;
            color: #1D2B3A;
            font-size: 29px;
            font-weight: 750;
            line-height: 1.2;
        }

        .report-stat-description {
            position: relative;
            z-index: 1;
            color: #8292A4;
            font-size: 11px;
            margin-top: 7px;
        }

        .report-chart-wrapper {
            position: relative;
            width: 100%;
            height: 340px;
        }

        .report-unit-badge,
        .report-record-badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            color: #287BAE;
            background: #EDF6FD;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 650;
            white-space: nowrap;
        }

        .report-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .report-table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        .report-table thead {
            background: #F4F8FC;
        }

        .report-table th {
            padding: 14px 17px;
            color: #718399;
            font-size: 10px;
            font-weight: 750;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            white-space: nowrap;
        }

        .report-table td {
            padding: 15px 17px;
            border-top: 1px solid #EDF1F5;
            color: #596D82;
            font-size: 12px;
            vertical-align: middle;
        }

        .report-table tbody tr {
            transition: background 0.15s ease;
        }

        .report-table tbody tr:hover {
            background: #F8FBFE;
        }

        .report-table-primary {
            color: #263D52 !important;
            font-weight: 650;
        }

        .report-reading-value {
            color: #2585C7 !important;
            font-weight: 700;
        }

        .report-empty {
            padding: 38px 20px !important;
            text-align: center;
            color: #8292A4 !important;
        }

        .report-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            margin: 0 auto 12px;
            background: #EFF6FC;
            color: #62B6E8;
            border-radius: 13px;
        }

        .report-empty-icon svg {
            width: 21px;
            height: 21px;
        }

        .report-empty-title {
            display: block;
            margin-bottom: 5px;
            color: #405267;
            font-weight: 650;
        }

        @media (max-width: 1150px) {
            .report-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .report-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .sensor-report-page {
                padding: 22px 14px;
            }

            .report-page-title {
                font-size: 24px;
            }

            .report-header-actions {
                width: 100%;
            }

            .report-button {
                flex: 1;
                padding: 11px 12px;
                font-size: 11px;
            }

            .report-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .report-panel-body {
                padding: 18px;
            }

            .report-panel-header {
                padding: 18px;
            }

            .report-chart-wrapper {
                height: 280px;
            }
        }

        @media (max-width: 420px) {
            .report-filter-grid {
                grid-template-columns: 1fr;
            }

            .report-summary-grid {
                gap: 10px;
            }

            .report-stat-card {
                padding: 15px;
            }

            .report-stat-value {
                font-size: 24px;
            }
        }

        @media print {
            body {
                background: #FFFFFF !important;
            }

            nav,
            aside,
            form,
            .report-no-print,
            .report-header-actions {
                display: none !important;
            }

            .sensor-report-page {
                max-width: none;
                padding: 0;
            }

            .report-panel,
            .report-stat-card {
                box-shadow: none !important;
                break-inside: avoid;
            }

            .report-panel {
                border: 1px solid #DCE5ED;
            }

            .report-table-wrapper {
                overflow: visible;
            }

            .report-table {
                min-width: 0;
            }

            .report-table th,
            .report-table td {
                padding: 8px;
                font-size: 9px;
            }

            .report-chart-wrapper {
                height: 280px;
            }
        }
    </style>

    <div class="sensor-report-page">

        {{-- Page Header --}}
        <div class="report-page-header">

            <div>
                <div class="report-eyebrow">WATER QUALITY & ANALYTICS</div>

                <h1 class="report-page-title">Sensor Reports & Analytics</h1>

                <p class="report-page-subtitle">
                    Historical dissolved oxygen and water temperature analysis across your fishponds.
                </p>
            </div>

            <div class="report-header-actions report-no-print">

                <a href="{{ route('sensors.index') }}"
                   class="report-button report-button-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"/>
                        <path d="M20 12H9"/>
                    </svg>
                    Back to Sensors
                </a>

                <button type="button"
                        onclick="window.print()"
                        class="report-button report-button-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 9V2h12v7"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <path d="M6 14h12v8H6z"/>
                    </svg>
                    Print Report
                </button>

            </div>
        </div>

        {{-- Report Filters --}}
        <div class="report-panel report-no-print">

            <div class="report-panel-header">
                <div>
                    <h2 class="report-panel-title">Report Filters</h2>

                    <p class="report-panel-description">
                        Choose a fishpond, sensor type, and date range to customize your report.
                    </p>
                </div>
            </div>

            <div class="report-panel-body">

                <form method="GET" action="{{ route('sensors.reports.index') }}">

                    <div class="report-filter-grid">

                        <div class="report-field">
                            <label for="pond_id">Fishpond</label>

                            <select name="pond_id" id="pond_id" class="report-select">
                                <option value="">All Fishponds</option>

                                @foreach($ponds as $pond)
                                    <option value="{{ $pond->id }}"
                                        {{ request('pond_id') == $pond->id ? 'selected' : '' }}>
                                        {{ $pond->pond_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="report-field">
                            <label for="sensor_type">Sensor Type</label>

                            <select name="sensor_type" id="sensor_type" class="report-select">
                                <option value="dissolved_oxygen"
                                    {{ $sensorType === 'dissolved_oxygen' ? 'selected' : '' }}>
                                    Dissolved Oxygen
                                </option>

                                <option value="water_temperature"
                                    {{ $sensorType === 'water_temperature' ? 'selected' : '' }}>
                                    Water Temperature
                                </option>
                            </select>
                        </div>

                        <div class="report-field">
                            <label for="start_date">Start Date</label>

                            <input
                                type="date"
                                name="start_date"
                                id="start_date"
                                value="{{ $startDate }}"
                                class="report-input"
                            >
                        </div>

                        <div class="report-field">
                            <label for="end_date">End Date</label>

                            <input
                                type="date"
                                name="end_date"
                                id="end_date"
                                value="{{ $endDate }}"
                                class="report-input"
                            >
                        </div>

                    </div>

                    <div class="report-filter-actions">

                        <button type="submit" class="report-filter-submit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>
                            </svg>
                            Apply Filters
                        </button>

                        <a href="{{ route('sensors.reports.index') }}"
                           class="report-filter-reset">
                            Reset Filters
                        </a>

                    </div>

                </form>

            </div>
        </div>

        {{-- Report Summary --}}
        <div class="report-summary-grid">

            {{-- Total Readings --}}
            <div class="report-stat-card">
                <div class="report-stat-top">
                    <p class="report-stat-label">Total Readings</p>

                    <div class="report-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12h4l3-8 4 16 3-8h4"/>
                        </svg>
                    </div>
                </div>

                <div class="report-stat-value">
                    {{ number_format($totalReadings) }}
                </div>

                <p class="report-stat-description">Recorded sensor readings</p>
            </div>

            {{-- Average Reading --}}
            <div class="report-stat-card">
                <div class="report-stat-top">
                    <p class="report-stat-label">Average Reading</p>

                    <div class="report-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19V5M4 19h16"/>
                            <path d="m7 14 4-4 3 3 5-7"/>
                        </svg>
                    </div>
                </div>

                <div class="report-stat-value" style="color: #2585C7;">
                    {{ $averageReading !== null ? number_format($averageReading, 2) : '--' }}
                </div>

                <p class="report-stat-description">{{ $unit }}</p>
            </div>

            {{-- Minimum Reading --}}
            <div class="report-stat-card">
                <div class="report-stat-top">
                    <p class="report-stat-label">Minimum Reading</p>

                    <div class="report-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 4v16M7 15l5 5 5-5"/>
                        </svg>
                    </div>
                </div>

                <div class="report-stat-value" style="color: #C18B35;">
                    {{ $minimumReading !== null ? number_format($minimumReading, 2) : '--' }}
                </div>

                <p class="report-stat-description">{{ $unit }}</p>
            </div>

            {{-- Maximum Reading --}}
            <div class="report-stat-card">
                <div class="report-stat-top">
                    <p class="report-stat-label">Maximum Reading</p>

                    <div class="report-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20V4M7 9l5-5 5 5"/>
                        </svg>
                    </div>
                </div>

                <div class="report-stat-value" style="color: #27966F;">
                    {{ $maximumReading !== null ? number_format($maximumReading, 2) : '--' }}
                </div>

                <p class="report-stat-description">{{ $unit }}</p>
            </div>

        </div>

        {{-- Sensor Reading Trend --}}
        <div class="report-panel">

            <div class="report-panel-header">
                <div>
                    <h2 class="report-panel-title">Sensor Reading Trend</h2>

                    <p class="report-panel-description">
                        {{ $sensorType === 'dissolved_oxygen' ? 'Dissolved Oxygen' : 'Water Temperature' }}
                        over the selected period.
                    </p>
                </div>

                <span class="report-unit-badge">
                    Unit: {{ $unit }}
                </span>
            </div>

            <div class="report-panel-body">

                <div class="report-chart-wrapper">
                    <canvas id="sensorTrendChart"></canvas>
                </div>

                @if($totalReadings === 0)
                    <div class="report-empty">
                        <div class="report-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12h4l3-8 4 16 3-8h4"/>
                            </svg>
                        </div>

                        <span class="report-empty-title">
                            No Sensor Readings Found
                        </span>

                        No sensor readings were found for the selected filters.
                    </div>
                @endif

            </div>
        </div>

        {{-- Reading Summary by Pond --}}
        <div class="report-panel">

            <div class="report-panel-header">
                <div>
                    <h2 class="report-panel-title">Reading Summary by Pond</h2>

                    <p class="report-panel-description">
                        Compare sensor reading statistics across your fishponds.
                    </p>
                </div>
            </div>

            <div class="report-table-wrapper">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Fishpond</th>
                            <th>Total Readings</th>
                            <th>Average</th>
                            <th>Minimum</th>
                            <th>Maximum</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pondSummaries as $summary)
                            <tr>
                                <td class="report-table-primary">
                                    {{ $summary['pond_name'] }}
                                </td>

                                <td>
                                    {{ $summary['total_readings'] }}
                                </td>

                                <td class="report-reading-value">
                                    {{ number_format($summary['average'], 2) }} {{ $unit }}
                                </td>

                                <td>
                                    {{ number_format($summary['minimum'], 2) }} {{ $unit }}
                                </td>

                                <td>
                                    {{ number_format($summary['maximum'], 2) }} {{ $unit }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="report-empty">
                                    <div class="report-empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 12c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                                            <path d="M3 17c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                                        </svg>
                                    </div>

                                    <span class="report-empty-title">
                                        No Pond Summaries Available
                                    </span>

                                    There are no pond reading summaries for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- Detailed Sensor Reading History --}}
        <div class="report-panel">

            <div class="report-panel-header">
                <div>
                    <h2 class="report-panel-title">Detailed Sensor Reading History</h2>

                    <p class="report-panel-description">
                        Individual readings recorded during the selected period.
                    </p>
                </div>

                <span class="report-record-badge">
                    {{ number_format($totalReadings) }} Records
                </span>
            </div>

            <div class="report-table-wrapper">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Date and Time</th>
                            <th>Fishpond</th>
                            <th>Sensor</th>
                            <th>Reading</th>
                            <th>Unit</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($readings->sortByDesc('measured_at') as $reading)
                            <tr>
                                <td style="white-space: nowrap;">
                                    {{ \Carbon\Carbon::parse($reading->measured_at)->setTimezone('Asia/Manila')->format('M d, Y h:i A') }}
                                </td>

                                <td class="report-table-primary">
                                    {{ $reading->pond->pond_name }}
                                </td>

                                <td>
                                    {{ $reading->sensor->sensor_code }}
                                </td>

                                <td class="report-reading-value">
                                    {{ number_format($reading->value, 2) }}
                                </td>

                                <td>
                                    {{ $reading->unit }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="report-empty">
                                    <div class="report-empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 3h14a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/>
                                            <path d="M8 8h8M8 12h8M8 16h5"/>
                                        </svg>
                                    </div>

                                    <span class="report-empty-title">
                                        No Sensor Reading Records
                                    </span>

                                    No sensor reading records were found for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const labels = {{ Illuminate\Support\Js::from($chartLabels) }};
            const values = {{ Illuminate\Support\Js::from($chartValues) }};

            const canvas = document.getElementById('sensorTrendChart');

            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            const context = canvas.getContext('2d');

            const datasetLabel = @json(
                ($sensorType === 'dissolved_oxygen' ? 'Dissolved Oxygen' : 'Water Temperature')
                . ' (' . $unit . ')'
            );

            const chartGradient = context.createLinearGradient(0, 0, 0, 340);
            chartGradient.addColorStop(0, 'rgba(37, 133, 199, 0.18)');
            chartGradient.addColorStop(1, 'rgba(37, 133, 199, 0.01)');

            new Chart(context, {
                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: datasetLabel,
                        data: values,
                        borderColor: '#2585C7',
                        backgroundColor: chartGradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.3,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#2585C7',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',

                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                color: '#718399',
                                padding: 20,
                                font: {
                                    size: 11,
                                    weight: '600'
                                }
                            }
                        },

                        tooltip: {
                            backgroundColor: '#142D4A',
                            titleColor: '#FFFFFF',
                            bodyColor: '#EAF3FA',
                            padding: 12,
                            cornerRadius: 8
                        }
                    },

                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Date and Time',
                                color: '#718399',
                                font: {
                                    size: 11,
                                    weight: '600'
                                }
                            },
                            ticks: {
                                color: '#8292A4',
                                font: {
                                    size: 10
                                }

                                
                            },

                            grid: {
                                display: false
                            }
                        },

                        y: {
                            beginAtZero: false,

                            title: {
                                display: true,
                                text: @json($unit),
                                color: '#718399',
                                font: {
                                    size: 11,
                                    weight: '600'
                                }
                            },

                            ticks: {
                                color: '#8292A4',
                                font: {
                                    size: 10
                                }

                                
                            },

                            grid: {
                                color: '#EDF2F7',
                                drawBorder: false
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
