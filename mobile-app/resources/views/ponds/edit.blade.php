<x-app-layout>
    <style>
        .pond-edit-page {
            --fs-navy: #142D4A;
            --fs-blue: #2585C7;
            --fs-sky: #62B6E8;
            --fs-bg: #F1F6FC;
            --fs-text: #1D2B3A;
            --fs-muted: #718399;
            min-height: 100vh;
            padding: 34px 22px 48px;
            background: var(--fs-bg);
        }

        .pond-edit-container {
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
        }

        .pond-edit-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .pond-edit-title {
            margin: 0;
            color: var(--fs-navy);
            font-size: 27px;
            line-height: 1.25;
            font-weight: 750;
            letter-spacing: -0.025em;
        }

        .pond-edit-subtitle {
            margin: 7px 0 0;
            color: var(--fs-muted);
            font-size: 14px;
        }

        .pond-edit-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 15px;
            border: 1px solid #d9e4ef;
            border-radius: 10px;
            background: #fff;
            color: #40566e;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            transition: background .18s ease, border-color .18s ease, transform .18s ease;
        }

        .pond-edit-back:hover {
            background: #f8fbff;
            border-color: #bfd5e8;
            transform: translateY(-1px);
        }

        .pond-edit-card {
            overflow: hidden;
            border: 1px solid #dfe8f1;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(20, 45, 74, .055);
        }

        .pond-edit-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 26px;
            border-bottom: 1px solid #e8eef5;
            background: linear-gradient(110deg, #fff 0%, #f5faff 100%);
        }

        .pond-edit-icon {
            display: flex;
            flex: 0 0 46px;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: #e8f4fc;
            color: var(--fs-blue);
        }

        .pond-edit-card-title {
            margin: 0;
            color: var(--fs-navy);
            font-size: 17px;
            font-weight: 720;
        }

        .pond-edit-card-description {
            margin: 4px 0 0;
            color: var(--fs-muted);
            font-size: 12px;
        }

        .pond-edit-form {
            padding: 26px;
        }

        .pond-edit-section + .pond-edit-section {
            margin-top: 28px;
            padding-top: 25px;
            border-top: 1px solid #edf1f6;
        }

        .pond-edit-section-title {
            margin: 0 0 17px;
            color: var(--fs-navy);
            font-size: 14px;
            font-weight: 750;
        }

        .pond-edit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px 20px;
        }

        .pond-edit-field {
            min-width: 0;
        }

        .pond-edit-field-full {
            grid-column: 1 / -1;
        }

        .pond-edit-label {
            display: block;
            margin-bottom: 7px;
            color: #40566e;
            font-size: 12px;
            font-weight: 700;
        }

        .pond-edit-required {
            color: #dc5656;
        }

        .pond-edit-input,
        .pond-edit-select,
        .pond-edit-textarea {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid #d9e3ed;
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: var(--fs-text);
            font-family: inherit;
            font-size: 13px;
            line-height: 1.5;
            box-shadow: 0 1px 2px rgba(20, 45, 74, .025);
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .pond-edit-input::placeholder,
        .pond-edit-textarea::placeholder {
            color: #a2afbd;
        }

        .pond-edit-input:focus,
        .pond-edit-select:focus,
        .pond-edit-textarea:focus {
            border-color: var(--fs-blue);
            box-shadow: 0 0 0 3px rgba(37, 133, 199, .12);
        }

        .pond-edit-textarea {
            min-height: 112px;
            resize: vertical;
        }

        .pond-edit-error {
            margin: 6px 0 0;
            color: #c43e46;
            font-size: 12px;
        }

        .pond-edit-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 11px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #edf1f6;
        }

        .pond-edit-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 11px 19px;
            border: 1px solid transparent;
            border-radius: 9px;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background .18s ease, border-color .18s ease, transform .18s ease, box-shadow .18s ease;
        }

        .pond-edit-button:hover {
            transform: translateY(-1px);
        }

        .pond-edit-button-primary {
            background: var(--fs-blue);
            color: #fff;
            box-shadow: 0 4px 10px rgba(37, 133, 199, .18);
        }

        .pond-edit-button-primary:hover {
            background: #1d74b1;
            box-shadow: 0 6px 14px rgba(37, 133, 199, .22);
        }

        .pond-edit-button-secondary {
            border-color: #d9e3ed;
            background: #fff;
            color: #53677d;
        }

        .pond-edit-button-secondary:hover {
            border-color: #bdccda;
            background: #f8fbfe;
        }

        @media (max-width: 640px) {
            .pond-edit-page {
                padding: 24px 13px 36px;
            }

            .pond-edit-title {
                font-size: 23px;
            }

            .pond-edit-card-header {
                padding: 18px;
            }

            .pond-edit-form {
                padding: 19px;
            }

            .pond-edit-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .pond-edit-field-full {
                grid-column: auto;
            }

            .pond-edit-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .pond-edit-button {
                width: 100%;
            }
        }
    </style>

    <div class="pond-edit-page">
        <div class="pond-edit-container">

            <div class="pond-edit-heading">
                <div>
                    <h1 class="pond-edit-title">Edit Pond</h1>
                    <p class="pond-edit-subtitle">
                        Update the registered details and configuration for {{ $pond->pond_name }}.
                    </p>
                </div>

                <a href="{{ route('ponds.show', $pond) }}" class="pond-edit-back">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M19 12H5M12 19l-7-7 7-7"
                              stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Back to Pond Details
                </a>
            </div>

            <div class="pond-edit-card">

                <div class="pond-edit-card-header">
                    <div class="pond-edit-icon" aria-hidden="true">
                        <svg width="23" height="23" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 20h9" stroke-linecap="round" />
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"
                                  stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="pond-edit-card-title">Pond Information</h2>
                        <p class="pond-edit-card-description">
                            Edit the information below and save your changes.
                        </p>
                    </div>
                </div>

                <form action="{{ route('ponds.update', $pond) }}"
                      method="POST"
                      class="pond-edit-form"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Ownership and Basic Details --}}
                    <section class="pond-edit-section">
                        <h3 class="pond-edit-section-title">
                            Ownership and Basic Details
                        </h3>

                        <div class="pond-edit-grid">

                            @if(auth()->user()->isAdmin())
                                <div class="pond-edit-field pond-edit-field-full">
                                    <label for="farmer_id" class="pond-edit-label">
                                        Farmer <span class="pond-edit-required">*</span>
                                    </label>

                                    <select id="farmer_id" name="farmer_id"
                                            class="pond-edit-select" required>
                                        @foreach($farmers as $farmer)
                                            <option value="{{ $farmer->id }}"
                                                @selected(old('farmer_id', $pond->farmer_id) == $farmer->id)>
                                                {{ $farmer->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('farmer_id')
                                        <p class="pond-edit-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif

                            <div class="pond-edit-field pond-edit-field-full">
                                <label for="pond_name" class="pond-edit-label">
                                    Pond Name <span class="pond-edit-required">*</span>
                                </label>

                                <input id="pond_name" type="text" name="pond_name"
                                       value="{{ old('pond_name', $pond->pond_name) }}"
                                       class="pond-edit-input" required>

                                @error('pond_name')
                                    <p class="pond-edit-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pond-edit-field">
                                <label for="location" class="pond-edit-label">
                                    Location
                                </label>

                                <input id="location" type="text" name="location"
                                       value="{{ old('location', $pond->location) }}"
                                       class="pond-edit-input"
                                       placeholder="Enter pond location">

                                @error('location')
                                    <p class="pond-edit-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pond-edit-field">
                                <label for="fish_species" class="pond-edit-label">
                                    Fish Species
                                </label>

                                <input id="fish_species" type="text" name="fish_species"
                                       value="{{ old('fish_species', $pond->fish_species) }}"
                                       class="pond-edit-input"
                                       placeholder="e.g. Tilapia">

                                @error('fish_species')
                                    <p class="pond-edit-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </section>

                    {{-- Pond Size and Capacity --}}
                    <section class="pond-edit-section">
                        <h3 class="pond-edit-section-title">
                            Pond Size and Capacity
                        </h3>

                        <div class="pond-edit-grid">

                            <div class="pond-edit-field">
                                <label for="size" class="pond-edit-label">
                                    Pond Size
                                </label>

                                <input id="size" type="number" step="0.01"
                                       min="0.01" name="size"
                                       value="{{ old('size', $pond->size) }}"
                                       class="pond-edit-input"
                                       placeholder="Enter pond size">

                                @error('size')
                                    <p class="pond-edit-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pond-edit-field">
                                <label for="size_unit" class="pond-edit-label">
                                    Size Unit
                                </label>

                                <select id="size_unit" name="size_unit"
                                        class="pond-edit-select">
                                    @foreach([
                                        'sqm' => 'Square meters',
                                        'hectare' => 'Hectares',
                                        'acre' => 'Acres'
                                    ] as $value => $label)
                                        <option value="{{ $value }}"
                                            @selected(old('size_unit', $pond->size_unit) == $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('size_unit')
                                    <p class="pond-edit-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pond-edit-field pond-edit-field-full">
                                <label for="stocking_capacity" class="pond-edit-label">
                                    Stocking Capacity
                                </label>

                                <input id="stocking_capacity" type="number"
                                       min="1" name="stocking_capacity"
                                       value="{{ old('stocking_capacity', $pond->stocking_capacity) }}"
                                       class="pond-edit-input"
                                       placeholder="Enter stocking capacity">

                                @error('stocking_capacity')
                                    <p class="pond-edit-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </section>

                    {{-- Status and Additional Information --}}
                    <section class="pond-edit-section">
                        <h3 class="pond-edit-section-title">
                            Status and Additional Information
                        </h3>

                        <div class="pond-edit-grid">

                            <div class="pond-edit-field pond-edit-field-full">
                                <label for="status" class="pond-edit-label">
                                    Pond Status
                                </label>

                                <select id="status" name="status"
                                        class="pond-edit-select">
                                    @foreach(['active', 'inactive', 'maintenance'] as $status)
                                        <option value="{{ $status }}"
                                            @selected(old('status', $pond->status) == $status)>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('status')
                                    <p class="pond-edit-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pond-edit-field pond-edit-field-full">
                                <label for="description" class="pond-edit-label">
                                    Description
                                </label>

                                <textarea id="description" name="description"
                                          rows="4" class="pond-edit-textarea"
                                          placeholder="Add notes or details about this pond">{{ old('description', $pond->description) }}</textarea>

                                @error('description')
                                    <p class="pond-edit-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </section>

                    {{-- Pond Photo --}}
                    <section class="pond-edit-section">
                        <h3 class="pond-edit-section-title">
                            Pond Photo
                        </h3>

                        <div class="pond-edit-grid">
                            <div class="pond-edit-field pond-edit-field-full">

                                @if($pond->image_path)
                                    <label class="pond-edit-label">
                                        Current Pond Photo
                                    </label>

                                    <div style="margin-bottom: 18px;">
                                        <img
                                            id="current-pond-image"
                                            src="{{ asset('storage/' . $pond->image_path) }}"
                                            alt="Current photo of {{ $pond->pond_name }}"
                                            style="width: 100%; max-width: 420px; height: 230px; object-fit: cover; border-radius: 12px; border: 1px solid #dfe8f1;"
                                        >
                                    </div>

                                    <label style="display: flex; align-items: center; gap: 9px; margin-bottom: 18px; color: #c43e46; font-size: 13px; font-weight: 650;">
                                        <input
                                            type="checkbox"
                                            name="remove_image"
                                            value="1"
                                            @checked(old('remove_image'))
                                        >
                                        Remove current photo
                                    </label>
                                @else
                                    <p style="margin: 0 0 15px; color: #718399; font-size: 13px;">
                                        No pond photo has been uploaded yet.
                                    </p>
                                @endif

                                <label for="image" class="pond-edit-label">
                                    {{ $pond->image_path ? 'Replace Pond Photo' : 'Upload Pond Photo' }}
                                </label>

                                <input
                                    id="image"
                                    type="file"
                                    name="image"
                                    class="pond-edit-input"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                >

                                <p style="margin: 7px 0 0; color: #718399; font-size: 12px;">
                                    Supported formats: JPG, JPEG, PNG, WEBP.
                                    Maximum size: 5 MB.
                                </p>

                                @error('image')
                                    <p class="pond-edit-error">{{ $message }}</p>
                                @enderror

                                <div id="new-pond-image-preview-container"
                                     style="display: none; margin-top: 18px;">

                                    <label class="pond-edit-label">
                                        New Photo Preview
                                    </label>

                                    <img
                                        id="new-pond-image-preview"
                                        src=""
                                        alt="New pond photo preview"
                                        style="width: 100%; max-width: 420px; height: 230px; object-fit: cover; border-radius: 12px; border: 1px solid #dfe8f1;"
                                    >
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- Form Actions --}}
                    <div class="pond-edit-actions">

                        <a href="{{ route('ponds.index') }}"
                           class="pond-edit-button pond-edit-button-secondary">
                            Cancel
                        </a>

                        <button type="submit"
                                class="pond-edit-button pond-edit-button-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="2" aria-hidden="true">
                                <path d="M5 12.5 9.5 17 19 7.5"
                                      stroke-linecap="round"
                                      stroke-linejoin="round" />
                            </svg>
                            Save Changes
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imageInput = document.getElementById('image');
            const previewContainer = document.getElementById('new-pond-image-preview-container');
            const previewImage = document.getElementById('new-pond-image-preview');

            if (!imageInput || !previewContainer || !previewImage) {
                return;
            }

            let previewUrl = null;

            imageInput.addEventListener('change', function () {
                const file = this.files[0];

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                if (!file) {
                    previewImage.src = '';
                    previewContainer.style.display = 'none';
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type) ||
                    file.size > 5 * 1024 * 1024) {

                    alert('Please select a JPG, PNG, or WEBP image smaller than 5 MB.');

                    this.value = '';
                    previewImage.src = '';
                    previewContainer.style.display = 'none';

                    return;
                }

                previewUrl = URL.createObjectURL(file);
                previewImage.src = previewUrl;
                previewContainer.style.display = 'block';
            });
        });
    </script>
</x-app-layout>