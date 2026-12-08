
<x-app-layout>
    <style>
        .threshold-page {
            background: #F1F6FC;
            min-height: 100vh;
            padding: 34px 24px 48px;
            color: #1D2B3A;
        }

        .threshold-container {
            max-width: 1250px;
            margin: auto;
        }

        .threshold-heading {
            margin-bottom: 25px;
        }

        .threshold-eyebrow {
            color: #2585C7;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .threshold-title {
            color: #142D4A;
            font-size: 27px;
            font-weight: 750;
        }

        .threshold-subtitle {
            color: #718399;
            font-size: 14px;
            margin-top: 7px;
        }

        .threshold-intro {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 18px 20px;
            margin-bottom: 26px;
            background: white;
            border: 1px solid #DCEAF5;
            border-left: 4px solid #2585C7;
            border-radius: 13px;
        }

        .threshold-intro-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            color: #2585C7;
            background: #E8F4FC;
            border-radius: 11px;
        }

        .threshold-intro-title {
            color: #142D4A;
            font-size: 14px;
            font-weight: 750;
        }

        .threshold-intro-copy {
            color: #718399;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 4px;
        }

        .threshold-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .threshold-section-title {
            color: #142D4A;
            font-size: 17px;
            font-weight: 750;
        }

        .threshold-count {
            background: #E6F3FB;
            color: #276D9A;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 750;
        }

        .pond-card {
            background: #fff;
            border: 1px solid #DFE8F0;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 5px 18px rgba(20,45,74,.04);
        }

        .pond-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            padding: 18px 21px;
            background: #FAFCFE;
            border-bottom: 1px solid #E8EEF4;
        }

        .pond-identity {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .pond-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            color: #2585C7;
            background: #E8F4FC;
            border-radius: 12px;
        }

        .pond-name {
            color: #142D4A;
            font-size: 16px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .pond-location {
            color: #718399;
            font-size: 12px;
            margin-top: 3px;
        }

        .pond-status {
            flex-shrink: 0;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #E6F7EF;
            color: #167A55;
        }

        .pond-body {
            padding: 20px;
        }

        .sensor-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .sensor-card {
            min-width: 0;
            padding: 18px;
            border: 1px solid #E1EAF1;
            border-radius: 13px;
            background: #fff;
        }

        .sensor-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
        }

        .sensor-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .sensor-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            color: #2585C7;
            background: #EDF6FC;
            border-radius: 10px;
        }

        .sensor-title {
            color: #142D4A;
            font-size: 14px;
            font-weight: 750;
        }

        .sensor-unit {
            flex-shrink: 0;
            color: #55738C;
            background: #F1F6FA;
            padding: 5px 8px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
        }

        .current-reading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 10px;
            margin-bottom: 17px;
        }

        .reading-label {
            color: #718399;
            font-size: 11px;
            font-weight: 650;
        }

        .reading-value {
            color: #142D4A;
            font-size: 27px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .reading-unit {
            color: #718399;
            font-size: 12px;
            font-weight: 600;
        }

        .reading-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
        }

        .reading-status.normal {
            color: #16834C;
            background: #E7F8EE;
        }

        .reading-status.warning {
            color: #A36A13;
            background: #FFF3D9;
        }

        .reading-status.critical {
            color: #B64242;
            background: #FCE8E8;
        }

        .reading-status.no-data {
            color: #64748B;
            background: #F1F5F9;
        }

        .range-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 9px;
            color: #142D4A;
            font-size: 11px;
            font-weight: 750;
        }

        .range-current {
            color: #718399;
            font-size: 10px;
            font-weight: 600;
        }

        .range-track {
            position: relative;
            width: 100%;
            height: 10px;
            overflow: visible;
            border-radius: 20px;
            background: #E5E7EB;
        }

        .range-track.do {
            background: linear-gradient(
                to right,
                #D95353 0%,
                #D95353 30%,
                #E9B64E 30%,
                #E9B64E 50%,
                #269B70 50%,
                #269B70 100%
            );
        }

        .range-track.temperature {
            background: linear-gradient(
                to right,
                #D95353 0%,
                #D95353 50%,
                #E9B64E 50%,
                #E9B64E 60%,
                #269B70 60%,
                #269B70 80%,
                #E9B64E 80%,
                #E9B64E 87.5%,
                #D95353 87.5%,
                #D95353 100%
            );
        }

        .range-marker {
            position: absolute;
            z-index: 2;
            top: 50%;
            left: 0%;
            width: 17px;
            height: 17px;
            background: #fff;
            border: 3px solid #142D4A;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 1px 5px rgba(0,0,0,.25);
            transition: left .35s ease;
        }

        .range-marker.normal {
            border-color: #16834C;
        }

        .range-marker.warning {
            border-color: #D49A29;
        }

        .range-marker.critical {
            border-color: #D95353;
        }

        .range-legend {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
            font-size: 10px;
            color: #718399;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .legend-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .legend-dot.critical {
            background: #D95353;
        }

        .legend-dot.warning {
            background: #E9B64E;
        }

        .legend-dot.normal {
            background: #269B70;
        }

        .sensor-time {
            color: #8A9AAC;
            font-size: 10px;
            margin-top: 14px;
        }

        .sensor-no-data {
            padding: 13px;
            color: #64748B;
            background: #F5F8FB;
            border: 1px dashed #CBD5E1;
            border-radius: 9px;
            font-size: 12px;
        }

        .sensor-disabled {
            opacity: .65;
        }

        .threshold-empty {
            padding: 45px 20px;
            text-align: center;
            background: #fff;
            border: 1px solid #DFE8F0;
            border-radius: 15px;
        }

        .threshold-empty h3 {
            color: #142D4A;
            font-size: 16px;
            font-weight: 750;
        }

        .threshold-empty p {
            color: #718399;
            font-size: 13px;
            margin-top: 7px;
        }

        @media (max-width: 760px) {
            .threshold-page {
                padding: 24px 14px 35px;
            }

            .sensor-grid {
                grid-template-columns: 1fr;
            }

            .pond-header {
                padding: 15px;
            }

            .pond-body {
                padding: 14px;
            }
        }

        @media (max-width: 420px) {
            .pond-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .current-reading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="threshold-page">
        <div class="threshold-container">

            <header class="threshold-heading">
                <p class="threshold-eyebrow">Water Quality Monitoring</p>

                <h1 class="threshold-title">
                    Pond Threshold Management
                </h1>

                <p class="threshold-subtitle">
                    Monitor live water quality readings against automatically assigned safety limits.
                </p>
            </header>

            <div class="threshold-intro">
                <div class="threshold-intro-icon">
                    <svg width="21" height="21" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </div>

                <div>
                    <p class="threshold-intro-title">
                        Live Sensor Monitoring
                    </p>

                    <p class="threshold-intro-copy">
                        FeedSense automatically compares current dissolved oxygen
                        and water temperature readings with each pond's assigned
                        warning and critical thresholds. Sensor information refreshes
                        automatically every 10 seconds.
                    </p>
                </div>
            </div>

            <div class="threshold-section-heading">
                <h2 class="threshold-section-title">Your Ponds</h2>

                <span class="threshold-count">
                    {{ $ponds->count() }}
                </span>
            </div>

            @forelse ($ponds as $pond)

                <section class="pond-card">

                    <div class="pond-header">
                        <div class="pond-identity">
                            <div class="pond-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M3 12s3.2-5 9-5 9 5 9 5-3.2 5-9 5-9-5-9-5Z"/>
                                    <circle cx="12" cy="12" r="2"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="pond-name">
                                    {{ $pond->pond_name }}
                                </h3>

                                <p class="pond-location">
                                    {{ $pond->location ?? 'No location specified' }}
                                </p>
                            </div>
                        </div>

                        <span class="pond-status">
                            {{ ucfirst($pond->status) }}
                        </span>
                    </div>

                    <div class="pond-body">

                        <div class="sensor-grid">

                            @foreach ([
                                'dissolved_oxygen' => [
                                    'label' => 'Dissolved Oxygen',
                                    'unit' => 'mg/L',
                                    'icon' => 'oxygen',
                                    'scale' => 'do',
                                ],
                                'water_temperature' => [
                                    'label' => 'Water Temperature',
                                    'unit' => '°C',
                                    'icon' => 'temperature',
                                    'scale' => 'temperature',
                                ],
                            ] as $type => $details)

                                @php
                                    $threshold = $pond->thresholds->firstWhere('sensor_type', $type);
                                    $sensor = $pond->sensors->firstWhere('sensor_type', $type);
                                    $reading = $sensor?->latestReading;
                                    $currentValue = $reading?->value;
                                    $sensorId = $sensor?->id;
                                    $isActive = $threshold && $threshold->is_active;
                                @endphp

                                <article
                                    class="sensor-card {{ !$isActive ? 'sensor-disabled' : '' }}"
                                    @if($sensorId)
                                        data-sensor-card="{{ $sensorId }}"
                                        data-sensor-type="{{ $type }}"
                                        data-warning-min="{{ $threshold->warning_min }}"
                                        data-warning-max="{{ $threshold->warning_max }}"
                                        data-critical-min="{{ $threshold->critical_min }}"
                                        data-critical-max="{{ $threshold->critical_max }}"
                                    @endif
                                >

                                    <div class="sensor-card-header">
                                        <div class="sensor-title-wrap">

                                            <div class="sensor-icon">
                                                @if($type === 'dissolved_oxygen')
                                                    <svg width="19" height="19"
                                                        viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8">
                                                        <path d="M12 3c-2.5 3.2-6 6.7-6 10a6 6 0 0 0 12 0c0-3.3-3.5-6.8-6-10Z"/>
                                                        <path d="M9 14a3 3 0 0 0 3 3"/>
                                                    </svg>
                                                @else
                                                    <svg width="19" height="19"
                                                        viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8">
                                                        <path d="M14 14.76V5a2 2 0 0 0-4 0v9.76a4 4 0 1 0 4 0Z"/>
                                                        <path d="M12 11v6"/>
                                                    </svg>
                                                @endif
                                            </div>

                                            <h4 class="sensor-title">
                                                {{ $details['label'] }}
                                            </h4>
                                        </div>

                                        <span class="sensor-unit">
                                            {{ $details['unit'] }}
                                        </span>
                                    </div>

                                    @if($isActive)

                                        <div class="current-reading">
                                            <div>
                                                <p class="reading-label">
                                                    Current Reading
                                                </p>

                                                <div>
                                                    <span
                                                        class="reading-value"
                                                        @if($sensorId)
                                                            id="sensor-value-{{ $sensorId }}"
                                                        @endif
                                                    >{{ $currentValue !== null ? number_format((float) $currentValue, 2) : '--' }}</span>

                                                    <span class="reading-unit">
                                                        {{ $details['unit'] }}
                                                    </span>
                                                </div>
                                            </div>

                                            <span
                                                class="reading-status {{ $currentValue === null ? 'no-data' : 'normal' }}"
                                                @if($sensorId)
                                                    id="sensor-status-{{ $sensorId }}"
                                                @endif
                                            >
                                                {{ $currentValue === null ? 'No Reading' : 'Checking...' }}
                                            </span>
                                        </div>

                                        <div class="range-heading">
                                            <span>Water Quality Range</span>
                                            <span class="range-current">
                                                Live indicator
                                            </span>
                                        </div>

                                        <div
                                            class="range-track {{ $details['scale'] }}"
                                            @if($sensorId)
                                                id="sensor-track-{{ $sensorId }}"
                                                data-scale="{{ $details['scale'] }}"
                                            @endif
                                        >
                                            <span
                                                class="range-marker {{ $currentValue === null ? '' : 'normal' }}"
                                                @if($sensorId)
                                                    id="sensor-marker-{{ $sensorId }}"
                                                @endif
                                            ></span>
                                        </div>

                                        <div class="range-legend">
                                            <span class="legend-item">
                                                <span class="legend-dot critical"></span>
                                                Critical
                                            </span>

                                            <span class="legend-item">
                                                <span class="legend-dot warning"></span>
                                                Warning
                                            </span>

                                            <span class="legend-item">
                                                <span class="legend-dot normal"></span>
                                                Normal
                                            </span>
                                        </div>

                                        <p
                                            class="sensor-time"
                                            @if($sensorId)
                                                id="sensor-time-{{ $sensorId }}"
                                            @endif
                                        >
                                            @if($reading)
                                                Recorded:
                                                {{ $reading->measured_at?->format('M d, Y h:i:s A') ?? 'Time unavailable' }}
                                            @else
                                                Awaiting first sensor reading
                                            @endif
                                        </p>

                                    @else

                                        <div class="sensor-no-data">
                                            Automatic thresholds are unavailable
                                            for this sensor. Please contact the administrator.
                                        </div>

                                    @endif

                                </article>

                            @endforeach

                        </div>

                    </div>
                </section>

            @empty

                <div class="threshold-empty">
                    <h3>No Ponds Available</h3>

                    <p>
                        Register a pond to automatically assign its sensor safety thresholds.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const liveDataUrl = @json(route('sensors.live-data'));

            function getReadingStatus(value, card) {
                const type = card.dataset.sensorType;

                const warningMin = parseFloat(card.dataset.warningMin);
                const warningMax = parseFloat(card.dataset.warningMax);
                const criticalMin = parseFloat(card.dataset.criticalMin);
                const criticalMax = parseFloat(card.dataset.criticalMax);

                if (!Number.isFinite(value)) {
                    return 'no-data';
                }

                if (type === 'dissolved_oxygen') {
                    if (Number.isFinite(criticalMin) && value < criticalMin) {
                        return 'critical';
                    }

                    if (Number.isFinite(warningMin) && value < warningMin) {
                        return 'warning';
                    }

                    return 'normal';
                }

                if (type === 'water_temperature') {
                    if (
                        (Number.isFinite(criticalMin) && value < criticalMin) ||
                        (Number.isFinite(criticalMax) && value > criticalMax)
                    ) {
                        return 'critical';
                    }

                    if (
                        (Number.isFinite(warningMin) && value < warningMin) ||
                        (Number.isFinite(warningMax) && value > warningMax)
                    ) {
                        return 'warning';
                    }

                    return 'normal';
                }

                return 'no-data';
            }

            function updateCard(sensorId, value, measuredAt) {
                const card = document.querySelector(
                    `[data-sensor-card="${sensorId}"]`
                );

                if (!card) return;

                const valueElement = document.getElementById(
                    `sensor-value-${sensorId}`
                );

                const statusElement = document.getElementById(
                    `sensor-status-${sensorId}`
                );

                const markerElement = document.getElementById(
                    `sensor-marker-${sensorId}`
                );

                const timeElement = document.getElementById(
                    `sensor-time-${sensorId}`
                );

                const trackElement = document.getElementById(
                    `sensor-track-${sensorId}`
                );

                const numericValue = value === null || value === undefined
                    ? NaN
                    : Number(value);

                const hasReading = Number.isFinite(numericValue);

                const status = getReadingStatus(numericValue, card);

                if (valueElement) {
                    valueElement.textContent = hasReading
                        ? numericValue.toFixed(2)
                        : '--';
                }

                if (statusElement) {
                    const labels = {
                        normal: 'Normal',
                        warning: 'Warning',
                        critical: 'Critical',
                        'no-data': 'No Reading'
                    };

                    statusElement.textContent = labels[status] || 'No Reading';
                    statusElement.className = 'reading-status ' + status;
                }

                if (markerElement && trackElement) {
                    markerElement.className = 'range-marker ' + status;

                    if (hasReading) {
                        const scale = trackElement.dataset.scale;

                        let position;

                        if (scale === 'do') {
                            // DO visual scale: 0 to 10 mg/L.
                            position = (numericValue / 10) * 100;
                        } else {
                            // Temperature visual scale: 0 to 40 degrees.
                            position = (numericValue / 40) * 100;
                        }

                        position = Math.max(0, Math.min(100, position));

                        markerElement.style.left = position + '%';
                        markerElement.style.display = 'block';
                    } else {
                        markerElement.style.display = 'none';
                    }
                }

                if (timeElement) {
                    timeElement.textContent = measuredAt
                        ? 'Recorded: ' + new Date(measuredAt).toLocaleString(
                            'en-PH',
                            {
                                timeZone: 'Asia/Manila',
                                dateStyle: 'medium',
                                timeStyle: 'medium'
                            }
                        )
                        : 'Awaiting first sensor reading';
                }
            }

            // Initialize markers using the latest readings loaded by Laravel.
            document.querySelectorAll('[data-sensor-card]').forEach(card => {
                const sensorId = card.dataset.sensorCard;
                const valueElement = document.getElementById(
                    `sensor-value-${sensorId}`
                );

                const initialValue = valueElement?.textContent.trim();

                updateCard(
                    sensorId,
                    initialValue && initialValue !== '--'
                        ? Number(initialValue)
                        : null,
                    null
                );
            });

            async function updateSensorReadings() {
                try {
                    const response = await fetch(liveDataUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Unable to retrieve sensor readings.');
                    }

                    const data = await response.json();

                    if (!Array.isArray(data.sensors)) {
                        throw new Error('Invalid sensor response.');
                    }

                    data.sensors.forEach(sensor => {
                        updateCard(
                            sensor.id,
                            sensor.value,
                            sensor.measured_at
                        );
                    });

                } catch (error) {
                    console.error('FeedSense threshold update error:', error);
                }
            }

            // Fetch current readings immediately.
            updateSensorReadings();

            // Synchronize with the sensor endpoint every 10 seconds.
            setInterval(updateSensorReadings, 10000);
        });
    </script>
</x-app-layout>
