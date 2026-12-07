
<x-app-layout>
    <style>
        /* PAGE LAYOUT */
        .fs-profile-layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
            align-items: start;
            gap: 24px;
            width: 100%;
        }

        .fs-profile-main,
        .fs-profile-sidebar {
            min-width: 0;
        }

        @media (max-width: 1023px) {
            .fs-profile-layout {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        /* VISIBILITY TOGGLE */
        .fs-profile-toggle {
            position: relative;
            display: inline-flex;
            flex-shrink: 0;
            width: 52px;
            height: 30px;
        }

        .fs-profile-toggle input {
            position: absolute;
            inset: 0;
            z-index: 2;
            width: 100%;
            height: 100%;
            margin: 0;
            opacity: 0;
            cursor: pointer;
        }

        .fs-toggle-track {
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            background: #cbd5e1;
            transition: background 0.2s ease;
        }

        .fs-toggle-thumb {
            position: absolute;
            top: 4px;
            left: 4px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease;
        }

        .fs-profile-toggle input:checked + .fs-toggle-track {
            background: #2585C7;
        }

        .fs-profile-toggle input:checked + .fs-toggle-track .fs-toggle-thumb {
            transform: translateX(22px);
        }

        .fs-profile-toggle input:focus-visible + .fs-toggle-track {
            outline: 3px solid rgba(37, 133, 199, 0.3);
            outline-offset: 3px;
        }
    </style>

    <div class="min-h-screen bg-[#F1F6FC] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-7xl">

            {{-- PAGE HEADER --}}
            <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <div class="mb-2 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-[#2585C7]"></span>

                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#2585C7]">
                            Farmer Community
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold tracking-tight text-[#142D4A] sm:text-4xl">
                        My Public Profile
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500 sm:text-base">
                        Build your identity in the FeedSense community and connect with fellow aquaculture farmers.
                    </p>
                </div>

                <a
                    href="{{ route('farmer.dashboard') }}"
                    class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-[#142D4A] shadow-sm transition hover:border-[#2585C7] hover:text-[#2585C7]"
                >
                    <span aria-hidden="true">&larr;</span>
                    Back to Dashboard
                </a>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100 font-bold">
                        ✓
                    </span>

                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                    <p class="font-semibold text-red-800">
                        Some information needs your attention.
                    </p>

                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- TWO-COLUMN PAGE LAYOUT --}}
            <div class="fs-profile-layout">

                {{-- ==========================================
                     LEFT COLUMN: ALL PROFILE SETTINGS
                =========================================== --}}
                <main class="fs-profile-main">

                    <form
                        action="{{ route('farmer-profile.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="space-y-6"
                    >
                        @csrf
                        @method('PUT')

                        @php
                            $isProfilePublic = (bool) old('is_public', $profile->is_public);
                        @endphp

                        {{-- 1. PROFILE VISIBILITY --}}
                        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                            <div class="flex flex-col justify-between gap-4 p-6 sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#2585C7]">
                                        Privacy Settings
                                    </p>

                                    <h2 class="mt-1 text-lg font-bold text-[#142D4A]">
                                        Profile Visibility
                                    </h2>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Control whether other farmers can discover your profile.
                                    </p>
                                </div>

                                <span class="inline-flex w-fit items-center gap-2 rounded-full px-3 py-2 text-xs font-semibold {{ $isProfilePublic ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    <span class="h-2 w-2 rounded-full {{ $isProfilePublic ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>

                                    {{ $isProfilePublic ? 'Currently Public' : 'Currently Private' }}
                                </span>
                            </div>

                            <div class="border-t border-slate-100 bg-slate-50/70 px-6 py-5">

                                <div class="flex items-center justify-between gap-5">

                                    <label for="is_public" class="min-w-0 cursor-pointer">
                                        <span class="block text-sm font-bold text-[#142D4A]">
                                            Make my profile public
                                        </span>

                                        <span class="mt-1 block text-sm leading-5 text-slate-500">
                                            Allow other active farmers to find and view your public profile.
                                        </span>
                                    </label>

                                    {{-- Hidden value comes before checkbox --}}
                                    <input
                                        type="hidden"
                                        name="is_public"
                                        value="0"
                                    >

                                    <label class="fs-profile-toggle" aria-label="Toggle public profile visibility">
                                        <input
                                            id="is_public"
                                            type="checkbox"
                                            name="is_public"
                                            value="1"
                                            @checked($isProfilePublic)
                                            role="switch"
                                        >

                                        <span class="fs-toggle-track">
                                            <span class="fs-toggle-thumb"></span>
                                        </span>
                                    </label>
                                </div>

                                <p class="mt-4 border-t border-slate-200 pt-4 text-xs leading-5 text-slate-500">
                                    Your ponds, sensor readings, alerts, thresholds, and private farm records will not automatically become public.
                                </p>
                            </div>
                        </section>

                        {{-- 2. PROFILE APPEARANCE --}}
                        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                            <div class="border-b border-slate-100 px-6 py-5">
                                <p class="text-xs font-bold uppercase tracking-wider text-[#2585C7]">
                                    Personal Branding
                                </p>

                                <h2 class="mt-1 text-lg font-bold text-[#142D4A]">
                                    Profile Appearance
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Add a cover image and profile photo to represent your farm.
                                </p>
                            </div>

                            <div class="space-y-7 p-6">

                                {{-- COVER PHOTO --}}
                                <div>
                                    <div class="mb-3 flex items-center justify-between gap-3">
                                        <span class="text-sm font-bold text-[#142D4A]">
                                            Cover Photo
                                        </span>

                                        <span class="text-xs text-slate-400">
                                            Recommended: landscape image
                                        </span>
                                    </div>

                                    <input
                                        id="cover_photo"
                                        type="file"
                                        name="cover_photo"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="sr-only"
                                    >

                                    {{-- Entire rectangle is clickable --}}
                                    <label
                                        for="cover_photo"
                                        class="group cursor-pointer overflow-hidden rounded-2xl border border-slate-200"
                                        style="display:block; position:relative; width:100%; height:220px; min-height:220px; background:linear-gradient(120deg,#142D4A 0%,#1D5D86 55%,#2585C7 100%);"
                                    >
                                        <img
                                            id="cover-preview"
                                            src="{{ $profile->cover_photo_path ? asset('storage/' . $profile->cover_photo_path) : '' }}"
                                            alt="Cover photo preview"
                                            class="absolute inset-0 h-full w-full object-cover {{ $profile->cover_photo_path ? '' : 'hidden' }}"
                                            style="display:{{ $profile->cover_photo_path ? 'block' : 'none' }};"
                                        >

                                        <div
                                            id="cover-placeholder"
                                            class="{{ $profile->cover_photo_path ? 'hidden' : '' }}"
                                            style="position:absolute; inset:0; display:{{ $profile->cover_photo_path ? 'none' : 'flex' }}; flex-direction:column; align-items:center; justify-content:center; padding:16px; text-align:center; color:white;"
                                        >
                                            <span
                                                class="mb-4 flex items-center justify-center border border-white/50 bg-white/10 text-white shadow-sm transition duration-200 group-hover:scale-110 group-hover:bg-white/20"
                                                style="width:58px; height:58px; border-radius:50%;"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="28"
                                                    height="28"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                >
                                                    <path d="M12 5v14"></path>
                                                    <path d="M5 12h14"></path>
                                                </svg>
                                            </span>

                                            <p class="text-base font-bold">
                                                Add your cover photo
                                            </p>

                                            <p class="mt-2 text-sm text-blue-100">
                                                Click anywhere in this area to upload an image
                                            </p>

                                            <p class="mt-1 text-xs text-blue-200">
                                                JPG, PNG, or WebP · Maximum 5 MB
                                            </p>
                                        </div>

                                        <span class="pointer-events-none absolute left-4 top-4 rounded-lg bg-black/40 px-3 py-1.5 text-xs font-semibold text-white">
                                            FeedSense Farmer Profile
                                        </span>

                                        <span class="pointer-events-none absolute bottom-4 right-4 rounded-lg bg-[#142D4A]/80 px-4 py-2 text-xs font-semibold text-white opacity-0 transition group-hover:opacity-100">
                                            {{ $profile->cover_photo_path ? 'Change cover photo' : 'Upload cover photo' }}
                                        </span>
                                    </label>

                                    @error('cover_photo')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="border-t border-slate-100"></div>

                                {{-- PROFILE PHOTO --}}
                                <div>
                                    <div class="mb-3">
                                        <label class="text-sm font-bold text-[#142D4A]">
                                            Profile Photo
                                        </label>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Choose a photo of yourself or your aquaculture farm logo.
                                        </p>
                                    </div>

                                    <input
                                        id="profile_photo"
                                        type="file"
                                        name="profile_photo"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="sr-only"
                                    >

                                    <div class="flex flex-col items-center gap-4 sm:flex-row">

                                        {{-- Clickable circular profile photo --}}
                                        <label
                                            for="profile_photo"
                                            class="group relative block flex-shrink-0 cursor-pointer overflow-hidden rounded-full border-4 border-white shadow-md"
                                            style="width:120px; height:120px; background:#142D4A;"
                                        >
                                            <img
                                                id="profile-preview"
                                                src="{{ $profile->profile_photo_path ? asset('storage/' . $profile->profile_photo_path) : '' }}"
                                                alt="Profile photo preview"
                                                style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; display:{{ $profile->profile_photo_path ? 'block' : 'none' }};"
                                            >

                                            <div
                                                id="profile-placeholder"
                                                style="position:absolute; inset:0; display:{{ $profile->profile_photo_path ? 'none' : 'flex' }}; flex-direction:column; align-items:center; justify-content:center; color:white;"
                                            >
                                                <span class="text-3xl font-bold">
                                                    {{ strtoupper(substr($profile->display_name ?: 'F', 0, 1)) }}
                                                </span>

                                                <span class="mt-1 text-[10px] text-blue-200">
                                                    Add photo
                                                </span>
                                            </div>

                                            {{-- Hover text only: no camera icon --}}
                                            <span class="absolute inset-0 flex items-center justify-center bg-[#142D4A]/75 text-xs font-semibold text-white opacity-0 transition duration-200 group-hover:opacity-100">
                                                Change Photo
                                            </span>
                                        </label>

                                        <div>
                                            <p class="text-sm font-semibold text-[#142D4A]">
                                                Your profile photo
                                            </p>

                                            <p class="mt-1 text-sm text-slate-500">
                                                Click the circular image to upload or change your photo.
                                            </p>
                                        </div>
                                    </div>

                                    @error('profile_photo')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </section>

                        {{-- 3. FARMER INFORMATION --}}
                        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                            <div class="border-b border-slate-100 px-6 py-5">
                                <p class="text-xs font-bold uppercase tracking-wider text-[#2585C7]">
                                    About You
                                </p>

                                <h2 class="mt-1 text-lg font-bold text-[#142D4A]">
                                    Farmer Information
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Introduce yourself and share your aquaculture background.
                                </p>
                            </div>

                            <div class="space-y-5 p-6">

                                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                    {{-- DISPLAY NAME --}}
                                    <div>
                                        <label for="display_name" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Display Name <span class="text-red-500">*</span>
                                        </label>

                                        <input
                                            id="display_name"
                                            type="text"
                                            name="display_name"
                                            value="{{ old('display_name', $profile->display_name) }}"
                                            maxlength="255"
                                            required
                                            placeholder="Your public name"
                                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-[#142D4A] placeholder:text-slate-400 focus:border-[#2585C7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100"
                                        >

                                        @error('display_name')
                                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- FARM NAME --}}
                                    <div>
                                        <label for="farm_name" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Farm Name
                                        </label>

                                        <input
                                            id="farm_name"
                                            type="text"
                                            name="farm_name"
                                            value="{{ old('farm_name', $profile->farm_name) }}"
                                            maxlength="255"
                                            placeholder="e.g. Bluewater Aquaculture"
                                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-[#142D4A] placeholder:text-slate-400 focus:border-[#2585C7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100"
                                        >

                                        @error('farm_name')
                                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- GENERAL LOCATION --}}
                                    <div>
                                        <label for="general_location" class="mb-2 block text-sm font-semibold text-slate-700">
                                            General Location
                                        </label>

                                        <input
                                            id="general_location"
                                            type="text"
                                            name="general_location"
                                            value="{{ old('general_location', $profile->general_location) }}"
                                            maxlength="255"
                                            placeholder="e.g. Cagayan de Oro, Misamis Oriental"
                                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-[#142D4A] placeholder:text-slate-400 focus:border-[#2585C7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100"
                                        >

                                        <p class="mt-1.5 text-xs leading-5 text-slate-400">
                                            City, municipality, or province only.
                                        </p>

                                        @error('general_location')
                                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- EXPERIENCE --}}
                                    <div>
                                        <label for="experience_years" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Aquaculture Experience (years)
                                        </label>

                                        <input
                                            id="experience_years"
                                            type="number"
                                            name="experience_years"
                                            value="{{ old('experience_years', $profile->experience_years) }}"
                                            min="0"
                                            max="100"
                                            step="1"
                                            placeholder="e.g. 5"
                                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-[#142D4A] placeholder:text-slate-400 focus:border-[#2585C7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100"
                                        >

                                        @error('experience_years')
                                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- BIOGRAPHY --}}
                                <div>
                                    <div class="mb-2 flex items-center justify-between gap-3">
                                        <label for="bio" class="block text-sm font-semibold text-slate-700">
                                            About Me
                                        </label>

                                        <span class="text-xs text-slate-400">
                                            Maximum 1,000 characters
                                        </span>
                                    </div>

                                    <textarea
                                        id="bio"
                                        name="bio"
                                        rows="5"
                                        maxlength="1000"
                                        placeholder="Share your farming journey, aquaculture experience, interests, or knowledge with the community..."
                                        class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-[#142D4A] placeholder:text-slate-400 focus:border-[#2585C7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100"
                                    >{{ old('bio', $profile->bio) }}</textarea>

                                    @error('bio')
                                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- 4. FEATURED POND --}}
                            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                                <div class="border-b border-slate-100 px-6 py-5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#2585C7]">
                                        Farm Showcase
                                    </p>

                                    <h2 class="mt-1 text-lg font-bold text-[#142D4A]">
                                        Featured Pond
                                    </h2>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Choose one of your registered fishponds to showcase on your public farmer profile.
                                    </p>
                                </div>

                                <div class="space-y-5 p-6">

                                    @if ($ponds->isNotEmpty())

                                        <div>
                                            <label for="featured_pond_id" class="mb-2 block text-sm font-semibold text-slate-700">
                                                Select a pond to feature
                                            </label>

                                            <select
                                                id="featured_pond_id"
                                                name="featured_pond_id"
                                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-[#142D4A] focus:border-[#2585C7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100"
                                            >
                                                <option value="">Do not feature a pond</option>

                                                @foreach ($ponds as $pond)
                                                    <option
                                                        value="{{ $pond->id }}"
                                                        @selected((string) old('featured_pond_id', $profile->featured_pond_id) === (string) $pond->id)
                                                    >
                                                        {{ $pond->pond_name }}
                                                        @if ($pond->fish_species)
                                                            — {{ $pond->fish_species }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('featured_pond_id')
                                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                            @enderror

                                            <p class="mt-2 text-xs leading-5 text-slate-400">
                                                Selecting a different pond replaces your current featured pond.
                                                Leaving this blank removes the showcase from your public profile.
                                            </p>
                                        </div>

                                        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                                            <div class="flex items-start gap-3">

                                                <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-white text-[#2585C7]">
                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        width="19"
                                                        height="19"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="1.8"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    >
                                                        <path d="M3 8c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                                        <path d="M3 13c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                                        <path d="M3 18c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                                    </svg>
                                                </span>

                                                <div>
                                                    <p class="text-sm font-bold text-[#142D4A]">
                                                        Your pond, your choice
                                                    </p>

                                                    <p class="mt-1 text-xs leading-5 text-slate-600">
                                                        Only the pond you select will be showcased.
                                                        Your exact pond location, sensor readings, alerts,
                                                        thresholds, and private monitoring records will not be displayed.
                                                    </p>
                                                </div>

                                            </div>
                                        </div>

                                    @else

                                        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center">

                                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-[#2585C7]">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="23"
                                                    height="23"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                >
                                                    <path d="M3 8c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                                    <path d="M3 13c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                                    <path d="M3 18c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                                </svg>
                                            </div>

                                            <h3 class="mt-3 text-sm font-bold text-[#142D4A]">
                                                No registered ponds yet
                                            </h3>

                                            <p class="mt-1 text-xs text-slate-500">
                                                Register a fishpond first before featuring it on your public profile.
                                            </p>

                                            <a
                                                href="{{ route('ponds.create') }}"
                                                class="mt-4 inline-flex items-center justify-center rounded-xl bg-[#2585C7] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#1D6FA8]"
                                            >
                                                Register a Pond
                                            </a>

                                        </div>

                                    @endif

                                </div>
                            </section>

                        {{-- SAVE ACTIONS --}}
                        <div class="flex flex-col-reverse justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center">

                            <p class="text-xs leading-5 text-slate-500">
                                Your changes will be saved to your farmer profile.
                            </p>

                            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                                <a
                                    href="{{ route('farmer.dashboard') }}"
                                    class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                                >
                                    Cancel
                                </a>

                                <button
                                    type="submit"
                                    class="inline-flex justify-center rounded-xl bg-[#2585C7] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#1D6FA8] focus:outline-none focus:ring-4 focus:ring-blue-100"
                                >
                                    Save Profile Changes
                                </button>
                            </div>
                        </div>

                    </form>
                </main>

                {{-- ==========================================
                     RIGHT COLUMN: COMMUNITY INFORMATION ONLY
                =========================================== --}}
                <aside class="fs-profile-sidebar space-y-6">
                    
                {{-- COMMUNITY CONNECTION STATISTICS --}}
                @php
                    $followersCount = $profile->user->farmerFollowers()
                        ->where('users.role', 'farmer')
                        ->where('users.is_active', true)
                        ->whereHas('farmerProfile', function ($query) {
                            $query->where('is_public', true);
                        })
                        ->count();

                    $followingCount = $profile->user->followingFarmers()
                        ->where('users.role', 'farmer')
                        ->where('users.is_active', true)
                        ->whereHas('farmerProfile', function ($query) {
                            $query->where('is_public', true);
                        })
                        ->count();
                @endphp

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="border-b border-slate-100 px-6 py-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#2585C7]">
                            FeedSense Community
                        </p>

                        <h2 class="mt-1 text-lg font-bold text-[#142D4A]">
                            Your Community
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            See the farmers connected to your aquaculture journey.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 p-5">

                        {{-- FOLLOWERS --}}
                        <a
                            href="{{ route('farmers.followers') }}"
                            class="group rounded-xl border border-slate-200 bg-slate-50 p-4 text-center transition hover:border-[#2585C7] hover:bg-blue-50"
                        >
                            <div class="text-3xl font-bold text-[#142D4A] transition group-hover:text-[#2585C7]">
                                {{ number_format($followersCount) }}
                            </div>

                            <div class="mt-2 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Followers
                            </div>

                            <div class="mt-2 text-xs font-semibold text-[#2585C7]">
                                View all →
                            </div>
                        </a>

                        {{-- FOLLOWING --}}
                        <a
                            href="{{ route('farmers.following') }}"
                            class="group rounded-xl border border-slate-200 bg-slate-50 p-4 text-center transition hover:border-[#2585C7] hover:bg-blue-50"
                        >
                            <div class="text-3xl font-bold text-[#142D4A] transition group-hover:text-[#2585C7]">
                                {{ number_format($followingCount) }}
                            </div>

                            <div class="mt-2 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Following
                            </div>

                            <div class="mt-2 text-xs font-semibold text-[#2585C7]">
                                View all →
                            </div>
                        </a>

                    </div>

                </section>


                    {{-- GROW TOGETHER --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                        <div class="bg-[#142D4A] px-6 py-5 text-white">
                            <p class="text-xs font-bold uppercase tracking-wider text-blue-200">
                                FeedSense Community
                            </p>

                            <h2 class="mt-2 text-xl font-bold">
                                Grow together.
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-blue-100">
                                Connect with other farmers, exchange knowledge, and share your aquaculture journey.
                            </p>
                        </div>

                        <div class="space-y-5 p-6">

                            <div>
                                <h3 class="text-sm font-bold text-[#142D4A]">
                                    What can be public?
                                </h3>

                                <ul class="mt-3 space-y-3 text-sm text-slate-600">
                                    <li class="flex gap-3">
                                        <span class="font-bold text-emerald-600">✓</span>
                                        <span>Your display name and profile photo</span>
                                    </li>

                                    <li class="flex gap-3">
                                        <span class="font-bold text-emerald-600">✓</span>
                                        <span>Your farm name and general location</span>
                                    </li>

                                    <li class="flex gap-3">
                                        <span class="font-bold text-emerald-600">✓</span>
                                        <span>Your biography and experience</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="border-t border-slate-100 pt-5">
                                <h3 class="text-sm font-bold text-[#142D4A]">
                                    What stays private?
                                </h3>

                                <ul class="mt-3 space-y-3 text-sm text-slate-600">
                                    <li class="flex gap-3">
                                        <span class="font-bold text-emerald-600">✓</span>
                                        <span>Your account email and password</span>
                                    </li>

                                    <li class="flex gap-3">
                                        <span class="font-bold text-emerald-600">✓</span>
                                        <span>Your private pond and sensor records</span>
                                    </li>

                                    <li class="flex gap-3">
                                        <span class="font-bold text-emerald-600">✓</span>
                                        <span>Your alerts and monitoring thresholds</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </section>

                    {{-- PRIVACY REMINDER --}}
                    <section class="rounded-2xl border border-blue-100 bg-blue-50 p-5">

                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-lg text-[#2585C7] shadow-sm">
                            i
                        </div>

                        <h3 class="mt-3 text-sm font-bold text-[#142D4A]">
                            Your privacy matters
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Publishing your profile does not publish your ponds. You will separately choose which fishponds to showcase in the community.
                        </p>
                    </section>

                </aside>
            </div>
        </div>
    </div>

    {{-- IMAGE PREVIEW --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            function setupImagePreview(inputId, imageId, placeholderId) {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(imageId);
                const placeholder = document.getElementById(placeholderId);

                if (!input || !preview) {
                    return;
                }

                input.addEventListener('change', function () {
                    const file = input.files && input.files[0];

                    if (!file) {
                        return;
                    }

                    const allowedTypes = [
                        'image/jpeg',
                        'image/png',
                        'image/webp'
                    ];

                    if (!allowedTypes.includes(file.type)) {
                        alert('Please choose a JPG, PNG, or WebP image.');
                        input.value = '';
                        return;
                    }

                    const maxSize = 5 * 1024 * 1024;

                    if (file.size > maxSize) {
                        alert('The image must not exceed 5 MB.');
                        input.value = '';
                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = function (event) {
                        preview.src = event.target.result;
                        preview.style.display = 'block';
                        preview.classList.remove('hidden');

                        if (placeholder) {
                            placeholder.style.display = 'none';
                            placeholder.classList.add('hidden');
                        }
                    };

                    reader.onerror = function () {
                        alert('Unable to preview this image. Please choose another file.');
                        input.value = '';
                    };

                    reader.readAsDataURL(file);
                });
            }

            setupImagePreview(
                'cover_photo',
                'cover-preview',
                'cover-placeholder'
            );

            setupImagePreview(
                'profile_photo',
                'profile-preview',
                'profile-placeholder'
            );
        });
    </script>
</x-app-layout>
