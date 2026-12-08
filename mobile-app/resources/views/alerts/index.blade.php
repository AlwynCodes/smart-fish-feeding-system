<x-app-layout>
    <style>
        .alerts-page {
            --fs-navy: #142d4a;
            --fs-blue: #2585c7;
            --fs-sky: #62b6e8;
            --fs-bg: #f1f6fc;
            --fs-text: #1d2b3a;
            --fs-muted: #718399;
            background: var(--fs-bg);
            min-height: 100vh;
            padding: 30px 22px 42px;
        }

        .alerts-container {
            width: 100%;
            max-width: 1460px;
            margin: 0 auto;
        }

        .alerts-hero {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .alerts-eyebrow {
            margin: 0 0 7px;
            color: var(--fs-blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .alerts-title {
            margin: 0;
            color: var(--fs-navy);
            font-size: 28px;
            line-height: 1.2;
            font-weight: 750;
        }

        .alerts-subtitle {
            margin: 8px 0 0;
            color: var(--fs-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .alerts-summary-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border: 1px solid #dbe8f2;
            border-radius: 999px;
            background: #fff;
            color: #46627d;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 3px 12px rgba(20, 45, 74, .04);
        }

        .alerts-summary-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--fs-blue);
        }

        .alerts-flash {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 16px;
            margin-bottom: 16px;
            border: 1px solid;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.5;
        }

        .alerts-flash-success {
            color: #176b50;
            background: #edf9f3;
            border-color: #ccebdc;
        }

        .alerts-flash-error {
            color: #a33e48;
            background: #fff2f2;
            border-color: #f2d1d4;
        }

        .alerts-stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 23px;
        }

        .alerts-stat-card {
            position: relative;
            min-width: 0;
            overflow: hidden;
            padding: 19px 20px;
            border: 1px solid #e1eaf2;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(20, 45, 74, .045);
        }

        .alerts-stat-card::after {
            position: absolute;
            right: -22px;
            bottom: -39px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #eff8fd;
            content: "";
        }

        .alerts-stat-label {
            position: relative;
            z-index: 1;
            color: var(--fs-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .alerts-stat-value {
            position: relative;
            z-index: 1;
            margin-top: 8px;
            font-size: 29px;
            line-height: 1.1;
            font-weight: 750;
            color: var(--fs-text);
        }

        .alerts-stat-total .alerts-stat-value { color: var(--fs-navy); }
        .alerts-stat-active .alerts-stat-value,
        .alerts-stat-critical .alerts-stat-value { color: #d45460; }
        .alerts-stat-acknowledged .alerts-stat-value { color: #bd8428; }
        .alerts-stat-resolved .alerts-stat-value { color: #218765; }

        .alerts-panel {
            margin-bottom: 21px;
            overflow: hidden;
            border: 1px solid #e0e9f1;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(20, 45, 74, .045);
        }

        .alerts-panel-heading {
            padding: 19px 21px;
            border-bottom: 1px solid #e8eef4;
        }

        .alerts-panel-title {
            margin: 0;
            color: var(--fs-navy);
            font-size: 16px;
            font-weight: 750;
        }

        .alerts-panel-description {
            margin: 5px 0 0;
            color: var(--fs-muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .alerts-filter-body {
            padding: 19px 21px 21px;
        }

        .alerts-filter-grid {
            display: grid;
            grid-template-columns: 1.35fr 1fr 1fr 1fr;
            gap: 14px;
        }

        .alerts-field-label {
            display: block;
            margin-bottom: 7px;
            color: #40566d;
            font-size: 12px;
            font-weight: 700;
        }

        .alerts-control {
            display: block;
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid #d7e1ea;
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: var(--fs-text);
            font-size: 13px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .alerts-control::placeholder { color: #a0adba; }
        .alerts-control:focus {
            border-color: var(--fs-blue);
            box-shadow: 0 0 0 3px rgba(37, 133, 199, .12);
        }

        .alerts-filter-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 17px;
        }

        .alerts-button {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 750;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease, transform .15s ease;
        }

        .alerts-button:hover { transform: translateY(-1px); }
        .alerts-button-primary {
            color: #fff;
            background: var(--fs-blue);
            box-shadow: 0 4px 10px rgba(37, 133, 199, .16);
        }
        .alerts-button-primary:hover { background: #1d70aa; }
        .alerts-button-secondary {
            color: #50657a;
            background: #f4f7fa;
            border-color: #e0e8ef;
        }
        .alerts-button-secondary:hover { background: #eaf0f5; }
        .alerts-button-success {
            color: #176b50;
            background: #eaf7f1;
            border-color: #d3ecdf;
        }
        .alerts-button-success:hover { background: #dff2e9; }
        .alerts-button-acknowledge {
            color: #236d9b;
            background: #eaf5fb;
            border-color: #d5eaf6;
        }
        .alerts-button-acknowledge:hover { background: #dceef9; }
        .alerts-button-view {
            color: #176fa9;
            background: #edf7fc;
            border-color: #dceef8;
        }
        .alerts-button-view:hover { background: #e0f1fa; }

        .alerts-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 19px 21px;
            border-bottom: 1px solid #e8eef4;
        }

        .alerts-record-count {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 8px;
            background: #edf6fc;
            color: #357ba8;
            font-size: 11px;
            font-weight: 750;
        }
        .alerts-table-header-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .alerts-button-danger {
            color: #a33e48;
            background: #fff2f2;
            border-color: #f2d1d4;
        }

        .alerts-button-danger:hover {
            background: #ffe5e6;
        }

        .alerts-button:disabled {
            opacity: .5;
            cursor: not-allowed;
            transform: none;
        }

        .alerts-table-wrap { width: 100%; overflow-x: auto; }
        .alerts-table {
            width: 100%;
            min-width: 1020px;
            border-collapse: collapse;
            text-align: left;
        }

        .alerts-table thead { background: #f5f8fb; }
        .alerts-table th {
            padding: 13px 15px;
            color: #718399;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .alerts-table td {
            padding: 15px;
            border-top: 1px solid #edf1f5;
            color: #41556a;
            font-size: 12px;
            vertical-align: middle;
        }

        .alerts-table tbody tr { transition: background .15s ease; }
        .alerts-table tbody tr:hover { background: #f8fbfe; }
        .alerts-cell-primary { color: var(--fs-text); font-weight: 750; }
        .alerts-cell-muted { margin-top: 4px; color: #8796a6; font-size: 11px; }
        .alerts-message { max-width: 260px; line-height: 1.5; color: #718399; }
        .alerts-reading { color: var(--fs-navy); font-size: 13px; font-weight: 800; white-space: nowrap; }

        .alerts-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .alerts-badge::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .alerts-severity-critical { color: #b74650; background: #fff0f1; }
        .alerts-severity-warning { color: #9b6c1e; background: #fff7e7; }
        .alerts-status-active { color: #b74650; background: #fff0f1; }
        .alerts-status-acknowledged { color: #9b6c1e; background: #fff7e7; }
        .alerts-status-resolved { color: #217a5b; background: #eaf7f0; }

        .alerts-action-stack {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 7px;
        }

        .alerts-action-stack .alerts-button {
            min-height: 31px;
            padding: 7px 10px;
            font-size: 10px;
        }

        .alerts-no-action { color: #a0adba; font-size: 11px; }
        .alerts-empty {
            padding: 54px 20px;
            text-align: center;
        }
        .alerts-empty-icon {
            display: flex;
            width: 54px;
            height: 54px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            border-radius: 16px;
            background: #edf6fc;
            color: var(--fs-blue);
        }
        .alerts-empty-title { margin: 0; color: var(--fs-navy); font-size: 16px; font-weight: 750; }
        .alerts-empty-text { margin: 7px 0 0; color: var(--fs-muted); font-size: 12px; }
        .alerts-empty-link { display: inline-flex; margin-top: 17px; color: var(--fs-blue); font-size: 12px; font-weight: 750; text-decoration: none; }
        .alerts-pagination { padding: 17px 21px; border-top: 1px solid #e8eef4; }

        @media (max-width: 1100px) {
            .alerts-stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .alerts-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 640px) {
            .alerts-page { padding: 22px 12px 32px; }
            .alerts-title { font-size: 23px; }
            .alerts-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .alerts-stat-card { padding: 15px; }
            .alerts-stat-value { font-size: 25px; }
            .alerts-filter-grid { grid-template-columns: 1fr; }
            .alerts-panel-heading,
            .alerts-filter-body,
            .alerts-table-header { padding-left: 15px; padding-right: 15px; }
            .alerts-filter-actions { align-items: stretch; }
            .alerts-filter-actions .alerts-button { flex: 1 1 auto; }
        }

        @media (max-width: 360px) {
            .alerts-stats-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="alerts-page">
        <div class="alerts-container">
            {{-- Page introduction --}}
            <div class="alerts-hero">
                <div>
                    <p class="alerts-eyebrow">Water Quality & System Safety</p>
                    <h1 class="alerts-title">Alerts & Notifications</h1>
                    <p class="alerts-subtitle">Monitor abnormal water conditions and review alert history across your ponds.</p>
                </div>
                <div class="alerts-summary-pill">
                    <span class="alerts-summary-dot"></span>
                    {{ $stats['active'] }} active {{ $stats['active'] === 1 ? 'alert' : 'alerts' }}
                </div>
            </div>

            {{-- Success and error messages --}}
            @if (session('success'))
                <div class="alerts-flash alerts-flash-success" role="status">
                    <span aria-hidden="true">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alerts-flash alerts-flash-error" role="alert">
                    <span aria-hidden="true">!</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Alert statistics --}}
            <div class="alerts-stats-grid">
                <div class="alerts-stat-card alerts-stat-total">
                    <p class="alerts-stat-label">Total Alerts</p>
                    <p class="alerts-stat-value">{{ $stats['total'] }}</p>
                </div>
                <div class="alerts-stat-card alerts-stat-active">
                    <p class="alerts-stat-label">Active Alerts</p>
                    <p class="alerts-stat-value">{{ $stats['active'] }}</p>
                </div>
                <div class="alerts-stat-card alerts-stat-critical">
                    <p class="alerts-stat-label">Critical Alerts</p>
                    <p class="alerts-stat-value">{{ $stats['critical'] }}</p>
                </div>
                <div class="alerts-stat-card alerts-stat-acknowledged">
                    <p class="alerts-stat-label">Acknowledged</p>
                    <p class="alerts-stat-value">{{ $stats['acknowledged'] }}</p>
                </div>
                <div class="alerts-stat-card alerts-stat-resolved">
                    <p class="alerts-stat-label">Resolved</p>
                    <p class="alerts-stat-value">{{ $stats['resolved'] }}</p>
                </div>
            </div>

            {{-- Search and filters --}}
            <section class="alerts-panel">
                <div class="alerts-panel-heading">
                    <h2 class="alerts-panel-title">Search and Filter Alerts</h2>
                    <p class="alerts-panel-description">Narrow the alert records by pond, severity, status, or search term.</p>
                </div>

                <div class="alerts-filter-body">
                    <form method="GET" action="{{ route('alerts.index') }}">
                        <div class="alerts-filter-grid">
                            <div>
                                <label for="search" class="alerts-field-label">Search</label>
                                <input
                                    type="text"
                                    name="search"
                                    id="search"
                                    value="{{ $filters['search'] ?? '' }}"
                                    placeholder="Pond name or sensor code"
                                    class="alerts-control"
                                >
                            </div>

                            <div>
                                <label for="pond_id" class="alerts-field-label">Pond</label>
                                <select name="pond_id" id="pond_id" class="alerts-control">
                                    <option value="">All Ponds</option>
                                    @foreach ($ponds as $pond)
                                        <option value="{{ $pond->id }}" @selected(($filters['pond_id'] ?? '') == $pond->id)>
                                            {{ $pond->pond_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="severity" class="alerts-field-label">Severity</label>
                                <select name="severity" id="severity" class="alerts-control">
                                    <option value="">All Severities</option>
                                    <option value="warning" @selected(($filters['severity'] ?? '') === 'warning')>Warning</option>
                                    <option value="critical" @selected(($filters['severity'] ?? '') === 'critical')>Critical</option>
                                </select>
                            </div>

                            <div>
                                <label for="status" class="alerts-field-label">Status</label>
                                <select name="status" id="status" class="alerts-control">
                                    <option value="">All Statuses</option>
                                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                                    <option value="acknowledged" @selected(($filters['status'] ?? '') === 'acknowledged')>Acknowledged</option>
                                    <option value="resolved" @selected(($filters['status'] ?? '') === 'resolved')>Resolved</option>
                                </select>
                            </div>
                        </div>

                        <div class="alerts-filter-actions">
                            <button type="submit" class="alerts-button alerts-button-primary">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m20 20-4-4"></path>
                                </svg>
                                Apply Filters
                            </button>
                            <a href="{{ route('alerts.index') }}" class="alerts-button alerts-button-secondary">Reset Filters</a>
                        </div>
                    </form>
                </div>
            </section>

            {{-- Alerts table --}}
            <section class="alerts-panel">

<div class="alerts-table-header">
    <div>
        <h2 class="alerts-panel-title">Alert Records</h2>
        <p class="alerts-panel-description">
            Showing {{ $alerts->count() }} of {{ $alerts->total() }} matching alerts.
        </p>
    </div>

            <div class="alerts-table-header-actions">
                <span class="alerts-record-count">
                    {{ $alerts->total() }} Records
                </span>

                @if (auth()->user()->isAdmin() || auth()->user()->isFarmer())
                    <form
                        method="POST"
                        action="{{ route('alerts.clear-resolved') }}"
                        onsubmit="return confirm('Are you sure you want to permanently delete all resolved alerts you are authorized to manage? Active and acknowledged alerts will remain untouched.')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="alerts-button alerts-button-danger"
                            {{ ($stats['resolved'] ?? 0) < 1 ? 'disabled' : '' }}
                        >
                            Clear Resolved Alerts
                        </button>
                    </form>
                @endif
            </div>
        </div>


                @if ($alerts->count() > 0)
                    <div class="alerts-table-wrap">
                        <table class="alerts-table">
                            <thead>
                                <tr>
                                    <th>Pond & Sensor</th>
                                    <th>Alert Details</th>
                                    <th>Reading</th>
                                    <th>Severity</th>
                                    <th>Status</th>
                                    <th>Date & Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($alerts as $alert)
                                    <tr>
                                        <td>
                                            <div class="alerts-cell-primary">{{ $alert->pond?->pond_name ?? 'Unknown Pond' }}</div>
                                            <div class="alerts-cell-muted">{{ $alert->sensor?->sensor_code ?? 'Unknown Sensor' }}</div>
                                        </td>

                                        <td>
                                            <div class="alerts-cell-primary">{{ $alert->title }}</div>
                                            <div class="alerts-message">{{ $alert->message }}</div>
                                        </td>

                                        <td>
                                            <span class="alerts-reading">{{ $alert->triggered_value }}</span>
                                            <span class="alerts-cell-muted" style="display:inline; margin-left:3px;">
                                                {{ $alert->sensor_type === 'dissolved_oxygen' ? 'mg/L' : '°C' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($alert->severity === 'critical')
                                                <span class="alerts-badge alerts-severity-critical">Critical</span>
                                            @else
                                                <span class="alerts-badge alerts-severity-warning">Warning</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($alert->status === 'active')
                                                <span class="alerts-badge alerts-status-active">Active</span>
                                            @elseif ($alert->status === 'acknowledged')
                                                <span class="alerts-badge alerts-status-acknowledged">Acknowledged</span>
                                            @else
                                                <span class="alerts-badge alerts-status-resolved">Resolved</span>
                                            @endif
                                        </td>

                                        <td style="white-space:nowrap; color:#718399;">
                                            {{ $alert->created_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                                        </td>

                                        {{-- Role-based actions --}}
                                        <td>
                                            <div class="alerts-action-stack">
                                                <a href="{{ route('alerts.show', $alert) }}" class="alerts-button alerts-button-view">View Details</a>

                                                @if (auth()->user()->isFarmer() && $alert->status === 'active')
                                                    <form method="POST" action="{{ route('alerts.acknowledge', $alert) }}">
                                                        @csrf
                                                        <button type="submit" class="alerts-button alerts-button-acknowledge">Acknowledge</button>
                                                    </form>
                                                @elseif (auth()->user()->isAdmin() && in_array($alert->status, ['active', 'acknowledged']))
                                                    <form
                                                        method="POST"
                                                        action="{{ route('alerts.resolve', $alert) }}"
                                                        onsubmit="return confirm('Are you sure you want to resolve this alert?')"
                                                    >
                                                        @csrf
                                                        <button type="submit" class="alerts-button alerts-button-success">Resolve</button>
                                                    </form>
                                                @else
                                                    <span class="alerts-no-action">No action</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="alerts-pagination">
                        {{ $alerts->links() }}
                    </div>
                @else
                    <div class="alerts-empty">
                        <div class="alerts-empty-icon" aria-hidden="true">
                            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 8v4m0 4h.01"></path>
                                <circle cx="12" cy="12" r="9"></circle>
                            </svg>
                        </div>
                        <h3 class="alerts-empty-title">No alerts found</h3>
                        <p class="alerts-empty-text">Try changing your search or filter settings.</p>
                        <a href="{{ route('alerts.index') }}" class="alerts-empty-link">Clear filters</a>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
