@php
    $currentUser = auth()->user();
    $bootstrapData = null;
    $activeFeeder = null;
    $pairedFeeders = collect();
    if ($currentUser) {
        \App\Models\Feeder::ensureDefaultFeeder();
        $activeFeeder = $currentUser->resolveActiveFeeder();
        $pairedFeeders = $currentUser->feeders()->orderBy('feeder_user.id')->get();
        $bootstrapData = [
            'paired' => $pairedFeeders->isNotEmpty(),
            'active_feeder_id' => $activeFeeder?->id,
            'feeders' => $pairedFeeders->map(fn (\App\Models\Feeder $f) => \App\Http\Controllers\MobileFeederController::formatFeeder($f))->values(),
            'account' => [
                'name' => $currentUser->name,
                'email' => $currentUser->email,
                'preferred_portion_g' => (float) ($currentUser->preferred_portion_g ?: ($activeFeeder?->default_portion_g ?? 20.0)),
            ],
            'routes' => [
                'feeders' => route('mobile.feeders.index'),
                'discover' => route('mobile.feeders.discover'),
                'pair' => route('mobile.feeders.pair'),
                'select' => route('mobile.feeders.select'),
                'feederBase' => url('/mobile/feeders'),
                'account' => route('mobile.account.update'),
                'status' => route('mobile.device.status'),
                'history' => route('mobile.feed.index'),
                'feed' => route('mobile.feed.store'),
                'schedules' => route('mobile.schedules.index'),
                'notifications' => route('mobile.feed.notifications'),
                'notificationsReadAll' => route('mobile.feed.notifications.read-all'),
            ],
        ];
    }
    $authTab = session('mobile_auth_tab', old('_auth_tab', 'login'));
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F1F6FC">
    <link rel="manifest" href="{{ asset('mobile/manifest.webmanifest') }}">
    <title>FeedSense · Pond care</title>
    <link rel="icon" href="{{ asset('images/feedsense-logo-white.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('mobile/app.css') }}?v=18">
    @auth
        <script id="feedsense-bootstrap" type="application/json">@json($bootstrapData)</script>
        <script defer src="{{ asset('mobile/app.js') }}?v=18"></script>
    @endauth
</head>
@guest
<body>
<main class="phone-app">
    <header class="topbar" style="margin-bottom:14px;">
        <div class="greeting">
            <small class="eyebrow">FEEDSENSE MOBILE</small>
            <h1>Smart Fish Feeder</h1>
        </div>
    </header>

    <article class="panel" style="padding:20px;">
        @if ($errors->any())
            <div style="margin-bottom:14px;padding:10px 12px;border-radius:10px;background:#FEE2E2;color:#991B1B;font-size:13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <div id="mobile-login-view" {{ $authTab === 'register' ? 'hidden' : '' }}>
            <div style="margin-bottom:14px;">
                <h2 style="margin:0 0 4px;font-size:19px;">Sign In</h2>
                <p class="settings-description" style="margin:0;">Sign in with your FeedSense account to manage your pond feeders.</p>
            </div>

            <form id="mobile-login-form" class="stack-form" method="POST" action="{{ route('mobile.login') }}">
                @csrf
                <input type="hidden" name="_auth_tab" value="login">
                <div class="form-field">
                    <label for="mobile-login-email">Email Address</label>
                    <input id="mobile-login-email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email">
                </div>
                <div class="form-field">
                    <label for="mobile-login-password">Password</label>
                    <input id="mobile-login-password" name="password" type="password" placeholder="Enter your password" required autocomplete="current-password">
                </div>
                <button type="submit" class="primary-action">Sign In</button>
            </form>

            <div style="margin-top:16px;padding-top:14px;border-top:1px solid rgba(148,163,184,0.25);text-align:center;">
                <p class="settings-description" style="margin:0 0 8px;">Don't have an account yet?</p>
                <button type="button" id="show-register-btn" class="secondary-action no-top-margin" style="width:100%;">Create New Account</button>
            </div>
        </div>

        <div id="mobile-register-view" {{ $authTab !== 'register' ? 'hidden' : '' }}>
            <div style="margin-bottom:14px;">
                <h2 style="margin:0 0 4px;font-size:19px;">Create Account</h2>
                <p class="settings-description" style="margin:0;">Register a new FeedSense user account for the app and website.</p>
            </div>

            <form id="mobile-register-form" class="stack-form" method="POST" action="{{ route('mobile.register') }}">
                @csrf
                <input type="hidden" name="_auth_tab" value="register">
                <div class="form-field">
                    <label for="mobile-reg-name">Full Name</label>
                    <input id="mobile-reg-name" name="name" type="text" value="{{ old('name') }}" placeholder="Juan Dela Cruz" required autocomplete="name">
                </div>
                <div class="form-field">
                    <label for="mobile-reg-email">Email Address</label>
                    <input id="mobile-reg-email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email">
                </div>
                <div class="form-field">
                    <label for="mobile-reg-password">Password</label>
                    <input id="mobile-reg-password" name="password" type="password" minlength="8" placeholder="Min 8 chars, upper, lower &amp; number" required autocomplete="new-password">
                    <small style="display:block;margin-top:4px;font-size:11.5px;color:#64748B;">Must be at least 8 characters with uppercase, lowercase, and a number.</small>
                </div>
                <div class="form-field">
                    <label for="mobile-reg-password-confirm">Confirm Password</label>
                    <input id="mobile-reg-password-confirm" name="password_confirmation" type="password" minlength="8" placeholder="Re-enter password" required autocomplete="new-password">
                </div>
                <button type="submit" class="primary-action">Create Account</button>
            </form>

            <div style="margin-top:16px;padding-top:14px;border-top:1px solid rgba(148,163,184,0.25);text-align:center;">
                <p class="settings-description" style="margin:0 0 8px;">Already have an account?</p>
                <button type="button" id="show-login-btn" class="secondary-action no-top-margin" style="width:100%;">Back to Sign In</button>
            </div>
        </div>
    </article>
</main>
<script>
    const loginView = document.getElementById('mobile-login-view');
    const registerView = document.getElementById('mobile-register-view');
    document.getElementById('show-register-btn')?.addEventListener('click', () => {
        loginView.hidden = true;
        registerView.hidden = false;
    });
    document.getElementById('show-login-btn')?.addEventListener('click', () => {
        registerView.hidden = true;
        loginView.hidden = false;
    });
</script>
</body>
</html>
@else
<body data-device="{{ $activeFeeder?->device_id ?? config('services.feedsense.device_id') }}"
      data-status="{{ route('mobile.device.status') }}"
      data-history="{{ route('mobile.feed.index') }}"
      data-feed="{{ route('mobile.feed.store') }}"
      data-schedules="{{ route('mobile.schedules.index') }}"
      data-notifications="{{ route('mobile.feed.notifications') }}">
<main class="phone-app">
    <header class="topbar">
        <div class="greeting">
            <small class="eyebrow">POND OVERVIEW</small>
            <p id="time-greeting">Hello,</p>
            <h1 id="account-greeting-name">{{ ucfirst(Str::before($currentUser->name, '@')) }}</h1>
        </div>
        <div class="topbar-actions">
            <button type="button" id="bell-btn" class="bell-btn" aria-label="Notifications" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <span id="bell-badge" class="bell-badge" hidden>0</span>
            </button>
            <form class="signout" method="POST" action="{{ route('mobile.logout') }}">
                @csrf
                <button type="submit" class="logout-pill-btn">Logout</button>
            </form>
        </div>
    </header>
    <div id="bell-drawer" class="bell-drawer" hidden>
        <div class="bell-drawer-head">
            <strong>Notifications</strong>
            <button type="button" id="bell-close-btn" class="chip-button">Close</button>
        </div>
        <div id="bell-list" class="bell-list">
            <p class="empty-copy">No notifications yet.</p>
        </div>
    </div>
    <p id="toast" role="status" aria-live="polite"></p>

    <section class="screen active" data-screen="home">
        <div class="pond-heading">
            <div class="pond-heading-info">
                <small class="eyebrow">CONNECTED FEEDER</small>
                <h2 id="pond-nickname">{{ $activeFeeder ? ($activeFeeder->pivot?->nickname ?: $activeFeeder->name) : 'No feeder connected' }}</h2>
                <p id="feeder-subtitle">
                    ID: <code id="device-name">{{ $activeFeeder?->device_id ?? 'Not paired' }}</code>
                    · <span id="active-mode-pill">Cloud</span>
                </p>
            </div>
            <div id="connection" class="connection"><i></i><span>Connecting</span></div>
        </div>

        <div id="home-switcher-bar" class="switcher-bar" hidden>
            <label for="home-feeder-select">Active feeder</label>
            <select id="home-feeder-select"></select>
        </div>

        <article id="unpaired-banner" class="panel onboarding-card" {{ $pairedFeeders->isNotEmpty() ? 'hidden' : '' }}>
            <small class="eyebrow">STEP 1 · CONNECT FEEDER</small>
            <h3>Connect your FeedSense ESP32</h3>
            <p class="settings-description">Auto-detect an online ESP32 or enter its MAC Feeder ID (<code>feedsense-xxxxxx</code>), passcode (default: <code>123456</code>), and name your pond.</p>
            <div style="margin:10px 0;">
                <button type="button" id="home-discover-btn" class="secondary-action no-top-margin">Find Online Feeders (MAC Auto-Detect)</button>
                <div id="home-discovered-list" style="margin-top:8px;display:flex;flex-direction:column;gap:6px;"></div>
            </div>
            <form id="home-pair-form" class="stack-form" method="POST" action="{{ route('mobile.feeders.pair') }}">
                <div class="form-field">
                    <label for="home-pair-device">Feeder ID (MAC)</label>
                    <input id="home-pair-device" name="device_id" type="text" placeholder="e.g. feedsense-a1b2c3d4e5f6" maxlength="64" required
                           autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next">
                </div>
                <div class="form-field">
                    <label for="home-pair-passcode">Feeder Passcode</label>
                    <input id="home-pair-passcode" name="passcode" type="password" placeholder="Enter feeder passcode" minlength="4" maxlength="32" required
                           autocomplete="current-password" enterkeyhint="next">
                </div>
                <div class="form-field">
                    <label for="home-pair-nickname">Pond / Feeder Label <small>(optional)</small></label>
                    <input id="home-pair-nickname" name="nickname" type="text" placeholder="e.g. Tilapia Pond 1" maxlength="80" enterkeyhint="done">
                </div>
                <button type="submit" class="primary-action">Verify &amp; Connect Feeder</button>
            </form>
        </article>

        <article id="sleep-banner" class="sleep-banner" hidden>
            <div>
                <strong>Eco Sleep Mode Active</strong>
                <small>LEDs and idle servo power are off to save energy. Wake to feed.</small>
            </div>
            <button type="button" id="home-wake-btn">Wake now</button>
        </article>

        <section class="hero">
            <div class="hero-content">
                <small class="eyebrow">FEEDER CONTROL</small>
                <h2>Keep them<br>well fed.</h2>
                <p class="hero-description">Type any portion or adjust with − / +.</p>
                <label class="portion-label" for="portion-input">PORTION SIZE (1–500 G)</label>
                <div class="portion-control">
                    <button type="button" data-step="-5" aria-label="Decrease feed portion by 5 grams">−</button>
                    <div class="portion-input-wrap">
                        <input id="portion-input"
                               name="portion_g"
                               type="number"
                               inputmode="decimal"
                               min="1"
                               max="500"
                               step="1"
                               value="{{ (float) ($currentUser->preferred_portion_g ?: ($activeFeeder?->default_portion_g ?? 20)) }}"
                               aria-describedby="feed-duration-hint">
                        <span class="portion-unit">g</span>
                    </div>
                    <button type="button" data-step="5" aria-label="Increase feed portion by 5 grams">+</button>
                </div>
                <button type="button" id="feed-button"><span>Feed now</span><span aria-hidden="true">→</span></button>
                <small id="feed-duration-hint" class="feed-hint">Calibrated at 28.22 ms/g · ≈ 0.56 s gate open</small>
            </div>
            <div class="pond-art" aria-hidden="true">
                <svg viewBox="0 0 300 120" role="img">
                    <circle cx="235" cy="34" r="28" fill="#BAE2FA"/>
                    <path d="M0 66 Q42 54 82 68 T164 67 T246 67 T330 66 V130 H0Z" fill="#62B6E8" opacity=".45"/>
                    <path d="M0 71 Q42 59 82 73 T164 72 T246 72 T330 71" fill="none" stroke="#F1F6FC" stroke-width="2"/>
                    <g transform="translate(177 67)">
                        <path d="M17 13 C30 -1 52 -1 65 13 C52 27 30 27 17 13Z" fill="#2585C7"/>
                        <path d="M18 13 3 2 V24Z" fill="#2585C7"/>
                        <circle cx="55" cy="10" r="2" fill="#142D4A"/>
                        <path d="M33 4 Q40 13 33 22" fill="none" stroke="#BAE2FA" stroke-width="2"/>
                    </g>
                    <g transform="translate(88 89) scale(.62)">
                        <path d="M17 13 C30 -1 52 -1 65 13 C52 27 30 27 17 13Z" fill="#ee9a68"/>
                        <path d="M18 13 3 2 V24Z" fill="#ee9a68"/>
                        <circle cx="55" cy="10" r="2" fill="#142D4A"/>
                    </g>
                    <circle cx="266" cy="82" r="3" fill="#fff" opacity=".85"/>
                    <circle cx="257" cy="91" r="2" fill="#fff" opacity=".75"/>
                    <path d="M258 105 q5-9 10 0 q-5 6-10 0" fill="#E3EBF3"/>
                </svg>
            </div>
        </section>

        <section class="status-list" aria-label="Feeder status">
            <article class="status-card">
                <span class="status-icon aqua">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="7.5"/><circle cx="12" cy="12" r="3"/></svg>
                </span>
                <div><small>Feeder status</small><strong id="metric-status">Waiting for device</strong></div>
                <i id="status-dot"></i>
            </article>
            <article class="status-card">
                <span class="status-icon green">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 18a9 9 0 1 1 14 0Z"/><path d="M12 12l4-4"/></svg>
                </span>
                <div><small>Calibration rate</small><strong id="metric-calibration">{{ number_format((float) ($activeFeeder?->milliseconds_per_gram ?? 28.22), 2) }} <small>ms / g</small></strong></div>
                <em id="food-level">Dispenser</em>
            </article>
            <article class="status-card">
                <span class="status-icon gold">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/></svg>
                </span>
                <div><small>Next feeding</small><strong id="next-feed">No schedule</strong></div>
                <em>Upcoming</em>
            </article>
        </section>
    </section>

    <section class="screen" data-screen="schedule">
        <div class="page-heading"><small class="eyebrow">AUTOMATION</small><h2>Feeding schedule</h2><p>Choose exactly when your active feeder runs.</p></div>
        <article class="panel schedule-panel">
            <form id="schedule-form" class="schedule-form" method="POST" action="{{ route('mobile.schedules.index') }}">
                <label for="sched-name">Schedule name
                    <input id="sched-name" name="name" maxlength="80" placeholder="Morning feeding" required>
                </label>
                <div class="schedule-form-row">
                    <label for="sched-time">Time
                        <input id="sched-time" name="scheduled_time" type="time" required>
                    </label>
                    <label for="sched-portion">Portion (1–500 g)
                        <input id="sched-portion" name="portion_g" type="number" inputmode="decimal" min="1" max="500" step="1"
                               value="{{ (float) ($currentUser->preferred_portion_g ?: ($activeFeeder?->default_portion_g ?? 20)) }}" required>
                    </label>
                </div>
                <fieldset class="weekday-fieldset">
                    <legend>Repeat on <small>(leave blank for every day)</small></legend>
                    <div class="weekday-picks">
                        @foreach (['Monday' => 'M', 'Tuesday' => 'T', 'Wednesday' => 'W', 'Thursday' => 'T', 'Friday' => 'F', 'Saturday' => 'S', 'Sunday' => 'S'] as $day => $label)
                            <label><input type="checkbox" name="days_of_week[]" value="{{ $day }}"><span>{{ $label }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
                <button class="primary-action" type="submit">Add feeding time</button>
            </form>
            <div class="schedule-date"><span>Your feeding times</span><span id="planned-count" class="planned-count">Loading</span></div>
            <div id="schedule-list"><p class="loading">Loading schedules</p></div>
            <section class="reminder-box">
                <div><strong>Feeding reminders</strong><small>Show a reminder when a scheduled feed completes.</small></div>
                <button type="button" id="enable-reminders">Enable</button>
            </section>
            <div id="notification-list" class="notification-list" aria-live="polite"></div>
            <p class="info-note">Cloud schedules run via the server; Bluetooth schedules save onto your feeder and run automatically even after your phone disconnects. Schedules pause during Eco Sleep.</p>
        </article>
    </section>

    <section class="screen" data-screen="activity">
        <div class="page-heading"><small class="eyebrow">YOUR POND</small><h2>Feeding activity</h2><p>Recent feedings and device commands for your active feeder.</p></div>
        <article class="panel activity-panel">
            <div class="activity-title"><h3>Recent activity</h3><span class="activity-mark">↗</span></div>
            <search>
                <div class="activity-filters">
                    <label for="filter-result">Result
                        <select id="filter-result"><option value="">Any result</option><option value="completed">Completed</option><option value="started">In progress</option><option value="queued">Sent</option><option value="failed">Failed</option></select>
                    </label>
                    <label for="filter-source">Type
                        <select id="filter-source"><option value="">All feedings</option><option value="manual">Manual</option><option value="scheduled">Scheduled</option></select>
                    </label>
                    <label for="filter-from">From<input id="filter-from" type="date"></label>
                    <label for="filter-to">To<input id="filter-to" type="date"></label>
                    <button type="button" id="apply-filters">Apply filters</button>
                </div>
            </search>
            <div id="history-list"><p class="loading">Loading recent feedings…</p></div>
            <button type="button" id="load-more" class="secondary-action" hidden>Load older activity</button>
        </article>
    </section>

    <section class="screen" data-screen="settings">
        <div class="page-heading"><small class="eyebrow">EASY SETUP</small><h2>Settings</h2><p>Choose a section below to manage your pond, Wi-Fi, battery saver, or account.</p></div>

        <nav id="settings-quick-nav" class="settings-quick-nav" aria-label="Settings sections">
            <button type="button" class="settings-nav-pill active" data-settings-group="pond">My Pond</button>
            <button type="button" class="settings-nav-pill" data-settings-group="wifi">Wi-Fi &amp; Mode</button>
            <button type="button" class="settings-nav-pill" data-settings-group="sleep">Battery &amp; Portions</button>
            <button type="button" class="settings-nav-pill" data-settings-group="account">Account</button>
        </nav>

        <!-- GROUP 1: MY POND & FEEDER -->
        <div class="settings-group active" data-settings-panel="pond">
            <article class="panel settings-panel" id="feeder-access-panel">
                <h3>My Pond &amp; Feeder</h3>
                <p class="settings-description">Choose which pond to control, rename it, or set your usual feed amount.</p>

                <div id="paired-feeder-controls" {{ $pairedFeeders->isEmpty() ? 'hidden' : '' }}>
                    <div class="form-field">
                        <label for="settings-feeder-select">Selected Pond</label>
                        <select id="settings-feeder-select"></select>
                    </div>
                    <div class="feeder-id-badge">
                        <div style="min-width:0;">
                            <small>Feeder Device ID</small>
                            <strong id="settings-device-id" style="word-break:break-all;">{{ $activeFeeder?->device_id ?? '—' }}</strong>
                        </div>
                        <button type="button" id="identify-feeder-btn" class="chip-button">Blink Light</button>
                    </div>

                    <form id="feeder-prefs-form" class="stack-form compact-top">
                        <div class="schedule-form-row">
                            <div class="form-field">
                                <label for="feeder-nickname-input">Pond Name</label>
                                <input id="feeder-nickname-input" name="nickname" type="text" maxlength="80" required>
                            </div>
                            <div class="form-field">
                                <label for="feeder-default-portion">Usual Feed (grams)</label>
                                <input id="feeder-default-portion" name="default_portion_g" type="number" inputmode="decimal" min="1" max="500" step="1" required>
                            </div>
                        </div>
                        <div class="button-row">
                            <button type="submit" class="primary-action">Save Pond Settings</button>
                            <button type="button" id="unpair-feeder-btn" class="danger-outline-action">Remove</button>
                        </div>
                    </form>
                </div>

                <details class="pair-details" {{ $pairedFeeders->isEmpty() ? 'open' : '' }}>
                    <summary>+ Add Another Pond / Feeder</summary>
                    <div style="margin:10px 0;">
                        <button type="button" id="discover-feeders-btn" class="secondary-action no-top-margin">Find Online Feeders Nearby</button>
                        <div id="discovered-feeders-list" style="margin-top:8px;display:flex;flex-direction:column;gap:6px;"></div>
                        <p class="info-note" style="margin-top:6px;">New feeders start with passcode <code>123456</code>. Turn on the new feeder so it appears above, or enter its Feeder ID below.</p>
                    </div>
                    <form id="settings-pair-form" class="stack-form compact-top" method="POST" action="{{ route('mobile.feeders.pair') }}">
                        <div class="form-field">
                            <label for="pair-device-id">Feeder ID</label>
                            <input id="pair-device-id" name="device_id" type="text" placeholder="e.g. feedsense-4cc382e61ae8" maxlength="64" required
                                   autocorrect="off" autocapitalize="none" spellcheck="false">
                        </div>
                        <div class="form-field">
                            <label for="pair-passcode">Feeder Passcode (default: 123456)</label>
                            <input id="pair-passcode" name="passcode" type="password" placeholder="123456" minlength="4" maxlength="32" required
                                   autocomplete="current-password">
                        </div>
                        <div class="form-field">
                            <label for="pair-nickname">Pond Name <small>(e.g. Tilapia Pond 2)</small></label>
                            <input id="pair-nickname" name="nickname" type="text" placeholder="e.g. Nursery Pond 2" maxlength="80">
                        </div>
                        <button type="submit" class="primary-action">Connect Pond Feeder</button>
                    </form>
                </details>
            </article>
        </div>

        <!-- GROUP 2: CONNECTION & WI-FI -->
        <div class="settings-group" data-settings-panel="wifi" hidden>
            <article class="panel settings-panel" id="mode-settings-panel">
                <h3>How to Control Your Feeder</h3>
                <p class="settings-description">Use <strong>Internet (Cloud)</strong> when you are away from the pond, or <strong>Bluetooth</strong> when you are standing next to the feeder.</p>
                <div class="mode-options" role="group" aria-label="Connection mode">
                    <button type="button" class="mode-option" data-mode="cloud"><strong>Internet (Cloud)</strong><small>Control from anywhere</small></button>
                    <button type="button" class="mode-option" data-mode="bluetooth"><strong>Bluetooth</strong><small>Direct nearby control</small></button>
                </div>
                <div class="mode-status"><span id="mode-status-dot"></span><span id="mode-status-text">Cloud mode selected</span></div>
                <div id="ble-passcode-box" class="form-field compact-bottom" hidden>
                    <label for="ble-passcode-input">Feeder Passcode <small>(default: 123456)</small></label>
                    <input id="ble-passcode-input" type="password" placeholder="Enter feeder passcode" minlength="4" maxlength="32" autocomplete="current-password">
                </div>
                <button type="button" id="ble-connect" class="primary-action">Connect via Bluetooth</button>
                <p id="ble-help" class="info-note">Bluetooth works when standing near the feeder.</p>
            </article>

            <article class="panel settings-panel" id="wifi-settings-panel">
                <h3>Change Feeder Wi-Fi</h3>
                <p class="settings-description">Connect your feeder to a local Wi-Fi network. Current Wi-Fi: <strong id="feeder-current-wifi">{{ $activeFeeder ? 'Checking...' : 'Not paired' }}</strong></p>
                <button type="button" id="wifi-scan-btn" class="secondary-action no-top-margin" style="margin-bottom:10px;">Scan Nearby Wi-Fi</button>
                <form id="wifi-setup-form" class="stack-form">
                    <div class="form-field">
                        <label for="wifi-ssid-select">Choose Wi-Fi Network</label>
                        <select id="wifi-ssid-select">
                            <option value="">Tap "Scan Nearby Wi-Fi" first...</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="wifi-ssid-input">Or Type Wi-Fi Name</label>
                        <input id="wifi-ssid-input" type="text" placeholder="Wi-Fi name (SSID)" maxlength="64" autocomplete="off">
                    </div>
                    <div class="form-field">
                        <label for="wifi-password-input">Wi-Fi Password</label>
                        <input id="wifi-password-input" type="password" placeholder="Leave blank if no password" maxlength="64" autocomplete="off">
                    </div>
                    <button type="submit" id="wifi-save-btn" class="primary-action">Save &amp; Connect Wi-Fi</button>
                </form>
            </article>
        </div>

        <!-- GROUP 3: BATTERY SAVER & PORTIONS -->
        <div class="settings-group" data-settings-panel="sleep" hidden>
            <article class="panel settings-panel" id="sleep-settings-panel">
                <h3>Battery Saver (Sleep Mode)</h3>
                <p class="settings-description">Saves battery when you are not feeding. Wakes up automatically when you tap Wake or press the feeder button.</p>
                <div class="setting-row no-top-border">
                    <div>
                        <strong>Sleep mode now</strong>
                        <small id="sleep-state-caption">Feeder is currently awake</small>
                    </div>
                    <label class="switch">
                        <input id="sleep-mode-toggle" type="checkbox" aria-label="Toggle Eco Sleep mode">
                        <span></span>
                    </label>
                </div>

                <form id="night-sleep-form" class="stack-form compact-top">
                    <div class="setting-row">
                        <div>
                            <strong>Auto Night Sleep</strong>
                            <small>Rest overnight and wake up in the morning</small>
                        </div>
                        <label class="switch">
                            <input id="night-sleep-enabled" name="night_sleep_enabled" type="checkbox" aria-label="Enable automatic night sleep">
                            <span></span>
                        </label>
                    </div>
                    <div class="schedule-form-row">
                        <div class="form-field">
                            <label for="night-sleep-start">Sleep at</label>
                            <input id="night-sleep-start" name="night_sleep_start" type="time" value="19:00" required>
                        </div>
                        <div class="form-field">
                            <label for="night-sleep-end">Wake at</label>
                            <input id="night-sleep-end" name="night_sleep_end" type="time" value="06:00" required>
                        </div>
                    </div>
                    <button type="submit" class="secondary-action no-top-margin">Save Night Schedule</button>
                </form>
            </article>

            <article class="panel settings-panel" id="calibration-panel">
                <details class="pair-details">
                    <summary>Adjust Portion Accuracy (Optional)</summary>
                    <p class="settings-description" style="margin-top:8px;">Current speed: <strong id="settings-cal-rate">28.22 ms/g</strong>. Only change this if you switch to much larger or smaller fish pellets.</p>

                    <div class="calibration-step">
                        <div class="schedule-form-row">
                            <div class="form-field">
                                <label for="cal-target-grams">Test target (g)</label>
                                <input id="cal-target-grams" type="number" inputmode="decimal" min="1" max="500" step="1" value="20">
                            </div>
                            <div class="form-field align-end">
                                <button type="button" id="cal-run-test-btn" class="secondary-action no-top-margin">1. Run Test Dose</button>
                            </div>
                        </div>
                    </div>

                    <form id="calibration-save-form" class="stack-form compact-top">
                        <div class="schedule-form-row">
                            <div class="form-field">
                                <label for="cal-duration-ms">Open time (ms)</label>
                                <input id="cal-duration-ms" name="test_duration_ms" type="number" inputmode="numeric" min="100" max="60000" step="1" value="564" required>
                            </div>
                            <div class="form-field">
                                <label for="cal-actual-grams">Weighed pellets (g)</label>
                                <input id="cal-actual-grams" name="actual_grams" type="number" inputmode="decimal" min="0.5" max="2000" step="0.1" placeholder="e.g. 20.0" required>
                            </div>
                        </div>
                        <button type="submit" class="primary-action">2. Save Accuracy</button>
                    </form>
                </details>
            </article>
        </div>

        <!-- GROUP 4: SECURITY & ACCOUNT -->
        <div class="settings-group" data-settings-panel="account" hidden>
            <article class="panel settings-panel" id="feeder-passcode-panel">
                <details class="pair-details">
                    <summary>Change Feeder PIN / Passcode</summary>
                    <p class="settings-description" style="margin-top:8px;">Default passcode is <code>123456</code>. Hold the feeder button for 10 seconds to reset it back to <code>123456</code>.</p>
                    <form id="feeder-passcode-form" class="stack-form compact-top">
                        <div class="form-field">
                            <label for="feeder-current-pass">Current Passcode</label>
                            <input id="feeder-current-pass" name="current_passcode" type="password" minlength="4" maxlength="32" required autocomplete="current-password">
                        </div>
                        <div class="schedule-form-row">
                            <div class="form-field">
                                <label for="feeder-new-pass">New Passcode</label>
                                <input id="feeder-new-pass" name="new_passcode" type="password" minlength="4" maxlength="32" placeholder="4–32 chars" required autocomplete="new-password">
                            </div>
                            <div class="form-field">
                                <label for="feeder-confirm-pass">Confirm Passcode</label>
                                <input id="feeder-confirm-pass" name="new_passcode_confirmation" type="password" minlength="4" maxlength="32" required autocomplete="new-password">
                            </div>
                        </div>
                        <button type="submit" class="primary-action">Update Feeder Passcode</button>
                    </form>
                </details>
            </article>

            <article class="panel settings-panel" id="account-security-panel">
                <h3>Your Account</h3>
                <p class="settings-description">Update your name, email, or login password.</p>
                <form id="account-credentials-form" class="stack-form">
                    <div class="form-field">
                        <label for="account-name">Your Name</label>
                        <input id="account-name" name="name" type="text" maxlength="120" value="{{ $currentUser->name }}" required autocomplete="name">
                    </div>
                    <div class="form-field">
                        <label for="account-email">Email Address</label>
                        <input id="account-email" name="email" type="email" maxlength="255" value="{{ $currentUser->email }}" required autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false">
                    </div>
                    <div class="form-field">
                        <label for="account-current-password">Current Password <small>(only if changing password)</small></label>
                        <input id="account-current-password" name="current_password" type="password" autocomplete="current-password">
                    </div>
                    <div class="schedule-form-row">
                        <div class="form-field">
                            <label for="account-new-password">New Password</label>
                            <input id="account-new-password" name="new_password" type="password" minlength="8" placeholder="Min 8 chars, A-z, 0-9" autocomplete="new-password">
                        </div>
                        <div class="form-field">
                            <label for="account-confirm-password">Confirm New</label>
                            <input id="account-confirm-password" name="new_password_confirmation" type="password" minlength="8" autocomplete="new-password">
                        </div>
                    </div>
                    <button type="submit" class="primary-action">Save Account</button>
                </form>
            </article>

            <article class="panel settings-panel appearance-panel">
                <div class="setting-row no-top-border">
                    <div><strong>Dark mode</strong><small>Easier on the eyes at night.</small></div>
                    <label class="switch"><input id="dark-mode-toggle" type="checkbox" aria-label="Enable dark mode"><span></span></label>
                </div>
                <form method="POST" action="{{ route('mobile.logout') }}" style="margin-top:12px;">
                    @csrf
                    <button type="submit" class="danger-outline-action" style="width:100%;">Log Out</button>
                </form>
            </article>
        </div>
    </section>

    <nav class="tab-bar" aria-label="Main navigation">
        <button type="button" class="tab active" data-view="home" aria-current="page">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 10 8-6 8 6v9H5v-9"/><path d="M9 19v-6h6v6"/></svg><span>Home</span>
        </button>
        <button type="button" class="tab" data-view="schedule">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/></svg><span>Schedule</span>
        </button>
        <button type="button" class="tab" data-view="activity">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5h14v14H5z"/><path d="M8 9h8M8 12h8M8 15h5"/></svg><span>Activity</span>
        </button>
        <button type="button" class="tab" data-view="settings">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.2.9-1.2 2.1-1.4-.6a7.7 7.7 0 0 1-1.5.9l-.2 1.5h-2.4l-.2-1.5a7.7 7.7 0 0 1-1.5-.9l-1.4.6-1.2-2.1 1.2-.9a7 7 0 0 1 0-1.8l-1.2-.9 1.2-2.1 1.4.6a7.7 7.7 0 0 1 1.5-.9l.2-1.5h2.4l.2 1.5a7.7 7.7 0 0 1 1.5.9l1.4-.6 1.2 2.1-1.2.9a7 7 0 0 1 0 1.7Z"/></svg><span>Settings</span>
        </button>
    </nav>
</main>
</body>
@endauth
</html>
