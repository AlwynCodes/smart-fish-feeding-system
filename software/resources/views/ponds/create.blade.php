<x-app-layout>
    <style>
        .pond-create-page {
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

        .pond-create-container {
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
        }

        .pond-create-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .pond-create-title {
            margin: 0;
            color: var(--fs-navy);
            font-size: 27px;
            line-height: 1.25;
            font-weight: 750;
            letter-spacing: -0.025em;
        }

        .pond-create-subtitle {
            margin: 7px 0 0;
            color: var(--fs-muted);
            font-size: 14px;
        }

        .pond-create-back {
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

        .pond-create-back:hover {
            background: #f8fbff;
            border-color: #bfd5e8;
            transform: translateY(-1px);
        }

        .pond-create-card {
            overflow: hidden;
            border: 1px solid #dfe8f1;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(20, 45, 74, .055);
        }

        .pond-create-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 26px;
            border-bottom: 1px solid #e8eef5;
            background: linear-gradient(110deg, #fff 0%, #f5faff 100%);
        }

        .pond-create-icon {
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

        .pond-create-card-title {
            margin: 0;
            color: var(--fs-navy);
            font-size: 17px;
            font-weight: 720;
        }

        .pond-create-card-description {
            margin: 4px 0 0;
            color: var(--fs-muted);
            font-size: 12px;
        }

        .pond-create-form {
            padding: 26px;
        }

        .pond-create-section + .pond-create-section {
            margin-top: 28px;
            padding-top: 25px;
            border-top: 1px solid #edf1f6;
        }

        .pond-create-section-title {
            margin: 0 0 17px;
            color: var(--fs-navy);
            font-size: 14px;
            font-weight: 750;
        }

        .pond-create-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px 20px;
        }

        .pond-create-field {
            min-width: 0;
        }

        .pond-create-field-full {
            grid-column: 1 / -1;
        }

        .pond-create-label {
            display: block;
            margin-bottom: 7px;
            color: #40566e;
            font-size: 12px;
            font-weight: 700;
        }

        .pond-create-required {
            color: #dc5656;
        }

        .pond-create-input,
        .pond-create-select,
        .pond-create-textarea {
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

        .pond-create-input::placeholder,
        .pond-create-textarea::placeholder {
            color: #a2afbd;
        }

        .pond-create-input:focus,
        .pond-create-select:focus,
        .pond-create-textarea:focus {
            border-color: var(--fs-blue);
            box-shadow: 0 0 0 3px rgba(37, 133, 199, .12);
        }

        .pond-create-textarea {
            min-height: 112px;
            resize: vertical;
        }

        .pond-create-error {
            margin: 6px 0 0;
            color: #c43e46;
            font-size: 12px;
        }

        .pond-create-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 11px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #edf1f6;
        }

        .pond-create-button {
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

        .pond-create-button:hover {
            transform: translateY(-1px);
        }

        .pond-create-button-primary {
            background: var(--fs-blue);
            color: #fff;
            box-shadow: 0 4px 10px rgba(37, 133, 199, .18);
        }

        .pond-create-button-primary:hover {
            background: #1d74b1;
            box-shadow: 0 6px 14px rgba(37, 133, 199, .22);
        }

        .pond-create-button-secondary {
            border-color: #d9e3ed;
            background: #fff;
            color: #53677d;
        }

        .pond-create-button-secondary:hover {
            border-color: #bdccda;
            background: #f8fbfe;
        }

        @media (max-width: 640px) {
            .pond-create-page {
                padding: 24px 13px 36px;
            }

            .pond-create-title {
                font-size: 23px;
            }

            .pond-create-card-header {
                padding: 18px;
            }

            .pond-create-form {
                padding: 19px;
            }

            .pond-create-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .pond-create-field-full {
                grid-column: auto;
            }

            .pond-create-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .pond-create-button {
                width: 100%;
            }
        }
    </style>

    <div class="pond-create-page">
        <div class="pond-create-container">
            <div class="pond-create-heading">
                <div>
                    <h1 class="pond-create-title">Register New Pond</h1>
                    <p class="pond-create-subtitle">
                        Add a fishpond to FeedSense and enter its basic information.
                    </p>
                </div>

                <a href="{{ route('ponds.index') }}" class="pond-create-back">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Back to Ponds
                </a>
            </div>

            <div class="pond-create-card">
                <div class="pond-create-card-header">
                    <div class="pond-create-icon" aria-hidden="true">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 5v14M5 12h14" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="pond-create-card-title">Pond Information</h2>
                        <p class="pond-create-card-description">Complete the details below to register a new fishpond.</p>
                    </div>
                </div>

                <form action="{{ route('ponds.store') }}" method="POST" class="pond-create-form" enctype="multipart/form-data">
                    @csrf

                    <section class="pond-create-section">
                        <h3 class="pond-create-section-title">Ownership and Basic Details</h3>
                        <div class="pond-create-grid">
                            @if(auth()->user()->isAdmin())
                                <div class="pond-create-field pond-create-field-full">
                                    <label for="farmer_id" class="pond-create-label">Farmer <span class="pond-create-required">*</span></label>
                                    <select id="farmer_id" name="farmer_id" class="pond-create-select" required>
                                        <option value="">Select Farmer</option>
                                        @foreach($farmers as $farmer)
                                            <option value="{{ $farmer->id }}" @selected(old('farmer_id') == $farmer->id)>
                                                {{ $farmer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('farmer_id') <p class="pond-create-error">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            <div class="pond-create-field pond-create-field-full">
                                <label for="pond_name" class="pond-create-label">Pond Name <span class="pond-create-required">*</span></label>
                                <input id="pond_name" type="text" name="pond_name"
                                       value="{{ old('pond_name') }}"
                                       class="pond-create-input" placeholder="Enter pond name" required>
                                @error('pond_name') <p class="pond-create-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="pond-create-field">
                                <label for="location" class="pond-create-label">Location</label>
                                <input id="location" type="text" name="location"
                                       value="{{ old('location') }}"
                                       class="pond-create-input" placeholder="Enter pond location">
                                @error('location') <p class="pond-create-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="pond-create-field">
                                <label for="fish_species" class="pond-create-label">Fish Species</label>
                                <input id="fish_species" type="text" name="fish_species"
                                       value="{{ old('fish_species') }}"
                                       class="pond-create-input" placeholder="e.g. Tilapia">
                                @error('fish_species') <p class="pond-create-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>

                    <section class="pond-create-section">
                        <h3 class="pond-create-section-title">Pond Size and Capacity</h3>
                        <div class="pond-create-grid">
                            <div class="pond-create-field">
                                <label for="size" class="pond-create-label">Pond Size</label>
                                <input id="size" type="number" step="0.01" min="0.01" name="size"
                                       value="{{ old('size') }}"
                                       class="pond-create-input" placeholder="Enter pond size">
                                @error('size') <p class="pond-create-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="pond-create-field">
                                <label for="size_unit" class="pond-create-label">Size Unit</label>
                                <select id="size_unit" name="size_unit" class="pond-create-select">
                                    <option value="sqm" @selected(old('size_unit', 'sqm') == 'sqm')>Square meters</option>
                                    <option value="hectare" @selected(old('size_unit') == 'hectare')>Hectares</option>
                                    <option value="acre" @selected(old('size_unit') == 'acre')>Acres</option>
                                </select>
                                @error('size_unit') <p class="pond-create-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="pond-create-field pond-create-field-full">
                                <label for="stocking_capacity" class="pond-create-label">Stocking Capacity</label>
                                <input id="stocking_capacity" type="number" min="1" name="stocking_capacity"
                                       value="{{ old('stocking_capacity') }}"
                                       class="pond-create-input" placeholder="Enter stocking capacity">
                                @error('stocking_capacity') <p class="pond-create-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>

                    <section class="pond-create-section">
                        <h3 class="pond-create-section-title">Additional Information</h3>
                        <div class="pond-create-grid">
                            <div class="pond-create-field pond-create-field-full">
                                <label for="description" class="pond-create-label">Description</label>
                                <textarea id="description" name="description" rows="4"
                                          class="pond-create-textarea" placeholder="Add notes or details about this pond">{{ old('description') }}</textarea>
                                @error('description') <p class="pond-create-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>

                    <section class="pond-create-section">
                        <h3 class="pond-create-section-title">Pond Photo</h3>

                        <div class="pond-create-grid">
                            <div class="pond-create-field pond-create-field-full">
                                <label for="image" class="pond-create-label">
                                    Upload Pond Image
                                </label>

                                <input
                                    id="image"
                                    type="file"
                                    name="image"
                                    class="pond-create-input"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                >

                                <p style="margin: 7px 0 0; color: #718399; font-size: 12px;">
                                    Supported formats: JPG, JPEG, PNG, WEBP. Maximum size: 5 MB.
                                </p>

                                @error('image')
                                    <p class="pond-create-error">{{ $message }}</p>
                                @enderror

                                <div id="pond-image-preview-container" style="display: none; margin-top: 15px;">
                                    <p class="pond-create-label">Image Preview</p>

                                    <img
                                        id="pond-image-preview"
                                        src=""
                                        alt="Selected pond preview"
                                        style="width: 100%; max-width: 380px; height: 210px; object-fit: cover; border-radius: 12px; border: 1px solid #dfe8f1;"
                                    >
                                </div>
                            </div>
                        </div>
                    </section>

                    <input type="hidden" name="status" value="active">

                    <div class="pond-create-actions">
                        <a href="{{ route('ponds.index') }}" class="pond-create-button pond-create-button-secondary">Cancel</a>
                        <button type="submit" class="pond-create-button pond-create-button-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M12 5v14M5 12h14" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Register Pond
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('image');
        const previewContainer = document.getElementById('pond-image-preview-container');
        const previewImage = document.getElementById('pond-image-preview');

        if (!imageInput || !previewContainer || !previewImage) {
            return;
        }

        imageInput.addEventListener('change', function () {
            const file = this.files[0];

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

            if (!allowedTypes.includes(file.type) || file.size > 5 * 1024 * 1024) {
                alert('Please select a JPG, PNG, or WEBP image smaller than 5 MB.');
                this.value = '';
                previewImage.src = '';
                previewContainer.style.display = 'none';
                return;
            }

            previewImage.src = URL.createObjectURL(file);
            previewContainer.style.display = 'block';
        });
    });
</script>

</x-app-layout>
