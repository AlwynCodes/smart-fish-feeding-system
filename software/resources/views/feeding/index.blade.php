
<x-app-layout>
    <style>
        .feeding-page {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px;
            color: #1D2B3A;
        }

        .feeding-page * {
            box-sizing: border-box;
        }

        .feeding-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 28px;
        }

        .feeding-eyebrow {
            color: #2585C7;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .feeding-title {
            font-size: 29px;
            font-weight: 750;
            color: #1D2B3A;
            line-height: 1.3;
        }

        .feeding-subtitle {
            color: #718399;
            font-size: 14px;
            margin-top: 7px;
        }
        
        .feeding-actions {
            display: flex;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* Stack Record Feeding and Reports buttons vertically */
        /* Equal button widths */
        .feeding-actions > .feeding-btn-primary,
        .feeding-action-stack {
            width: 212px;
            flex: 0 0 212px;
        }

        .feeding-action-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .feeding-action-stack .feeding-btn {
            width: 100%;
            justify-content: center;
        }

        /* Responsive layout */
        @media (max-width: 700px) {
            .feeding-actions > .feeding-btn-primary,
            .feeding-action-stack {
                width: auto;
                flex: 1 1 0;
                min-width: 0;
            }

            .feeding-actions > .feeding-btn-primary {
                width: 100%;
            }
        }

        @media (max-width: 380px) {
            .feeding-actions > .feeding-btn-primary,
            .feeding-action-stack {
                width: 100%;
                flex: none;
            }
}

        .feeding-action-stack .feeding-btn {
            width: 100%;
            justify-content: center;
        }

        .feeding-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 650;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .feeding-btn-primary {
            background: #2585C7;
            color: white;
            box-shadow: 0 4px 10px rgba(37, 133, 199, 0.16);
        }

        .feeding-btn-primary:hover {
            background: #176EA9;
            transform: translateY(-1px);
        }

        .feeding-btn-secondary {
            background: white;
            color: #2585C7;
            border-color: #DCE8F2;
        }

        .feeding-btn-secondary:hover {
            background: #F1F8FD;
            border-color: #9CC9E8;
        }

        .feeding-btn svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .feeding-notice {
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .feeding-success {
            background: #E9F8F0;
            border: 1px solid #B8E8CE;
            color: #247A50;
        }

        .feeding-error {
            background: #FFF0F0;
            border: 1px solid #F3CACA;
            color: #B74747;
        }

        .feeding-overview {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .feeding-stat {
            position: relative;
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid #E1EAF2;
            border-radius: 16px;
            padding: 21px;
            min-height: 120px;
            box-shadow: 0 3px 12px rgba(29, 43, 58, 0.035);
        }

        .feeding-stat::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            right: -22px;
            bottom: -39px;
            background: #EFF7FD;
        }

        .feeding-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .feeding-stat-label {
            font-size: 13px;
            font-weight: 550;
            color: #718399;
        }

        .feeding-stat-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            background: #EDF6FD;
            color: #2585C7;
        }

        .feeding-stat-icon svg {
            width: 19px;
            height: 19px;
        }

        .feeding-stat-value {
            position: relative;
            z-index: 1;
            margin-top: 12px;
            font-size: 29px;
            font-weight: 750;
            color: #1D2B3A;
        }

        .feeding-panel {
            background: #FFFFFF;
            border: 1px solid #E1EAF2;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow: 0 3px 12px rgba(29, 43, 58, 0.035);
        }

        .feeding-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 21px 23px;
            border-bottom: 1px solid #E8EEF4;
        }

        .feeding-panel-title {
            font-size: 17px;
            font-weight: 700;
            color: #1D2B3A;
        }

        .feeding-panel-description {
            font-size: 12px;
            color: #8292A4;
            margin-top: 5px;
        }

        .feeding-record-count {
            background: #EDF6FD;
            color: #287BAE;
            font-size: 12px;
            font-weight: 650;
            padding: 7px 11px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .feeding-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .feeding-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .feeding-table thead {
            background: #F4F8FC;
        }

        .feeding-table th {
            padding: 14px 17px;
            color: #718399;
            font-size: 10px;
            font-weight: 750;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            white-space: nowrap;
        }

        .feeding-table td {
            padding: 16px 17px;
            border-top: 1px solid #EDF1F5;
            color: #405267;
            font-size: 12px;
            vertical-align: middle;
        }

        .feeding-table tbody tr {
            transition: background 0.15s ease;
        }

        .feeding-table tbody tr:hover {
            background: #F8FBFE;
        }

        .feeding-primary-text {
            color: #263D52;
            font-weight: 650;
        }

        .feeding-secondary-text {
            color: #718399;
        }

        .feeding-quantity {
            color: #2585C7;
            font-weight: 700;
            white-space: nowrap;
        }

        .feeding-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 650;
            white-space: nowrap;
        }

        .feeding-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .feeding-status-active {
            color: #258052;
            background: #E7F7EE;
        }

        .feeding-status-inactive {
            color: #718399;
            background: #EDF1F5;
        }

        .feeding-method {
            display: inline-block;
            padding: 6px 10px;
            background: #EDF6FD;
            color: #287BAE;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 650;
        }

        .feeding-row-actions {
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .feeding-action-edit,
        .feeding-action-delete {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .feeding-action-edit {
            background: #EDF6FD;
            color: #2585C7;
            border: 1px solid #D7EAF8;
        }

        .feeding-action-edit:hover {
            background: #DCEFFD;
        }

        .feeding-action-delete {
            background: #FFF1F1;
            color: #CF5555;
            border: 1px solid #F8DDDD;
        }

        .feeding-action-delete:hover {
            background: #FFE3E3;
        }

        .feeding-action-delete-form {
            display: inline;
            margin: 0;
        }

        .feeding-empty {
            text-align: center;
            padding: 42px 20px !important;
            color: #8292A4 !important;
        }

        .feeding-empty-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            border-radius: 14px;
            background: #EFF6FC;
            color: #62B6E8;
        }

        .feeding-empty-icon svg {
            width: 23px;
            height: 23px;
        }

        .feeding-empty-title {
            display: block;
            color: #405267;
            font-weight: 650;
            margin-bottom: 5px;
        }

        .feeding-pagination {
            padding: 17px 22px;
            border-top: 1px solid #EDF1F5;
        }

        .feeding-pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        @media (max-width: 1100px) {
            .feeding-overview {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .feeding-page {
                padding: 20px 14px;
            }

            .feeding-title {
                font-size: 24px;
            }

            .feeding-header {
                align-items: flex-start;
            }

            .feeding-actions {
                width: 100%;
                align-items: stretch;
            }

            .feeding-btn {
                font-size: 12px;
                padding: 11px 12px;
            }

            .feeding-actions > .feeding-btn-primary {
                flex: 1;
            }

            .feeding-action-stack {
                flex: 1;
                min-width: 0;
            }

            .feeding-action-stack .feeding-btn {
                width: 100%;
            }

            .feeding-overview {
                gap: 11px;
            }

            .feeding-stat {
                padding: 16px;
                min-height: 108px;
            }

            .feeding-stat-value {
                font-size: 25px;
            }

            .feeding-panel-header {
                padding: 17px;
            }

            .feeding-table td {
                padding: 14px;
            }
        }

        @media (max-width: 380px) {
            .feeding-overview {
                grid-template-columns: 1fr;
            }

            .feeding-actions {
                flex-direction: column;
            }

            .feeding-action-stack {
                width: 100%;
            }

            .feeding-actions > .feeding-btn-primary {
                width: 100%;
            }
        }
    </style>

    <div class="feeding-page">

        {{-- Page Heading --}}
        <div class="feeding-header">

            <div>
                <div class="feeding-eyebrow">FEEDING OPERATIONS</div>

                <h1 class="feeding-title">Feeding Management</h1>

                <p class="feeding-subtitle">
                    Manage feeding schedules and monitor feeding activities across your ponds.
                </p>
            </div>

            {{-- Top Actions --}}
            <div class="feeding-actions">

                {{-- Create Schedule --}}
                <a href="{{ route('feeding.schedules.create') }}"
                   class="feeding-btn feeding-btn-primary">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>

                    Create Schedule
                </a>

                {{-- Record Feeding and Reports: Vertical Stack --}}
                <div class="feeding-action-stack">

                    <a href="{{ route('feeding.records.create') }}"
                       class="feeding-btn feeding-btn-secondary">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>

                        Record Feeding
                    </a>

                    <a href="{{ route('feeding.reports.index') }}"
                       class="feeding-btn feeding-btn-secondary">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="m7 14 4-4 4 3 5-7"/>
                        </svg>

                        Feeding Reports &amp; Analytics
                    </a>

                </div>

            </div>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="feeding-notice feeding-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="feeding-notice feeding-error">
                <strong>Please check the following:</strong>

                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Overview Cards --}}
        <div class="feeding-overview">

            {{-- Total Ponds --}}
            <div class="feeding-stat">
                <div class="feeding-stat-top">
                    <p class="feeding-stat-label">Total Ponds</p>

                    <div class="feeding-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                            <path d="M3 17c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                            <path d="M3 7c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                        </svg>
                    </div>
                </div>

                <div class="feeding-stat-value">
                    {{ $ponds->count() }}
                </div>
            </div>

            {{-- Total Schedules --}}
            <div class="feeding-stat">
                <div class="feeding-stat-top">
                    <p class="feeding-stat-label">Total Schedules</p>

                    <div class="feeding-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="5" width="16" height="16" rx="2"/>
                            <path d="M8 3v4M16 3v4M4 10h16M8 14h3M8 17h6"/>
                        </svg>
                    </div>
                </div>

                <div class="feeding-stat-value" style="color: #2585C7;">
                    {{ $schedules->count() }}
                </div>
            </div>

            {{-- Active Schedules --}}
            <div class="feeding-stat">
                <div class="feeding-stat-top">
                    <p class="feeding-stat-label">Active Schedules</p>

                    <div class="feeding-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M8 12l2.5 2.5L16 9"/>
                        </svg>
                    </div>
                </div>

                <div class="feeding-stat-value" style="color: #27966F;">
                    {{ $schedules->where('is_active', true)->count() }}
                </div>
            </div>

            {{-- Feeding Records --}}
            <div class="feeding-stat">
                <div class="feeding-stat-top">
                    <p class="feeding-stat-label">Feeding Records</p>

                    <div class="feeding-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 3h14a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/>
                            <path d="M8 8h8M8 12h8M8 16h5"/>
                        </svg>
                    </div>
                </div>

                <div class="feeding-stat-value" style="color: #2585C7;">
                    {{ $records->total() }}
                </div>
            </div>

        </div>

        {{-- Feeding Schedules --}}
        <div class="feeding-panel">

            <div class="feeding-panel-header">

                <div>
                    <h2 class="feeding-panel-title">Feeding Schedules</h2>

                    <p class="feeding-panel-description">
                        View and manage your planned feeding activities.
                    </p>
                </div>

                <span class="feeding-record-count">
                    {{ $schedules->count() }} Schedules
                </span>

            </div>

            <div class="feeding-table-wrapper">
                <table class="feeding-table">

                    <thead>
                        <tr>
                            <th>Schedule</th>
                            <th>Pond</th>
                            <th>Feed Type</th>
                            <th>Amount</th>
                            <th>Time</th>
                            <th>Days</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($schedules as $schedule)
                            <tr>

                                <td class="feeding-primary-text">
                                    {{ $schedule->schedule_name }}
                                </td>

                                <td>
                                    {{ $schedule->pond->pond_name }}
                                </td>

                                <td>
                                    {{ $schedule->feed_type }}
                                </td>

                                <td class="feeding-quantity">
                                    {{ number_format((float) $schedule->feed_amount_kg, 3) }} kg
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Carbon::parse($schedule->scheduled_time)->format('h:i A') }}
                                </td>

                                <td class="feeding-secondary-text">
                                    {{ !empty($schedule->days_of_week) ? implode(', ', $schedule->days_of_week) : 'Not specified' }}
                                </td>

                                <td>
                                    @if($schedule->is_active)
                                        <span class="feeding-status feeding-status-active">
                                            Active
                                        </span>
                                    @else
                                        <span class="feeding-status feeding-status-inactive">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="feeding-row-actions">

                                        <a href="{{ route('feeding.schedules.edit', $schedule) }}"
                                           class="feeding-action-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('feeding.schedules.destroy', $schedule) }}"
                                              method="POST"
                                              class="feeding-action-delete-form"
                                              onsubmit="return confirm('Are you sure you want to delete this schedule?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="feeding-action-delete">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="feeding-empty">

                                    <div class="feeding-empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="4" y="5" width="16" height="16" rx="2"/>
                                            <path d="M8 3v4M16 3v4M4 10h16M12 14v4M10 16h4"/>
                                        </svg>
                                    </div>

                                    <span class="feeding-empty-title">
                                        No Feeding Schedules Yet
                                    </span>

                                    Create your first schedule to organize your pond's feeding activities.

                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        {{-- Feeding History --}}
        <div class="feeding-panel">

            {{-- Feeding History Header --}}
            <div class="feeding-panel-header">

                <div>
                    <h2 class="feeding-panel-title">Feeding History</h2>

                    <p class="feeding-panel-description">
                        Review previously recorded feeding activities.
                    </p>
                </div>

                <span class="feeding-record-count">
                    {{ $records->total() }} Records
                </span>

            </div>

            {{-- Feeding History Table --}}
            <div class="feeding-table-wrapper">
                <table class="feeding-table">

                    <thead>
                        <tr>
                            <th>Pond</th>
                            <th>Feed Type</th>
                            <th>Quantity</th>
                            <th>Date and Time</th>
                            <th>Method</th>
                            <th>Recorded By</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($records as $record)
                            <tr>

                                <td class="feeding-primary-text">
                                    {{ $record->pond->pond_name }}
                                </td>

                                <td>
                                    {{ $record->feed_type }}
                                </td>

                                <td class="feeding-quantity">
                                    {{ number_format((float) $record->quantity_kg, 3) }} kg
                                </td>

                                <td>
                                    {{ $record->fed_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                                </td>

                                <td>
                                    <span class="feeding-method">
                                        {{ ucfirst($record->feeding_method) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $record->recordedBy->name ?? 'System' }}
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="feeding-empty">

                                    <div class="feeding-empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 3h14a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/>
                                            <path d="M8 8h8M8 12h8M8 16h5"/>
                                        </svg>
                                    </div>

                                    <span class="feeding-empty-title">
                                        No Feeding Records Available
                                    </span>

                                    Your recorded feeding activities will appear here.

                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="feeding-pagination">
                {{ $records->links() }}
            </div>

        </div>

    </div>
</x-app-layout>
