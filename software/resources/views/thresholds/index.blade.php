<x-app-layout>
    <style>
        .threshold-page {
            --fs-navy: #142D4A;
            --fs-blue: #2585C7;
            --fs-sky: #62B6E8;
            --fs-bg: #F1F6FC;
            --fs-text: #1D2B3A;
            --fs-muted: #718399;
            background: var(--fs-bg);
            min-height: 100vh;
            padding: 34px 24px 48px;
        }

        .threshold-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .threshold-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 26px;
        }

        .threshold-eyebrow {
            color: var(--fs-blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .threshold-title {
            color: var(--fs-navy);
            font-size: 27px;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -.025em;
        }

        .threshold-subtitle {
            color: var(--fs-muted);
            font-size: 14px;
            line-height: 1.6;
            margin-top: 8px;
        }

        .threshold-intro {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 19px 21px;
            margin-bottom: 26px;
            border: 1px solid #DCEAF5;
            border-left: 4px solid var(--fs-blue);
            border-radius: 14px;
            background: linear-gradient(110deg, #FFFFFF 0%, #F7FBFF 100%);
            box-shadow: 0 5px 18px rgba(20, 45, 74, .035);
        }

        .threshold-intro-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            color: var(--fs-blue);
            background: #E8F4FC;
            border-radius: 12px;
        }

        .threshold-intro-title {
            color: var(--fs-navy);
            font-size: 14px;
            font-weight: 700;
        }

        .threshold-intro-copy {
            color: var(--fs-muted);
            font-size: 12px;
            line-height: 1.6;
            margin-top: 4px;
        }

        .threshold-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            margin-bottom: 20px;
            color: #176B4A;
            background: #E8F7F0;
            border: 1px solid #C7EBDD;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .threshold-list-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .threshold-list-title {
            color: var(--fs-navy);
            font-size: 17px;
            font-weight: 750;
        }

        .threshold-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 28px;
            padding: 0 9px;
            color: #276D9A;
            background: #E6F3FB;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 750;
        }

        .threshold-pond-card {
            overflow: hidden;
            margin-bottom: 20px;
            background: #FFFFFF;
            border: 1px solid #DFE8F0;
            border-radius: 16px;
            box-shadow: 0 7px 22px rgba(20, 45, 74, .045);
        }

        .threshold-pond-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 18px 21px;
            background: linear-gradient(110deg, #FFFFFF 0%, #F5FAFE 100%);
            border-bottom: 1px solid #E8EEF4;
        }

        .threshold-pond-identity {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .threshold-pond-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            color: var(--fs-blue);
            background: #E8F4FC;
            border-radius: 13px;
        }

        .threshold-pond-name {
            overflow-wrap: anywhere;
            color: var(--fs-navy);
            font-size: 16px;
            font-weight: 750;
        }

        .threshold-pond-location {
            color: var(--fs-muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .threshold-pond-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .threshold-pond-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .threshold-pond-status.active { color: #167A55; background: #E6F7EF; }
        .threshold-pond-status.inactive { color: #64748B; background: #F1F5F9; }
        .threshold-pond-status.maintenance { color: #98620D; background: #FFF5DE; }

        .threshold-pond-body {
            padding: 19px 21px 21px;
        }

        .threshold-sensor-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .threshold-sensor-card {
            padding: 17px;
            border: 1px solid #E1EAF1;
            border-radius: 13px;
            background: #FFFFFF;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .threshold-sensor-card:hover {
            border-color: #C5DFEF;
            box-shadow: 0 5px 15px rgba(37, 133, 199, .06);
        }

        .threshold-sensor-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
        }

        .threshold-sensor-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .threshold-sensor-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            color: var(--fs-blue);
            background: #EDF6FC;
            border-radius: 10px;
        }

        .threshold-sensor-title {
            color: var(--fs-navy);
            font-size: 14px;
            font-weight: 750;
        }

        .threshold-unit {
            flex-shrink: 0;
            padding: 5px 8px;
            color: #55738C;
            background: #F1F6FA;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
        }

        .threshold-values {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .threshold-value-box {
            min-width: 0;
            padding: 11px 12px;
            border-radius: 10px;
        }

        .threshold-value-box.warning {
            background: #FFF8E9;
            border: 1px solid #F6E8C7;
        }

        .threshold-value-box.critical {
            background: #FFF1F1;
            border: 1px solid #F5DDDD;
        }

        .threshold-value-label {
            display: block;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .threshold-value-box.warning .threshold-value-label { color: #A36A13; }
        .threshold-value-box.critical .threshold-value-label { color: #B34D4D; }

        .threshold-value-range {
            display: block;
            margin-top: 6px;
            color: var(--fs-text);
            font-size: 13px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .threshold-not-configured {
            padding: 13px 14px;
            color: #98620D;
            background: #FFF8E9;
            border: 1px solid #F4E6C5;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.5;
        }

        .threshold-sensor-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 15px;
            padding-top: 13px;
            border-top: 1px solid #EDF1F5;
        }

        .threshold-configure-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 36px;
            padding: 8px 12px;
            color: #FFFFFF;
            background: var(--fs-blue);
            border: 1px solid var(--fs-blue);
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background .18s ease, transform .18s ease;
        }

        .threshold-configure-link:hover {
            color: #FFFFFF;
            background: #1C6FA9;
            transform: translateY(-1px);
        }

        .threshold-empty {
            padding: 48px 22px;
            text-align: center;
            background: #FFFFFF;
            border: 1px solid #DFE8F0;
            border-radius: 16px;
            box-shadow: 0 7px 22px rgba(20, 45, 74, .04);
        }

        .threshold-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            margin: 0 auto 15px;
            color: var(--fs-blue);
            background: #E8F4FC;
            border-radius: 16px;
        }

        .threshold-empty-title {
            color: var(--fs-navy);
            font-size: 16px;
            font-weight: 750;
        }

        .threshold-empty-copy {
            max-width: 420px;
            margin: 7px auto 0;
            color: var(--fs-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 760px) {
            .threshold-page { padding: 24px 14px 36px; }
            .threshold-title { font-size: 23px; }
            .threshold-sensor-grid { grid-template-columns: 1fr; }
            .threshold-pond-header { padding: 16px; }
            .threshold-pond-body { padding: 15px; }
        }

        @media (max-width: 420px) {
            .threshold-pond-header { align-items: flex-start; flex-direction: column; }
            .threshold-values { grid-template-columns: 1fr; }
            .threshold-intro { padding: 15px; }
        }
    </style>

    <div class="threshold-page">
        <div class="threshold-container">
            <header class="threshold-heading">
                <div>
                    <p class="threshold-eyebrow">Water Quality Safety</p>
                    <h1 class="threshold-title">Pond Threshold Management</h1>
                    <p class="threshold-subtitle">
                        Configure warning and critical sensor limits for each registered pond.
                    </p>
                </div>
            </header>

            @if (session('success'))
                <div class="threshold-success" role="status">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="threshold-intro">
                <div class="threshold-intro-icon" aria-hidden="true">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64" />
                        <circle cx="12" cy="12" r="4" />
                    </svg>
                </div>
                <div>
                    <p class="threshold-intro-title">Sensor Safety Configuration</p>
                    <p class="threshold-intro-copy">
                        Set acceptable operating ranges for dissolved oxygen and water temperature. Warning and critical limits help FeedSense identify readings that may need attention.
                    </p>
                </div>
            </div>

            <div class="threshold-list-heading">
                <h2 class="threshold-list-title">Your Ponds</h2>
                <span class="threshold-count">{{ $ponds->count() }}</span>
            </div>

            @forelse ($ponds as $pond)
                <section class="threshold-pond-card">
                    <div class="threshold-pond-header">
                        <div class="threshold-pond-identity">
                            <div class="threshold-pond-icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12s3.2-5 9-5 9 5 9 5-3.2 5-9 5-9-5-9-5Z" />
                                    <circle cx="12" cy="12" r="2.2" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="threshold-pond-name">{{ $pond->pond_name }}</h3>
                                <p class="threshold-pond-location">{{ $pond->location ?? 'No location specified' }}</p>
                            </div>
                        </div>

                        <span class="threshold-pond-status {{ strtolower($pond->status) }}">
                            {{ ucfirst($pond->status) }}
                        </span>
                    </div>

                    <div class="threshold-pond-body">
                        <div class="threshold-sensor-grid">
                            @foreach ([
                                'dissolved_oxygen' => ['label' => 'Dissolved Oxygen', 'unit' => 'mg/L', 'icon' => 'oxygen'],
                                'water_temperature' => ['label' => 'Water Temperature', 'unit' => '°C', 'icon' => 'temperature'],
                            ] as $type => $details)
                                @php
                                    $threshold = $pond->thresholds->firstWhere('sensor_type', $type);
                                @endphp

                                <article class="threshold-sensor-card">
                                    <div class="threshold-sensor-top">
                                        <div class="threshold-sensor-title-wrap">
                                            <div class="threshold-sensor-icon" aria-hidden="true">
                                                @if ($type === 'dissolved_oxygen')
                                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-2.5 3.2-6 6.7-6 10a6 6 0 0 0 12 0c0-3.3-3.5-6.8-6-10Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14a3 3 0 0 0 3 3" />
                                                    </svg>
                                                @else
                                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 14.76V5a2 2 0 0 0-4 0v9.76a4 4 0 1 0 4 0Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v6" />
                                                    </svg>
                                                @endif
                                            </div>
                                            <h4 class="threshold-sensor-title">{{ $details['label'] }}</h4>
                                        </div>
                                        <span class="threshold-unit">{{ $details['unit'] }}</span>
                                    </div>

                                    @if ($threshold)
                                        <div class="threshold-values">
                                            <div class="threshold-value-box warning">
                                                <span class="threshold-value-label">Warning Range</span>
                                                <span class="threshold-value-range">
                                                    {{ $threshold->warning_min ?? '—' }} to {{ $threshold->warning_max ?? '—' }}
                                                </span>
                                            </div>
                                            <div class="threshold-value-box critical">
                                                <span class="threshold-value-label">Critical Range</span>
                                                <span class="threshold-value-range">
                                                    {{ $threshold->critical_min ?? '—' }} to {{ $threshold->critical_max ?? '—' }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="threshold-not-configured">
                                            Thresholds are not configured for this sensor yet.
                                        </div>
                                    @endif

                                    <div class="threshold-sensor-footer">
                                        <a
                                            href="{{ route('thresholds.edit', ['pond' => $pond, 'sensorType' => $type]) }}"
                                            class="threshold-configure-link"
                                        >
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m-4-4h8M4 5h16v14H4z" />
                                            </svg>
                                            Configure
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @empty
                <div class="threshold-empty">
                    <div class="threshold-empty-icon" aria-hidden="true">
                        <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12s3.2-5 9-5 9 5 9 5-3.2 5-9 5-9-5-9-5Z" />
                            <circle cx="12" cy="12" r="2.2" />
                        </svg>
                    </div>
                    <h3 class="threshold-empty-title">No Ponds Available</h3>
                    <p class="threshold-empty-copy">
                        There are no ponds available for threshold configuration yet. Register a pond to configure its sensor safety limits.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
