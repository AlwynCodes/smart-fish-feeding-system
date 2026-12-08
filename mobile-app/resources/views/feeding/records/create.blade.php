
<x-app-layout>
    <style>
        .record-create-page {
            max-width: 1150px;
            margin: 0 auto;
            padding: 30px;
            color: #1D2B3A;
        }

        .record-create-page * {
            box-sizing: border-box;
        }

        .record-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }

        .record-page-eyebrow {
            color: #2585C7;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .record-page-title {
            color: #1D2B3A;
            font-size: 28px;
            font-weight: 750;
            line-height: 1.3;
        }

        .record-page-subtitle {
            margin-top: 7px;
            color: #718399;
            font-size: 14px;
        }

        .record-back-button {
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

        .record-back-button:hover {
            background: #F6FAFD;
            border-color: #B8D5E9;
            color: #2585C7;
        }

        .record-back-button svg {
            width: 18px;
            height: 18px;
        }

        .record-form-card {
            background: #FFFFFF;
            border: 1px solid #E1EAF2;
            border-radius: 16px;
            overflow: hidden;
            margin-top: 25px;
            box-shadow: 0 3px 12px rgba(29, 43, 58, 0.035);
        }

        .record-form-header {
            padding: 22px 25px;
            border-bottom: 1px solid #E8EEF4;
            background: #FFFFFF;
        }

        .record-form-header h2 {
            color: #1D2B3A;
            font-size: 17px;
            font-weight: 700;
        }

        .record-form-header p {
            color: #8292A4;
            font-size: 12px;
            margin-top: 5px;
        }

        .record-form-body {
            padding: 27px 25px;
        }

        .record-section {
            margin-bottom: 29px;
        }

        .record-section:last-child {
            margin-bottom: 0;
        }

        .record-section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 19px;
        }

        .record-section-icon {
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

        .record-section-icon svg {
            width: 18px;
            height: 18px;
        }

        .record-section-heading h3 {
            color: #263D52;
            font-size: 14px;
            font-weight: 700;
        }

        .record-section-heading p {
            color: #8292A4;
            font-size: 11px;
            margin-top: 3px;
        }

        .record-field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .record-field {
            min-width: 0;
            margin-bottom: 19px;
        }

        .record-field:last-child {
            margin-bottom: 0;
        }

        .record-field label {
            display: block;
            color: #405267;
            font-size: 12px;
            font-weight: 650;
            margin-bottom: 8px;
        }

        .record-required {
            color: #D45C5C;
        }

        .record-input,
        .record-select,
        .record-textarea {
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

        .record-input::placeholder,
        .record-textarea::placeholder {
            color: #A1ADBA;
        }

        .record-input:focus,
        .record-select:focus,
        .record-textarea:focus {
            border-color: #2585C7;
            box-shadow: 0 0 0 3px rgba(37, 133, 199, 0.11);
        }

        .record-select {
            cursor: pointer;
        }

        .record-textarea {
            min-height: 115px;
            resize: vertical;
        }

        .record-field-hint {
            color: #8292A4;
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .record-amount-wrapper {
            position: relative;
        }

        .record-amount-wrapper .record-input {
            padding-right: 52px;
        }

        .record-amount-unit {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            color: #718399;
            font-size: 12px;
            font-weight: 650;
            pointer-events: none;
        }

        .record-time-wrapper {
            max-width: 500px;
        }

        .record-method-wrapper {
            max-width: 500px;
        }

        .record-method-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            background: #F1F7FC;
            border: 1px solid #DFEAF3;
            border-radius: 10px;
            margin-top: 13px;
        }

        .record-method-info svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
            color: #2585C7;
        }

        .record-method-info p {
            color: #718399;
            font-size: 11px;
            line-height: 1.6;
        }

        .record-error {
            background: #FFF0F0;
            border: 1px solid #F3CACA;
            color: #B74747;
            padding: 15px 18px;
            border-radius: 11px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .record-error ul {
            margin: 8px 0 0 20px;
        }

        .record-form-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 11px;
            border-top: 1px solid #E8EEF4;
            background: #FAFCFE;
            padding: 19px 25px;
        }

        .record-btn {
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

        .record-btn svg {
            width: 16px;
            height: 16px;
        }

        .record-btn-cancel {
            color: #596D82;
            background: #FFFFFF;
            border: 1px solid #DCE5ED;
        }

        .record-btn-cancel:hover {
            background: #F1F6FC;
        }

        .record-btn-save {
            color: #FFFFFF;
            background: #2585C7;
            border: 1px solid #2585C7;
            box-shadow: 0 3px 8px rgba(37, 133, 199, 0.16);
        }

        .record-btn-save:hover {
            background: #176EA9;
            border-color: #176EA9;
            transform: translateY(-1px);
        }

        @media (max-width: 750px) {
            .record-create-page {
                padding: 22px 15px;
            }

            .record-page-title {
                font-size: 24px;
            }

            .record-page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .record-form-header {
                padding: 19px;
            }

            .record-form-body {
                padding: 22px 19px;
            }

            .record-field-grid {
                gap: 0;
                grid-template-columns: 1fr;
            }

            .record-form-footer {
                padding: 17px 19px;
            }
        }

        @media (max-width: 420px) {
            .record-form-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .record-btn {
                width: 100%;
            }
        }
    </style>

    @php
        $availableSchedules = \App\Models\FeedingSchedule::whereIn(
            'pond_id',
            $ponds->pluck('id')
        )
        ->where('is_active', true)
        ->get([
            'id',
            'pond_id',
            'schedule_name',
            'feed_type',
            'feed_amount_kg'
        ]);
    @endphp

    {{-- Page Container --}}
    <div class="record-create-page">

        {{-- Page Header --}}
        <div class="record-page-header">

            <div>
                <div class="record-page-eyebrow">FEEDING OPERATIONS</div>

                <h1 class="record-page-title">Record Actual Feeding</h1>

                <p class="record-page-subtitle">
                    Record the feed quantity and details of an actual feeding activity.
                </p>
            </div>

            <a href="{{ route('feeding.index') }}" class="record-back-button">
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
            <div class="record-error">
                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Record Feeding Form --}}
        <div class="record-form-card">

            <div class="record-form-header">
                <h2>Feeding Record Details</h2>
                <p>Enter the details of the feeding activity you performed.</p>
            </div>

            <form action="{{ route('feeding.records.store') }}" method="POST">
                @csrf

                <div class="record-form-body">

                    {{-- Section 1: Pond and Schedule --}}
                    <div class="record-section">

                        <div class="record-section-heading">
                            <div class="record-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 12c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                                    <path d="M3 17c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                                    <path d="M3 7c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>
                                </svg>
                            </div>

                            <div>
                                <h3>Pond and Schedule Information</h3>
                                <p>Select the fishpond and its related feeding schedule, if applicable.</p>
                            </div>
                        </div>

                        <div class="record-field">
                            <label for="pond_id">
                                Select Fishpond <span class="record-required">*</span>
                            </label>

                            <select name="pond_id" id="pond_id" required class="record-select">
                                <option value="">Choose a pond</option>

                                @foreach($ponds as $pond)
                                    <option value="{{ $pond->id }}"
                                        {{ old('pond_id') == $pond->id ? 'selected' : '' }}>
                                        {{ $pond->pond_name }} - {{ $pond->fish_species }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="record-field-hint">
                                Select the fishpond where the feeding activity took place.
                            </p>
                        </div>

                        <div class="record-field" style="margin-top: 20px;">
                            <label for="feeding_schedule_id">
                                Related Feeding Schedule (Optional)
                            </label>

                            <select
                                name="feeding_schedule_id"
                                id="feeding_schedule_id"
                                class="record-select"
                            >
                                <option value="">No related schedule</option>
                            </select>

                            <p class="record-field-hint">
                                Only active schedules belonging to the selected pond will appear.
                            </p>
                        </div>

                    </div>

                    {{-- Section 2: Feed Information --}}
                    <div class="record-section">

                        <div class="record-section-heading">
                            <div class="record-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 7h16M6 7l1 13h10l1-13"/>
                                    <path d="M9 7V4h6v3M9 11v5M15 11v5"/>
                                </svg>
                            </div>

                            <div>
                                <h3>Feed Information</h3>
                                <p>Specify the feed type and actual quantity distributed.</p>
                            </div>
                        </div>

                        <div class="record-field-grid">

                            <div class="record-field">
                                <label for="feed_type">
                                    Feed Type <span class="record-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="feed_type"
                                    id="feed_type"
                                    value="{{ old('feed_type') }}"
                                    placeholder="e.g. Floating Pellets"
                                    maxlength="255"
                                    required
                                    class="record-input"
                                >
                            </div>

                            <div class="record-field">
                                <label for="quantity_kg">
                                    Actual Quantity <span class="record-required">*</span>
                                </label>

                                <div class="record-amount-wrapper">
                                    <input
                                        type="number"
                                        name="quantity_kg"
                                        id="quantity_kg"
                                        value="{{ old('quantity_kg') }}"
                                        placeholder="e.g. 2.500"
                                        min="0.001"
                                        step="0.001"
                                        required
                                        class="record-input"
                                    >

                                    <span class="record-amount-unit">kg</span>
                                </div>

                                <p class="record-field-hint">
                                    Enter the actual quantity of feed in kilograms.
                                </p>
                            </div>

                        </div>

                    </div>

                    {{-- Section 3: Feeding Date and Method --}}
                    <div class="record-section">

                        <div class="record-section-heading">
                            <div class="record-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>
                            </div>

                            <div>
                                <h3>Feeding Date and Method</h3>
                                <p>Record when and how the feeding activity was performed.</p>
                            </div>
                        </div>

                        <div class="record-field-grid">

                            <div class="record-field">
                                <label for="fed_at">
                                    Date and Time of Feeding <span class="record-required">*</span>
                                </label>

                                <div class="record-time-wrapper">
                                    <input
                                        type="datetime-local"
                                        name="fed_at"
                                        id="fed_at"
                                        value="{{ old('fed_at') }}"
                                        required
                                        class="record-input"
                                    >
                                </div>

                                <p class="record-field-hint">
                                    Enter the actual date and time the feeding occurred.
                                </p>
                            </div>

                            <div class="record-field">
                                <label for="feeding_method">
                                    Feeding Method <span class="record-required">*</span>
                                </label>

                                <div class="record-method-wrapper">
                                    <select
                                        name="feeding_method"
                                        id="feeding_method"
                                        required
                                        class="record-select"
                                    >
                                        <option value="">Choose feeding method</option>

                                        <option value="manual"
                                            {{ old('feeding_method') == 'manual' ? 'selected' : '' }}>
                                            Manual
                                        </option>

                                        <option value="automatic"
                                            {{ old('feeding_method') == 'automatic' ? 'selected' : '' }}>
                                            Automatic
                                        </option>
                                    </select>
                                </div>

                                <p class="record-field-hint">
                                    Choose how the feed was distributed.
                                </p>
                            </div>

                        </div>

                        <div class="record-method-info">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 11v5M12 8h.01"/>
                            </svg>

                            <p>
                                <strong>Feeding method:</strong>
                                Manual refers to feeding performed by a person.
                                Automatic refers to feeding performed using an automated feeding system.
                            </p>
                        </div>

                    </div>

                    {{-- Section 4: Notes --}}
                    <div class="record-section" style="margin-bottom: 0;">

                        <div class="record-section-heading">
                            <div class="record-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                                    <path d="M14 3v6h6M8 13h8M8 17h8"/>
                                </svg>
                            </div>

                            <div>
                                <h3>Additional Notes</h3>
                                <p>Add observations or remarks about this feeding activity.</p>
                            </div>
                        </div>

                        <div class="record-field">
                            <label for="notes">Notes (Optional)</label>

                            <textarea
                                name="notes"
                                id="notes"
                                rows="4"
                                placeholder="Add observations or feeding remarks..."
                                class="record-textarea"
                            >{{ old('notes') }}</textarea>
                        </div>

                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="record-form-footer">

                    <a href="{{ route('feeding.index') }}" class="record-btn record-btn-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="record-btn record-btn-save">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l4 4L19 6"/>
                        </svg>
                        Save Feeding Record
                    </button>

                </div>

            </form>
        </div>

    </div>

    {{-- Schedule Dropdown Filtering --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pondSelect = document.getElementById('pond_id');
            const scheduleSelect = document.getElementById('feeding_schedule_id');

            const schedules = {{ Illuminate\Support\Js::from($availableSchedules) }};
            const previousSchedule = @json(old('feeding_schedule_id'));

            function updateSchedules() {
                const selectedPond = pondSelect.value;

                scheduleSelect.innerHTML = '<option value="">No related schedule</option>';

                schedules
                    .filter(schedule => String(schedule.pond_id) === String(selectedPond))
                    .forEach(schedule => {
                        const option = document.createElement('option');

                        option.value = schedule.id;

                        option.textContent =
                            schedule.schedule_name + ' (' +
                            schedule.feed_type + ' - ' +
                            Number(schedule.feed_amount_kg).toFixed(3) + ' kg)';

                        if (String(schedule.id) === String(previousSchedule)) {
                            option.selected = true;
                        }

                        scheduleSelect.appendChild(option);
                    });
            }

            pondSelect.addEventListener('change', function () {
                updateSchedules();
            });

            updateSchedules();
        });
    </script>
</x-app-layout>
