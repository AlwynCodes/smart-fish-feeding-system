<x-app-layout>
    <style>
        .threshold-edit-page {
            min-height: 100vh;
            padding: 32px 20px 48px;
            background: #F1F6FC;
        }

        .threshold-edit-container {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
        }

        .threshold-edit-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .threshold-edit-eyebrow {
            margin-bottom: 7px;
            color: #2585C7;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .threshold-edit-title {
            color: #1D2B3A;
            font-size: 28px;
            font-weight: 750;
            line-height: 1.2;
        }

        .threshold-edit-subtitle {
            margin-top: 7px;
            color: #718399;
            font-size: 14px;
            line-height: 1.6;
        }

        .threshold-back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid #D8E2EC;
            border-radius: 10px;
            background: #FFFFFF;
            color: #40566D;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            transition: .18s ease;
        }

        .threshold-back-link:hover {
            border-color: #A9CFE8;
            color: #2585C7;
            background: #F8FBFE;
        }

        .threshold-form-card {
            overflow: hidden;
            border: 1px solid #DFE8F0;
            border-radius: 17px;
            background: #FFFFFF;
            box-shadow: 0 8px 24px rgba(31, 65, 96, .06);
        }

        .threshold-form-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 26px;
            border-bottom: 1px solid #E7EEF4;
            background: linear-gradient(115deg, #FFFFFF 0%, #F5FAFE 100%);
        }

        .threshold-icon {
            display: inline-flex;
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #E7F4FC;
            color: #2585C7;
        }

        .threshold-card-title {
            color: #1D2B3A;
            font-size: 18px;
            font-weight: 750;
        }

        .threshold-card-description {
            margin-top: 4px;
            color: #718399;
            font-size: 13px;
            line-height: 1.5;
        }

        .threshold-form-body {
            padding: 26px;
        }

        .threshold-pond-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            padding: 15px 17px;
            border: 1px solid #DCEAF4;
            border-radius: 12px;
            background: #F6FAFD;
        }

        .threshold-pond-label {
            color: #718399;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .threshold-pond-name {
            margin-top: 3px;
            color: #1D2B3A;
            font-size: 16px;
            font-weight: 750;
        }

        .threshold-unit-badge {
            padding: 6px 11px;
            border: 1px solid #D8EAF6;
            border-radius: 8px;
            background: #EAF5FC;
            color: #267EBA;
            font-size: 12px;
            font-weight: 750;
        }

        .threshold-intro {
            margin-bottom: 20px;
            color: #718399;
            font-size: 13px;
            line-height: 1.6;
        }

        .threshold-fields-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .threshold-field {
            min-width: 0;
        }

        .threshold-field label {
            display: block;
            margin-bottom: 7px;
            color: #40566D;
            font-size: 13px;
            font-weight: 650;
        }

        .threshold-field input[type="number"] {
            display: block;
            width: 100%;
            min-height: 46px;
            padding: 10px 13px;
            border: 1px solid #D5E0E9;
            border-radius: 10px;
            outline: none;
            background: #FFFFFF;
            color: #1D2B3A;
            font-size: 14px;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .threshold-field input[type="number"]::placeholder {
            color: #A0ADBA;
        }

        .threshold-field input[type="number"]:focus {
            border-color: #2585C7;
            box-shadow: 0 0 0 3px rgba(37, 133, 199, .13);
        }

        .threshold-field-error {
            margin-top: 5px;
            color: #C24141;
            font-size: 12px;
        }

        .threshold-range-group {
            margin-top: 22px;
            padding: 18px;
            border: 1px solid #E2EAF1;
            border-radius: 13px;
            background: #FBFDFF;
        }

        .threshold-range-heading {
            margin-bottom: 15px;
            color: #1D2B3A;
            font-size: 14px;
            font-weight: 750;
        }

        .threshold-range-group.warning {
            border-left: 4px solid #D69A32;
        }

        .threshold-range-group.critical {
            border-left: 4px solid #D45B63;
        }

        .threshold-range-group.warning .threshold-range-heading {
            color: #95651D;
        }

        .threshold-range-group.critical .threshold-range-heading {
            color: #A94850;
        }

        .threshold-active-box {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 23px;
            padding: 15px 16px;
            border: 1px solid #DCEAF4;
            border-radius: 11px;
            background: #F5FAFE;
        }

        .threshold-active-box input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin-top: 2px;
            flex: 0 0 auto;
            accent-color: #2585C7;
        }

        .threshold-active-title {
            color: #30485F;
            font-size: 13px;
            font-weight: 700;
        }

        .threshold-active-help {
            margin-top: 3px;
            color: #718399;
            font-size: 12px;
            line-height: 1.5;
        }

        .threshold-form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid #E7EEF4;
        }

        .threshold-footer-note {
            max-width: 480px;
            color: #8494A5;
            font-size: 11px;
            line-height: 1.5;
        }

        .threshold-form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .threshold-cancel-button,
        .threshold-save-button {
            display: inline-flex;
            min-height: 43px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 17px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
        }

        .threshold-cancel-button {
            border: 1px solid #D8E2EC;
            background: #FFFFFF;
            color: #52677C;
        }

        .threshold-cancel-button:hover {
            background: #F5F8FB;
        }

        .threshold-save-button {
            border: 1px solid #2585C7;
            background: #2585C7;
            color: #FFFFFF;
            box-shadow: 0 4px 10px rgba(37, 133, 199, .16);
        }

        .threshold-save-button:hover {
            border-color: #1D6FA9;
            background: #1D6FA9;
            transform: translateY(-1px);
        }

        .threshold-error-summary {
            margin-bottom: 20px;
            padding: 15px 17px;
            border: 1px solid #F1CACA;
            border-radius: 11px;
            background: #FFF5F5;
            color: #A63D45;
        }

        .threshold-error-summary p {
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 750;
        }

        .threshold-error-summary ul {
            padding-left: 19px;
            list-style: disc;
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 640px) {
            .threshold-edit-page {
                padding: 22px 12px 34px;
            }

            .threshold-edit-title {
                font-size: 23px;
            }

            .threshold-form-card-header,
            .threshold-form-body {
                padding: 19px;
            }

            .threshold-fields-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .threshold-range-group {
                padding: 15px;
            }

            .threshold-form-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .threshold-form-actions {
                width: 100%;
            }

            .threshold-form-actions a,
            .threshold-form-actions button {
                flex: 1;
            }
        }
    </style>

    @php
        $isOxygen = $sensorType === 'dissolved_oxygen';
        $sensorLabel = $isOxygen ? 'Dissolved Oxygen' : 'Water Temperature';
        $unit = $isOxygen ? 'mg/L' : '°C';
    @endphp

    <div class="threshold-edit-page">
        <div class="threshold-edit-container">
            <div class="threshold-edit-heading">
                <div>
                    <p class="threshold-edit-eyebrow">Water Quality Safety</p>
                    <h1 class="threshold-edit-title">Configure Thresholds</h1>
                    <p class="threshold-edit-subtitle">
                        Set warning and critical limits for {{ $sensorLabel }}.
                    </p>
                </div>

                <a href="{{ route('thresholds.index') }}" class="threshold-back-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Back to Thresholds
                </a>
            </div>

            <div class="threshold-form-card">
                <div class="threshold-form-card-header">
                    <span class="threshold-icon" aria-hidden="true">
                        @if ($isOxygen)
                            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 3s6 6.2 6 11a6 6 0 1 1-12 0c0-4.8 6-11 6-11Z" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9 15a3 3 0 0 0 3 3" stroke-linecap="round" />
                            </svg>
                        @else
                            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M14 14.76V5a3 3 0 0 0-6 0v9.76a5 5 0 1 0 6 0Z" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M11 11v7" stroke-linecap="round" />
                            </svg>
                        @endif
                    </span>
                    <div>
                        <h2 class="threshold-card-title">{{ $sensorLabel }} Thresholds</h2>
                        <p class="threshold-card-description">
                            Configure the acceptable operating limits for this sensor.
                        </p>
                    </div>
                </div>

                <div class="threshold-form-body">
                    <div class="threshold-pond-summary">
                        <div>
                            <p class="threshold-pond-label">Selected Fishpond</p>
                            <p class="threshold-pond-name">{{ $pond->pond_name }}</p>
                        </div>
                        <span class="threshold-unit-badge">Measurement unit: {{ $unit }}</span>
                    </div>

                    @if ($errors->any())
                        <div class="threshold-error-summary" role="alert">
                            <p>Please correct the following:</p>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($isOxygen)
                        <p class="threshold-intro">
                            Dissolved oxygen thresholds use minimum values. FeedSense can flag readings when oxygen levels fall below the configured warning or critical limit.
                        </p>

                        <form method="POST" action="{{ route('thresholds.update', $pond) }}">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="sensor_type" value="dissolved_oxygen">
                            <input type="hidden" name="warning_max" value="">
                            <input type="hidden" name="critical_max" value="">

                            <div class="threshold-range-group warning">
                                <h3 class="threshold-range-heading">Warning Limit</h3>
                                <div class="threshold-field">
                                    <label for="warning_min">Warning Minimum (mg/L)</label>
                                    <input
                                        id="warning_min"
                                        type="number"
                                        step="0.01"
                                        name="warning_min"
                                        value="{{ old('warning_min', $threshold?->warning_min) }}"
                                        placeholder="Example: 5.00"
                                    >
                                    @error('warning_min')
                                        <p class="threshold-field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="threshold-range-group critical">
                                <h3 class="threshold-range-heading">Critical Limit</h3>
                                <div class="threshold-field">
                                    <label for="critical_min">Critical Minimum (mg/L)</label>
                                    <input
                                        id="critical_min"
                                        type="number"
                                        step="0.01"
                                        name="critical_min"
                                        value="{{ old('critical_min', $threshold?->critical_min) }}"
                                        placeholder="Example: 3.00"
                                    >
                                    @error('critical_min')
                                        <p class="threshold-field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <input type="hidden" name="is_active" value="0">

                            <div class="threshold-active-box">
                                <input
                                    id="is_active"
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    {{ old('is_active', $threshold?->is_active ?? true) ? 'checked' : '' }}
                                >
                                <div>
                                    <label for="is_active" class="threshold-active-title">Enable dissolved oxygen threshold monitoring</label>
                                    <p class="threshold-active-help">When enabled, FeedSense evaluates dissolved oxygen readings against these limits.</p>
                                </div>
                            </div>

                            <div class="threshold-form-footer">
                                <p class="threshold-footer-note">Changes apply to this pond's dissolved oxygen monitoring configuration.</p>
                                <div class="threshold-form-actions">
                                    <a href="{{ route('thresholds.index') }}" class="threshold-cancel-button">Cancel</a>
                                    <button type="submit" class="threshold-save-button">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M5 12l4 4L19 6" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        Save Oxygen Thresholds
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <p class="threshold-intro">
                            Set both minimum and maximum temperature limits. Readings outside the warning range can trigger a warning, while readings outside the critical range can trigger a critical alert.
                        </p>

                        <form method="POST" action="{{ route('thresholds.update', $pond) }}">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="sensor_type" value="water_temperature">

                            <div class="threshold-range-group warning">
                                <h3 class="threshold-range-heading">Warning Range</h3>
                                <div class="threshold-fields-grid">
                                    <div class="threshold-field">
                                        <label for="warning_min">Warning Minimum (°C)</label>
                                        <input
                                            id="warning_min"
                                            type="number"
                                            step="0.01"
                                            name="warning_min"
                                            value="{{ old('warning_min', $threshold?->warning_min) }}"
                                            placeholder="Example: 24.00"
                                        >
                                        @error('warning_min')
                                            <p class="threshold-field-error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="threshold-field">
                                        <label for="warning_max">Warning Maximum (°C)</label>
                                        <input
                                            id="warning_max"
                                            type="number"
                                            step="0.01"
                                            name="warning_max"
                                            value="{{ old('warning_max', $threshold?->warning_max) }}"
                                            placeholder="Example: 32.00"
                                        >
                                        @error('warning_max')
                                            <p class="threshold-field-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="threshold-range-group critical">
                                <h3 class="threshold-range-heading">Critical Range</h3>
                                <div class="threshold-fields-grid">
                                    <div class="threshold-field">
                                        <label for="critical_min">Critical Minimum (°C)</label>
                                        <input
                                            id="critical_min"
                                            type="number"
                                            step="0.01"
                                            name="critical_min"
                                            value="{{ old('critical_min', $threshold?->critical_min) }}"
                                            placeholder="Example: 20.00"
                                        >
                                        @error('critical_min')
                                            <p class="threshold-field-error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="threshold-field">
                                        <label for="critical_max">Critical Maximum (°C)</label>
                                        <input
                                            id="critical_max"
                                            type="number"
                                            step="0.01"
                                            name="critical_max"
                                            value="{{ old('critical_max', $threshold?->critical_max) }}"
                                            placeholder="Example: 35.00"
                                        >
                                        @error('critical_max')
                                            <p class="threshold-field-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="is_active" value="0">

                            <div class="threshold-active-box">
                                <input
                                    id="is_active"
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    {{ old('is_active', $threshold?->is_active ?? true) ? 'checked' : '' }}
                                >
                                <div>
                                    <label for="is_active" class="threshold-active-title">Enable water temperature threshold monitoring</label>
                                    <p class="threshold-active-help">When enabled, FeedSense evaluates water temperature readings against these limits.</p>
                                </div>
                            </div>

                            <div class="threshold-form-footer">
                                <p class="threshold-footer-note">Changes apply to this pond's water temperature monitoring configuration.</p>
                                <div class="threshold-form-actions">
                                    <a href="{{ route('thresholds.index') }}" class="threshold-cancel-button">Cancel</a>
                                    <button type="submit" class="threshold-save-button">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M5 12l4 4L19 6" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        Save Temperature Thresholds
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
