<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f5faf7">
    <link rel="manifest" href="{{ asset('mobile/manifest.webmanifest') }}">
    <title>FeedSense · Pond care</title>
    <link rel="icon" href="{{ asset('images/feedsense-logo-white.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('mobile/app.css') }}?v=8">
    <script defer src="{{ asset('mobile/app.js') }}?v=9"></script>
</head>
<body data-device="{{ config('services.feedsense.device_id') }}"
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
            <h1>{{ ucfirst(Str::before(auth()->user()->name, '@')) }}</h1>
        </div>
        <form class="signout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" aria-label="Sign out">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</button>
        </form>
    </header>
    <p id="toast" role="status" aria-live="polite"></p>

    <section class="screen active" data-screen="home">
        <div class="pond-heading">
            <div><small class="eyebrow">YOUR POND</small><h2>Tilapia pond</h2><p>Feeder <span id="device-name"></span></p></div>
            <div id="connection" class="connection"><i></i><span>Connecting</span></div>
        </div>

        <section class="hero">
            <div class="hero-content">
                <small class="eyebrow">FEEDER CONTROL</small>
                <h2>Keep them<br>well fed.</h2>
                <p class="hero-description">Give your pond a little care<br>whenever it needs it.</p>
                <span class="portion-label">PORTION SIZE</span>
                <div class="portion-control">
                    <button type="button" data-step="-1" aria-label="Decrease feed portion">−</button>
                    <strong><span id="portion-value">25</span><small> g</small></strong>
                    <button type="button" data-step="1" aria-label="Increase feed portion">+</button>
                </div>
                <button type="button" id="feed-button"><span>Feed now</span><span aria-hidden="true">→</span></button>
                <small class="feed-hint">One tap sends one feeding</small>
            </div>
            <div class="pond-art" aria-hidden="true">
                <svg viewBox="0 0 300 120" role="img">
                    <circle cx="235" cy="34" r="28" fill="#f5dfac"/>
                    <path d="M0 66 Q42 54 82 68 T164 67 T246 67 T330 66 V130 H0Z" fill="#93cfca"/>
                    <path d="M0 71 Q42 59 82 73 T164 72 T246 72 T330 71" fill="none" stroke="#f1fff7" stroke-width="2"/>
                    <g transform="translate(177 67)">
                        <path d="M17 13 C30 -1 52 -1 65 13 C52 27 30 27 17 13Z" fill="#ee9a68"/>
                        <path d="M18 13 3 2 V24Z" fill="#ee9a68"/>
                        <circle cx="55" cy="10" r="2" fill="#16485a"/>
                        <path d="M33 4 Q40 13 33 22" fill="none" stroke="#ffd6b7" stroke-width="2"/>
                    </g>
                    <g transform="translate(88 89) scale(.62)">
                        <path d="M17 13 C30 -1 52 -1 65 13 C52 27 30 27 17 13Z" fill="#f3c880"/>
                        <path d="M18 13 3 2 V24Z" fill="#f3c880"/>
                        <circle cx="55" cy="10" r="2" fill="#16485a"/>
                    </g>
                    <circle cx="266" cy="82" r="3" fill="#fff" opacity=".8"/>
                    <circle cx="257" cy="91" r="2" fill="#fff" opacity=".7"/>
                    <path d="M258 105 q5-9 10 0 q-5 6-10 0" fill="#f8f4df"/>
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
                <div><small>Food remaining</small><strong id="food-level">— <small>device data</small></strong></div>
                <em>Hopper</em>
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
        <div class="page-heading"><small class="eyebrow">AUTOMATION</small><h2>Feeding schedule</h2><p>Choose exactly when your feeder runs.</p></div>
        <article class="panel schedule-panel">
            <form id="schedule-form" class="schedule-form">
                <label>Schedule name<input name="name" maxlength="80" placeholder="Morning feeding" required></label>
                <div class="schedule-form-row">
                    <label>Time<input name="scheduled_time" type="time" required></label>
                    <label>Portion (g)<input name="portion_g" type="number" min="1" max="200" step="1" value="25" required></label>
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
            <p class="info-note">Scheduled feedings run while the FeedSense server and MQTT worker are on. Results are saved here.</p>
        </article>
    </section>
    <section class="screen" data-screen="activity">
        <div class="page-heading"><small class="eyebrow">YOUR POND</small><h2>Feeding activity</h2><p>Recent feedings and device commands.</p></div>
        <article class="panel activity-panel">
            <div class="activity-title"><h3>Recent activity</h3><span class="activity-mark">↗</span></div>
            <div class="activity-filters">
                <label>Result<select id="filter-result"><option value="">Any result</option><option value="completed">Completed</option><option value="started">In progress</option><option value="queued">Sent</option><option value="failed">Failed</option></select></label>
                <label>Type<select id="filter-source"><option value="">All feedings</option><option value="manual">Manual</option><option value="scheduled">Scheduled</option></select></label>
                <label>From<input id="filter-from" type="date"></label>
                <label>To<input id="filter-to" type="date"></label>
                <button type="button" id="apply-filters">Apply filters</button>
            </div>
            <div id="history-list"><p class="loading">Loading recent feedings…</p></div>
            <button type="button" id="load-more" class="secondary-action" hidden>Load older activity</button>
        </article>
    </section>

    <section class="screen" data-screen="settings">
        <div class="page-heading"><small class="eyebrow">PREFERENCES</small><h2>Settings</h2><p>Choose how this phone connects to your feeder.</p></div>
        <article class="panel settings-panel">
            <h3>Connection mode</h3>
            <p class="settings-description">Cloud works from anywhere while your server and feeder are online. Bluetooth works nearby without the server.</p>
            <div class="mode-options" role="group" aria-label="Connection mode">
                <button type="button" class="mode-option" data-mode="cloud"><strong>Cloud</strong><small>MQTT through FeedSense</small></button>
                <button type="button" class="mode-option" data-mode="bluetooth"><strong>Bluetooth</strong><small>Direct nearby connection</small></button>
            </div>
            <div class="mode-status"><span id="mode-status-dot"></span><span id="mode-status-text">Cloud mode selected</span></div>
            <button type="button" id="ble-connect" class="primary-action">Connect to feeder</button>
            <p id="ble-help" class="info-note">Bluetooth control needs the Android APK and compatible ESP32 firmware. Schedules and activity history are cloud features.</p>
        </article>
        <article class="panel settings-panel appearance-panel">
            <h3>Appearance</h3>
            <div class="setting-row"><div><strong>Dark mode</strong><small>Use a darker screen in low light.</small></div><label class="switch"><input id="dark-mode-toggle" type="checkbox" aria-label="Enable dark mode"><span></span></label></div>
        </article>
        <article class="panel settings-panel app-download-panel">
            <h3>Android app</h3>
            <p class="settings-description">Install FeedSense on your Android phone.</p>
            <a class="download-action" href="{{ asset('FeedSense.apk') }}" download>Download APK</a>
        </article>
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
</html>
