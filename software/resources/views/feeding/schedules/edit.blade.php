
<x-app-layout>
    <style>
        .schedule-edit-page {
            max-width: 1150px;
            margin: 0 auto;
            padding: 30px;
            color: #1D2B3A;
        }

        .schedule-edit-page * {
            box-sizing: border-box;
        }

        .schedule-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }

        .schedule-page-eyebrow {
            color: #2585C7;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .schedule-page-title {
            color: #1D2B3A;
            font-size: 28px;
            font-weight: 750;
            line-height: 1.3;
        }

        .schedule-page-subtitle {
            margin-top: 7px;
            color: #718399;
            font-size: 14px;
        }

        .schedule-back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 19px;
            min-height: 50px;
            background: #FFFFFF;
            border: 1px solid #DCE5ED;
            border-radius: 12px;
            color: #405267;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .schedule-back-button:hover {
            background: #F6FAFD;
            border-color: #B8D5E9;
            color: #2585C7;
        }

        .schedule-back-button svg {
            width: 18px;
            height: 18px;
        }

        .schedule-form-card {
            background: #FFFFFF;
            border: 1px solid #E1EAF2;
            border-radius: 16px;
            overflow: hidden;
            margin-top: 25px;
            box-shadow: 0 3px 12px rgba(29, 43, 58, 0.035);
        }

        .schedule-form-header {
            padding: 22px 25px;
            border-bottom: 1px solid #E8EEF4;
            background: #FFFFFF;
        }

        .schedule-form-header h2 {
            color: #1D2B3A;
            font-size: 17px;
            font-weight: 700;
        }

        .schedule-form-header p {
            color: #8292A4;
            font-size: 12px;
            margin-top: 5px;
        }

        .schedule-form-body {
            padding: 27px 25px;
        }

        .schedule-section {
            margin-bottom: 29px;
        }

        .schedule-section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 19px;
        }

        .schedule-section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            color: #2585C7;
            background: #EDF6FD;
            border-radius: 10px;
        }

        .schedule-section-icon svg {
            width: 18px;
            height: 18px;
        }

        .schedule-section-heading h3 {
            color: #263D52;
            font-size: 14px;
            font-weight: 700;
        }

        .schedule-section-heading p {
            color: #8292A4;
            font-size: 11px;
            margin-top: 3px;
        }

        .schedule-field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .schedule-field {
            min-width: 0;
            margin-bottom: 19px;
        }

        .schedule-field:last-child {
            margin-bottom: 0;
        }

        .schedule-field label,
        .schedule-field-label {
            display: block;
            color: #405267;
            font-size: 12px;
            font-weight: 650;
            margin-bottom: 8px;
        }

        .schedule-required {
            color: #D45C5C;
        }

        .schedule-input,
        .schedule-select,
        .schedule-textarea {
            display: block;
            width: 100%;
            min-height: 45px;
            padding: 11px 13px;
            border: 1px solid #DCE5ED;
            border-radius: 9px;
            background: #FFFFFF;
            color: #263D52;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .schedule-input::placeholder,
        .schedule-textarea::placeholder {
            color: #A1ADBA;
        }

        .schedule-input:focus,
        .schedule-select:focus,
        .schedule-textarea:focus {
            border-color: #2585C7;
            box-shadow: 0 0 0 3px rgba(37, 133, 199, 0.11);
        }

        .schedule-select {
            cursor: pointer;
        }

        .schedule-textarea {
            min-height: 115px;
            resize: vertical;
        }

        .schedule-field-hint {
            color: #8292A4;
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .schedule-amount-wrapper {
            position: relative;
        }

        .schedule-amount-wrapper .schedule-input {
            padding-right: 52px;
        }

        .schedule-amount-unit {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            color: #718399;
            font-size: 12px;
            font-weight: 650;
            pointer-events: none;
        }

        .schedule-time-wrapper {
            max-width: 450px;
        }

        .schedule-days-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }

        .schedule-day-option {
            position: relative;
        }

        .schedule-day-option input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
        }

        .schedule-day-option label {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 10px;
            background: #FFFFFF;
            border: 1px solid #DCE5ED;
            border-radius: 9px;
            color: #596D82;
            font-size: 12px;
            font-weight: 550;
            cursor: pointer;
            transition: all 0.2s ease;
            margin: 0;
        }

        .schedule-day-option label:hover {
            border-color: #80BDE3;
            background: #F6FAFD;
        }

        .schedule-day-option input:checked + label {
            color: #247DB5;
            background: #EAF5FD;
            border-color: #65B1E0;
            font-weight: 700;
        }

        .schedule-day-option input:focus-visible + label {
            outline: 3px solid rgba(37, 133, 199, 0.25);
            outline-offset: 2px;
        }

        .schedule-error {
            background: #FFF0F0;
            border: 1px solid #F3CACA;
            color: #B74747;
            padding: 15px 18px;
            border-radius: 11px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .schedule-error ul {
            margin: 8px 0 0 20px;
        }

        .schedule-active-card {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px;
            background: #F4F8FC;
            border: 1px solid #E1EAF2;
            border-radius: 11px;
        }

        .schedule-active-card input {
            width: 17px;
            height: 17px;
            margin-top: 2px;
            accent-color: #2585C7;
            cursor: pointer;
            flex-shrink: 0;
        }

        .schedule-active-card label {
            display: block;
            color: #405267;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .schedule-active-card p {
            color: #8292A4;
            font-size: 11px;
            margin-top: 5px;
            line-height: 1.5;
        }

        .schedule-form-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 11px;
            border-top: 1px solid #E8EEF4;
            background: #FAFCFE;
            padding: 19px 25px;
        }

        .schedule-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 11px 19px;
            border-radius: 9px;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .schedule-btn svg {
            width: 16px;
            height: 16px;
        }

        .schedule-btn-cancel {
            color: #596D82;
            background: #FFFFFF;
            border: 1px solid #DCE5ED;
        }

        .schedule-btn-cancel:hover {
            background: #F1F6FC;
        }

        .schedule-btn-save {
            color: #FFFFFF;
            background: #2585C7;
            border: 1px solid #2585C7;
            box-shadow: 0 3px 8px rgba(37, 133, 199, 0.16);
        }

        .schedule-btn-save:hover {
            background: #176EA9;
            border-color: #176EA9;
            transform: translateY(-1px);
        }

        @media (max-width: 750px) {
            .schedule-edit-page {
                padding: 22px 15px;
            }

            .schedule-page-title {
                font-size: 24px;
            }

            .schedule-page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .schedule-form-header {
                padding: 19px;
            }

            .schedule-form-body {
                padding: 22px 19px;
            }

            .schedule-days-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .schedule-field-grid {
                gap: 0;
                grid-template-columns: 1fr;
            }

            .schedule-form-footer {
                padding: 17px 19px;
            }
        }

        @media (max-width: 420px) {
            .schedule-form-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .schedule-btn {
                width: 100%;
            }
        }
    </style>

    <div class="schedule-edit-page">

        {{-- Page Header --}}
        <div class="schedule-page-header">

            <div>
                <div class="schedule-page-eyebrow">FEEDING OPERATIONS</div>

                <h1 class="schedule-page-title">Edit Feeding Schedule</h1>

                <p class="schedule-page-subtitle">
                    Update the feeding plan for your selected fishpond.
                </p>
            </div>

            <a href="{{ route('feeding.index') }}" class="schedule-back-button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6"/>
                    <path d="M20 12H9"/>
                </svg>
                Back to Feeding Management
            </a>

        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="schedule-error">
                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Edit Schedule Form --}}
        <div class="schedule-form-card">

            <div class="schedule-form-header">
                <h2>Feeding Schedule Details</h2>
                <p>Review and update the information for this feeding plan.</p>
            </div>

            <form action="{{ route('feeding.schedules.update', $schedule) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="schedule-form-body">

                    {{-- Section 1: Pond and Schedule Information --}}
                    <div class="schedule-section">

                        <div class="schedule-section-heading">
                            <div class="schedule-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 12c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                                    <path d="M3 17c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                                    <path d="M3 7c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                                </svg>
                            </div>

                            <div>
                                <h3>Pond and Schedule Information</h3>
                                <p>Update the fishpond and feeding schedule name.</p>
                            </div>
                        </div>

                        <div class="schedule-field">
                            <label for="pond_id">
                                Select Fishpond <span class="schedule-required">*</span>
                            </label>

                            <select name="pond_id" id="pond_id" required class="schedule-select">
                                <option value="">Choose a pond</option>

                                @foreach($ponds as $pond)
                                    <option value="{{ $pond->id }}"
                                        {{ old('pond_id', $schedule->pond_id) == $pond->id ? 'selected' : '' }}>
                                        {{ $pond->pond_name }} - {{ $pond->fish_species }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="schedule-field-hint">
                                Select the fishpond where this feeding schedule will apply.
                            </p>
                        </div>

                        <div class="schedule-field" style="margin-top: 20px;">
                            <label for="schedule_name">
                                Schedule Name <span class="schedule-required">*</span>
                            </label>

                            <input
                                type="text"
                                name="schedule_name"
                                id="schedule_name"
                                value="{{ old('schedule_name', $schedule->schedule_name) }}"
                                placeholder="e.g. Morning Feeding"
                                required
                                maxlength="255"
                                class="schedule-input"
                            >
                        </div>

                    </div>

                    {{-- Section 2: Feed Configuration --}}
                    <div class="schedule-section">

                        <div class="schedule-section-heading">
                            <div class="schedule-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 7h16M6 7l1 13h10l1-13"/>
                                    <path d="M9 7V4h6v3M9 11v5M15 11v5"/>
                                </svg>
                            </div>

                            <div>
                                <h3>Feed Configuration</h3>
                                <p>Update the type and quantity of fish feed.</p>
                            </div>
                        </div>

                        <div class="schedule-field-grid">

                            <div class="schedule-field">
                                <label for="feed_type">
                                    Feed Type <span class="schedule-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="feed_type"
                                    id="feed_type"
                                    value="{{ old('feed_type', $schedule->feed_type) }}"
                                    placeholder="e.g. Floating pellets"
                                    required
                                    maxlength="255"
                                    class="schedule-input"
                                >
                            </div>

                            <div class="schedule-field">
                                <label for="feed_amount_kg">
                                    Feed Amount <span class="schedule-required">*</span>
                                </label>

                                <div class="schedule-amount-wrapper">
                                    <input
                                        type="number"
                                        name="feed_amount_kg"
                                        id="feed_amount_kg"
                                        value="{{ old('feed_amount_kg', $schedule->feed_amount_kg) }}"
                                        min="0.001"
                                        step="0.001"
                                        required
                                        class="schedule-input"
                                    >

                                    <span class="schedule-amount-unit">kg</span>
                                </div>

                                <p class="schedule-field-hint">
                                    Enter the feed quantity in kilograms.
                                </p>
                            </div>

                        </div>

                    </div>

                    {{-- Section 3: Feeding Time and Days --}}
                    <div class="schedule-section">

                        <div class="schedule-section-heading">
                            <div class="schedule-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>
                            </div>

                            <div>
                                <h3>Feeding Time and Frequency</h3>
                                <p>Change the time and days for this feeding schedule.</p>
                            </div>
                        </div>

                        <div class="schedule-field">
                            <label for="scheduled_time">
                                Feeding Time <span class="schedule-required">*</span>
                            </label>

                            <div class="schedule-time-wrapper">
                                <input
                                    type="time"
                                    name="scheduled_time"
                                    id="scheduled_time"
                                    value="{{ old('scheduled_time', substr($schedule->scheduled_time, 0, 5)) }}"
                                    required
                                    class="schedule-input"
                                >
                            </div>

                            <p class="schedule-field-hint">
                                Set the time when the scheduled feeding should occur.
                            </p>
                        </div>

                        <div class="schedule-field" style="margin-top: 22px;">
                            <span class="schedule-field-label">Feeding Days</span>

                            <p class="schedule-field-hint" style="margin-top: 0; margin-bottom: 14px;">
                                Select the days when this feeding schedule should apply.
                            </p>

                            @php
                                $days = [
                                    'Monday',
                                    'Tuesday',
                                    'Wednesday',
                                    'Thursday',
                                    'Friday',
                                    'Saturday',
                                    'Sunday'
                                ];

                                $selectedDays = old('days_of_week', $schedule->days_of_week ?? []);
                            @endphp

                            <div class="schedule-days-grid">
                                @foreach($days as $day)
                                    <div class="schedule-day-option">
                                        <input
                                            type="checkbox"
                                            name="days_of_week[]"
                                            value="{{ $day }}"
                                            id="day_{{ strtolower($day) }}"
                                            {{ in_array($day, $selectedDays) ? 'checked' : '' }}
                                        >

                                        <label for="day_{{ strtolower($day) }}">
                                            {{ $day }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>

                    {{-- Section 4: Active Status --}}
                    <div class="schedule-section">

                        <div class="schedule-section-heading">
                            <div class="schedule-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M8 12l2.5 2.5L16 9"/>
                                </svg>
                            </div>

                            <div>
                                <h3>Schedule Status</h3>
                                <p>Control whether this feeding schedule is active.</p>
                            </div>
                        </div>

                        <div class="schedule-active-card">
                            <input type="hidden" name="is_active" value="0">

                            <input
                                type="checkbox"
                                name="is_active"
                                id="is_active"
                                value="1"
                                {{ old('is_active', $schedule->is_active) ? 'checked' : '' }}
                            >

                            <div>
                                <label for="is_active">Active Schedule</label>

                                <p>
                                    Disable this option to deactivate the feeding schedule.
                                    Inactive schedules will not be processed by the scheduler.
                                </p>
                            </div>
                        </div>

                    </div>

                    {{-- Section 5: Notes --}}
                    <div class="schedule-section" style="margin-bottom: 0;">

                        <div class="schedule-section-heading">
                            <div class="schedule-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                                    <path d="M14 3v6h6M8 13h8M8 17h8"/>
                                </svg>
                            </div>

                            <div>
                                <h3>Additional Notes</h3>
                                <p>Update optional feeding instructions or reminders.</p>
                            </div>
                        </div>

                        <div class="schedule-field">
                            <label for="notes">Notes (Optional)</label>

                            <textarea
                                name="notes"
                                id="notes"
                                rows="4"
                                placeholder="Add feeding instructions or other reminders..."
                                class="schedule-textarea"
                            >{{ old('notes', $schedule->notes) }}</textarea>
                        </div>

                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="schedule-form-footer">

                    <a href="{{ route('feeding.index') }}" class="schedule-btn schedule-btn-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="schedule-btn schedule-btn-save">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l4 4L19 6"/>
                        </svg>
                        Update Schedule
                    </button>

                </div>

            </form>
        </div>

    </div>
</x-app-layout>
