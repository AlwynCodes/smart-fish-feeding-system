<x-app-layout>
    <style>
        .pond-details-page {
            --fs-navy: #142D4A;
            --fs-blue: #2585C7;
            --fs-sky: #62B6E8;
            --fs-bg: #F1F6FC;
            --fs-text: #1D2B3A;
            --fs-muted: #718399;
            min-height: 100vh;
            padding: 32px 24px 48px;
            background: var(--fs-bg);
        }

        .pond-details-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
        }

        .pond-details-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .pond-details-heading h1 {
            margin: 0;
            color: var(--fs-navy);
            font-size: 27px;
            font-weight: 750;
            letter-spacing: -0.025em;
        }

        .pond-details-heading p {
            margin: 7px 0 0;
            color: var(--fs-muted);
            font-size: 14px;
        }

        .pond-details-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pond-action {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            transition: background-color .18s ease, border-color .18s ease, transform .18s ease;
        }

        .pond-action:hover { transform: translateY(-1px); }

        .pond-action-primary {
            background: var(--fs-blue);
            color: #fff;
            box-shadow: 0 5px 12px rgba(37, 133, 199, .16);
        }

        .pond-action-primary:hover { background: #1E70AA; }

        .pond-action-secondary {
            background: #fff;
            border-color: #DCE7F1;
            color: #49647F;
        }

        .pond-action-secondary:hover {
            background: #F7FAFD;
            border-color: #BFD5E8;
        }

        .pond-profile-card,
        .pond-section-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid #DFE8F1;
            border-radius: 16px;
            box-shadow: 0 7px 22px rgba(20, 45, 74, .045);
        }

        .pond-profile-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            padding: 24px 27px;
            background: linear-gradient(115deg, #FFFFFF 0%, #F4FAFE 100%);
            border-bottom: 1px solid #E7EEF5;
        }

        .pond-profile-identity {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
        }

        .pond-profile-icon {
            display: flex;
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #E8F4FC;
            color: var(--fs-blue);
        }

        .pond-profile-name {
            margin: 0;
            color: var(--fs-navy);
            font-size: 21px;
            font-weight: 750;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .pond-profile-kicker {
            margin: 4px 0 0;
            color: var(--fs-muted);
            font-size: 12px;
        }

        .pond-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pond-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .pond-status-active { background: #E6F7EF; color: #16845B; }
        .pond-status-inactive { background: #EEF2F6; color: #64748B; }
        .pond-status-maintenance { background: #FFF4DC; color: #A66A12; }
        .pond-status-default { background: #EAF3FB; color: #3977A8; }

        .pond-profile-content { padding: 27px; }

        .pond-detail-photo-wrapper {
            margin-bottom: 26px;
        }

        .pond-detail-photo {
            display: block;
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 13px;
            border: 1px solid #DFE8F1;
        }

        .pond-detail-photo-placeholder {
            display: flex;
            width: 100%;
            min-height: 190px;
            align-items: center;
            justify-content: center;
            border: 1px dashed #C8D8E6;
            border-radius: 13px;
            background: #F5F9FD;
            color: #718399;
            font-size: 13px;
        }

        .pond-section-heading {
            margin: 0 0 17px;
            color: var(--fs-navy);
            font-size: 16px;
            font-weight: 750;
        }

        .pond-information-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .pond-information-item {
            min-width: 0;
            padding: 17px 18px;
            border: 1px solid #E6EDF4;
            border-radius: 11px;
            background: #FBFDFF;
        }

        .pond-information-label {
            display: block;
            margin-bottom: 7px;
            color: var(--fs-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .055em;
            text-transform: uppercase;
        }

        .pond-information-value {
            display: block;
            color: var(--fs-text);
            font-size: 14px;
            font-weight: 650;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .pond-description-card {
            margin-top: 25px;
            padding: 20px;
            border: 1px solid #E6EDF4;
            border-radius: 11px;
            background: #FBFDFF;
        }

        .pond-description-card p {
            margin: 0;
            color: #52677D;
            font-size: 14px;
            line-height: 1.75;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        @media (max-width: 640px) {
            .pond-details-page { padding: 23px 13px 36px; }
            .pond-details-heading h1 { font-size: 23px; }
            .pond-details-heading { margin-bottom: 19px; }
            .pond-details-actions { width: 100%; }
            .pond-details-actions .pond-action { flex: 1 1 auto; }
            .pond-profile-banner { padding: 20px; }
            .pond-profile-content { padding: 20px; }
            .pond-information-grid { grid-template-columns: 1fr; gap: 11px; }
            .pond-profile-name { font-size: 18px; }
        }
    </style>

    @php
        $pondStatusClass = match ($pond->status) {
            'active' => 'pond-status-active',
            'inactive' => 'pond-status-inactive',
            'maintenance' => 'pond-status-maintenance',
            default => 'pond-status-default',
        };
    @endphp

    <div class="pond-details-page">
        <div class="pond-details-container">
            <div class="pond-details-heading">
                <div>
                    <h1>Pond Details</h1>
                    <p>View the registered information for this fishpond.</p>
                </div>

                <div class="pond-details-actions">
                    <a href="{{ route('ponds.index') }}" class="pond-action pond-action-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Back to Ponds
                    </a>
                    <a href="{{ route('ponds.edit', $pond) }}" class="pond-action pond-action-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4 11.5-11.5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Edit Pond
                    </a>
                </div>
            </div>

            <section class="pond-profile-card">
                <div class="pond-profile-banner">
                    <div class="pond-profile-identity">
                        <div class="pond-profile-icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                                <path d="M3 12s3.2-5 9-5 9 5 9 5-3.2 5-9 5-9-5-9-5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                                <path d="m3 12-2-3v6l2-3Zm9-2.2a2.2 2.2 0 1 0 0 4.4 2.2 2.2 0 0 0 0-4.4Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="pond-profile-name">{{ $pond->pond_name }}</h2>
                            <p class="pond-profile-kicker">Registered fishpond profile</p>
                        </div>
                    </div>

                    <span class="pond-status {{ $pondStatusClass }}">
                        <span class="pond-status-dot"></span>
                        {{ ucfirst($pond->status) }}
                    </span>
                </div>

                <div class="pond-profile-content">

                    <div class="pond-detail-photo-wrapper">
                        @if($pond->image_path)
                            <img
                                src="{{ asset('storage/' . $pond->image_path) }}"
                                alt="Photo of {{ $pond->pond_name }}"
                                class="pond-detail-photo"
                            >
                        @else
                            <div class="pond-detail-photo-placeholder">
                                No pond photo uploaded
                            </div>
                        @endif
                    </div>

                    <h3 class="pond-section-heading">Pond Information</h3>

                    <div class="pond-information-grid">
                        <div class="pond-information-item">
                            <span class="pond-information-label">Farmer</span>
                            <span class="pond-information-value">{{ $pond->farmer?->name ?? 'Unassigned' }}</span>
                        </div>

                        <div class="pond-information-item">
                            <span class="pond-information-label">Location</span>
                            <span class="pond-information-value">{{ $pond->location ?? 'Not specified' }}</span>
                        </div>

                        <div class="pond-information-item">
                            <span class="pond-information-label">Fish Species</span>
                            <span class="pond-information-value">{{ $pond->fish_species ?? 'Not specified' }}</span>
                        </div>

                        <div class="pond-information-item">
                            <span class="pond-information-label">Pond Size</span>
                            <span class="pond-information-value">
                                {{ $pond->size ? $pond->size . ' ' . $pond->size_unit : 'Not specified' }}
                            </span>
                        </div>

                        <div class="pond-information-item">
                            <span class="pond-information-label">Stocking Capacity</span>
                            <span class="pond-information-value">{{ $pond->stocking_capacity ?? 'Not specified' }}</span>
                        </div>

                        <div class="pond-information-item">
                            <span class="pond-information-label">Pond Status</span>
                            <span class="pond-information-value">{{ ucfirst($pond->status) }}</span>
                        </div>
                    </div>

                    <div class="pond-description-card">
                        <h3 class="pond-section-heading">Description</h3>
                        <p>{{ $pond->description ?? 'No description provided.' }}</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
