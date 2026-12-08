<x-app-layout>
    <div class="applications-page">
        <div class="applications-container">

            {{-- Page Header --}}
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">
                        <span class="eyebrow-dot"></span>
                        ADMINISTRATION
                    </div>
                    <h1>Farmer Applications</h1>
                    <p>Review and manage FeedSense service applications from fish farmers.</p>
                </div>
            </div>

            {{-- Success and Error Messages --}}
            @if (session('success'))
                <div class="alert-message alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-message alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-message alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Statistics --}}
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-blue">📋</div>
                        <span class="stat-label">ALL APPLICATIONS</span>
                    </div>
                    <div class="stat-value">{{ $totalApplications }}</div>
                    <div class="stat-description">Total applications received</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-sky">◷</div>
                        <span class="stat-label">PENDING REVIEW</span>
                    </div>
                    <div class="stat-value">{{ $pendingApplications }}</div>
                    <div class="stat-description">Verified applications awaiting review</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-green">✓</div>
                        <span class="stat-label">APPROVED</span>
                    </div>
                    <div class="stat-value">{{ $approvedApplications }}</div>
                    <div class="stat-description">Approved farmer applications</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-red">✕</div>
                        <span class="stat-label">REJECTED</span>
                    </div>
                    <div class="stat-value">{{ $rejectedApplications }}</div>
                    <div class="stat-description">Applications not approved</div>
                </div>

            </div>

            {{-- Search and Filters --}}
            <div class="filter-card">

                <div class="section-heading">
                    <div>
                        <h2>Search & Filters</h2>
                        <p>Find applications by applicant, email, farm, or review status.</p>
                    </div>
                </div>

                <form method="GET"
                      action="{{ route('admin.applications.index') }}"
                      class="filter-form">

                    <div class="filter-field search-field">
                        <label for="application-search">Search Applications</label>
                        <input
                            id="application-search"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search name, email, or farm..."
                        >
                    </div>

                    <div class="filter-field">
                        <label for="application-status">Application Status</label>
                        <select id="application-status" name="status">
                            <option value="">All Statuses</option>
                            <option value="pending" @selected(request('status') === 'pending')>
                                Pending
                            </option>
                            <option value="approved" @selected(request('status') === 'approved')>
                                Approved
                            </option>
                            <option value="rejected" @selected(request('status') === 'rejected')>
                                Rejected
                            </option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="search-button">
                            Search
                        </button>

                        <a href="{{ route('admin.applications.index') }}"
                           class="reset-button">
                            Reset
                        </a>
                    </div>

                </form>
            </div>

            {{-- Applications Table --}}
            <div class="applications-table-card">

                <div class="table-header">
                    <div>
                        <h2>Submitted Applications</h2>
                        <p>Review applicant details and email verification status.</p>
                    </div>

                    <div class="record-count">
                        {{ $applications->total() }}
                        {{ Str::plural('application', $applications->total()) }}
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="applications-table">
                        <thead>
                            <tr>
                                <th>APPLICANT</th>
                                <th>FARM</th>
                                <th>EMAIL VERIFICATION</th>
                                <th>STATUS</th>
                                <th>SUBMITTED</th>
                                <th class="text-center">ACTION</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($applications as $application)
                                <tr>
                                    <td>
                                        <div class="applicant-info">
                                            <div class="applicant-avatar">
                                                {{ strtoupper(substr($application->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <div class="applicant-name">
                                                    {{ $application->name }}
                                                </div>
                                                <div class="applicant-email">
                                                    {{ $application->email }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="farm-name">
                                            {{ $application->farm_name }}
                                        </div>
                                        <div class="farm-details">
                                            {{ $application->pond_count }}
                                            {{ Str::plural('pond', $application->pond_count) }}
                                        </div>
                                    </td>

                                    <td>
                                        @if ($application->hasVerifiedEmail())
                                            <span class="status-badge status-verified">
                                                <span class="badge-dot"></span>
                                                Verified
                                            </span>
                                        @else
                                            <span class="status-badge status-unverified">
                                                <span class="badge-dot"></span>
                                                Not Verified
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($application->status === 'approved')
                                            <span class="status-badge status-approved">
                                                <span class="badge-dot"></span>
                                                Approved
                                            </span>
                                        @elseif ($application->status === 'rejected')
                                            <span class="status-badge status-rejected">
                                                <span class="badge-dot"></span>
                                                Rejected
                                            </span>
                                        @elseif ($application->status === 'information_requested')
                                            <span class="status-badge" style="background: #F1F3F5; color: #667085;">
                                                <span class="badge-dot"></span>
                                                Legacy Status
                                            </span>
                                        @else
                                            <span class="status-badge status-pending">
                                                <span class="badge-dot"></span>
                                                Pending
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="submitted-date">
                                            {{ $application->created_at->format('M d, Y') }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.applications.show', $application) }}"
                                               class="view-button">
                                                View Application
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="empty-icon">📋</div>
                                            <h3>No applications found</h3>
                                            <p>There are no applications matching your search or filters.</p>
                                            <a href="{{ route('admin.applications.index') }}">
                                                Clear all filters
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Showing {{ $applications->firstItem() ?? 0 }}–{{ $applications->lastItem() ?? 0 }}
                        of {{ $applications->total() }} applications
                    </div>

                    @if ($applications->hasPages())
                        <div>
                            {{ $applications->links() }}
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>

    <style>
        .applications-page {
            min-height: 100vh;
            background: #F1F6FC;
            padding: 30px 24px 45px;
            color: #1D2B3A;
        }

        .applications-container {
            max-width: 1400px;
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
        }

        .page-header p {
            color: #718399;
            font-size: 14px;
            margin-top: 7px;
        }

        .alert-message {
            padding: 14px 17px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #E9F8F0;
            border: 1px solid #B9E7CD;
            color: #18794E;
        }

        .alert-error {
            background: #FFF0F0;
            border: 1px solid #F4C5C5;
            color: #B42318;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card,
        .filter-card,
        .applications-table-card {
            background: #FFFFFF;
            border: 1px solid #E1EAF3;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(20, 45, 74, 0.035);
        }

        .stat-card {
            padding: 20px 21px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: 800;
        }

        .icon-blue {
            background: #E8F2FC;
            color: #2585C7;
        }

        .icon-sky {
            background: #E5F5FC;
            color: #269BCB;
        }

        .icon-green {
            background: #E8F7EF;
            color: #23945C;
        }

        .icon-red {
            background: #FFF0F0;
            color: #C04444;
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
        }

        .stat-description {
            color: #8191A3;
            font-size: 12px;
            margin-top: 5px;
        }

        .filter-card {
            padding: 22px;
            margin-bottom: 23px;
        }

        .section-heading {
            margin-bottom: 21px;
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
            min-width: 180px;
        }

        .search-field {
            flex: 2;
            min-width: 230px;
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
        }

        .filter-field input:focus,
        .filter-field select:focus {
            border-color: #2585C7;
            box-shadow: 0 0 0 3px rgba(37, 133, 199, 0.11);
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
            padding: 0 17px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .search-button {
            border: none;
            background: #2585C7;
            color: #FFFFFF;
        }

        .search-button:hover {
            background: #176FAE;
        }

        .reset-button {
            background: #EDF3F8;
            color: #52677D;
            border: 1px solid #E0E8F0;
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

        .applications-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .applications-table thead {
            background: #F7FAFD;
        }

        .applications-table th {
            padding: 14px 19px;
            text-align: left;
            color: #718399;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.7px;
            white-space: nowrap;
        }

        .applications-table td {
            padding: 15px 19px;
            border-top: 1px solid #EDF2F7;
            color: #43566B;
            font-size: 12px;
            vertical-align: middle;
        }

        .applications-table tbody tr:hover {
            background: #FAFCFE;
        }

        .applicant-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 220px;
        }

        .applicant-avatar {
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #E8F2FC;
            color: #2585C7;
            font-size: 15px;
            font-weight: 800;
        }

        .applicant-name,
        .farm-name {
            color: #1D344B;
            font-size: 12px;
            font-weight: 750;
        }

        .applicant-email,
        .farm-details {
            color: #8191A3;
            font-size: 11px;
            margin-top: 4px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 10px;
            border-radius: 20px;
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

        .status-verified,
        .status-approved {
            background: #E8F7EF;
            color: #238653;
        }

        .status-unverified,
        .status-rejected {
            background: #FFF0F0;
            color: #C04444;
        }

        .status-pending {
            background: #E8F2FC;
            color: #2585C7;
        }


        .submitted-date {
            color: #718399;
            font-size: 11px;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
        }

        .view-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 32px;
            padding: 0 12px;
            background: #E8F2FC;
            color: #247DB9;
            border-radius: 6px;
            text-decoration: none;
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
        }

        .view-button:hover {
            background: #D8EAF9;
        }

        .empty-state {
            padding: 48px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 15px;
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
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .applications-page {
                padding: 22px 14px 35px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .stat-card {
                padding: 15px;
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
                flex-direction: column;
                align-items: stretch;
            }

            .filter-field,
            .search-field {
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
