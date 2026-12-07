
<x-app-layout>
    <style>
        .feeding-report-page {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px;
            color: #1D2B3A;
        }

        .feeding-report-page * {
            box-sizing: border-box;
        }

        .feeding-report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 27px;
        }

        .feeding-report-eyebrow {
            color: #2585C7;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .feeding-report-title {
            color: #1D2B3A;
            font-size: 29px;
            font-weight: 750;
            line-height: 1.3;
        }

        .feeding-report-subtitle {
            color: #718399;
            font-size: 14px;
            margin-top: 7px;
        }

        .feeding-report-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .feeding-report-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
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

        .feeding-report-button svg {
            width: 17px;
            height: 17px;
        }

        .feeding-report-button-back {
            background: #FFFFFF;
            border-color: #DCE5ED;
            color: #405267;
        }

        .feeding-report-button-back:hover {
            background: #F6FAFD;
            border-color: #B8D5E9;
            color: #2585C7;
        }

        .feeding-report-button-primary {
            background: #2585C7;
            border-color: #2585C7;
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(37, 133, 199, 0.15);
        }

        .feeding-report-button-primary:hover {
            background: #176EA9;
            border-color: #176EA9;
            transform: translateY(-1px);
        }

        .feeding-report-panel {
            background: #FFFFFF;
            border: 1px solid #E1EAF2;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow: 0 3px 12px rgba(29, 43, 58, 0.035);
        }

        .feeding-report-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 21px 23px;
            border-bottom: 1px solid #E8EEF4;
        }

        .feeding-report-panel-title {
            color: #1D2B3A;
            font-size: 17px;
            font-weight: 700;
        }

        .feeding-report-panel-description {
            color: #8292A4;
            font-size: 12px;
            margin-top: 5px;
        }

        .feeding-report-panel-body {
            padding: 22px 23px;
        }

        .feeding-report-filter-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .feeding-report-field {
            min-width: 0;
        }

        .feeding-report-field label {
            display: block;
            color: #405267;
            font-size: 12px;
            font-weight: 650;
            margin-bottom: 8px;
        }

        .feeding-report-input,
        .feeding-report-select {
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

        .feeding-report-input:focus,
        .feeding-report-select:focus {
            border-color: #2585C7;
            box-shadow: 0 0 0 3px rgba(37, 133, 199, 0.11);
        }

        .feeding-report-select {
            cursor: pointer;
        }

        .feeding-report-filter-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-top: 18px;
            flex-wrap: wrap;
        }

        .feeding-report-apply {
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

        .feeding-report-apply:hover {
            background: #176EA9;
        }

        .feeding-report-apply svg {
            width: 16px;
            height: 16px;
        }

        .feeding-report-reset {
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

        .feeding-report-reset:hover {
            background: #EAF1F7;
        }

        .feeding-report-summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .feeding-report-stat {
            position: relative;
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid #E1EAF2;
            border-radius: 16px;
            padding: 21px;
            min-height: 145px;
            box-shadow: 0 3px 12px rgba(29, 43, 58, 0.035);
        }

        .feeding-report-stat::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            right: -22px;
            bottom: -39px;
            border-radius: 50%;
            background: #EFF7FD;
        }

        .feeding-report-stat-top {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .feeding-report-stat-label {
            color: #718399;
            font-size: 13px;
            font-weight: 550;
        }

        .feeding-report-stat-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            background: #EDF6FD;
            color: #2585C7;
        }

        .feeding-report-stat-icon svg {
            width: 19px;
            height: 19px;
        }

        .feeding-report-stat-value {
            position: relative;
            z-index: 1;
            margin-top: 12px;
            color: #2585C7;
            font-size: 28px;
            font-weight: 750;
            line-height: 1.2;
        }

        .feeding-report-stat-description {
            position: relative;
            z-index: 1;
            color: #8292A4;
            font-size: 11px;
            margin-top: 7px;
        }

        .feeding-report-chart-wrapper {
            position: relative;
            width: 100%;
            height: 320px;
        }

        .feeding-report-chart-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .feeding-report-chart-grid .feeding-report-panel {
            margin-bottom: 0;
        }

        .feeding-report-chart-grid .feeding-report-panel-body {
            padding: 22px;
        }

        .feeding-report-chart-grid .feeding-report-chart-wrapper {
            height: 280px;
        }

        .feeding-report-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .feeding-report-table {
            width: 100%;
            min-width: 550px;
            border-collapse: collapse;
        }

        .feeding-report-table thead {
            background: #F4F8FC;
        }

        .feeding-report-table th {
            padding: 14px 17px;
            color: #718399;
            font-size: 10px;
            font-weight: 750;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            white-space: nowrap;
        }

        .feeding-report-table td {
            padding: 15px 17px;
            border-top: 1px solid #EDF1F5;
            color: #596D82;
            font-size: 12px;
            vertical-align: middle;
        }

        .feeding-report-table tbody tr {
            transition: background 0.15s ease;
        }

        .feeding-report-table tbody tr:hover {
            background: #F8FBFE;
        }

        .feeding-report-table-primary {
            color: #263D52 !important;
            font-weight: 650;
        }

        .feeding-report-table-quantity {
            color: #2585C7 !important;
            font-weight: 700;
            white-space: nowrap;
        }

        .feeding-report-method {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            color: #287BAE;
            background: #EDF6FD;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 650;
        }

        .feeding-report-empty {
            padding: 38px 20px !important;
            text-align: center;
            color: #8292A4 !important;
        }

        .feeding-report-empty-icon {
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

        .feeding-report-empty-icon svg {
            width: 21px;
            height: 21px;
        }

        .feeding-report-empty-title {
            display: block;
            margin-bottom: 5px;
            color: #405267;
            font-weight: 650;
        }

        @media (max-width: 1150px) {
            .feeding-report-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .feeding-report-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .feeding-report-chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .feeding-report-page {
                padding: 22px 14px;
            }

            .feeding-report-title {
                font-size: 24px;
            }

            .feeding-report-actions {
                width: 100%;
            }

            .feeding-report-button {
                flex: 1;
                padding: 11px 12px;
                font-size: 11px;
            }

            .feeding-report-panel-header {
                padding: 18px;
            }

            .feeding-report-panel-body {
                padding: 18px;
            }

            .feeding-report-chart-wrapper {
                height: 280px;
            }
        }

        @media (max-width: 420px) {
            .feeding-report-filter-grid {
                grid-template-columns: 1fr;
            }

            .feeding-report-summary {
                gap: 10px;
            }

            .feeding-report-stat {
                padding: 15px;
            }

            .feeding-report-stat-value {
                font-size: 23px;
            }
        }

        @media print {
            body {
                background: #FFFFFF !important;
            }

            nav,
            aside,
            form,
            .feeding-report-no-print,
            .feeding-report-actions {
                display: none !important;
            }

            .feeding-report-page {
                max-width: none;
                padding: 0;
            }

            .feeding-report-panel,
            .feeding-report-stat {
                box-shadow: none !important;
                break-inside: avoid;
            }

            .feeding-report-panel {
                border: 1px solid #DCE5ED;
            }

            .feeding-report-table-wrapper {
                overflow: visible;
            }

            .feeding-report-table {
                min-width: 0;
            }

            .feeding-report-table th,
            .feeding-report-table td {
                padding: 8px;
                font-size: 9px;
            }

            .feeding-report-chart-wrapper {
                height: 260px;
            }
        }
    </style>

    <div class="feeding-report-page">

        {{-- Page Header --}}
        <div class="feeding-report-header">

            <div>
                <div class="feeding-report-eyebrow">FEEDING OPERATIONS & ANALYTICS</div>

                <h1 class="feeding-report-title">Feeding Reports & Analytics</h1>

                <p class="feeding-report-subtitle">
                    Analyze feed consumption and feeding activities across your fishponds.
                </p>
            </div>

            <div class="feeding-report-actions feeding-report-no-print">

                <a href="{{ route('feeding.index') }}"
                   class="feeding-report-button feeding-report-button-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"/>
                        <path d="M20 12H9"/>
                    </svg>
                    Back to Feeding
                </a>

                <button type="button"
                        onclick="window.print()"
                        class="feeding-report-button feeding-report-button-primary">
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
        <div class="feeding-report-panel feeding-report-no-print">

            <div class="feeding-report-panel-header">
                <div>
                    <h2 class="feeding-report-panel-title">Report Filters</h2>

                    <p class="feeding-report-panel-description">
                        Choose a fishpond, date range, and chart grouping to customize your report.
                    </p>
                </div>
            </div>

            <div class="feeding-report-panel-body">

                <form method="GET" action="{{ route('feeding.reports.index') }}">

                    <div class="feeding-report-filter-grid">

                        <div class="feeding-report-field">
                            <label for="pond_id">Fishpond</label>

                            <select name="pond_id" id="pond_id" class="feeding-report-select">
                                <option value="">All Fishponds</option>

                                @foreach($ponds as $pond)
                                    <option value="{{ $pond->id }}"
                                        {{ request('pond_id') == $pond->id ? 'selected' : '' }}>
                                        {{ $pond->pond_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="feeding-report-field">
                            <label for="start_date">Start Date</label>

                            <input
                                type="date"
                                name="start_date"
                                id="start_date"
                                value="{{ $startDate }}"
                                class="feeding-report-input"
                            >
                        </div>

                        <div class="feeding-report-field">
                            <label for="end_date">End Date</label>

                            <input
                                type="date"
                                name="end_date"
                                id="end_date"
                                value="{{ $endDate }}"
                                class="feeding-report-input"
                            >
                        </div>

                        <div class="feeding-report-field">
                            <label for="period">Chart Grouping</label>

                            <select name="period" id="period" class="feeding-report-select">
                                <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>
                                    Daily
                                </option>

                                <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>
                                    Weekly
                                </option>

                                <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>
                                    Monthly
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="feeding-report-filter-actions">

                        <button type="submit" class="feeding-report-apply">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>
                            </svg>
                            Apply Filters
                        </button>

                        <a href="{{ route('feeding.reports.index') }}"
                           class="feeding-report-reset">
                            Reset Filters
                        </a>

                    </div>

                </form>

            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="feeding-report-summary">

            {{-- Total Feed Consumed --}}
            <div class="feeding-report-stat">
                <div class="feeding-report-stat-top">
                    <p class="feeding-report-stat-label">Total Feed Consumed</p>

                    <div class="feeding-report-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 7h16M6 7l1 13h10l1-13"/>
                            <path d="M9 7V4h6v3"/>
                        </svg>
                    </div>
                </div>

                <div class="feeding-report-stat-value">
                    {{ number_format((float) $totalFeed, 3) }} kg
                </div>

                <p class="feeding-report-stat-description">Total recorded feed consumption</p>
            </div>

            {{-- Feeding Activities --}}
            <div class="feeding-report-stat">
                <div class="feeding-report-stat-top">
                    <p class="feeding-report-stat-label">Feeding Activities</p>

                    <div class="feeding-report-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="5" width="16" height="16" rx="2"/>
                            <path d="M8 3v4M16 3v4M4 10h16M8 14h3M8 17h6"/>
                        </svg>
                    </div>
                </div>

                <div class="feeding-report-stat-value" style="color: #2585C7;">
                    {{ $totalRecords }}
                </div>

                <p class="feeding-report-stat-description">Total recorded feeding activities</p>
            </div>

            {{-- Manual Feed Consumption --}}
            <div class="feeding-report-stat">
                <div class="feeding-report-stat-top">
                    <p class="feeding-report-stat-label">Manual Feed Consumption</p>

                    <div class="feeding-report-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 3v5M16 3v5M6 8h12l-1 13H7L6 8z"/>
                            <path d="M9 12h6"/>
                        </svg>
                    </div>
                </div>

                <div class="feeding-report-stat-value" style="color: #27966F;">
                    {{ number_format((float) $manualFeed, 3) }} kg
                </div>

                <p class="feeding-report-stat-description">
                    {{ $manualCount }} activities
                </p>
            </div>

            {{-- Automatic Feed Consumption --}}
            <div class="feeding-report-stat">
                <div class="feeding-report-stat-top">
                    <p class="feeding-report-stat-label">Automatic Feed Consumption</p>

                    <div class="feeding-report-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                            <path d="M8 3l-2 2M16 3l2 2"/>
                        </svg>
                    </div>
                </div>

                <div class="feeding-report-stat-value" style="color: #C18B35;">
                    {{ number_format((float) $automaticFeed, 3) }} kg
                </div>

                <p class="feeding-report-stat-description">
                    {{ $automaticCount }} activities
                </p>
            </div>

        </div>

        {{-- Feed Consumption Trend --}}
        <div class="feeding-report-panel">

            <div class="feeding-report-panel-header">
                <div>
                    <h2 class="feeding-report-panel-title">Feed Consumption Trend</h2>

                    <p class="feeding-report-panel-description">
                        Feed consumption grouped by {{ $period }}.
                    </p>
                </div>

                <span class="feeding-report-method">
                    {{ ucfirst($period) }} View
                </span>
            </div>

            <div class="feeding-report-panel-body">
                <div class="feeding-report-chart-wrapper">
                    <canvas id="consumptionTrendChart"></canvas>
                </div>
            </div>

        </div>

        {{-- Pond and Feeding Method Charts --}}
        <div class="feeding-report-chart-grid">

            {{-- Consumption by Pond --}}
            <div class="feeding-report-panel">

                <div class="feeding-report-panel-header">
                    <div>
                        <h2 class="feeding-report-panel-title">Consumption by Fishpond</h2>

                        <p class="feeding-report-panel-description">
                            Compare total feed consumption across ponds.
                        </p>
                    </div>
                </div>

                <div class="feeding-report-panel-body">
                    <div class="feeding-report-chart-wrapper">
                        <canvas id="pondChart"></canvas>
                    </div>
                </div>

            </div>

            {{-- Manual vs Automatic --}}
            <div class="feeding-report-panel">

                <div class="feeding-report-panel-header">
                    <div>
                        <h2 class="feeding-report-panel-title">Manual vs Automatic</h2>

                        <p class="feeding-report-panel-description">
                            Feed consumption by feeding method.
                        </p>
                    </div>
                </div>

                <div class="feeding-report-panel-body">
                    <div class="feeding-report-chart-wrapper">
                        <canvas id="methodChart"></canvas>
                    </div>
                </div>

            </div>

        </div>

        {{-- Feed Type Breakdown --}}
        <div class="feeding-report-panel">

            <div class="feeding-report-panel-header">
                <div>
                    <h2 class="feeding-report-panel-title">Feed Type Breakdown</h2>

                    <p class="feeding-report-panel-description">
                        Review quantities and feeding activity counts by feed type.
                    </p>
                </div>

                <span class="feeding-report-method">
                    {{ $feedTypeSummaries->count() }} Feed Types
                </span>
            </div>

            <div class="feeding-report-table-wrapper">
                <table class="feeding-report-table">
                    <thead>
                        <tr>
                            <th>Feed Type</th>
                            <th>Total Quantity</th>
                            <th>Feeding Activities</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($feedTypeSummaries as $summary)
                            <tr>
                                <td class="feeding-report-table-primary">
                                    {{ $summary['feed_type'] }}
                                </td>

                                <td class="feeding-report-table-quantity">
                                    {{ number_format((float) $summary['total_feed'], 3) }} kg
                                </td>

                                <td>
                                    {{ $summary['feeding_count'] }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="3" class="feeding-report-empty">
                                    <div class="feeding-report-empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 7h16M6 7l1 13h10l1-13"/>
                                            <path d="M9 7V4h6v3"/>
                                        </svg>
                                    </div>

                                    <span class="feeding-report-empty-title">
                                        No Feed Type Data Available
                                    </span>

                                    No feed type data was found for the selected period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- Detailed Feeding Records --}}
        <div class="feeding-report-panel">

            <div class="feeding-report-panel-header">
                <div>
                    <h2 class="feeding-report-panel-title">Detailed Feeding Records</h2>

                    <p class="feeding-report-panel-description">
                        Individual feeding activities recorded during the selected period.
                    </p>
                </div>

                <span class="feeding-report-method">
                    {{ $records->count() }} Records
                </span>
            </div>

            <div class="feeding-report-table-wrapper">
                <table class="feeding-report-table">
                    <thead>
                        <tr>
                            <th>Date and Time</th>
                            <th>Fishpond</th>
                            <th>Feed Type</th>
                            <th>Quantity</th>
                            <th>Method</th>
                            <th>Recorded By</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($records as $record)
                            <tr>
                                <td style="white-space: nowrap;">
                                    {{ $record->fed_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                                </td>

                                <td class="feeding-report-table-primary">
                                    {{ $record->pond->pond_name }}
                                </td>

                                <td>
                                    {{ $record->feed_type }}
                                </td>

                                <td class="feeding-report-table-quantity">
                                    {{ number_format((float) $record->quantity_kg, 3) }} kg
                                </td>

                                <td>
                                    <span class="feeding-report-method">
                                        {{ ucfirst($record->feeding_method) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $record->recordedBy->name ?? 'System' }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="feeding-report-empty">
                                    <div class="feeding-report-empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 3h14a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/>
                                            <path d="M8 8h8M8 12h8M8 16h5"/>
                                        </svg>
                                    </div>

                                    <span class="feeding-report-empty-title">
                                        No Feeding Records Found
                                    </span>

                                    No feeding records were found for the selected filters.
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
            const trendLabels = {{ Illuminate\Support\Js::from($trendLabels) }};
            const trendValues = {{ Illuminate\Support\Js::from($trendValues) }};

            const pondLabels = {{ Illuminate\Support\Js::from($pondSummaries->pluck('pond_name')) }};
            const pondValues = {{ Illuminate\Support\Js::from($pondSummaries->pluck('total_feed')) }};

            const methodValues = {{ Illuminate\Support\Js::from([$manualFeed, $automaticFeed]) }};

            if (typeof Chart === 'undefined') {
                return;
            }

            const commonFont = {
                family: 'inherit',
                size: 10
            };

            const commonTicks = {
                color: '#8292A4',
                font: commonFont
            };

            const commonTooltip = {
                backgroundColor: '#142D4A',
                titleColor: '#FFFFFF',
                bodyColor: '#EAF3FA',
                padding: 12,
                cornerRadius: 8
            };

            // Feed Consumption Trend
            const trendCanvas = document.getElementById('consumptionTrendChart');

            if (trendCanvas) {
                const context = trendCanvas.getContext('2d');

                const gradient = context.createLinearGradient(0, 0, 0, 320);
                gradient.addColorStop(0, 'rgba(37, 133, 199, 0.18)');
                gradient.addColorStop(1, 'rgba(37, 133, 199, 0.01)');

                new Chart(context, {
                    type: 'line',

                    data: {
                        labels: trendLabels,

                        datasets: [{
                            label: 'Feed Consumed (kg)',
                            data: trendValues,
                            borderColor: '#2585C7',
                            backgroundColor: gradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.35,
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

                            tooltip: commonTooltip
                        },

                        scales: {
                            x: {
                                ticks: {
                                    ...commonTicks,
                                    autoSkip: true,
                                    maxTicksLimit: 10,
                                    maxRotation: 0,
                                    minRotation: 0
                                },

                                grid: {
                                    display: false
                                }
                            },

                            y: {
                                beginAtZero: true,

                                title: {
                                    display: true,
                                    text: 'Quantity (kg)',
                                    color: '#718399',
                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                },

                                ticks: commonTicks,

                                grid: {
                                    color: '#EDF2F7',
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            }

            // Consumption by Fishpond
            const pondCanvas = document.getElementById('pondChart');

            if (pondCanvas) {
                new Chart(pondCanvas, {
                    type: 'bar',

                    data: {
                        labels: pondLabels,

                        datasets: [{
                            label: 'Feed Consumed (kg)',
                            data: pondValues,
                            backgroundColor: '#2585C7',
                            borderRadius: 7,
                            maxBarThickness: 48
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: commonTooltip
                        },

                        scales: {
                            x: {
                                ticks: commonTicks,

                                grid: {
                                    display: false
                                }
                            },

                            y: {
                                beginAtZero: true,

                                title: {
                                    display: true,
                                    text: 'Quantity (kg)',
                                    color: '#718399',
                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                },

                                ticks: commonTicks,

                                grid: {
                                    color: '#EDF2F7',
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            }

            // Manual vs Automatic Feeding
            const methodCanvas = document.getElementById('methodChart');

            if (methodCanvas) {
                new Chart(methodCanvas, {
                    type: 'doughnut',

                    data: {
                        labels: ['Manual', 'Automatic'],

                        datasets: [{
                            data: methodValues,
                            backgroundColor: ['#2585C7', '#62B6E8'],
                            borderColor: '#FFFFFF',
                            borderWidth: 3,
                            hoverOffset: 6
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        cutout: '65%',

                        plugins: {
                            legend: {
                                position: 'bottom',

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

                            tooltip: commonTooltip
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
