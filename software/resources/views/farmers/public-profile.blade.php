<x-app-layout>

    <style>
        :root {
            --fs-ocean: #142D4A;
            --fs-primary: #2585C7;
            --fs-sky: #62B6E8;
            --fs-bg: #F1F6FC;
            --fs-text: #26384A;
            --fs-muted: #718399;
            --fs-border: #E3EBF3;
            --fs-shadow: 0 4px 18px rgba(20,45,74,.045);
        }

        .profile-page {
            min-height: 100vh;
            padding: 32px 30px 55px;
            background: var(--fs-bg);
            color: var(--fs-text);
        }

        .profile-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
        }

        .profile-back-row {
            margin-bottom: 21px;
        }

        .profile-back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #687D91;
            font-size: 11px;
            font-weight: 750;
            text-decoration: none;
            transition: color .18s ease;
        }

        .profile-back-link:hover {
            color: var(--fs-primary);
        }

        .profile-flash {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.6;
        }

        .profile-flash-success {
            border-color: #CBEAD9;
            background: #EFFAF4;
            color: #187750;
        }

        .profile-flash-error {
            border-color: #F2D2D5;
            background: #FFF4F4;
            color: #B93845;
        }

        /* PROFILE PANEL */

        .profile-main-panel {
            overflow: hidden;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #fff;
            box-shadow: var(--fs-shadow);
        }

        .profile-cover {
            position: relative;
            width: 100%;
            height: 190px;
            min-height: 190px;
            overflow: hidden;
            background: linear-gradient(120deg, #142D4A, #1D5D86, #2585C7);
        }

        .profile-cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to top,
                rgba(20,45,74,.42),
                rgba(20,45,74,.04) 70%
            );
            pointer-events: none;
        }

        .profile-cover-label {
            position: absolute;
            bottom: 15px;
            left: 23px;
            padding: 6px 10px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 7px;
            background: rgba(20,45,74,.42);
            color: #fff;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
            backdrop-filter: blur(5px);
        }

        /* IDENTITY ROW */

        .profile-identity {
            position: relative;
            display: grid;
            grid-template-columns: 104px minmax(0, 1fr) auto;
            align-items: center;
            gap: 19px;
            margin-top: -42px;
            padding: 0 25px;
        }

        .profile-avatar {
            display: flex;
            width: 104px !important;
            height: 104px !important;
            min-width: 104px;
            min-height: 104px;
            flex: 0 0 104px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 4px solid #fff;
            border-radius: 50%;
            background: var(--fs-ocean);
            color: #fff;
            font-size: 30px;
            font-weight: 800;
            box-shadow: 0 3px 12px rgba(20,45,74,.15);
            box-sizing: border-box;
        }

        .profile-avatar img {
            display: block;
            width: 100% !important;
            height: 100% !important;
            max-width: none;
            object-fit: cover;
        }

        .profile-identity-details {
            min-width: 0;
            padding-top: 43px;
        }

        .profile-name-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .profile-name {
            color: var(--fs-ocean);
            font-size: 21px;
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -.4px;
            overflow-wrap: anywhere;
        }

        .profile-role {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 999px;
            background: #E8F7EF;
            color: #187750;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .profile-farm-name {
            margin-top: 5px;
            color: var(--fs-primary);
            font-size: 12px;
            font-weight: 750;
        }

        .profile-location {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 8px;
            color: #8191A1;
            font-size: 10px;
            line-height: 1.5;
        }

        .profile-location svg {
            width: 14px;
            height: 14px;
            flex: 0 0 14px;
        }

        .profile-action {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 9px;
            padding-top: 43px;
        }

        .profile-action-button.is-message {
            border-color: #D8E9F6;
            background: #F3F9FE;
            color: #2585C7;
            }

        .profile-action-button.is-message:hover {
            border-color: #B9DDF4;
            background: #E7F3FC;
        }

        .profile-action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: var(--fs-primary);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: all .18s ease;
        }

        .profile-action-button:hover {
            background: #1D6FA8;
        }

        .profile-action-button.is-following {
            border-color: #D8E9F6;
            background: #F3F9FE;
            color: var(--fs-primary);
        }

        .profile-action-button.is-following:hover {
            border-color: #B9DDF4;
            background: #E7F3FC;
        }

        .profile-action-button.is-edit {
            border-color: var(--fs-border);
            background: #fff;
            color: #687D91;
        }

        .profile-action-button.is-edit:hover {
            border-color: #B9DDF4;
            background: #F7FBFE;
            color: var(--fs-primary);
        }

        /* PROFILE STATISTICS */

        .profile-stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
            padding: 23px 25px 24px;
        }

        .profile-stat-card {
            min-width: 0;
            padding: 16px 12px;
            border: 1px solid var(--fs-border);
            border-radius: 12px;
            background: #F8FAFD;
            text-align: center;
        }

        .profile-stat-value {
            color: var(--fs-ocean);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.5px;
        }

        .profile-stat-label {
            margin-top: 5px;
            color: var(--fs-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        /* ABOUT PANEL */

        .profile-about-panel {
            margin-top: 17px;
            padding: 21px 23px;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #fff;
            box-shadow: var(--fs-shadow);
        }

        .profile-panel-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 15px;
            border-bottom: 1px solid #EDF2F7;
        }

        .profile-panel-heading-icon {
            display: flex;
            width: 35px;
            height: 35px;
            flex: 0 0 35px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #EAF4FC;
            color: var(--fs-primary);
        }

        .profile-panel-heading-icon svg {
            width: 18px;
            height: 18px;
        }

        .profile-panel-heading h2 {
            color: var(--fs-ocean);
            font-size: 13px;
            font-weight: 800;
        }

        .profile-panel-heading p {
            margin-top: 3px;
            color: var(--fs-muted);
            font-size: 10px;
        }

        .profile-bio {
            padding-top: 17px;
            color: #526579;
            font-size: 12px;
            line-height: 1.9;
            overflow-wrap: anywhere;
        }

        .profile-bio-empty {
            color: #93A1AF;
            font-size: 11px;
            font-style: italic;
        }

        /* PRIVACY NOTICE */

        .profile-privacy {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 17px;
            padding: 15px 17px;
            border: 1px solid #DCEBF7;
            border-radius: 12px;
            background: #F4F9FD;
        }

        .profile-privacy-icon {
            display: flex;
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #fff;
            color: var(--fs-primary);
            font-size: 12px;
            font-weight: 800;
        }

        .profile-privacy h3 {
            color: var(--fs-ocean);
            font-size: 11px;
            font-weight: 800;
        }

        .profile-privacy p {
            margin-top: 4px;
            color: #718399;
            font-size: 10px;
            line-height: 1.7;
        }

        /* FEATURED POND */

        .profile-featured-panel {
            margin-top: 17px;
            padding: 21px 23px;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #fff;
            box-shadow: var(--fs-shadow);
        }

        .profile-featured-card {
            display: grid;
            grid-template-columns: 210px minmax(0, 1fr);
            gap: 20px;
            align-items: stretch;
            margin-top: 17px;
        }

        .profile-featured-image {
            display: flex;
            min-height: 155px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 11px;
            background: linear-gradient(135deg, #142D4A, #2585C7);
            color: #fff;
        }

        .profile-featured-image img {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 155px;
            object-fit: cover;
        }

        .profile-featured-details {
            min-width: 0;
            padding: 5px 0;
        }

        .profile-featured-name {
            color: var(--fs-ocean);
            font-size: 17px;
            font-weight: 800;
        }

        .profile-featured-species {
            margin-top: 6px;
            color: var(--fs-primary);
            font-size: 11px;
            font-weight: 750;
        }

        .profile-featured-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 12px;
        }

        .profile-featured-tag {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border: 1px solid var(--fs-border);
            border-radius: 7px;
            background: #F8FAFC;
            color: #687D91;
            font-size: 9px;
            font-weight: 750;
        }

        .profile-featured-description {
            margin-top: 12px;
            color: #66798C;
            font-size: 11px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .profile-featured-empty {
            margin-top: 15px;
            padding: 17px;
            border: 1px dashed #D6E3EF;
            border-radius: 11px;
            background: #F8FAFD;
        }

        .profile-featured-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 800;
    }

    .profile-featured-status.active {
        background: #E8F7EF;
        color: #187750;
    }

    .profile-featured-status.inactive {
        background: #EEF2F6;
        color: #657789;
    }

    .profile-featured-status.maintenance {
        background: #FFF3DF;
        color: #98621A;
    }

        @media (max-width: 700px) {
            .profile-featured-panel {
                padding: 17px;
            }

            .profile-featured-card {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .profile-featured-image {
                min-height: 160px;
            }
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {
            .profile-page {
                padding: 24px 15px 40px;
            }

            .profile-cover {
                height: 155px;
                min-height: 155px;
            }

            .profile-identity {
                grid-template-columns: 82px minmax(0, 1fr);
                gap: 13px;
                margin-top: -35px;
                padding: 0 17px;
            }

            .profile-avatar {
                width: 82px !important;
                height: 82px !important;
                min-width: 82px;
                min-height: 82px;
                flex-basis: 82px;
                font-size: 24px;
            }

            .profile-identity-details {
                padding-top: 38px;
            }

            .profile-name {
                font-size: 17px;
            }

            .profile-action {
                grid-column: 1 / -1;
                justify-content: flex-start;
                padding-top: 0;
            }

            .profile-stat-grid {
                gap: 8px;
                padding: 19px 17px;
            }

            .profile-stat-card {
                padding: 13px 7px;
            }

            .profile-stat-value {
                font-size: 21px;
            }

            .profile-stat-label {
                font-size: 8px;
                letter-spacing: .04em;
            }

            .profile-about-panel {
                padding: 17px;
            }
        }

        @media (max-width: 390px) {
            .profile-page {
                padding-right: 11px;
                padding-left: 11px;
            }

            .profile-stat-grid {
                gap: 6px;
                padding-right: 12px;
                padding-left: 12px;
            }

            .profile-stat-card {
                padding-right: 4px;
                padding-left: 4px;
            }

            .profile-stat-value {
                font-size: 19px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .profile-back-link,
            .profile-action-button {
                transition: none;
            }
        }
    </style>


    <div class="profile-page">
        <div class="profile-container">

            {{-- BACK NAVIGATION --}}
            <div class="profile-back-row">
                <a href="{{ route('farmers.discover') }}" class="profile-back-link">
                    <span aria-hidden="true">&larr;</span>
                    Back to Farmer Search
                </a>
            </div>


            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div class="profile-flash profile-flash-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="profile-flash profile-flash-error">
                    {{ session('error') }}
                </div>
            @endif


            @php
                $displayName = $profile->display_name ?: $farmer->name;
                $initial = strtoupper(substr($displayName, 0, 1));
                $isOwnProfile = auth()->id() === $farmer->id;
            @endphp


            {{-- MAIN PROFILE PANEL --}}
            <section class="profile-main-panel">

                {{-- COVER --}}
                <div class="profile-cover">
                    @if ($profile->cover_photo_path)
                        <img
                            src="{{ asset('storage/' . $profile->cover_photo_path) }}"
                            alt="{{ $displayName }} cover photo"
                        >
                        <div class="profile-cover-overlay"></div>
                    @endif

                </div>


                {{-- IDENTITY --}}
                <div class="profile-identity">

                    {{-- PROFILE PHOTO --}}
                    <div class="profile-avatar">
                        @if ($profile->profile_photo_path)
                            <img
                                src="{{ asset('storage/' . $profile->profile_photo_path) }}"
                                alt="{{ $displayName }} profile photo"
                            >
                        @else
                            {{ $initial }}
                        @endif
                    </div>


                    {{-- FARMER DETAILS --}}
                    <div class="profile-identity-details">

                        <div class="profile-name-row">
                            <h1 class="profile-name">
                                {{ $displayName }}
                            </h1>

                            <span class="profile-role">
                                Farmer
                            </span>
                        </div>

                        <p class="profile-farm-name">
                            {{ $profile->farm_name ?: 'Aquaculture Farmer' }}
                        </p>

                        @if ($profile->general_location)
                            <div class="profile-location">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path>
                                    <circle cx="12" cy="10" r="2.5"></circle>
                                </svg>

                                <span>{{ $profile->general_location }}</span>
                            </div>
                        @endif

                    </div>


                    {{-- PROFILE ACTION --}}
                        <div class="profile-action">

                            @if ($isOwnProfile)

                                <a
                                    href="{{ route('farmer-profile.edit') }}"
                                    class="profile-action-button is-edit"
                                >
                                    Edit My Profile
                                </a>

                            @else

                                <form
                                    action="{{ route('farmers.message', $farmer) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="profile-action-button is-message"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="15"
                                            height="15"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.5 8.5 0 0 1-4-.99L3 21l1.99-5.5A8.5 8.5 0 1 1 21 11.5Z"/>
                                        </svg>
                                        Message Farmer
                                    </button>
                                </form>

                                @if ($isFollowing)

                                    <form
                                        action="{{ route('farmers.unfollow', $farmer) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to unfollow this farmer?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="profile-action-button is-following"
                                        >
                                            ✓ Following
                                        </button>
                                    </form>

                                @else

                                    <form
                                        action="{{ route('farmers.follow', $farmer) }}"
                                        method="POST"
                                    >
                                        @csrf

                                        <button type="submit" class="profile-action-button">
                                            + Follow Farmer
                                        </button>
                                    </form>

                                @endif

                            @endif

                        </div>

                </div>


                {{-- PROFILE STATISTICS --}}
                <div class="profile-stat-grid">

                    <div class="profile-stat-card">
                        <p class="profile-stat-value">
                            {{ number_format($followersCount) }}
                        </p>
                        <p class="profile-stat-label">
                            Followers
                        </p>
                    </div>

                    <div class="profile-stat-card">
                        <p class="profile-stat-value">
                            {{ number_format($followingCount) }}
                        </p>
                        <p class="profile-stat-label">
                            Following
                        </p>
                    </div>

                    <div class="profile-stat-card">
                        <p class="profile-stat-value">
                            {{ $profile->experience_years ?? '—' }}
                        </p>
                        <p class="profile-stat-label">
                            Years Experience
                        </p>
                    </div>

                </div>

            </section>

                {{-- FEATURED POND --}}
            @if ($featuredPond || $isOwnProfile)

                <section class="profile-featured-panel">

                    <div class="profile-panel-heading">
                        <div class="profile-panel-heading-icon">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M3 8c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                <path d="M3 13c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                <path d="M3 18c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                            </svg>
                        </div>

                        <div>
                            <h2>Featured Pond</h2>
                            <p>A glimpse of this farmer's aquaculture operation</p>
                        </div>
                    </div>

                    @if ($featuredPond)

                        <div class="profile-featured-card">

                            <div class="profile-featured-image">
                                @if ($featuredPond->image_path)
                                    <img
                                        src="{{ asset('storage/' . $featuredPond->image_path) }}"
                                        alt="{{ $featuredPond->pond_name }}"
                                    >
                                @else
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="46"
                                        height="46"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.4"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M3 8c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                        <path d="M3 13c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                        <path d="M3 18c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                    </svg>
                                @endif
                            </div>

                            <div class="profile-featured-details">

                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="profile-featured-name">
                                        {{ $featuredPond->pond_name }}
                                    </h3>

                                    <span class="profile-featured-status {{ $featuredPond->status }}">
                                        {{ ucfirst($featuredPond->status) }}
                                    </span>
                                </div>

                                <p class="profile-featured-species">
                                    {{ $featuredPond->fish_species ?: 'Fish species not specified' }}
                                </p>

                                <div class="profile-featured-meta">

                                    @if ($featuredPond->size !== null)
                                        <span class="profile-featured-tag">
                                            {{ number_format((float) $featuredPond->size, 2) }}
                                            {{ $featuredPond->size_unit }}
                                        </span>
                                    @endif

                                    <span class="profile-featured-tag">
                                        Featured Fishpond
                                    </span>

                                </div>

                                @if ($featuredPond->description)
                                    <p class="profile-featured-description">
                                        {{ $featuredPond->description }}
                                    </p>
                                @else
                                    <p class="profile-featured-description" style="color:#93A1AF;font-style:italic;">
                                        No pond description has been added.
                                    </p>
                                @endif

                            </div>
                        </div>

                    @elseif ($isOwnProfile)

                        <div class="profile-featured-empty">
                            <h3 style="color:#142D4A;font-size:12px;font-weight:800;">
                                You haven't featured a pond yet.
                            </h3>

                            <p style="margin-top:5px;color:#718399;font-size:11px;line-height:1.7;">
                                Choose one of your registered ponds to let other farmers
                                learn more about your aquaculture operation.
                            </p>

                            <a
                                href="{{ route('farmer-profile.edit') }}"
                                class="profile-action-button"
                                style="margin-top:13px;"
                            >
                                Choose a Featured Pond
                            </a>
                        </div>

                    @endif

                </section>

            @endif

            {{-- ABOUT FARMER --}}
            <section class="profile-about-panel">

                <div class="profile-panel-heading">
                    <div class="profile-panel-heading-icon">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 11v5"></path>
                            <path d="M12 8h.01"></path>
                        </svg>
                    </div>

                    <div>
                        <h2>About {{ $displayName }}</h2>
                        <p>Farmer introduction and background</p>
                    </div>
                </div>

                @if ($profile->bio)
                    <p class="profile-bio">
                        {{ $profile->bio }}
                    </p>
                @else
                    <p class="profile-bio-empty">
                        This farmer has not added a biography yet.
                    </p>
                @endif

            </section>


            {{-- PRIVACY NOTICE --}}
            <section class="profile-privacy">
                <span class="profile-privacy-icon">i</span>

                <div>
                    <h3>Your privacy matters</h3>
                    <p>
                        This profile displays only information the farmer chose to make public.
                        Private ponds, sensor readings, alerts, monitoring thresholds,
                        account credentials, and private farm records are not displayed here.
                    </p>
                </div>
            </section>

        </div>
    </div>

</x-app-layout>