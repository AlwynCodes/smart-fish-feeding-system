
<x-app-layout>
    <div class="audit-page">
        <div class="audit-container">

            {{-- Page Header --}}
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">
                        <span class="eyebrow-dot"></span>
                        SYSTEM ADMINISTRATION
                    </div>
                    <h1>Audit Logs</h1>
                    <p>Monitor and review activities performed across the FeedSense system.</p>
                </div>

                <div class="audit-header-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"/>
                        <path d="M9 12l2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Activity Monitoring
                </div>
            </div>

            {{-- Statistics --}}
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M8 6h13M8 12h13M8 18h13"/>
                                <path d="M3 6h.01M3 12h.01M3 18h.01" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <span class="stat-label">ALL ACTIVITIES</span>
                    </div>
                    <div class="stat-value">{{ number_format($totalLogs) }}</div>
                    <div class="stat-description">Recorded system activities</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-sky">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="3" y="4" width="18" height="17" rx="2"/>
                                <path d="M16 2v4M8 2v4M3 10h18"/>
                                <path d="m9 15 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="stat-label">TODAY'S ACTIVITIES</span>
                    </div>
                    <div class="stat-value">{{ number_format($todayLogs) }}</div>
                    <div class="stat-description">Activities recorded today</div>
                </div>

            </div>

            {{-- Search and Filters --}}
            <div class="filter-card">

                <div class="section-heading">
                    <div class="section-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M4 5h16M7 12h10m-7 7h4"/>
                            <path d="M8 5v0M12 12v0M14 19v0" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Search & Filters</h2>
                        <p>Find specific activities using keywords, modules, actions, or dates.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="filter-form">

                    <div class="filter-field search-field">
                        <label for="search">Search Activities</label>
                        <div class="input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m16 16 4 4" stroke-linecap="round"/>
                            </svg>
                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="User, activity, module..."
                            >
                        </div>
                    </div>

                    <div class="filter-field">
                        <label for="module">Module</label>
                        <select id="module" name="module">
                            <option value="">All Modules</option>
                            @foreach ($modules as $module)
                                <option value="{{ $module }}" @selected(request('module') == $module)>
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="action">Action</label>
                        <select id="action" name="action">
                            <option value="">All Actions</option>
                            @foreach ($actions as $action)
                                <option value="{{ $action }}" @selected(request('action') == $action)>
                                    {{ ucfirst(str_replace('_', ' ', $action)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-field date-field">
                        <label for="date">Date</label>
                        <input
                            type="date"
                            id="date"
                            name="date"
                            value="{{ request('date') }}"
                        >
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="search-button">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m16 16 4 4" stroke-linecap="round"/>
                            </svg>
                            Apply Filters
                        </button>

                        <a href="{{ route('admin.audit-logs.index') }}" class="reset-button">
                            Reset
                        </a>
                    </div>

                </form>
            </div>

            {{-- Activity History --}}
            <div class="logs-table-card">

                <div class="table-header">
                    <div>
                        <h2>Activity History</h2>
                        <p>A chronological record of activities performed across the system.</p>
                    </div>

                    <div class="record-count">
                        {{ $logs->total() }} {{ Str::plural('record', $logs->total()) }}
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="logs-table">

                        <thead>
                            <tr>
                                <th>USER</th>
                                <th>ACTION</th>
                                <th>MODULE</th>
                                <th>DESCRIPTION</th>
                                <th>IP ADDRESS</th>
                                <th>DATE & TIME</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($logs as $log)
                                <tr>

                                    {{-- User --}}
                                    <td>
                                        <div class="user-info">
                                            <div class="user-avatar {{ $log->user ? 'avatar-user' : 'avatar-system' }}">
                                                {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                            </div>

                                            <div class="user-details">
                                                <div class="user-name">
                                                    {{ $log->user?->name ?? 'System' }}
                                                </div>
                                                <div class="user-email">
                                                    {{ $log->user?->email ?? 'Automated activity' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Action --}}
                                    <td>
                                        <span class="action-badge">
                                            <span class="badge-dot"></span>
                                            {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                        </span>
                                    </td>

                                    {{-- Module --}}
                                    <td>
                                        <span class="module-label">
                                            {{ $log->module }}
                                        </span>
                                    </td>

                                    {{-- Description --}}
                                    <td>
                                        <div class="description-text">
                                            {{ $log->description }}
                                        </div>
                                    </td>

                                    {{-- IP Address --}}
                                    <td>
                                        <span class="ip-address">
                                            {{ $log->ip_address ?? 'N/A' }}
                                        </span>
                                    </td>

                                    {{-- Date and Time --}}
                                    <td>
                                        <div class="datetime-info">
                                            <div class="date-value">
                                                {{ $log->created_at->timezone('Asia/Manila')->format('M d, Y') }}
                                            </div>
                                            <div class="time-value">
                                                {{ $log->created_at->timezone('Asia/Manila')->format('h:i A') }}
                                            </div>
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path d="M8 6h13M8 12h13M8 18h13"/>
                                                    <path d="M3 6h.01M3 12h.01M3 18h.01" stroke-width="3" stroke-linecap="round"/>
                                                </svg>
                                            </div>
                                            <h3>No audit activities found</h3>
                                            <p>Activities will appear here once the audit logging service records them.</p>
                                            <a href="{{ route('admin.audit-logs.index') }}">Clear all filters</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                @if ($logs->hasPages())
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            Showing {{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }}
                            of {{ $logs->total() }} activities
                        </div>

                        <div>
                            {{ $logs->links() }}
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>

    <style>
        .audit-page {
            min-height: 100vh;
            background: #F1F6FC;
            padding: 30px 24px 45px;
            color: #1D2B3A;
        }

        .audit-container {
            max-width: 1500px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 28px;
        }

        .page-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #2585C7;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.2px;
            margin-bottom: 9px;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            background: #2585C7;
            border-radius: 50%;
        }

        .page-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: #142D4A;
            letter-spacing: -0.7px;
            line-height: 1.25;
        }

        .page-header p {
            color: #718399;
            font-size: 14px;
            margin-top: 7px;
        }

        .audit-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 15px;
            background: #E8F2FC;
            color: #2585C7;
            border: 1px solid #D6E8F7;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 750;
        }

        .audit-header-badge svg {
            width: 18px;
            height: 18px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #FFFFFF;
            border: 1px solid #E1EAF3;
            border-radius: 13px;
            padding: 21px 22px;
            box-shadow: 0 3px 12px rgba(20, 45, 74, 0.035);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(20, 45, 74, 0.07);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon svg {
            width: 21px;
            height: 21px;
            stroke-width: 1.8;
        }

        .icon-blue {
            background: #E8F2FC;
            color: #2585C7;
        }

        .icon-sky {
            background: #E5F5FC;
            color: #269BCB;
        }

        .stat-label {
            color: #8798AA;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.8px;
        }

        .stat-value {
            font-size: 29px;
            line-height: 1.2;
            font-weight: 800;
            color: #142D4A;
            letter-spacing: -0.8px;
        }

        .stat-description {
            color: #8191A3;
            font-size: 12px;
            margin-top: 5px;
        }

        .filter-card,
        .logs-table-card {
            background: #FFFFFF;
            border: 1px solid #E1EAF3;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(20, 45, 74, 0.035);
        }

        .filter-card {
            padding: 22px;
            margin-bottom: 23px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 21px;
        }

        .section-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #E8F2FC;
            color: #2585C7;
        }

        .section-icon svg {
            width: 20px;
            height: 20px;
            stroke-width: 1.8;
        }

        .section-heading h2,
        .table-header h2 {
            color: #142D4A;
            font-size: 16px;
            font-weight: 750;
        }

        .section-heading p,
        .table-header p {
            color: #8191A3;
            font-size: 12px;
            margin-top: 3px;
        }

        .filter-form {
            display: flex;
            align-items: end;
            flex-wrap: wrap;
            gap: 14px;
        }

        .filter-field {
            flex: 1;
            min-width: 145px;
        }

        .search-field {
            flex: 1.7;
            min-width: 210px;
        }

        .date-field {
            min-width: 155px;
        }

        .filter-field label {
            display: block;
            color: #43566B;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .filter-field input,
        .filter-field select {
            width: 100%;
            height: 43px;
            border: 1px solid #DCE6F0;
            background: #FBFDFF;
            border-radius: 8px;
            padding: 0 12px;
            color: #263B50;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .filter-field input:focus,
        .filter-field select:focus {
            border-color: #2585C7;
            box-shadow: 0 0 0 3px rgba(37, 133, 199, 0.11);
        }

        .filter-field input::placeholder {
            color: #A0ADBA;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 17px;
            height: 17px;
            color: #8DA0B3;
            pointer-events: none;
        }

        .input-wrapper input {
            padding-left: 38px;
        }

        .filter-actions {
            display: flex;
            gap: 9px;
        }

        .search-button,
        .reset-button {
            height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 15px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .search-button {
            border: none;
            background: #2585C7;
            color: #FFFFFF;
        }

        .search-button:hover {
            background: #176FAE;
        }

        .search-button svg {
            width: 16px;
            height: 16px;
        }

        .reset-button {
            background: #EDF3F8;
            color: #52677D;
            border: 1px solid #E0E8F0;
        }

        .reset-button:hover {
            background: #E1EBF4;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 21px 23px;
            border-bottom: 1px solid #EAF0F5;
        }

        .record-count {
            background: #EAF4FC;
            color: #2585C7;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 750;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .logs-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .logs-table thead {
            background: #F7FAFD;
        }

        .logs-table th {
            padding: 14px 17px;
            text-align: left;
            color: #718399;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.7px;
            white-space: nowrap;
        }

        .logs-table td {
            padding: 15px 17px;
            border-top: 1px solid #EDF2F7;
            color: #43566B;
            font-size: 12px;
            vertical-align: middle;
        }

        .logs-table tbody tr {
            transition: background 0.15s ease;
        }

        .logs-table tbody tr:hover {
            background: #FAFCFE;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 175px;
        }

        .user-avatar {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 800;
        }

        .avatar-user {
            background: #E8F2FC;
            color: #2585C7;
        }

        .avatar-system {
            background: #EDF1F5;
            color: #687D91;
        }

        .user-name {
            color: #1D344B;
            font-size: 12px;
            font-weight: 750;
        }

        .user-email {
            color: #8191A3;
            font-size: 10px;
            margin-top: 4px;
        }

        .action-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #E8F2FC;
            color: #247DB9;
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .module-label {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            background: #F0F5FA;
            color: #52677D;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .description-text {
            color: #52677D;
            font-size: 11px;
            line-height: 1.55;
            max-width: 280px;
            overflow-wrap: anywhere;
        }

        .ip-address {
            display: inline-block;
            color: #718399;
            font-size: 11px;
            font-family: monospace;
            white-space: nowrap;
        }

        .datetime-info {
            min-width: 110px;
            white-space: nowrap;
        }

        .date-value {
            color: #43566B;
            font-size: 11px;
            font-weight: 650;
        }

        .time-value {
            color: #91A0AF;
            font-size: 10px;
            margin-top: 4px;
        }

        .empty-state {
            padding: 48px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 54px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            background: #EEF4FA;
            border-radius: 15px;
            color: #7892AA;
        }

        .empty-icon svg {
            width: 25px;
            height: 25px;
        }

        .empty-state h3 {
            color: #263D53;
            font-size: 15px;
            font-weight: 750;
        }

        .empty-state p {
            color: #8798AA;
            font-size: 12px;
            margin-top: 6px;
        }

        .empty-state a {
            display: inline-block;
            margin-top: 13px;
            color: #2585C7;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .empty-state a:hover {
            text-decoration: underline;
        }

        .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 17px 22px;
            border-top: 1px solid #EAF0F5;
        }

        .pagination-info {
            color: #8191A3;
            font-size: 11px;
        }

        @media (max-width: 1100px) {
            .filter-form {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .search-field {
                grid-column: span 2;
            }

            .filter-actions {
                grid-column: span 2;
            }
        }

        @media (max-width: 700px) {
            .audit-page {
                padding: 22px 14px 35px;
            }

            .page-header {
                align-items: flex-start;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .audit-header-badge {
                width: 100%;
                justify-content: center;
            }

            .stats-grid {
                gap: 11px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-label {
                font-size: 9px;
            }

            .stat-value {
                font-size: 25px;
            }

            .stat-description {
                font-size: 10px;
            }

            .filter-card {
                padding: 17px;
            }

            .filter-form {
                display: flex;
                flex-direction: column;
                align-items: stretch;
            }

            .filter-field,
            .search-field,
            .date-field {
                width: 100%;
                min-width: 0;
            }

            .filter-actions {
                width: 100%;
            }

            .filter-actions > * {
                flex: 1;
            }

            .table-header {
                padding: 17px;
            }

            .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 380px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-app-layout>
