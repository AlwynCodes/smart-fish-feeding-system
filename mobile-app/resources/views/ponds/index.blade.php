
<x-app-layout>
    <x-slot name="header">
        <div class="pond-header-slot">
            <div>
                <h2 class="pond-header-title">Pond Management</h2>
                <p class="pond-header-subtitle">
                    Manage and monitor your registered fishponds.
                </p>
            </div>

            <a href="{{ route('ponds.create') }}" class="pond-button pond-button-primary">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Register Pond</span>
            </a>
        </div>
    </x-slot>

    <style>
        .pond-page {
            --pond-navy: #142D4A;
            --pond-blue: #2585C7;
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
            max-width: 1200px;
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
            letter-spacing: -.02em;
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
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: .18s ease;
        }

        .pond-button:hover {
            transform: translateY(-1px);
        }

        .pond-button svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
        }

        .pond-button-primary {
            color: #fff;
            background: #2585C7;
            box-shadow: 0 4px 10px rgba(37, 133, 199, .16);
        }

        .pond-button-primary:hover {
            background: #1D73B0;
        }

        /* Notifications */

        .pond-notice {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 16px;
            padding: 14px 16px;
            border: 1px solid #BCE8D1;
            border-radius: 12px;
            background: #F0FBF5;
            color: #176B45;
            font-size: 13px;
        }

        .pond-notice-error {
            border-color: #F3C5C1;
            background: #FFF1F0;
            color: #B42318;
        }

        /* Listing panel */

        .pond-panel {
            padding: 22px;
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
            margin-bottom: 20px;
        }

        .pond-panel-title {
            color: var(--pond-navy);
            font-size: 17px;
            font-weight: 750;
        }

        .pond-panel-description {
            margin-top: 5px;
            color: var(--pond-muted);
            font-size: 12px;
        }

        .pond-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 30px;
            padding: 0 10px;
            border-radius: 8px;
            background: #EAF5FC;
            color: #246F9F;
            font-size: 12px;
            font-weight: 700;
        }

        /* Pond cards */

        .pond-list {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .pond-card {
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
            min-height: 205px;
            overflow: hidden;
            border: 1px solid #DFE8F1;
            border-radius: 14px;
            background: #fff;
            transition: border-color .2s ease, box-shadow .2s ease,
                        transform .2s ease;
        }

        .pond-card:hover {
            border-color: #B9D7EC;
            box-shadow: 0 8px 22px rgba(20, 45, 74, .08);
            transform: translateY(-2px);
        }

        .pond-card-image {
            width: 100%;
            height: 100%;
            min-height: 205px;
            object-fit: cover;
            background: #EAF2F8;
        }

        .pond-card-image-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
            min-height: 205px;
            background: linear-gradient(135deg, #EAF3FA, #DCEBF6);
            color: #7193AD;
            font-size: 12px;
            font-weight: 650;
        }

        .pond-card-image-placeholder svg {
            width: 42px;
            height: 42px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.3;
        }

        .pond-card-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 23px 25px;
            min-width: 0;
        }

        .pond-card-information {
            min-width: 0;
        }

        .pond-card-title {
            margin-bottom: 12px;
            color: var(--pond-navy);
            font-size: 20px;
            line-height: 1.3;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .pond-card-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 25px;
        }

        .pond-detail {
            min-width: 0;
            color: #617388;
            font-size: 12px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .pond-detail strong {
            color: #354C64;
            font-weight: 700;
        }

        .pond-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .pond-status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: '';
        }

        .pond-status-active {
            background: #E7F8EF;
            color: #168253;
        }

        .pond-status-inactive {
            background: #F0F3F6;
            color: #68788A;
        }

        .pond-status-maintenance {
            background: #FFF5DF;
            color: #A66A12;
        }

        .pond-status-default {
            background: #EEF4FA;
            color: #52718F;
        }

        /* Actions */

        .pond-card-actions {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: center;
            gap: 8px;
            min-width: 105px;
        }

        .pond-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 8px 12px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s ease;
        }

        .pond-action-view {
            color: #2478B2;
            background: #EDF7FD;
        }

        .pond-action-view:hover {
            background: #DFF0FB;
        }

        .pond-action-edit {
            color: #267B60;
            background: #EDF8F3;
        }

        .pond-action-edit:hover {
            background: #DDF2E8;
        }

        .pond-action-deactivate {
            color: #A66A12;
            background: #FFF5DF;
        }

        .pond-action-deactivate:hover {
            background: #FCEBC6;
        }

        .pond-action-delete {
            color: #B42318;
            background: #FFF1F0;
        }

        .pond-action-delete:hover {
            background: #FFE0DD;
        }

        .pond-card-actions form {
            width: 100%;
        }

        .pond-card-actions button {
            width: 100%;
            font-family: inherit;
        }

        /* Empty state */

        .pond-empty {
            padding: 55px 20px;
            text-align: center;
            border: 1px dashed #C8D8E6;
            border-radius: 12px;
            background: #FAFCFE;
        }

        .pond-empty-icon {
            display: flex;
            width: 54px;
            height: 54px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            border-radius: 15px;
            background: #EDF6FC;
            color: #328AC3;
        }

        .pond-empty-icon svg {
            width: 27px;
            height: 27px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.6;
        }

        .pond-empty-title {
            color: var(--pond-navy);
            font-size: 15px;
            font-weight: 750;
        }

        .pond-empty-copy {
            margin-top: 6px;
            color: var(--pond-muted);
            font-size: 12px;
        }

        .pond-empty-link {
            display: inline-flex;
            margin-top: 16px;
            color: #247DB8;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
        }

        .pond-empty-link:hover {
            text-decoration: underline;
        }

        /* Pagination */

        .pond-pagination {
            margin-top: 20px;
        }

        .pond-pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        .pond-pagination a,
        .pond-pagination span[aria-current="page"] span {
            border-color: #DCE7F0 !important;
        }

        /* Responsive layout */

        @media (max-width: 850px) {
            .pond-card {
                grid-template-columns: 220px minmax(0, 1fr);
            }

            .pond-card-content {
                padding: 18px;
            }

            .pond-card-details {
                grid-template-columns: 1fr;
                gap: 7px;
            }

            .pond-card-title {
                font-size: 17px;
            }
        }

        @media (max-width: 600px) {
            .pond-page {
                padding: 22px 12px 34px;
            }

            .pond-panel {
                padding: 15px;
            }

            .pond-card {
                grid-template-columns: 1fr;
            }

            .pond-card-image,
            .pond-card-image-placeholder {
                height: 210px;
                min-height: 210px;
            }

            .pond-card-content {
                flex-direction: column;
                align-items: stretch;
                gap: 17px;
                padding: 18px;
            }

            .pond-card-details {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .pond-card-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                min-width: 0;
            }

            .pond-header-slot {
                align-items: stretch;
            }

            .pond-header-slot .pond-button {
                width: 100%;
            }

            .pond-pagination nav {
                justify-content: center;
            }
        }

        @media (max-width: 380px) {
            .pond-card-details {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="pond-page">
        <div class="pond-container">

            {{-- Success notification --}}
            @if(session('success'))
                <div class="pond-notice" role="status">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Error notification --}}
            @if(session('error'))
                <div class="pond-notice pond-notice-error" role="alert">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <section class="pond-panel">

                <div class="pond-panel-heading">
                    <div>
                        <h3 class="pond-panel-title">
                            Registered Fishponds
                        </h3>

                        <p class="pond-panel-description">
                            View your registered ponds, photos, assigned farmers,
                            locations, and current status.
                        </p>
                    </div>

                    <span class="pond-count">
                        {{ $ponds->total() }}
                    </span>
                </div>

                <div class="pond-list">

                    @forelse($ponds as $pond)

                        @php
                            $statusClass = match ($pond->status) {
                                'active' => 'pond-status-active',
                                'inactive' => 'pond-status-inactive',
                                'maintenance' => 'pond-status-maintenance',
                                default => 'pond-status-default',
                            };
                        @endphp

                        <article class="pond-card">

                            {{-- Pond photo --}}
                            <div class="pond-card-photo">
                                @if($pond->image_path)
                                    <img
                                        src="{{ asset('storage/' . $pond->image_path) }}"
                                        alt="Photo of {{ $pond->pond_name }}"
                                        class="pond-card-image"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="pond-card-image-placeholder">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                                            <circle cx="8.5" cy="9" r="1.5"/>
                                            <path d="m21 15-5-5L5 20"/>
                                        </svg>
                                        No pond photo uploaded
                                    </div>
                                @endif
                            </div>

                            {{-- Pond information --}}
                            <div class="pond-card-content">

                                <div class="pond-card-information">

                                    <h3 class="pond-card-title">
                                        {{ $pond->pond_name }}
                                    </h3>

                                    <div class="pond-card-details">

                                        <div class="pond-detail">
                                            <strong>Farmer:</strong>
                                            {{ $pond->farmer?->name ?? 'Unassigned' }}
                                        </div>

                                        <div class="pond-detail">
                                            <strong>Fish Species:</strong>
                                            {{ $pond->fish_species ?: 'Not specified' }}
                                        </div>

                                        <div class="pond-detail">
                                            <strong>Location:</strong>
                                            {{ $pond->location ?: 'Not specified' }}
                                        </div>

                                        <div class="pond-detail">
                                            <strong>Pond Size:</strong>
                                            @if($pond->size)
                                                {{ $pond->size }}
                                                {{ $pond->size_unit ?? '' }}
                                            @else
                                                Not specified
                                            @endif
                                        </div>

                                        <div class="pond-detail">
                                            <strong>Stocking Capacity:</strong>
                                            {{ $pond->stocking_capacity
                                                ? number_format($pond->stocking_capacity) . ' fish'
                                                : 'Not specified' }}
                                        </div>

                                        <div class="pond-detail">
                                            <strong>Status:</strong>
                                            <span class="pond-status {{ $statusClass }}">
                                                {{ ucfirst($pond->status) }}
                                            </span>
                                        </div>

                                    </div>
                                </div>

                                {{-- Pond actions --}}
                                <div class="pond-card-actions">

                                    <a
                                        href="{{ route('ponds.show', $pond) }}"
                                        class="pond-action pond-action-view"
                                    >
                                        View Details
                                    </a>

                                    <a
                                        href="{{ route('ponds.edit', $pond) }}"
                                        class="pond-action pond-action-edit"
                                    >
                                        Edit Pond
                                    </a>

                                    @if($pond->status !== 'inactive')
                                        <form
                                            method="POST"
                                            action="{{ route('ponds.deactivate', $pond) }}"
                                            onsubmit="return confirm('Deactivate this pond?');"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="pond-action pond-action-deactivate"
                                            >
                                                Deactivate
                                            </button>
                                        </form>
                                    @endif

                                    @if(auth()->user()->isAdmin())
                                        <form
                                            method="POST"
                                            action="{{ route('ponds.destroy', $pond) }}"
                                            onsubmit="return confirm('Permanently delete this pond? This action cannot be undone.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="pond-action pond-action-delete"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>

                            </div>
                        </article>

                    @empty

                        <div class="pond-empty">

                            <div class="pond-empty-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M3 12s3-5 9-5 9 5 9 5-3 5-9 5-9-5-9-5Z"/>
                                    <circle cx="12" cy="12" r="2.2"/>
                                </svg>
                            </div>

                            <p class="pond-empty-title">
                                No ponds registered yet
                            </p>

                            <p class="pond-empty-copy">
                                Register a fishpond to start managing its details
                                and monitoring information.
                            </p>

                            <a
                                href="{{ route('ponds.create') }}"
                                class="pond-empty-link"
                            >
                                Register your first pond →
                            </a>

                        </div>

                    @endforelse

                </div>
            </section>

            <div class="pond-pagination">
                {{ $ponds->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
