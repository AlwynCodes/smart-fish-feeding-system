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

        .community-page {
            min-height: 100vh;
            padding: 32px 30px 55px;

            background:
                radial-gradient(
                    ellipse at 10% 5%,
                    rgba(98, 182, 232, .25) 0%,
                    transparent 34%
                ),
                radial-gradient(
                    ellipse at 92% 30%,
                    rgba(37, 133, 199, .16) 0%,
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #E4EFFA 0%,
                    #EFF5FC 48%,
                    #E5F0FA 100%
                );

            color: var(--fs-text);
        }

        .community-container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
        }

        .community-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .community-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--fs-primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .community-eyebrow-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            background: var(--fs-primary);
        }

        .community-title {
            margin-top: 7px;
            color: var(--fs-ocean);
            font-size: clamp(25px, 3vw, 31px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.7px;
        }

        .community-subtitle {
            max-width: 650px;
            margin-top: 8px;
            color: var(--fs-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .community-back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid var(--fs-border);
            border-radius: 10px;
            background: #fff;
            color: #687D91;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: var(--fs-shadow);
            transition: all .18s ease;
        }

        .community-back-link:hover {
            border-color: #B9DDF4;
            background: #F7FBFE;
            color: var(--fs-primary);
        }

        .community-flash {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.6;
        }

        .community-flash-success {
            border-color: #CBEAD9;
            background: #EFFAF4;
            color: #187750;
        }

        .community-flash-error {
            border-color: #F2D2D5;
            background: #FFF4F4;
            color: #B93845;
        }

        /* SEARCH */

        .community-search-panel {
            padding: 20px 22px;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #fff;
            box-shadow: var(--fs-shadow);
        }

        .community-search-label {
            display: block;
            margin-bottom: 10px;
            color: var(--fs-ocean);
            font-size: 12px;
            font-weight: 800;
        }

        .community-search-row {
            display: flex;
            align-items: stretch;
            gap: 10px;
        }

        .community-search-input-wrap {
            position: relative;
            min-width: 0;
            flex: 1;
        }

        .community-search-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            width: 17px;
            height: 17px;
            color: #8B9BAB;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .community-search-input {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 11px 14px 11px 42px;
            border: 1px solid var(--fs-border);
            border-radius: 9px;
            outline: none;
            background: #F8FAFC;
            color: var(--fs-ocean);
            font-size: 12px;
            box-sizing: border-box;
            transition: border-color .18s ease, background .18s ease, box-shadow .18s ease;
        }

        .community-search-input:focus {
            border-color: var(--fs-primary);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(37,133,199,.10);
        }

        .community-search-input::placeholder {
            color: #9AA8B6;
        }

        .community-search-actions {
            display: flex;
            gap: 8px;
        }

        .community-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 44px;
            padding: 0 18px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: all .18s ease;
        }

        .community-button-primary {
            background: var(--fs-primary);
            color: #fff;
        }

        .community-button-primary:hover {
            background: #1D6FA8;
        }

        .community-button-light {
            border-color: var(--fs-border);
            background: #fff;
            color: #687D91;
        }

        .community-button-light:hover {
            border-color: #B9DDF4;
            background: #F7FBFE;
            color: var(--fs-primary);
        }

        .community-search-help {
            margin-top: 9px;
            color: #93A1AF;
            font-size: 10px;
            line-height: 1.6;
        }

        /* RESULTS */

        .community-results {
            margin-top: 29px;
        }

        .community-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
        }

        .community-section-title {
            color: var(--fs-ocean);
            font-size: 15px;
            font-weight: 800;
        }

        .community-section-caption {
            margin-top: 4px;
            color: var(--fs-muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .community-count {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border: 1px solid #D8E9F6;
            border-radius: 999px;
            background: #F3F9FE;
            color: var(--fs-primary);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* FARMER CARD GRID */

        .farmer-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
        }

        .farmer-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #DCE6F0;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 5px 20px rgba(20, 45, 74, .065);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .farmer-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 23px rgba(20,45,74,.075);
        }

        .farmer-card-cover {
            position: relative;
            width: 100%;
            height: 112px;
            min-height: 112px;
            overflow: hidden;
            background: linear-gradient(120deg, #142D4A, #2585C7);
        }

        .farmer-card-cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .farmer-card-cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(20,45,74,.25), transparent 65%);
        }

        .farmer-card-body {
            display: flex;
            min-width: 0;
            flex: 1;
            flex-direction: column;
            padding: 14px 18px 17px;
        }

        .farmer-card-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 0;
        }

        .farmer-card-avatar {
            display: flex;
            width: 68px;
            height: 68px;
            flex: 0 0 68px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 3px solid #FFFFFF;
            border-radius: 50%;
            background: var(--fs-ocean);
            color: #FFFFFF;
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(20,45,74,.12);
            box-sizing: border-box;
        }

        .farmer-card-avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .farmer-card-follow {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-bottom: 3px;
        }

        .farmer-follow-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 34px;
            padding: 0 13px;
            border: 1px solid transparent;
            border-radius: 8px;
            background: var(--fs-primary);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            cursor: pointer;
            transition: all .18s ease;
        }

        .farmer-follow-button:hover {
            background: #1D6FA8;
        }

        .farmer-follow-button.is-following {
            border-color: #D8E9F6;
            background: #F3F9FE;
            color: var(--fs-primary);
        }

        .farmer-follow-button.is-following:hover {
            border-color: #B9DDF4;
            background: #E7F3FC;
        }

        .farmer-card-information {
            min-width: 0;
            margin-top: 12px;
        }

        .farmer-card-name {
            overflow: hidden;
            color: var(--fs-ocean);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.4;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .farmer-card-name a {
            color: inherit;
            text-decoration: none;
            transition: color .18s ease;
        }

        .farmer-card-name a:hover {
            color: var(--fs-primary);
        }

        .farmer-card-farm {
            overflow: hidden;
            margin-top: 4px;
            color: var(--fs-primary);
            font-size: 11px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .farmer-card-location {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            color: #8191A1;
            font-size: 10px;
            line-height: 1.5;
        }

        .farmer-card-location svg {
            width: 14px;
            height: 14px;
            flex: 0 0 14px;
        }

        .farmer-card-location span {
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .farmer-card-bio {
            min-height: 42px;
            margin-top: 11px;
            color: #66798C;
            font-size: 11px;
            line-height: 1.65;
        }

        .farmer-card-bio-empty {
            color: #9AA8B6;
            font-style: italic;
        }

        .farmer-card-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid #EDF2F7;
        }

        .farmer-card-stat {
            min-width: 0;
            padding: 0 5px;
            text-align: center;
        }

        .farmer-card-stat + .farmer-card-stat {
            border-left: 1px solid #EDF2F7;
        }

        .farmer-card-stat-value {
            color: var(--fs-ocean);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.2;
        }

        .farmer-card-stat-label {
            margin-top: 5px;
            color: #8999A9;
            font-size: 9px;
            font-weight: 750;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .farmer-card-profile-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 15px;
            padding: 9px 12px;
            border: 1px solid #D8E9F6;
            border-radius: 9px;
            background: #F3F9FE;
            color: var(--fs-primary);
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
            transition: all .18s ease;
        }

        .farmer-card-profile-link:hover {
            border-color: #B9DDF4;
            background: #E7F3FC;
            color: var(--fs-ocean);
        }

        /* EMPTY STATE AND PRIVACY */

        .community-empty {
            padding: 48px 20px;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #fff;
            text-align: center;
            box-shadow: var(--fs-shadow);
        }

        .community-empty-icon {
            display: flex;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border-radius: 13px;
            background: #EAF4FC;
            color: var(--fs-primary);
        }

        .community-empty-icon svg {
            width: 22px;
            height: 22px;
        }

        .community-empty h3 {
            color: var(--fs-ocean);
            font-size: 14px;
            font-weight: 800;
        }

        .community-empty p {
            max-width: 430px;
            margin: 7px auto 0;
            color: var(--fs-muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .community-privacy {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 26px;
            padding: 15px 17px;
            border: 1px solid #DCEBF7;
            border-radius: 12px;
            background: #F4F9FD;
        }

        .community-privacy-icon {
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

        .community-privacy h3 {
            color: var(--fs-ocean);
            font-size: 11px;
            font-weight: 800;
        }

        .community-privacy p {
            margin-top: 4px;
            color: #718399;
            font-size: 10px;
            line-height: 1.7;
        }

        .community-pagination {
            margin-top: 22px;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .farmer-card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .community-page {
                padding: 24px 15px 40px;
            }

            .community-header {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 21px;
            }

            .community-search-panel {
                padding: 17px;
            }

            .community-search-row {
                flex-direction: column;
            }

            .community-search-actions {
                display: grid;
                grid-template-columns: 1fr auto;
            }

            .community-search-actions .community-button {
                padding: 0 13px;
            }

            .farmer-card-grid {
                grid-template-columns: 1fr;
            }

            .community-section-heading {
                align-items: flex-start;
            }
        }

        @media (max-width: 390px) {
            .community-page {
                padding-right: 11px;
                padding-left: 11px;
            }

            .farmer-card-body {
                padding-right: 14px;
                padding-left: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .community-back-link,
            .community-button,
            .farmer-card,
            .farmer-follow-button,
            .farmer-card-profile-link {
                transition: none;
            }
        }
    </style>


    <div class="community-page">
        <div class="community-container">

            {{-- PAGE HEADER --}}
            <header class="community-header">
                <div>
                    <p class="community-eyebrow">
                        <span class="community-eyebrow-dot"></span>
                        FeedSense Community
                    </p>

                    <h1 class="community-title">
                        Discover Farmers
                    </h1>

                    <p class="community-subtitle">
                        Connect with fellow aquaculture farmers, exchange knowledge,
                        and grow together through the FeedSense community.
                    </p>
                </div>

                <a href="{{ route('farmer.dashboard') }}" class="community-back-link">
                    <span aria-hidden="true">&larr;</span>
                    Back to Dashboard
                </a>
            </header>


            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div class="community-flash community-flash-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="community-flash community-flash-error">
                    {{ session('error') }}
                </div>
            @endif


            

            {{-- RESULTS --}}
            <section class="community-results">

                <div class="community-section-heading">
                    <div>
                        <h2 class="community-section-title">
                            Community Farmers
                        </h2>

                        <p class="community-section-caption">
                            @if ($search !== '')
                                Showing search results for "{{ $search }}"
                            @else
                                Meet farmers who are part of the FeedSense community.
                            @endif
                        </p>
                    </div>

                    <span class="community-count">
                        {{ $farmers->total() }} {{ Str::plural('farmer', $farmers->total()) }}
                    </span>
                </div>


                @if ($farmers->count() > 0)

                    <div class="farmer-card-grid">

                        @foreach ($farmers as $farmer)
                            @php
                                $profile = $farmer->farmerProfile;
                                $displayName = $profile->display_name ?: $farmer->name;
                                $initial = strtoupper(substr($displayName, 0, 1));
                                $isFollowing = (bool) $farmer->is_followed_by_viewer;
                                $publicProfileUrl = route('farmers.show', $farmer);
                            @endphp

                            <article class="farmer-card">

                                {{-- COVER --}}
                                <div class="farmer-card-cover">
                                    @if ($profile->cover_photo_path)
                                        <img
                                            src="{{ asset('storage/' . $profile->cover_photo_path) }}"
                                            alt="{{ $displayName }} cover photo"
                                        >
                                        <div class="farmer-card-cover-overlay"></div>
                                    @endif
                                </div>


                                <div class="farmer-card-body">

                                    {{-- AVATAR AND FOLLOW BUTTON --}}
                                    <div class="farmer-card-top">
                                        <a
                                            href="{{ $publicProfileUrl }}"
                                            class="farmer-card-avatar"
                                            aria-label="View {{ $displayName }}'s public profile"
                                        >
                                            @if ($profile->profile_photo_path)
                                                <img
                                                    src="{{ asset('storage/' . $profile->profile_photo_path) }}"
                                                    alt="{{ $displayName }} profile photo"
                                                >
                                            @else
                                                {{ $initial }}
                                            @endif
                                        </a>

                                        <div class="farmer-card-follow">
                                            @if ($isFollowing)
                                                <form
                                                    action="{{ route('farmers.unfollow', $farmer) }}"
                                                    method="POST"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="farmer-follow-button is-following"
                                                        onclick="return confirm('Are you sure you want to unfollow this farmer?')"
                                                    >
                                                        <span aria-hidden="true">✓</span>
                                                        Following
                                                    </button>
                                                </form>
                                            @else
                                                <form
                                                    action="{{ route('farmers.follow', $farmer) }}"
                                                    method="POST"
                                                >
                                                    @csrf

                                                    <button type="submit" class="farmer-follow-button">
                                                        <span aria-hidden="true">+</span>
                                                        Follow
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>


                                    {{-- FARMER DETAILS --}}
                                    <div class="farmer-card-information">

                                        <h3 class="farmer-card-name">
                                            <a href="{{ $publicProfileUrl }}">
                                                {{ $displayName }}
                                            </a>
                                        </h3>

                                        <p class="farmer-card-farm">
                                            {{ $profile->farm_name ?: 'Aquaculture Farmer' }}
                                        </p>

                                        @if ($profile->general_location)
                                            <div class="farmer-card-location">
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

                                        <p class="farmer-card-bio">
                                            @if ($profile->bio)
                                                {{ \Illuminate\Support\Str::limit($profile->bio, 110) }}
                                            @else
                                                <span class="farmer-card-bio-empty">
                                                    This farmer hasn't added a biography yet.
                                                </span>
                                            @endif
                                        </p>
                                    </div>


                                    {{-- FARMER STATISTICS --}}
                                    <div class="farmer-card-stats">
                                        <div class="farmer-card-stat">
                                            <p class="farmer-card-stat-value">
                                                {{ number_format($farmer->followers_count) }}
                                            </p>
                                            <p class="farmer-card-stat-label">Followers</p>
                                        </div>

                                        <div class="farmer-card-stat">
                                            <p class="farmer-card-stat-value">
                                                {{ number_format($farmer->following_count) }}
                                            </p>
                                            <p class="farmer-card-stat-label">Following</p>
                                        </div>

                                        <div class="farmer-card-stat">
                                            <p class="farmer-card-stat-value">
                                                {{ $profile->experience_years ?? 0 }}
                                            </p>
                                            <p class="farmer-card-stat-label">Years Exp.</p>
                                        </div>
                                    </div>


                                    <a href="{{ $publicProfileUrl }}" class="farmer-card-profile-link">
                                        View Farmer Profile
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>

                                </div>
                            </article>
                        @endforeach

                    </div>


                    {{-- PAGINATION --}}
                    <div class="community-pagination">
                        {{ $farmers->links() }}
                    </div>

                @else

                    {{-- EMPTY STATE --}}
                    <div class="community-empty">
                        <div class="community-empty-icon">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.35-4.35"></path>
                            </svg>
                        </div>

                        <h3>No farmers found</h3>

                        <p>
                            We couldn't find any public farmer profiles matching your search.
                            Try a different name, farm, or location.
                        </p>

                        @if ($search !== '')
                            <a
                                href="{{ route('farmers.discover') }}"
                                class="community-button community-button-primary"
                                style="margin-top: 17px;"
                            >
                                View All Farmers
                            </a>
                        @endif
                    </div>

                @endif

            </section>


            {{-- PRIVACY NOTICE --}}
            <div class="community-privacy">
                <span class="community-privacy-icon">i</span>

                <div>
                    <h3>Your privacy matters</h3>
                    <p>
                        Only active farmers with public profiles appear here.
                        Following another farmer does not give them access to your
                        private ponds, sensor readings, alerts, or monitoring records.
                    </p>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>