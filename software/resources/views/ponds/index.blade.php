<x-app-layout>
    <x-slot name="header">
        <div class="pond-header-slot">
            <div>
                <h2 class="pond-header-title">Pond Management</h2>
                <p class="pond-header-subtitle">Manage and monitor your registered fishponds.</p>
            </div>

            <a href="{{ route('ponds.create') }}" class="pond-button pond-button-primary">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                <span>Register Pond</span>
            </a>
        </div>
    </x-slot>

    <style>
        .pond-page {
            --pond-navy: #142D4A;
            --pond-blue: #2585C7;
            --pond-sky: #62B6E8;
            --pond-bg: #F1F6FC;
            --pond-text: #1D2B3A;
            --pond-muted: #718399;
            min-height: 100vh;
            padding: 30px 22px 44px;
            background: var(--pond-bg);
            color: var(--pond-text);
        }

        .pond-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .pond-header-slot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            width: 100%;
            flex-wrap: wrap;
        }

        .pond-header-title {
            color: #142D4A;
            font-size: 21px;
            line-height: 1.3;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .pond-header-subtitle {
            margin-top: 4px;
            color: #718399;
            font-size: 12px;
        }

        .pond-button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 650;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background .18s ease, border-color .18s ease, transform .18s ease, box-shadow .18s ease;
        }

        .pond-button:hover { transform: translateY(-1px); }
        .pond-button:focus-visible { outline: 3px solid rgba(98, 182, 232, .45); outline-offset: 2px; }
        .pond-button svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .pond-button-primary {
            color: #fff;
            /* The header slot sits outside .pond-page, so use a direct color here. */
            background: #2585C7;
            box-shadow: 0 4px 10px rgba(37, 133, 199, .16);
        }
        .pond-button-primary:hover { background: #1D73B0; }

        .pond-notice {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #BCE8D1;
            border-radius: 12px;
            background: #F0FBF5;
            color: #176B45;
            font-size: 13px;
            box-shadow: 0 3px 10px rgba(20, 45, 74, .03);
        }
        .pond-notice svg { width: 18px; height: 18px; flex: 0 0 auto; margin-top: 1px; fill: none; stroke: currentColor; stroke-width: 2; }

        .pond-panel {
            overflow: hidden;
            border: 1px solid #DFE8F1;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 7px 22px rgba(20, 45, 74, .045);
        }

        .pond-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 22px;
            border-bottom: 1px solid #E7EDF4;
        }

        .pond-panel-title {
            color: var(--pond-navy);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -.01em;
        }
        .pond-panel-description { margin-top: 4px; color: var(--pond-muted); font-size: 12px; }

        .pond-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 28px;
            padding: 0 9px;
            border-radius: 8px;
            background: #EAF5FC;
            color: #246F9F;
            font-size: 12px;
            font-weight: 700;
        }

        .pond-table-wrap { width: 100%; overflow-x: auto; }
        .pond-table {
            width: 100%;
            min-width: 850px;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }
        .pond-table thead th {
            padding: 13px 17px;
            background: #F6F9FC;
            color: #718399;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .075em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .pond-table tbody td {
            padding: 15px 17px;
            border-top: 1px solid #EDF1F5;
            color: #526276;
            font-size: 12px;
            vertical-align: middle;
        }
        .pond-table tbody tr { transition: background .15s ease; }
        .pond-table tbody tr:hover { background: #F8FBFE; }
        .pond-name { color: var(--pond-navy) !important; font-weight: 700; }
        .pond-subtext { display: block; margin-top: 3px; color: #91A0B1; font-size: 11px; font-weight: 400; }
        .pond-muted { color: #9AA7B5 !important; }

        .pond-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }
        .pond-status::before { width: 6px; height: 6px; border-radius: 50%; background: currentColor; content: ''; }
        .pond-status-active { background: #E7F8EF; color: #168253; }
        .pond-status-inactive { background: #F0F3F6; color: #68788A; }
        .pond-status-maintenance { background: #FFF5DF; color: #A66A12; }
        .pond-status-default { background: #EEF4FA; color: #52718F; }

        .pond-actions { display: flex; align-items: center; gap: 7px; white-space: nowrap; }
        .pond-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            padding: 6px 9px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease;
        }
        .pond-action-view { color: #2478B2; background: #EDF7FD; }
        .pond-action-view:hover { background: #DFF0FB; }
        .pond-action-edit { color: #267B60; background: #EDF8F3; }
        .pond-action-edit:hover { background: #DDF2E8; }
        .pond-action-deactivate { color: #B54747; background: #FFF1F0; }
        .pond-action-deactivate:hover { background: #FFE3E1; }
        .pond-action:focus-visible { outline: 3px solid rgba(98, 182, 232, .4); outline-offset: 2px; }

        .pond-empty { padding: 54px 20px !important; text-align: center; }
        .pond-empty-icon {
            display: flex;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 13px;
            border-radius: 14px;
            background: #EDF6FC;
            color: #328AC3;
        }
        .pond-empty-icon svg { width: 23px; height: 23px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .pond-empty-title { color: var(--pond-navy); font-size: 14px; font-weight: 700; }
        .pond-empty-copy { margin-top: 5px; color: var(--pond-muted); font-size: 12px; }
        .pond-empty-link { display: inline-flex; margin-top: 15px; color: #247DB8; font-size: 12px; font-weight: 700; text-decoration: none; }
        .pond-empty-link:hover { text-decoration: underline; }

        .pond-pagination { margin-top: 19px; }
        .pond-pagination nav { display: flex; justify-content: flex-end; }
        .pond-pagination p { color: #718399; font-size: 12px; }
        .pond-pagination a, .pond-pagination span[aria-current="page"] span {
            border-color: #DCE7F0 !important;
        }

        @media (max-width: 700px) {
            .pond-page { padding: 22px 12px 34px; }
            .pond-panel-heading { padding: 17px 16px; }
            .pond-table thead th, .pond-table tbody td { padding-right: 13px; padding-left: 13px; }
            .pond-pagination nav { justify-content: center; }
        }

        @media (max-width: 480px) {
            .pond-header-slot { align-items: stretch; }
            .pond-header-slot .pond-button { width: 100%; }
        }
    </style>

    <div class="pond-page">
        <div class="pond-container">
            @if(session('success'))
                <div class="pond-notice" role="status">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <section class="pond-panel" aria-labelledby="pond-list-title">
                <div class="pond-panel-heading">
                    <div>
                        <h3 id="pond-list-title" class="pond-panel-title">Registered Fishponds</h3>
                        <p class="pond-panel-description">View pond details, assigned farmers, locations, and current status.</p>
                    </div>
                    <span class="pond-count" title="Ponds on this page">{{ $ponds->count() }}</span>
                </div>

                <div class="pond-table-wrap">
                    <table class="pond-table">
                        <thead>
                            <tr>
                                <th scope="col">Pond Name</th>
                                <th scope="col">Farmer</th>
                                <th scope="col">Fish Species</th>
                                <th scope="col">Location</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ponds as $pond)
                                @php
                                    $statusClass = match ($pond->status) {
                                        'active' => 'pond-status-active',
                                        'inactive' => 'pond-status-inactive',
                                        'maintenance' => 'pond-status-maintenance',
                                        default => 'pond-status-default',
                                    };
                                @endphp
                                <tr>
                                    <td class="pond-name">
                                        {{ $pond->pond_name }}
                                    </td>
                                    <td>{{ $pond->farmer?->name ?? 'Unassigned' }}</td>
                                    <td>{{ $pond->fish_species ?: 'Not specified' }}</td>
                                    <td>{{ $pond->location ?: 'Not specified' }}</td>
                                    <td>
                                        <span class="pond-status {{ $statusClass }}">{{ ucfirst($pond->status) }}</span>
                                    </td>
                                    <td>
                                        <div class="pond-actions">
                                            <a href="{{ route('ponds.show', $pond) }}" class="pond-action pond-action-view">View</a>
                                            <a href="{{ route('ponds.edit', $pond) }}" class="pond-action pond-action-edit">Edit</a>

                                            @if($pond->status !== 'inactive')
                                                <form method="POST" action="{{ route('ponds.deactivate', $pond) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            onclick="return confirm('Deactivate this pond?')"
                                                            class="pond-action pond-action-deactivate">
                                                        Deactivate
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="pond-empty">
                                        <div class="pond-empty-icon">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12s3-5 9-5 9 5 9 5-3 5-9 5-9-5-9-5Z"/><circle cx="12" cy="12" r="2.2"/><path d="M5 6.5 3.5 5M19 6.5 20.5 5"/></svg>
                                        </div>
                                        <p class="pond-empty-title">No ponds registered yet</p>
                                        <p class="pond-empty-copy">Register a fishpond to start managing its details and monitoring information.</p>
                                        <a href="{{ route('ponds.create') }}" class="pond-empty-link">Register your first pond&nbsp; →</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="pond-pagination">
                {{ $ponds->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
