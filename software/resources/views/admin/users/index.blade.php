
<x-app-layout>
    <div class="users-page">
        <div class="users-container">

            {{-- Page Header --}}
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">
                        <span class="eyebrow-dot"></span>
                        ADMINISTRATION
                    </div>
                    <h1>User Management</h1>
                    <p>Manage administrator and farmer accounts across FeedSense.</p>
                </div>

                <a href="{{ route('admin.users.create') }}" class="primary-button">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    Add New User
                </a>
            </div>

            {{-- Success and Error Messages --}}
            @if (session('success'))
                <div class="alert-message alert-success">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M5 12l4 4L19 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-message alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="2"/>
                        <path d="M12 8v5m0 3h.01" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Statistics --}}
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="10" cy="7" r="4"/>
                                <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                        <span class="stat-label">ALL ACCOUNTS</span>
                    </div>
                    <div class="stat-value">{{ $totalUsers }}</div>
                    <div class="stat-description">Total registered users</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-sky">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <span class="stat-label">FARMERS</span>
                    </div>
                    <div class="stat-value">{{ $totalFarmers }}</div>
                    <div class="stat-description">Registered farmer accounts</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-purple">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M12 2l8 4v6c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-4z"/>
                                <path d="M9 12l2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="stat-label">ADMINISTRATORS</span>
                    </div>
                    <div class="stat-value">{{ $totalAdmins }}</div>
                    <div class="stat-description">Administrative accounts</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-green">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M8 12l2.5 2.5L16 9" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="stat-label">ACTIVE USERS</span>
                    </div>
                    <div class="stat-value">{{ $activeUsers }}</div>
                    <div class="stat-description">Currently active accounts</div>
                </div>

            </div>

            {{-- Search and Filters --}}
            <div class="filter-card">
                <div class="section-heading">
                    <div class="section-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 4 4" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2>Search & Filters</h2>
                        <p>Find accounts using keywords, roles, or account status.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.users.index') }}" class="filter-form">

                    <div class="filter-field search-field">
                        <label for="user-search">Search Users</label>
                        <div class="input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m16 16 4 4" stroke-linecap="round"/>
                            </svg>
                            <input
                                id="user-search"
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search by name or email..."
                            >
                        </div>
                    </div>

                    <div class="filter-field">
                        <label for="user-role">Role</label>
                        <select id="user-role" name="role">
                            <option value="">All Roles</option>
                            <option value="admin" @selected(request('role') === 'admin')>Administrator</option>
                            <option value="farmer" @selected(request('role') === 'farmer')>Farmer</option>
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="user-status">Account Status</label>
                        <select id="user-status" name="status">
                            <option value="">All Statuses</option>
                            <option value="1" @selected(request('status') === '1')>Active</option>
                            <option value="0" @selected(request('status') === '0')>Inactive</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="search-button">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m16 16 4 4" stroke-linecap="round"/>
                            </svg>
                            Search
                        </button>

                        <a href="{{ route('admin.users.index') }}" class="reset-button">
                            Reset
                        </a>
                    </div>

                </form>
            </div>

            {{-- Users Table --}}
            <div class="users-table-card">

                <div class="table-header">
                    <div>
                        <h2>Registered Accounts</h2>
                        <p>View and manage all registered FeedSense users.</p>
                    </div>

                    <div class="record-count">
                        {{ $users->total() }} {{ Str::plural('account', $users->total()) }}
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>USER</th>
                                <th>ROLE</th>
                                <th class="text-center">PONDS</th>
                                <th>STATUS</th>
                                <th>REGISTERED</th>
                                <th class="text-center">ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="user-info">
                                            <div class="user-avatar">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="user-details">
                                                <div class="user-name">
                                                    {{ $user->name }}
                                                    @if (auth()->id() === $user->id)
                                                        <span class="you-label">YOU</span>
                                                    @endif
                                                </div>
                                                <div class="user-email">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if ($user->role === 'admin')
                                            <span class="role-badge role-admin">
                                                <span class="badge-dot"></span>
                                                Administrator
                                            </span>
                                        @else
                                            <span class="role-badge role-farmer">
                                                <span class="badge-dot"></span>
                                                Farmer
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span class="pond-count">{{ $user->ponds_count }}</span>
                                    </td>

                                    <td>
                                        @if ($user->is_active)
                                            <span class="status-badge status-active">
                                                <span class="badge-dot"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="status-badge status-inactive">
                                                <span class="badge-dot"></span>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="registered-date">
                                            {{ $user->created_at->format('M d, Y') }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="edit-button">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                Edit
                                            </a>

                                            @if (auth()->id() !== $user->id)
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.users.toggle-status', $user) }}"
                                                    onsubmit="return confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this account?');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="{{ $user->is_active ? 'deactivate-button' : 'activate-button' }}"
                                                    >
                                                        @if ($user->is_active)
                                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                <circle cx="12" cy="12" r="9"/>
                                                                <path d="M9 9l6 6m0-6-6 6" stroke-linecap="round"/>
                                                            </svg>
                                                            Deactivate
                                                        @else
                                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                <path d="M5 12l4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>
                                                            Activate
                                                        @endif
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <circle cx="11" cy="11" r="7"/>
                                                    <path d="m16 16 4 4" stroke-linecap="round"/>
                                                </svg>
                                            </div>
                                            <h3>No user accounts found</h3>
                                            <p>Try changing your search keywords or filters.</p>
                                            <a href="{{ route('admin.users.index') }}">Clear all filters</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($users->hasPages())
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                            of {{ $users->total() }} users
                        </div>
                        <div>
                            {{ $users->links() }}
                        </div>
                    </div>
                @else
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                            of {{ $users->total() }} users
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>

    <style>
        .users-page {
            min-height: 100vh;
            background: #F1F6FC;
            padding: 30px 24px 45px;
            color: #1D2B3A;
        }

        .users-container {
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
            line-height: 1.25;
        }

        .page-header p {
            color: #718399;
            font-size: 14px;
            margin-top: 7px;
        }

        .primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 19px;
            background: #2585C7;
            color: white;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(37, 133, 199, 0.18);
            transition: all 0.2s ease;
        }

        .primary-button:hover {
            background: #176FAE;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(37, 133, 199, 0.24);
        }

        .primary-button svg,
        .search-button svg {
            width: 17px;
            height: 17px;
            stroke-width: 2;
        }

        .alert-message {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px 17px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .alert-message svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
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

        .stat-card {
            background: #FFFFFF;
            border: 1px solid #E1EAF3;
            border-radius: 13px;
            padding: 20px 21px;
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
            margin-bottom: 15px;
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

        .icon-purple {
            background: #F0EBFC;
            color: #7956C8;
        }

        .icon-green {
            background: #E8F7EF;
            color: #23945C;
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
        .users-table-card {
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
            min-width: 150px;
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
            padding: 0 17px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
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

        .users-table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        .users-table thead {
            background: #F7FAFD;
        }

        .users-table th {
            padding: 14px 19px;
            text-align: left;
            color: #718399;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.7px;
            white-space: nowrap;
        }

        .users-table td {
            padding: 15px 19px;
            border-top: 1px solid #EDF2F7;
            color: #43566B;
            font-size: 12px;
            vertical-align: middle;
        }

        .users-table tbody tr {
            transition: background 0.15s ease;
        }

        .users-table tbody tr:hover {
            background: #FAFCFE;
        }

        .text-center {
            text-align: center !important;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 220px;
        }

        .user-avatar {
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
            text-transform: uppercase;
        }

        .user-name {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #1D344B;
            font-size: 12px;
            font-weight: 750;
        }

        .user-email {
            color: #8191A3;
            font-size: 11px;
            margin-top: 4px;
        }

        .you-label {
            padding: 3px 6px;
            background: #E7F2FC;
            color: #2585C7;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 800;
        }

        .role-badge,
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

        .role-admin {
            background: #F0EBFC;
            color: #7956C8;
        }

        .role-farmer {
            background: #E8F2FC;
            color: #2585C7;
        }

        .status-active {
            background: #E8F7EF;
            color: #238653;
        }

        .status-inactive {
            background: #FFF0F0;
            color: #C04444;
        }

        .pond-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 27px;
            padding: 0 8px;
            background: #F0F5FA;
            color: #425B73;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 750;
        }

        .registered-date {
            color: #718399;
            font-size: 11px;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .action-buttons form {
            display: inline-flex;
        }

        .edit-button,
        .deactivate-button,
        .activate-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-height: 31px;
            padding: 0 10px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .edit-button {
            background: #E8F2FC;
            color: #247DB9;
        }

        .edit-button:hover {
            background: #D8EAF9;
        }

        .deactivate-button {
            background: #FFF0F0;
            color: #BD4545;
        }

        .deactivate-button:hover {
            background: #FCE0E0;
        }

        .activate-button {
            background: #E8F7EF;
            color: #238653;
        }

        .activate-button:hover {
            background: #D6F0E1;
        }

        .action-buttons svg {
            width: 13px;
            height: 13px;
            stroke-width: 2;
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
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .users-page {
                padding: 22px 14px 35px;
            }

            .page-header {
                align-items: flex-start;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .primary-button {
                width: 100%;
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
