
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

        .farmer-dashboard {
            min-height: 100vh;
            padding: 32px 30px 55px;
            background: var(--fs-bg);
            color: var(--fs-text);
        }

        .farmer-container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
        }

        /* ==========================================
           WELCOME HEADER
        =========================================== */

        .farmer-welcome {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .farmer-eyebrow {
            color: var(--fs-primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .farmer-title {
            margin-top: 7px;
            color: var(--fs-ocean);
            font-size: clamp(25px,3vw,31px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.7px;
        }

        .farmer-subtitle {
            margin-top: 8px;
            color: var(--fs-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .farmer-refresh {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 14px;
            border: 1px solid var(--fs-border);
            border-radius: 10px;
            background: #FFFFFF;
            color: #687D91;
            font-size: 11px;
            box-shadow: var(--fs-shadow);
        }

        .farmer-refresh-dot {
            width: 8px;
            height: 8px;
            flex: 0 0 8px;
            border-radius: 50%;
            background: #27A477;
        }


        /* ==========================================
           SECTION HEADINGS
        =========================================== */

        .farmer-section {
            margin-top: 30px;
        }

        .farmer-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .farmer-section-title {
            color: var(--fs-ocean);
            font-size: 15px;
            font-weight: 800;
        }

        .farmer-section-caption {
            margin-top: 4px;
            color: var(--fs-muted);
            font-size: 11px;
            line-height: 1.6;
        }


        /* ==========================================
           MAIN STATISTICS
        =========================================== */

        .farmer-stat-grid {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 16px;
        }

        .farmer-stat-card {
            display: flex;
            min-width: 0;
            align-items: flex-start;
            gap: 15px;
            padding: 21px;
            overflow: hidden;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #FFFFFF;
            box-shadow: var(--fs-shadow);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .farmer-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 23px rgba(20,45,74,.075);
        }

        .farmer-stat-icon {
            display: flex;
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #EAF4FC;
            color: var(--fs-primary);
        }

        .farmer-stat-icon svg {
            width: 21px;
            height: 21px;
        }

        .farmer-stat-icon.green {
            background: #E9F7F0;
            color: #16845B;
        }

        .farmer-stat-icon.orange {
            background: #FFF4E4;
            color: #C77A25;
        }

        .farmer-stat-icon.red {
            background: #FDEBEC;
            color: #D6535B;
        }

        .farmer-stat-content {
            min-width: 0;
        }

        .farmer-stat-label {
            color: var(--fs-muted);
            font-size: 11px;
            font-weight: 650;
        }

        .farmer-stat-value {
            margin-top: 7px;
            color: var(--fs-ocean);
            font-size: 28px;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -.7px;
        }

        .farmer-stat-note {
            margin-top: 5px;
            color: #93A1AF;
            font-size: 10px;
        }


        /* ==========================================
           OVERVIEW PANELS
        =========================================== */

        .farmer-overview-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 17px;
        }

        .farmer-overview-card {
            padding: 21px 23px;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #FFFFFF;
            box-shadow: var(--fs-shadow);
        }

        .farmer-overview-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 16px;
            border-bottom: 1px solid #EDF2F7;
        }

        .farmer-overview-heading-icon {
            display: flex;
            width: 35px;
            height: 35px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #EAF4FC;
            color: var(--fs-primary);
        }

        .farmer-overview-heading-icon svg {
            width: 18px;
            height: 18px;
        }

        .farmer-overview-heading h3 {
            color: var(--fs-ocean);
            font-size: 13px;
            font-weight: 800;
        }

        .farmer-overview-heading p {
            margin-top: 3px;
            color: var(--fs-muted);
            font-size: 10px;
        }

        .farmer-overview-rows {
            display: flex;
            flex-direction: column;
        }

        .farmer-overview-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #F0F3F7;
        }

        .farmer-overview-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .farmer-overview-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #566A7E;
            font-size: 12px;
        }

        .farmer-overview-number {
            color: var(--fs-ocean);
            font-size: 14px;
            font-weight: 800;
        }

        .farmer-overview-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--fs-primary);
        }

        .farmer-overview-dot.green {
            background: #27A477;
        }

        .farmer-overview-dot.orange {
            background: #D69B42;
        }

        .farmer-overview-dot.red {
            background: #D9535D;
        }

        .farmer-overview-dot.purple {
            background: #8068BC;
        }


        /* ==========================================
           DATA PANELS
        =========================================== */

        .farmer-panel {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #FFFFFF;
            box-shadow: var(--fs-shadow);
        }

        .farmer-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 13px;
            padding: 19px 21px;
            border-bottom: 1px solid var(--fs-border);
        }

        .farmer-panel-title {
            color: var(--fs-ocean);
            font-size: 14px;
            font-weight: 800;
        }

        .farmer-panel-description {
            margin-top: 5px;
            color: var(--fs-muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .farmer-panel-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 12px;
            border: 1px solid #D8E9F6;
            border-radius: 9px;
            background: #F3F9FE;
            color: var(--fs-primary);
            font-size: 11px;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
            transition: all .18s ease;
        }

        .farmer-panel-link:hover {
            border-color: #B9DDF4;
            background: #E7F3FC;
            color: var(--fs-ocean);
            text-decoration: none;
        }

        .farmer-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .farmer-table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
            text-align: left;
        }

        .farmer-table th {
            padding: 13px 18px;
            background: #F7FAFD;
            color: #7B8DA0;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .08em;
            white-space: nowrap;
        }

        .farmer-table td {
            padding: 15px 18px;
            border-top: 1px solid #EDF2F7;
            color: #526579;
            font-size: 11px;
            line-height: 1.5;
            vertical-align: middle;
        }

        .farmer-table tbody tr {
            transition: background .15s ease;
        }

        .farmer-table tbody tr:hover {
            background: #F8FBFE;
        }

        .farmer-table-primary {
            color: var(--fs-ocean) !important;
            font-weight: 750;
        }

        .farmer-table-muted {
            color: #8999A9 !important;
        }


        /* ==========================================
           STATUS BADGES
        =========================================== */

        .farmer-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .farmer-status-active {
            background: #E8F7EF;
            color: #187750;
        }

        .farmer-status-inactive {
            background: #EEF2F6;
            color: #657789;
        }

        .farmer-status-maintenance {
            background: #FFF3DF;
            color: #98621A;
        }

        .farmer-status-warning {
            background: #FFF3DF;
            color: #98621A;
        }

        .farmer-status-critical {
            background: #FDEBEC;
            color: #B93845;
        }


        /* ==========================================
           RECENT ALERTS
        =========================================== */

        .farmer-alert-list {
            display: flex;
            flex-direction: column;
        }

        .farmer-alert-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 19px;
            border-bottom: 1px solid #EDF2F7;
            transition: background .15s ease;
        }

        .farmer-alert-item:last-child {
            border-bottom: 0;
        }

        .farmer-alert-item:hover {
            background: #F8FBFE;
        }

        .farmer-alert-indicator {
            width: 9px;
            height: 9px;
            flex: 0 0 9px;
            margin-top: 5px;
            border-radius: 50%;
        }

        .farmer-alert-indicator.critical {
            background: #D9535D;
            box-shadow: 0 0 0 4px #FDEBEC;
        }

        .farmer-alert-indicator.warning {
            background: #D69B42;
            box-shadow: 0 0 0 4px #FFF4E4;
        }

        .farmer-alert-content {
            min-width: 0;
            flex: 1;
        }

        .farmer-alert-title {
            color: var(--fs-ocean);
            font-size: 11px;
            font-weight: 750;
            line-height: 1.55;
        }

        .farmer-alert-description {
            margin-top: 4px;
            color: #718399;
            font-size: 10px;
            line-height: 1.7;
        }

        .farmer-alert-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 8px;
        }

        .farmer-alert-time {
            margin-top: 5px;
            color: #9AA8B6;
            font-size: 9px;
        }

        .farmer-alert-state {
            color: #718399;
            font-size: 9px;
            font-weight: 650;
        }


        /* ==========================================
           EMPTY STATES
        =========================================== */

        .farmer-empty {
            padding: 30px 20px;
            color: #95A3B1;
            font-size: 12px;
            line-height: 1.7;
            text-align: center;
        }

        .farmer-empty a {
            color: var(--fs-primary);
            font-weight: 750;
            text-decoration: none;
        }

        .farmer-empty a:hover {
            text-decoration: underline;
        }


        /* ==========================================
           RESPONSIVE DESIGN
        =========================================== */

        @media (max-width: 1150px) {
            .farmer-stat-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }
        }

        @media (max-width: 900px) {
            .farmer-overview-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .farmer-dashboard {
                padding: 24px 15px 40px;
            }

            .farmer-welcome {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 22px;
            }

            .farmer-refresh {
                max-width: 100%;
            }

            .farmer-section {
                margin-top: 24px;
            }

            .farmer-stat-card {
                padding: 16px;
                gap: 11px;
            }

            .farmer-stat-icon {
                width: 37px;
                height: 37px;
                flex-basis: 37px;
            }

            .farmer-stat-value {
                font-size: 25px;
            }

            .farmer-panel-header {
                align-items: flex-start;
                padding: 16px;
            }

            .farmer-panel-link {
                padding: 8px 10px;
                font-size: 10px;
            }
        }

        @media (max-width: 390px) {
            .farmer-dashboard {
                padding-right: 11px;
                padding-left: 11px;
            }

            .farmer-stat-grid {
                grid-template-columns: 1fr;
            }

            .farmer-title {
                font-size: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .farmer-stat-card,
            .farmer-table tbody tr,
            .farmer-alert-item,
            .farmer-panel-link {
                transition: none;
            }
        }
    </style>


    <div class="farmer-dashboard">

        <div class="farmer-container">


            <!-- ======================================
                 WELCOME HEADER
            ======================================= -->

            <header class="farmer-welcome">

                <div>

                    <p class="farmer-eyebrow">
                        My FeedSense Workspace
                    </p>

                    <h1 class="farmer-title">
                        Welcome back, {{ $farmer->name }}!
                    </h1>

                    <p class="farmer-subtitle">
                        Here's an overview of your fishponds and monitoring system.
                    </p>

                </div>


                <div class="farmer-refresh">

                    <span class="farmer-refresh-dot"></span>

                    Last refreshed:
                    {{ now()->format('M d, Y · h:i A') }}

                </div>

            </header>


            <!-- ======================================
                 MAIN STATISTICS
            ======================================= -->

            <section>

                <div class="farmer-section-heading">

                    <div>

                        <h2 class="farmer-section-title">
                            My Fishponds at a Glance
                        </h2>

                        <p class="farmer-section-caption">
                            A summary of your registered ponds and monitoring system.
                        </p>

                    </div>

                </div>


                <div class="farmer-stat-grid">


                    <!-- TOTAL PONDS -->
                    <article class="farmer-stat-card">

                        <div class="farmer-stat-icon">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M3 8c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                <path d="M3 13c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                <path d="M3 18c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>

                            </svg>

                        </div>

                        <div class="farmer-stat-content">

                            <p class="farmer-stat-label">
                                Total Ponds
                            </p>

                            <p class="farmer-stat-value">
                                {{ $totalPonds }}
                            </p>

                            <p class="farmer-stat-note">
                                Registered fishponds
                            </p>

                        </div>

                    </article>


                    <!-- ACTIVE PONDS -->
                    <article class="farmer-stat-card">

                        <div class="farmer-stat-icon green">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M20 7 9 18l-5-5"/>

                            </svg>

                        </div>

                        <div class="farmer-stat-content">

                            <p class="farmer-stat-label">
                                Active Ponds
                            </p>

                            <p class="farmer-stat-value">
                                {{ $activePonds }}
                            </p>

                            <p class="farmer-stat-note">
                                Currently active
                            </p>

                        </div>

                    </article>


                    <!-- TOTAL SENSORS -->
                    <article class="farmer-stat-card">

                        <div class="farmer-stat-icon">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M2 12h4l3-8 5 16 3-8h5"/>

                            </svg>

                        </div>

                        <div class="farmer-stat-content">

                            <p class="farmer-stat-label">
                                Total Sensors
                            </p>

                            <p class="farmer-stat-value">
                                {{ $totalSensors }}
                            </p>

                            <p class="farmer-stat-note">
                                Registered pond sensors
                            </p>

                        </div>

                    </article>


                    <!-- ACTIVE ALERTS -->
                    <article class="farmer-stat-card">

                        <div class="farmer-stat-icon orange">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                                <path d="M10 21h4"/>

                            </svg>

                        </div>

                        <div class="farmer-stat-content">

                            <p class="farmer-stat-label">
                                Active Alerts
                            </p>

                            <p class="farmer-stat-value">
                                {{ $activeAlerts }}
                            </p>

                            <p class="farmer-stat-note">
                                Alerts requiring attention
                            </p>

                        </div>

                    </article>


                </div>

            </section>


            <!-- ======================================
                 SECONDARY OVERVIEW
            ======================================= -->

            <section class="farmer-section">

                <div class="farmer-section-heading">

                    <div>

                        <h2 class="farmer-section-title">
                            Monitoring Overview
                        </h2>

                        <p class="farmer-section-caption">
                            Check the current status of your ponds, sensors, and alerts.
                        </p>

                    </div>

                </div>


                <div class="farmer-overview-grid">


                    <!-- POND STATUS -->
                    <article class="farmer-overview-card">

                        <div class="farmer-overview-heading">

                            <div class="farmer-overview-heading-icon">

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="M3 8c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>
                                    <path d="M3 13c2.2-2 4.3-2 6.5 0s4.3 2 6.5 0 3.8-2 5 0"/>

                                </svg>

                            </div>

                            <div>

                                <h3>Pond Status</h3>

                                <p>Current status of your registered ponds</p>

                            </div>

                        </div>


                        <div class="farmer-overview-rows">


                            <div class="farmer-overview-row">

                                <span class="farmer-overview-label">
                                    <span class="farmer-overview-dot green"></span>
                                    Active Ponds
                                </span>

                                <span class="farmer-overview-number">
                                    {{ $activePonds }}
                                </span>

                            </div>


                            <div class="farmer-overview-row">

                                <span class="farmer-overview-label">
                                    <span class="farmer-overview-dot"></span>
                                    Inactive Ponds
                                </span>

                                <span class="farmer-overview-number">
                                    {{ $inactivePonds }}
                                </span>

                            </div>


                            <div class="farmer-overview-row">

                                <span class="farmer-overview-label">
                                    <span class="farmer-overview-dot orange"></span>
                                    Under Maintenance
                                </span>

                                <span class="farmer-overview-number">
                                    {{ $maintenancePonds }}
                                </span>

                            </div>


                        </div>

                    </article>


                    <!-- SENSOR AND ALERT STATUS -->
                    <article class="farmer-overview-card">

                        <div class="farmer-overview-heading">

                            <div class="farmer-overview-heading-icon">

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="M2 12h4l3-8 5 16 3-8h5"/>

                                </svg>

                            </div>

                            <div>

                                <h3>Sensor and Alert Status</h3>

                                <p>Current system monitoring information</p>

                            </div>

                        </div>


                        <div class="farmer-overview-rows">


                            <div class="farmer-overview-row">

                                <span class="farmer-overview-label">
                                    <span class="farmer-overview-dot green"></span>
                                    Online Sensors
                                </span>

                                <span class="farmer-overview-number">
                                    {{ $onlineSensors }}
                                </span>

                            </div>


                            <div class="farmer-overview-row">

                                <span class="farmer-overview-label">
                                    <span class="farmer-overview-dot red"></span>
                                    Offline Sensors
                                </span>

                                <span class="farmer-overview-number">
                                    {{ $offlineSensors }}
                                </span>

                            </div>


                            <div class="farmer-overview-row">

                                <span class="farmer-overview-label">
                                    <span class="farmer-overview-dot purple"></span>
                                    Acknowledged Alerts
                                </span>

                                <span class="farmer-overview-number">
                                    {{ $acknowledgedAlerts }}
                                </span>

                            </div>


                            <div class="farmer-overview-row">

                                <span class="farmer-overview-label">
                                    <span class="farmer-overview-dot orange"></span>
                                    Warning Alerts
                                </span>

                                <span class="farmer-overview-number">
                                    {{ $warningAlerts }}
                                </span>

                            </div>


                            <div class="farmer-overview-row">

                                <span class="farmer-overview-label">
                                    <span class="farmer-overview-dot red"></span>
                                    Critical Alerts
                                </span>

                                <span class="farmer-overview-number">
                                    {{ $criticalAlerts }}
                                </span>

                            </div>


                        </div>

                    </article>


                </div>

            </section>


            <!-- ======================================
                 MY FISHPONDS
            ======================================= -->

            <section class="farmer-section">

                <div class="farmer-panel">


                    <div class="farmer-panel-header">

                        <div>

                            <h2 class="farmer-panel-title">
                                My Fishponds
                            </h2>

                            <p class="farmer-panel-description">
                                Latest water quality measurements from your registered ponds.
                            </p>

                        </div>


                        <a href="{{ route('ponds.index') }}"
                           class="farmer-panel-link">

                            View My Ponds →

                        </a>

                    </div>


                    <div class="farmer-table-scroll">

                        <table class="farmer-table">

                            <thead>

                                <tr>
                                    <th>POND NAME</th>
                                    <th>FISH SPECIES</th>
                                    <th>DISSOLVED OXYGEN</th>
                                    <th>TEMPERATURE</th>
                                    <th>STATUS</th>
                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($ponds as $pond)

                                    @php
                                        $doSensor = $pond->sensors->firstWhere('sensor_type', 'dissolved_oxygen');
                                        $tempSensor = $pond->sensors->firstWhere('sensor_type', 'water_temperature');

                                        $doReading = $doSensor?->latestReading;
                                        $tempReading = $tempSensor?->latestReading;
                                    @endphp


                                    <tr>

                                        <td class="farmer-table-primary">
                                            {{ $pond->pond_name }}
                                        </td>


                                        <td>
                                            {{ $pond->fish_species }}
                                        </td>


                                        <td>

                                            @if ($doReading)

                                                <span class="farmer-table-primary">
                                                    {{ number_format((float) $doReading->value, 2) }}
                                                </span>

                                                {{ $doReading->unit }}

                                            @else

                                                <span class="farmer-table-muted">
                                                    No readings
                                                </span>

                                            @endif

                                        </td>


                                        <td>

                                            @if ($tempReading)

                                                <span class="farmer-table-primary">
                                                    {{ number_format((float) $tempReading->value, 2) }}
                                                </span>

                                                {{ $tempReading->unit }}

                                            @else

                                                <span class="farmer-table-muted">
                                                    No readings
                                                </span>

                                            @endif

                                        </td>


                                        <td>

                                            <span class="farmer-status
                                                {{ $pond->status === 'active'
                                                    ? 'farmer-status-active'
                                                    : ($pond->status === 'maintenance'
                                                        ? 'farmer-status-maintenance'
                                                        : 'farmer-status-inactive') }}">

                                                {{ ucfirst($pond->status) }}

                                            </span>

                                        </td>

                                    </tr>


                                @empty

                                    <tr>

                                        <td colspan="5" class="farmer-empty">

                                            You haven't registered any fishponds yet.

                                            <a href="{{ route('ponds.create') }}">
                                                Add your first pond
                                            </a>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>


            <!-- ======================================
                 RECENT ALERTS
            ======================================= -->

            <section class="farmer-section">

                <div class="farmer-panel">


                    <div class="farmer-panel-header">

                        <div>

                            <h2 class="farmer-panel-title">
                                Recent Alerts
                            </h2>

                            <p class="farmer-panel-description">
                                The latest alerts generated by your pond sensors.
                            </p>

                        </div>


                        <a href="{{ route('alerts.index') }}"
                           class="farmer-panel-link">

                            View All Alerts →

                        </a>

                    </div>


                    <div class="farmer-alert-list">

                        @forelse ($recentAlerts as $alert)

                            @php
                                $isCritical = $alert->severity === 'critical';
                            @endphp


                            <div class="farmer-alert-item">

                                <span class="farmer-alert-indicator {{ $isCritical ? 'critical' : 'warning' }}">
                                </span>


                                <div class="farmer-alert-content">

                                    <h3 class="farmer-alert-title">
                                        {{ $alert->title }}
                                    </h3>


                                    <p class="farmer-alert-description">

                                        {{ $alert->pond?->pond_name ?? 'Unknown pond' }}

                                        ·

                                        {{ ucfirst(str_replace('_', ' ', $alert->sensor_type)) }}

                                    </p>


                                    <div class="farmer-alert-meta">

                                        <span class="farmer-status {{ $isCritical ? 'farmer-status-critical' : 'farmer-status-warning' }}">
                                            {{ ucfirst($alert->severity) }}
                                        </span>

                                        <span class="farmer-alert-state">
                                            {{ ucfirst($alert->status) }}
                                        </span>

                                    </div>


                                    <p class="farmer-alert-time">
                                        {{ $alert->created_at->diffForHumans() }}
                                    </p>

                                </div>

                            </div>


                        @empty

                            <div class="farmer-empty">
                                No alerts have been recorded for your ponds.
                            </div>

                        @endforelse

                    </div>

                </div>

            </section>


            <!-- ======================================
                 LATEST SENSOR READINGS
            ======================================= -->

            <section class="farmer-section">

                <div class="farmer-panel">


                    <div class="farmer-panel-header">

                        <div>

                            <h2 class="farmer-panel-title">
                                Latest Sensor Readings
                            </h2>

                            <p class="farmer-panel-description">
                                Your ten most recent sensor measurements.
                            </p>

                        </div>


                        <a href="{{ route('sensors.index') }}"
                           class="farmer-panel-link">

                            View Sensors →

                        </a>

                    </div>


                    <div class="farmer-table-scroll">

                        <table class="farmer-table">

                            <thead>

                                <tr>
                                    <th>POND</th>
                                    <th>SENSOR TYPE</th>
                                    <th>READING</th>
                                    <th>DATE & TIME</th>
                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($latestReadings as $reading)

                                    <tr>

                                        <td class="farmer-table-primary">
                                            {{ $reading->pond?->pond_name ?? 'Unknown pond' }}
                                        </td>


                                        <td>
                                            {{ ucfirst(str_replace('_', ' ', $reading->sensor?->sensor_type ?? 'Unknown')) }}
                                        </td>


                                        <td class="farmer-table-primary">
                                            {{ number_format((float) $reading->value, 2) }}
                                            {{ $reading->unit }}
                                        </td>


                                        <td class="farmer-table-muted">
                                            {{ $reading->measured_at->format('M d, Y h:i A') }}
                                        </td>

                                    </tr>


                                @empty

                                    <tr>

                                        <td colspan="4" class="farmer-empty">
                                            No sensor readings are available yet.
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>


        </div>

    </div>

</x-app-layout>
