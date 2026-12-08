
@php
    $user = Auth::user();

    $profilePhotoPath = $user->isFarmer()
        ? $user->farmerProfile?->profile_photo_path
        : null;

    $profilePhotoUrl = $profilePhotoPath
        ? asset('storage/' . $profilePhotoPath)
        : null;

    $avatarInitial = strtoupper(substr($user->name, 0, 1));

    $unreadNotifications = $user->unreadNotifications()->count();

    $recentNotifications = $user->unreadNotifications()
        ->latest()
        ->take(5)
        ->get();

    $navigationItems = [];

    $unreadMessages = 0;

    if ($user->isFarmer()) {
        $unreadMessages = \App\Models\FarmerMessage::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', function ($query) use ($user) {
                $query->where('first_farmer_id', $user->id)
                    ->orWhere('second_farmer_id', $user->id);
            })
            ->count();
    }

    if ($user->isAdmin()) {
        $navigationItems[] = [
            'label' => 'Dashboard',
            'url' => route('admin.dashboard'),
            'active' => request()->routeIs('admin.dashboard'),
            'icon' => 'dashboard',
        ];

        $navigationItems[] = [
            'label' => 'Users',
            'url' => route('admin.users.index'),
            'active' => request()->routeIs('admin.users.*'),
            'icon' => 'users',
        ];

        $navigationItems[] = [
            'label' => 'Applications',
            'url' => route('admin.applications.index'),
            'active' => request()->routeIs('admin.applications.*'),
            'icon' => 'clipboard',
        ];

        $navigationItems[] = [
            'label' => 'Audit Logs',
            'url' => route('admin.audit-logs.index'),
            'active' => request()->routeIs('admin.audit-logs.*'),
            'icon' => 'clipboard',
        ];
    } else {
        $navigationItems[] = [
            'label' => 'Dashboard',
            'url' => route('farmer.dashboard'),
            'active' => request()->routeIs('farmer.dashboard'),
            'icon' => 'dashboard',
        ];

        $navigationItems[] = [
            'label' => 'Messages',
            'url' => route('messages.index'),
            'active' => request()->routeIs('messages.*'),
            'icon' => 'messages',
            'unread' => $unreadMessages,
        ];
    }

    $navigationItems[] = [
        'label' => 'Ponds',
        'url' => route('ponds.index'),
        'active' => request()->routeIs('ponds.*'),
        'icon' => 'pond',
    ];

    $navigationItems[] = [
        'label' => 'Sensors',
        'url' => route('thresholds.index'),
        'active' => request()->routeIs('thresholds.*'),
        'icon' => 'sensors',
    ];

    $navigationItems[] = [
        'label' => 'Alerts',
        'url' => route('alerts.index'),
        'active' => request()->routeIs('alerts.*'),
        'icon' => 'alerts',
    ];

    $navigationItems[] = [
        'label' => 'Feeding',
        'url' => route('feeding.index'),
        'active' => request()->routeIs(
            'feeding.index',
            'feeding.records.*',
            'feeding.schedules.*',
            'feeding.reports.*'
        ),
        'icon' => 'feeding',
    ];
@endphp

<style>
    :root {
        --fs-sidebar: #142D4A;
        --fs-sidebar-soft: #1B3B5D;
        --fs-sidebar-hover: #244B70;
        --fs-primary: #2585C7;
        --fs-sky: #62B6E8;
        --fs-ice: #F1F6FC;
        --fs-ink: #1D2B3A;
        --fs-muted: #718399;
    }

    [x-cloak] {
        display: none !important;
    }

    /* PAGE SPACING */

    @media (min-width: 768px) {
        body:has(.fs-sidebar) {
            padding-left: 264px;
            padding-top: 76px;
        }
    }

    @media (max-width: 767px) {
        body:has(.fs-sidebar) {
            padding-left: 0;
            padding-top: 66px;
        }
    }

    /* DESKTOP SIDEBAR */

    .fs-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 60;
        display: flex;
        flex-direction: column;
        width: 264px;
        padding: 25px 16px 18px;
        color: #fff;
        background: var(--fs-sidebar);
        box-shadow: 8px 0 28px rgba(20, 45, 74, .10);
    }

    /* FEEDSENSE BRANDING */

    .fs-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 58px;
        padding: 0 10px 22px;
        border-bottom: 1px solid rgba(255,255,255,.11);
        text-decoration: none;
    }

    .fs-brand-mark {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        overflow: visible;
        border: none;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .fs-brand-mark img {
        display: block;
        width: 46px;
        height: 46px;
        object-fit: contain;
        background: transparent;
        border: none;
        border-radius: 0;
    }

    .fs-brand-name {
        color: #fff;
        font-size: 19px;
        font-weight: 750;
        letter-spacing: -.45px;
    }

    .fs-brand-caption {
        margin-top: 2px;
        color: #AFC7DD;
        font-size: 10px;
        letter-spacing: .11em;
        text-transform: uppercase;
    }

    /* SIDEBAR NAVIGATION */

    

    .fs-nav-label {
        padding: 25px 12px 10px;
        color: #91ABC4;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .fs-nav-list {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .fs-nav-link {
        display: flex;
        align-items: center;
        gap: 13px;
        min-height: 46px;
        padding: 0 13px;
        border: 1px solid transparent;
        border-radius: 11px;
        color: #C6D6E5;
        font-size: 13px;
        font-weight: 550;
        text-decoration: none;
        transition: background .18s ease, color .18s ease, border-color .18s ease;
    }

    .fs-nav-link:hover {
        color: #fff;
        background: var(--fs-sidebar-hover);
    }

    .fs-nav-link.is-active {
        color: #fff;
        border-color: rgba(98,182,232,.20);
        background: linear-gradient(
            100deg,
            rgba(37,133,199,.42),
            rgba(98,182,232,.15)
        );
        box-shadow: inset 3px 0 0 var(--fs-sky);
    }

    .fs-nav-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        flex: 0 0 20px;
        color: #A9C5DC;
    }

    .fs-nav-link.is-active .fs-nav-icon {
        color: #8ED0F4;
    }

    .fs-sidebar-spacer {
        flex: 1;
    }
    
        .fs-nav-count {
        display: inline-flex;
        min-width: 18px;
        height: 18px;
        align-items: center;
        justify-content: center;
        margin-left: auto;
        padding: 0 5px;
        border-radius: 999px;
        background: #2585C7;
        color: #FFFFFF;
        font-size: 9px;
        font-weight: 800;
    }

    /* SIDEBAR CONTROL CENTER */

    .fs-sidebar-note {
        margin: 16px 4px 15px;
        padding: 13px 14px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 12px;
        background: rgba(255,255,255,.055);
    }

    .fs-sidebar-note-title {
        color: #E7F2FA;
        font-size: 11px;
        font-weight: 650;
    }

    .fs-sidebar-note-text {
        margin-top: 4px;
        color: #9FB7CD;
        font-size: 10px;
        line-height: 1.5;
    }

    /* PROFILE AVATARS */

    .fs-sidebar-account {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 9px 2px;
        border-top: 1px solid rgba(255,255,255,.11);
    }

    .fs-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        overflow: hidden;
        border-radius: 50% !important;
        color: #12324F;
        background: #BFE5F8;
        font-size: 13px;
        font-weight: 750;
    }

    .fs-avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50% !important;
        clip-path: circle(50%);
    }

    .fs-account-name {
        overflow: hidden;
        color: #fff;
        font-size: 11px;
        font-weight: 650;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fs-account-role {
        margin-top: 3px;
        color: #AFC7DD;
        font-size: 10px;
    }

    /* DESKTOP TOPBAR */

    .fs-topbar {
        position: fixed;
        z-index: 50;
        top: 0;
        right: 0;
        left: 264px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 76px;
        padding: 0 34px;
        border-bottom: 1px solid #E4ECF4;
        background: rgba(255,255,255,.96);
        backdrop-filter: blur(12px);
    }

    .fs-topbar-eyebrow {
        color: var(--fs-muted);
        font-size: 10px;
        font-weight: 650;
        letter-spacing: .10em;
        text-transform: uppercase;
    }

    .fs-topbar-title {
        margin-top: 3px;
        color: var(--fs-ink);
        font-size: 14px;
        font-weight: 700;
    }

    .fs-topbar-actions {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    /* DESKTOP FARMER SEARCH */

    .fs-topbar-search {
        position: relative;
        display: flex;
        align-items: center;
        width: clamp(210px, 27vw, 350px);
        min-width: 180px;
    }

    .fs-topbar-search input {
        width: 100%;
        height: 40px;
        padding: 0 42px;
        border: 1px solid #E4ECF4;
        border-radius: 12px;
        outline: none;
        color: #142D4A;
        background: #F8FAFC;
        font-size: 12px;
        transition: all .2s ease;
    }

    .fs-topbar-search input:focus {
        border-color: #2585C7;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,133,199,.10);
    }

    .fs-topbar-search input::placeholder {
        color: #94A3B8;
    }

    .fs-topbar-search .fs-search-icon {
        position: absolute;
        left: 13px;
        color: #8394A6;
        pointer-events: none;
    }

    .fs-topbar-search button {
        position: absolute;
        right: 5px;
        display: flex;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 8px;
        color: #2585C7;
        background: transparent;
        cursor: pointer;
    }

    .fs-topbar-search button:hover {
        background: #EAF4FC;
    }

    /* NOTIFICATION BUTTON */

    .fs-icon-button {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border: 1px solid #E4ECF4;
        border-radius: 12px;
        color: #60758A;
        background: #fff;
        transition: all .18s ease;
        text-decoration: none;
        cursor: pointer;
    }

    .fs-icon-button:hover {
        color: var(--fs-primary);
        border-color: #C8E1F3;
        background: #F5FAFE;
    }

    .fs-notification-count {
        position: absolute;
        top: -5px;
        right: -5px;
        display: flex;
        min-width: 18px;
        height: 18px;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
        border: 2px solid #fff;
        border-radius: 999px;
        color: #fff;
        background: #E05252;
        font-size: 9px;
        font-weight: 750;
    }

    /* ACCOUNT DROPDOWN */

    .fs-user-trigger {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 5px 8px 5px 5px;
        border: 1px solid transparent;
        border-radius: 12px;
        color: var(--fs-ink);
        background: transparent;
        transition: background .18s ease;
    }

    .fs-user-trigger:hover {
        background: #F4F8FC;
    }

    .fs-user-trigger .fs-avatar {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
    }

    .fs-user-name {
        max-width: 180px;
        overflow: hidden;
        font-size: 12px;
        font-weight: 650;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fs-user-role {
        margin-top: 2px;
        color: var(--fs-muted);
        font-size: 10px;
        text-align: left;
    }

    /* DROPDOWNS */

    .fs-dropdown {
        overflow: hidden;
        border: 1px solid #E4ECF4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 18px 45px rgba(29,43,58,.14);
    }

    .fs-dropdown-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 17px;
        border-bottom: 1px solid #EDF2F7;
    }

    .fs-dropdown-title {
        color: var(--fs-ink);
        font-size: 13px;
        font-weight: 700;
    }

    .fs-dropdown-subtitle {
        color: var(--fs-muted);
        font-size: 10px;
    }

    .fs-notification-item {
        padding: 13px 17px;
        border-bottom: 1px solid #F0F4F8;
        transition: background .15s ease;
    }

    .fs-notification-item:hover {
        background: #F7FAFD;
    }

    .fs-notification-item:last-child {
        border-bottom: 0;
    }

    .fs-notification-link {
        color: var(--fs-primary);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .fs-notification-link:hover {
        color: #17699F;
    }

    /* MOBILE NAVIGATION */

    .fs-mobile-bar {
        display: none;
    }

    .fs-mobile-drawer {
        display: none;
    }

    @media (max-width: 1100px) and (min-width: 768px) {
        .fs-topbar {
            padding: 0 20px;
        }

        .fs-topbar-search {
            width: 230px;
            min-width: 170px;
        }

        .fs-topbar-actions {
            gap: 9px;
        }
    }

    @media (max-width: 767px) {

        .fs-sidebar,
        .fs-topbar {
            display: none;
        }

        .fs-mobile-bar {
            position: fixed;
            z-index: 70;
            top: 0;
            right: 0;
            left: 0;
            display: flex;
            height: 66px;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 0 12px;
            border-bottom: 1px solid #E4ECF4;
            background: #fff;
            box-shadow: 0 3px 15px rgba(20,45,74,.05);
        }

        .fs-mobile-brand {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
            color: var(--fs-ink);
            font-size: 15px;
            font-weight: 750;
        }

        .fs-mobile-brand img {
            width: 30px;
            height: 30px;
            object-fit: contain;
        }

        .fs-mobile-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        /* MOBILE FARMER SEARCH */

        .fs-mobile-search {
            position: relative;
            display: flex;
            width: clamp(110px, 31vw, 190px);
            align-items: center;
        }

        .fs-mobile-search input {
            width: 100%;
            height: 36px;
            padding: 0 30px 0 10px;
            border: 1px solid #E4ECF4;
            border-radius: 10px;
            outline: none;
            color: #142D4A;
            background: #F8FAFC;
            font-size: 11px;
        }

        .fs-mobile-search input:focus {
            border-color: #2585C7;
            background: #fff;
        }

        .fs-mobile-search input::placeholder {
            color: #94A3B8;
        }

        .fs-mobile-search button {
            position: absolute;
            right: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            color: #2585C7;
            background: transparent;
            cursor: pointer;
        }

        .fs-mobile-drawer {
            position: fixed;
            z-index: 80;
            inset: 0;
            display: block;
        }

        .fs-mobile-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(10,25,42,.54);
        }

        .fs-mobile-panel {
            position: absolute;
            inset: 0 auto 0 0;
            display: flex;
            width: min(290px, 86vw);
            flex-direction: column;
            overflow-y: auto;
            padding: 20px 15px 18px;
            color: #fff;
            background: var(--fs-sidebar);
            box-shadow: 15px 0 35px rgba(0,0,0,.18);
        }

        .fs-mobile-panel .fs-nav-label {
            padding-top: 24px;
        }

        .fs-mobile-panel .fs-sidebar-account {
            margin-top: 24px;
        }

        .fs-mobile-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 10px;
            color: #fff;
            background: rgba(255,255,255,.08);
            cursor: pointer;
        }
    }
</style>

<nav
    x-data="{ open: false, notificationOpen: false }"
    @keydown.escape.window="open = false; notificationOpen = false"
>

    {{-- DESKTOP SIDEBAR --}}

    <aside class="fs-sidebar">

        <a href="{{ route('dashboard') }}" class="fs-brand">

            <div class="fs-brand-mark">
                <img
                    src="{{ asset('images/feedsense-logo-white.png') }}"
                    alt="FeedSense logo"
                >
            </div>

            <div>
                <div class="fs-brand-name">FeedSense</div>
                <div class="fs-brand-caption">Aquaculture Management</div>
            </div>

        </a>

        <div class="fs-nav-label">Main Menu</div>

        <div class="fs-nav-list">

            @foreach ($navigationItems as $item)

                <a
                    href="{{ $item['url'] }}"
                    class="fs-nav-link {{ $item['active'] ? 'is-active' : '' }}"
                    @if($item['active']) aria-current="page" @endif
                >

                    <span class="fs-nav-icon">

                        @switch($item['icon'])

                            @case('dashboard')
                                <svg
                                    viewBox="0 0 24 24"
                                    width="20"
                                    height="20"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                                    <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                                    <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                                    <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                                </svg>
                                @break

                            @case('users')
                                <svg
                                    viewBox="0 0 24 24"
                                    width="20"
                                    height="20"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                                @break

                            @case('clipboard')
                                <svg
                                    viewBox="0 0 24 24"
                                    width="20"
                                    height="20"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <rect x="5" y="4" width="14" height="18" rx="2"/>
                                    <path d="M9 4.5V3h6v1.5M9 10h6M9 14h6M9 18h3"/>
                                </svg>
                                @break

                            @case('pond')
                                <svg
                                    viewBox="0 0 24 24"
                                    width="20"
                                    height="20"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M3 8c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                    <path d="M3 13c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                    <path d="M3 18c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                </svg>
                                @break

                            @case('sensors')
                                <svg
                                    viewBox="0 0 24 24"
                                    width="20"
                                    height="20"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M2 12h4l3-8 5 16 3-8h5"/>
                                </svg>
                                @break

                            @case('sliders')
                                <svg
                                    viewBox="0 0 24 24"
                                    width="20"
                                    height="20"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M2 14h4M10 8h4M18 16h4"/>
                                </svg>
                                @break

                            @case('alerts')
                                <svg
                                    viewBox="0 0 24 24"
                                    width="20"
                                    height="20"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                                </svg>
                                @break

                            @case('feeding')
                                <svg
                                    viewBox="0 0 24 24"
                                    width="20"
                                    height="20"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M4 3v7M7 3v7M4 7h3M5.5 10v11M15 3v18M15 3c3 2 4 5 4 8h-4"/>
                                </svg>
                                @break

                                @case('messages')
                                <svg
                                    viewBox="0 0 24 24"
                                    width="20"
                                    height="20"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.5 8.5 0 0 1-4-.99L3 21l1.99-5.5A8.5 8.5 0 1 1 21 11.5Z"/>
                                </svg>
                                @break

                        @endswitch

                    </span>

                    <span>{{ $item['label'] }}</span>

                </a>

            @endforeach

        </div>

        <div class="fs-sidebar-spacer"></div>

        {{-- SIDEBAR CONTROL CENTER --}}

        <div class="fs-sidebar-note">

            <div class="fs-sidebar-note-title">
                FeedSense Control Center
            </div>

            <div class="fs-sidebar-note-text">
                Monitor pond conditions and manage feeding operations from one place.
            </div>

        </div>

        {{-- SIDEBAR ACCOUNT --}}

        <div class="fs-sidebar-account">

            <div class="fs-avatar">
                @if ($profilePhotoUrl)
                    <img
                        src="{{ $profilePhotoUrl }}"
                        alt="{{ $user->name }} profile photo"
                    >
                @else
                    {{ $avatarInitial }}
                @endif
            </div>

            <div style="min-width:0; flex:1;">

                <div class="fs-account-name">
                    {{ $user->name }}
                </div>

                <div class="fs-account-role">
                    {{ $user->isAdmin() ? 'Administrator' : 'Farmer' }}
                </div>

            </div>

        </div>

    </aside>


    {{-- DESKTOP TOP UTILITY BAR --}}

    <div class="fs-topbar">

        <div>
            <div class="fs-topbar-eyebrow">
                FeedSense Workspace
            </div>

            <div class="fs-topbar-title">
                Aquaculture Management System
            </div>
        </div>

        <div class="fs-topbar-actions">

            {{-- FARMER SEARCH BAR --}}

            @if ($user->isFarmer())

                <form
                    action="{{ route('farmers.discover') }}"
                    method="GET"
                    class="fs-topbar-search"
                >

                    <label
                        for="farmer-search-topbar"
                        class="sr-only"
                    >
                        Search farmers
                    </label>

                    <svg
                        class="fs-search-icon"
                        xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    >
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>

                    <input
                        id="farmer-search-topbar"
                        type="search"
                        name="search"
                        maxlength="255"
                        value="{{ request()->routeIs('farmers.discover') ? request('search') : '' }}"
                        placeholder="Search farmers..."
                        autocomplete="off"
                    >

                    <button
                        type="submit"
                        aria-label="Search farmers"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="17"
                            height="17"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                        >
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>

                </form>

            @endif

            {{-- NOTIFICATION DROPDOWN --}}

            <div class="relative">

                <button
                    type="button"
                    class="fs-icon-button"
                    @click="notificationOpen = !notificationOpen"
                    @click.away="notificationOpen = false"
                    aria-label="Open notifications"
                    :aria-expanded="notificationOpen.toString()"
                >

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="19"
                        height="19"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                    </svg>

                    @if ($unreadNotifications > 0)
                        <span class="fs-notification-count">
                            {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                        </span>
                    @endif

                </button>

                {{-- NOTIFICATION PANEL --}}

                <div
                    x-cloak
                    x-show="notificationOpen"
                    x-transition.origin.top.right
                    class="fs-dropdown absolute right-0 mt-3 z-50"
                    style="width: 370px; max-width: calc(100vw - 2rem);"
                >

                    <div class="fs-dropdown-heading">

                        <div class="fs-dropdown-title">
                            Notifications
                        </div>

                        <div class="fs-dropdown-subtitle">
                            {{ $unreadNotifications }} unread
                        </div>

                    </div>

                    <div style="max-height: 330px; overflow-y: auto;">

                        @forelse ($recentNotifications as $notification)

                            @php
                                $data = $notification->data;
                                $severity = $data['severity'] ?? 'warning';
                            @endphp

                            <div class="fs-notification-item">

                                <div style="display:flex; align-items:flex-start; gap:10px;">

                                    <span
                                        style="width:8px;height:8px;flex:0 0 8px;margin-top:5px;border-radius:50%;background:{{ $severity === 'critical' ? '#DC4C4C' : '#D9A441' }};"
                                    ></span>

                                    <div style="min-width:0;flex:1;">

                                        <div style="color:#1D2B3A;font-size:12px;font-weight:650;line-height:1.45;">
                                            {{ $data['title'] ?? 'Pond Alert' }}
                                        </div>

                                        <div style="display:flex;align-items:center;gap:9px;margin-top:5px;">

                                            <span style="color:{{ $severity === 'critical' ? '#C43D3D' : '#A8791C' }};font-size:10px;font-weight:700;">
                                                {{ ucfirst($severity) }}
                                            </span>

                                            <span style="color:#91A0B0;font-size:10px;">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @empty

                            <div style="padding:28px 18px;text-align:center;color:#718399;font-size:12px;">
                                You're all caught up!
                            </div>

                        @endforelse

                    </div>

                    <div style="padding:12px 17px;border-top:1px solid #EDF2F7;text-align:center;">

                        <a
                            href="{{ route('notifications.index') }}"
                            class="fs-notification-link"
                        >
                            View All Notifications
                        </a>

                    </div>

                </div>

            </div>

            {{-- ACCOUNT DROPDOWN --}}

            <x-dropdown align="right" width="48">

                <x-slot name="trigger">

                    <button type="button" class="fs-user-trigger">

                        <span class="fs-avatar">

                            @if ($profilePhotoUrl)
                                <img
                                    src="{{ $profilePhotoUrl }}"
                                    alt="{{ $user->name }} profile photo"
                                >
                            @else
                                {{ $avatarInitial }}
                            @endif

                        </span>

                        <span style="text-align:left;min-width:0;">

                            <span class="fs-user-name" style="display:block;">
                                {{ $user->name }}
                            </span>

                            <span class="fs-user-role" style="display:block;">
                                {{ $user->isAdmin() ? 'Administrator' : 'Farmer' }}
                            </span>

                        </span>

                        <svg
                            width="14"
                            height="14"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                            style="color:#8394A6;flex:0 0 auto;"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.51a.75.75 0 0 1-1.09 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z"
                                clip-rule="evenodd"
                            />
                        </svg>

                    </button>

                </x-slot>

                <x-slot name="content">

                    <x-dropdown-link :href="$user->isFarmer() ? route('farmer-profile.edit') : route('profile.edit')">
                        Profile
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-dropdown-link
                            :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                        >
                            Log Out
                        </x-dropdown-link>
                    </form>

                </x-slot>

            </x-dropdown>

        </div>

    </div>


    {{-- MOBILE TOP BAR --}}

    <div class="fs-mobile-bar">

        <div class="fs-mobile-brand">

            <img
                src="{{ asset('images/feedsense-logo.webp') }}"
                alt="FeedSense logo"
            >

            <span>FeedSense</span>

        </div>

        <div class="fs-mobile-actions">

            {{-- MOBILE FARMER SEARCH --}}

            @if ($user->isFarmer())

                <form
                    action="{{ route('farmers.discover') }}"
                    method="GET"
                    class="fs-mobile-search"
                >

                    <label for="farmer-search-mobile" class="sr-only">
                        Search farmers
                    </label>

                    <input
                        id="farmer-search-mobile"
                        type="search"
                        name="search"
                        maxlength="255"
                        value="{{ request()->routeIs('farmers.discover') ? request('search') : '' }}"
                        placeholder="Search farmers..."
                        autocomplete="off"
                    >

                    <button
                        type="submit"
                        aria-label="Search farmers"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="17"
                            height="17"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                        >
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>

                </form>

            @endif

            {{-- MOBILE NOTIFICATIONS --}}

            <a
                href="{{ route('notifications.index') }}"
                class="fs-icon-button"
                aria-label="Notifications"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="19"
                    height="19"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                </svg>

                @if ($unreadNotifications > 0)
                    <span class="fs-notification-count">
                        {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                    </span>
                @endif

            </a>

            {{-- MOBILE MENU BUTTON --}}

            <button
                type="button"
                class="fs-icon-button"
                @click="open = true"
                aria-label="Open navigation menu"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                >
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

            </button>

        </div>

    </div>


    {{-- MOBILE SLIDE-OUT NAVIGATION --}}

    <div
        class="fs-mobile-drawer"
        x-cloak
        x-show="open"
        x-transition.opacity
    >

        <div
            class="fs-mobile-backdrop"
            @click="open = false"
        ></div>

        <aside
            class="fs-mobile-panel"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
        >

            {{-- MOBILE DRAWER BRANDING --}}

            <div style="display:flex;align-items:center;justify-content:space-between;padding:0 8px 21px;border-bottom:1px solid rgba(255,255,255,.11);">

                <a
                    href="{{ route('dashboard') }}"
                    class="fs-brand"
                    style="min-height:0;padding:0;border:0;text-decoration:none;"
                >

                    <div class="fs-brand-mark">

                        <img
                            src="{{ asset('images/feedsense-logo-white.png') }}"
                            alt="FeedSense logo"
                        >

                    </div>

                    <div>
                        <div class="fs-brand-name">FeedSense</div>
                        <div class="fs-brand-caption">Aquaculture Management</div>
                    </div>

                </a>

                <button
                    type="button"
                    class="fs-mobile-close"
                    @click="open = false"
                    aria-label="Close navigation menu"
                >
                    <svg
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>

            </div>

            <div class="fs-nav-label">
                Main Menu
            </div>

            <div class="fs-nav-list">

                @foreach ($navigationItems as $item)

                    <a
                        href="{{ $item['url'] }}"
                        class="fs-nav-link {{ $item['active'] ? 'is-active' : '' }}"
                        @if($item['active']) aria-current="page" @endif
                    >

                        <span class="fs-nav-icon">

                            @switch($item['icon'])

                                @case('dashboard')
                                    <svg
                                        viewBox="0 0 24 24"
                                        width="20"
                                        height="20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                                        <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                                        <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                                        <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                                    </svg>
                                    @break

                                @case('users')
                                    <svg
                                        viewBox="0 0 24 24"
                                        width="20"
                                        height="20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                    @break

                                @case('clipboard')
                                    <svg
                                        viewBox="0 0 24 24"
                                        width="20"
                                        height="20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <rect x="5" y="4" width="14" height="18" rx="2"/>
                                        <path d="M9 4.5V3h6v1.5M9 10h6M9 14h6M9 18h3"/>
                                    </svg>
                                    @break

                                @case('pond')
                                    <svg
                                        viewBox="0 0 24 24"
                                        width="20"
                                        height="20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M3 8c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                        <path d="M3 13c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                        <path d="M3 18c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                    </svg>
                                    @break

                                @case('sensors')
                                    <svg
                                        viewBox="0 0 24 24"
                                        width="20"
                                        height="20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M2 12h4l3-8 5 16 3-8h5"/>
                                    </svg>
                                    @break

                                @case('sliders')
                                    <svg
                                        viewBox="0 0 24 24"
                                        width="20"
                                        height="20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M2 14h4M10 8h4M18 16h4"/>
                                    </svg>
                                    @break

                                @case('alerts')
                                    <svg
                                        viewBox="0 0 24 24"
                                        width="20"
                                        height="20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                                    </svg>
                                    @break

                                @case('feeding')
                                    <svg
                                        viewBox="0 0 24 24"
                                        width="20"
                                        height="20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M4 3v7M7 3v7M4 7h3M5.5 10v11M15 3v18M15 3c3 2 4 5 4 8h-4"/>
                                    </svg>
                                    @break

                                    @case('messages')
                                    <svg
                                        viewBox="0 0 24 24"
                                        width="20"
                                        height="20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.5 8.5 0 0 1-4-.99L3 21l1.99-5.5A8.5 8.5 0 1 1 21 11.5Z"/>
                                    </svg>
                                    @break

                            @endswitch

                        </span>

                        <span>{{ $item['label'] }}</span>
                        @if (($item['unread'] ?? 0) > 0)
                        <span class="fs-nav-count">
                            {{ $item['unread'] > 99 ? '99+' : $item['unread'] }}
                        </span>
                    @endif

                    </a>

                @endforeach

            </div>

            <div class="fs-sidebar-spacer"></div>

            {{-- MOBILE ACCOUNT --}}

            <div class="fs-sidebar-account">

                <div class="fs-avatar">

                    @if ($profilePhotoUrl)
                        <img
                            src="{{ $profilePhotoUrl }}"
                            alt="{{ $user->name }} profile photo"
                        >
                    @else
                        {{ $avatarInitial }}
                    @endif

                </div>

                <div style="min-width:0;flex:1;">

                    <div class="fs-account-name">
                        {{ $user->name }}
                    </div>

                    <div class="fs-account-role">
                        {{ $user->isAdmin() ? 'Administrator' : 'Farmer' }}
                    </div>

                </div>

            </div>

            {{-- MOBILE PROFILE AND LOGOUT --}}

            <div style="padding:12px 8px 0;display:flex;gap:15px;">

                <a
                    href="{{ $user->isFarmer() ? route('farmer-profile.edit') : route('profile.edit') }}"
                    style="color:#C6D6E5;font-size:11px;text-decoration:none;"
                >
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        style="padding:0;border:0;color:#C6D6E5;background:transparent;font-size:11px;"
                    >
                        Log Out
                    </button>
                </form>

            </div>

        </aside>

    </div>

    {{-- FLOATING MESSENGER FOR FARMER ACCOUNTS --}}
@if ($user->isFarmer())
    @include('components.farmer-chat-widget')
@endif

</nav>
