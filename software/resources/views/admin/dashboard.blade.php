
<x-app-layout>

    <style>
        :root {
            --fs-ocean: #142D4A;
            --fs-primary: #2585C7;
            --fs-sky: #62B6E8;
            --fs-bg: #F1F6FC;
            --fs-white: #FFFFFF;
            --fs-text: #26384A;
            --fs-muted: #718399;
            --fs-border: #E3EBF3;
            --fs-shadow: 0 4px 18px rgba(20, 45, 74, .045);
        }

        .admin-dashboard {
            min-height: 100vh;
            padding: 32px 30px 55px;
            background: var(--fs-bg);
            color: var(--fs-text);
        }

        .admin-container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
        }

        /* ==========================================
           PAGE HEADER
        =========================================== */

        .admin-welcome {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .admin-eyebrow {
            color: var(--fs-primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .admin-title {
            margin-top: 7px;
            color: var(--fs-ocean);
            font-size: clamp(25px, 3vw, 31px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.7px;
        }

        .admin-description {
            margin-top: 8px;
            color: var(--fs-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .admin-refresh {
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

        .admin-refresh-dot {
            width: 8px;
            height: 8px;
            flex: 0 0 8px;
            border-radius: 50%;
            background: #27A477;
        }

        /* ==========================================
           SECTION HEADINGS
        =========================================== */

        .admin-section {
            margin-top: 30px;
        }

        .admin-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .admin-section-title {
            color: var(--fs-ocean);
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -.15px;
        }

        .admin-section-caption {
            margin-top: 4px;
            color: var(--fs-muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* ==========================================
           PRIMARY STATISTICS
        =========================================== */

        .admin-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .admin-stat-card {
            position: relative;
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

        .admin-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 23px rgba(20, 45, 74, .075);
        }

        .admin-stat-icon {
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

        .admin-stat-icon svg {
            width: 21px;
            height: 21px;
        }

        .admin-stat-icon.green {
            background: #E9F7F0;
            color: #16845B;
        }

        .admin-stat-icon.orange {
            background: #FFF4E4;
            color: #C77A25;
        }

        .admin-stat-icon.purple {
            background: #F1EDFA;
            color: #7357B8;
        }

        .admin-stat-content {
            min-width: 0;
        }

        .admin-stat-label {
            color: var(--fs-muted);
            font-size: 11px;
            font-weight: 650;
        }

        .admin-stat-value {
            margin-top: 7px;
            color: var(--fs-ocean);
            font-size: 28px;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -.7px;
        }

        .admin-stat-note {
            margin-top: 5px;
            color: #93A1AF;
            font-size: 10px;
        }

        /* ==========================================
           OVERVIEW PANELS
        =========================================== */

        .admin-overview-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .admin-overview-card {
            padding: 21px 23px;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #FFFFFF;
            box-shadow: var(--fs-shadow);
        }

        .admin-overview-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 16px;
            border-bottom: 1px solid #EDF2F7;
        }

        .admin-overview-heading-icon {
            display: flex;
            width: 35px;
            height: 35px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #EAF4FC;
            color: var(--fs-primary);
        }

        .admin-overview-heading-icon svg {
            width: 18px;
            height: 18px;
        }

        .admin-overview-heading h3 {
            color: var(--fs-ocean);
            font-size: 13px;
            font-weight: 800;
        }

        .admin-overview-heading p {
            margin-top: 3px;
            color: var(--fs-muted);
            font-size: 10px;
        }

        .admin-overview-rows {
            display: flex;
            flex-direction: column;
        }

        .admin-overview-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #F0F3F7;
        }

        .admin-overview-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .admin-overview-row-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #566A7E;
            font-size: 12px;
        }

        .admin-overview-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--fs-primary);
        }

        .admin-overview-dot.green {
            background: #27A477;
        }

        .admin-overview-dot.orange {
            background: #D69B42;
        }

        .admin-overview-dot.red {
            background: #D9535D;
        }

        .admin-overview-dot.purple {
            background: #8068BC;
        }

        .admin-overview-number {
            color: var(--fs-ocean);
            font-size: 14px;
            font-weight: 800;
        }

        /* ==========================================
           DATA PANELS
        =========================================== */

        .admin-panel {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--fs-border);
            border-radius: 15px;
            background: #FFFFFF;
            box-shadow: var(--fs-shadow);
        }

        .admin-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 13px;
            padding: 19px 21px;
            border-bottom: 1px solid var(--fs-border);
        }

        .admin-panel-title {
            color: var(--fs-ocean);
            font-size: 14px;
            font-weight: 800;
        }

        .admin-panel-description {
            margin-top: 5px;
            color: var(--fs-muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .admin-panel-link {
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

        .admin-panel-link:hover {
            border-color: #B9DDF4;
            background: #E7F3FC;
            color: var(--fs-ocean);
        }

        .admin-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            min-width: 620px;
            border-collapse: collapse;
            text-align: left;
        }

        .admin-table th {
            padding: 13px 18px;
            background: #F7FAFD;
            color: #7B8DA0;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .08em;
            white-space: nowrap;
        }

        .admin-table td {
            padding: 15px 18px;
            border-top: 1px solid #EDF2F7;
            color: #526579;
            font-size: 11px;
            line-height: 1.5;
        }

        .admin-table tbody tr {
            transition: background .15s ease;
        }

        .admin-table tbody tr:hover {
            background: #F8FBFE;
        }

        .admin-table-primary {
            color: var(--fs-ocean) !important;
            font-weight: 750;
        }

        .admin-table-muted {
            color: #8999A9 !important;
        }

        .admin-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .admin-status-active {
            background: #E8F7EF;
            color: #187750;
        }

        .admin-status-inactive {
            background: #EEF2F6;
            color: #657789;
        }

        .admin-status-maintenance {
            background: #FFF3DF;
            color: #98621A;
        }

        .admin-status-critical {
            background: #FDEBEC;
            color: #B93845;
        }

        .admin-status-warning {
            background: #FFF3DF;
            color: #98621A;
        }

        .admin-empty {
            padding: 30px 20px !important;
            color: #95A3B1 !important;
            text-align: center;
        }

        /* ==========================================
           LOWER CONTENT GRID
        =========================================== */

        .admin-two-column {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
            gap: 18px;
        }

        .admin-alert-list,
        .admin-activity-list {
            display: flex;
            flex-direction: column;
        }

        .admin-alert-item,
        .admin-activity-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 19px;
            border-bottom: 1px solid #EDF2F7;
            transition: background .15s ease;
        }

        .admin-alert-item:last-child,
        .admin-activity-item:last-child {
            border-bottom: 0;
        }

        .admin-alert-item:hover,
        .admin-activity-item:hover {
            background: #F8FBFE;
        }

        .admin-alert-indicator {
            width: 9px;
            height: 9px;
            flex: 0 0 9px;
            margin-top: 5px;
            border-radius: 50%;
        }

        .admin-alert-indicator.critical {
            background: #D9535D;
            box-shadow: 0 0 0 4px #FDEBEC;
        }

        .admin-alert-indicator.warning {
            background: #D69B42;
            box-shadow: 0 0 0 4px #FFF4E4;
        }

        .admin-alert-content,
        .admin-activity-content {
            min-width: 0;
            flex: 1;
        }

        .admin-alert-title,
        .admin-activity-title {
            color: var(--fs-ocean);
            font-size: 11px;
            font-weight: 750;
            line-height: 1.55;
        }

        .admin-alert-description,
        .admin-activity-description {
            margin-top: 4px;
            color: #718399;
            font-size: 10px;
            line-height: 1.7;
        }

        .admin-alert-time,
        .admin-activity-time {
            margin-top: 5px;
            color: #9AA8B6;
            font-size: 9px;
        }

        .admin-alert-meta {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .admin-alert-state {
            color: #718399;
            font-size: 9px;
            font-weight: 650;
        }

        .admin-activity-icon {
            display: flex;
            width: 33px;
            height: 33px;
            flex: 0 0 33px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #EAF4FC;
            color: var(--fs-primary);
            font-size: 12px;
            font-weight: 800;
        }

        /* ==========================================
           RESPONSIVE
        =========================================== */

        @media (max-width: 1150px) {
            .admin-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .admin-two-column {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .admin-dashboard {
                padding: 25px 15px 40px;
            }

            .admin-welcome {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 22px;
            }

            .admin-refresh {
                max-width: 100%;
            }

            .admin-overview-grid {
                grid-template-columns: 1fr;
            }

            .admin-section {
                margin-top: 24px;
            }

            .admin-stat-card {
                padding: 16px;
                gap: 11px;
            }

            .admin-stat-icon {
                width: 37px;
                height: 37px;
                flex-basis: 37px;
            }

            .admin-stat-value {
                font-size: 25px;
            }

            .admin-panel-header {
                align-items: flex-start;
                padding: 16px;
            }

            .admin-panel-link {
                padding: 8px 10px;
                font-size: 10px;
            }
        }

        @media (max-width: 390px) {
            .admin-dashboard {
                padding-right: 11px;
                padding-left: 11px;
            }

            .admin-stat-grid {
                grid-template-columns: 1fr;
            }

            .admin-title {
                font-size: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .admin-stat-card,
            .admin-table tbody tr,
            .admin-alert-item,
            .admin-activity-item,
            .admin-panel-link {
                transition: none;
            }
        }
    </style>


    <div class="admin-dashboard">

        <div class="admin-container">


            <!-- ======================================
                 WELCOME HEADER
            ======================================= -->

            <header class="admin-welcome">

                <div>

                    <p class="admin-eyebrow">
                        FeedSense Control Center
                    </p>

                    <h1 class="admin-title">
                        Welcome back, {{ Auth::user()->name }}
                    </h1>

                    <p class="admin-description">
                        Here's what's happening across your FeedSense system.
                    </p>

                </div>


                <div class="admin-refresh">

                    <span class="admin-refresh-dot"></span>

                    Last refreshed:
                    {{ now()->format('M d, Y · h:i A') }}

                </div>

            </header>


            <!-- ======================================
                 MAIN STATISTICS
            ======================================= -->

            <section>

                <div class="admin-section-heading">

                    <div>
                        <h2 class="admin-section-title">
                            System at a Glance
                        </h2>

                        <p class="admin-section-caption">
                            The key figures that summarize your system.
                        </p>
                    </div>

                </div>


                <div class="admin-stat-grid">


                    <!-- TOTAL USERS -->
                    <article class="admin-stat-card">

                        <div class="admin-stat-icon">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>

                            </svg>

                        </div>

                        <div class="admin-stat-content">

                            <p class="admin-stat-label">
                                Total Users
                            </p>

                            <p class="admin-stat-value">
                                {{ $totalUsers }}
                            </p>

                            <p class="admin-stat-note">
                                Registered accounts
                            </p>

                        </div>

                    </article>


                    <!-- TOTAL PONDS -->
                    <article class="admin-stat-card">

                        <div class="admin-stat-icon">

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

                        <div class="admin-stat-content">

                            <p class="admin-stat-label">
                                Total Ponds
                            </p>

                            <p class="admin-stat-value">
                                {{ $totalPonds }}
                            </p>

                            <p class="admin-stat-note">
                                Registered fishponds
                            </p>

                        </div>

                    </article>


                    <!-- ACTIVE PONDS -->
                    <article class="admin-stat-card">

                        <div class="admin-stat-icon green">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M20 7 9 18l-5-5"/>

                            </svg>

                        </div>

                        <div class="admin-stat-content">

                            <p class="admin-stat-label">
                                Active Ponds
                            </p>

                            <p class="admin-stat-value">
                                {{ $activePonds }}
                            </p>

                            <p class="admin-stat-note">
                                Currently active
                            </p>

                        </div>

                    </article>


                    <!-- ACTIVE ALERTS -->
                    <article class="admin-stat-card">

                        <div class="admin-stat-icon orange">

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

                        <div class="admin-stat-content">

                            <p class="admin-stat-label">
                                Active Alerts
                            </p>

                            <p class="admin-stat-value">
                                {{ $activeAlerts }}
                            </p>

                            <p class="admin-stat-note">
                                Alerts requiring attention
                            </p>

                        </div>

                    </article>


                </div>

            </section>


            <!-- ======================================
                 SECONDARY SYSTEM OVERVIEW
            ======================================= -->

            <section class="admin-section">

                <div class="admin-section-heading">

                    <div>
                        <h2 class="admin-section-title">
                            System Overview
                        </h2>

                        <p class="admin-section-caption">
                            Account distribution, pond status, and sensor health.
                        </p>
                    </div>

                </div>


                <div class="admin-overview-grid">


                    <!-- ACCOUNT AND POND STATUS -->
                    <article class="admin-overview-card">

                        <div class="admin-overview-heading">

                            <div class="admin-overview-heading-icon">

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>

                                </svg>

                            </div>

                            <div>

                                <h3>Accounts and Ponds</h3>

                                <p>Current distribution and pond status</p>

                            </div>

                        </div>


                        <div class="admin-overview-rows">


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot"></span>
                                    Farmers
                                </span>

                                <span class="admin-overview-number">
                                    {{ $totalFarmers }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot purple"></span>
                                    Administrators
                                </span>

                                <span class="admin-overview-number">
                                    {{ $totalAdmins }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot green"></span>
                                    Active Users
                                </span>

                                <span class="admin-overview-number">
                                    {{ $activeUsers }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot green"></span>
                                    Active Ponds
                                </span>

                                <span class="admin-overview-number">
                                    {{ $activePonds }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot"></span>
                                    Inactive Ponds
                                </span>

                                <span class="admin-overview-number">
                                    {{ $inactivePonds }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot orange"></span>
                                    Under Maintenance
                                </span>

                                <span class="admin-overview-number">
                                    {{ $maintenancePonds }}
                                </span>

                            </div>


                        </div>

                    </article>


                    <!-- SENSOR AND ALERT HEALTH -->
                    <article class="admin-overview-card">

                        <div class="admin-overview-heading">

                            <div class="admin-overview-heading-icon">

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

                                <h3>Sensor and Alert Health</h3>

                                <p>Monitoring equipment and active alerts</p>

                            </div>

                        </div>


                        <div class="admin-overview-rows">


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot"></span>
                                    Total Sensors
                                </span>

                                <span class="admin-overview-number">
                                    {{ $totalSensors }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot green"></span>
                                    Online Sensors
                                </span>

                                <span class="admin-overview-number">
                                    {{ $onlineSensors }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot red"></span>
                                    Offline Sensors
                                </span>

                                <span class="admin-overview-number">
                                    {{ $offlineSensors }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot orange"></span>
                                    Warning Alerts
                                </span>

                                <span class="admin-overview-number">
                                    {{ $warningAlerts }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot red"></span>
                                    Critical Alerts
                                </span>

                                <span class="admin-overview-number">
                                    {{ $criticalAlerts }}
                                </span>

                            </div>


                        </div>

                    </article>


                </div>

            </section>


            <!-- ======================================
                 POND MONITORING TABLE
            ======================================= -->

            <section class="admin-section">

                <div class="admin-panel">

                    <div class="admin-panel-header">

                        <div>

                            <h2 class="admin-panel-title">
                                Pond Monitoring
                            </h2>

                            <p class="admin-panel-description">
                                Latest dissolved oxygen and temperature readings for registered ponds.
                            </p>

                        </div>

                        <a href="{{ route('ponds.index') }}"
                           class="admin-panel-link">
                            View All Ponds →
                        </a>

                    </div>


                    <div class="admin-table-scroll">

                        <table class="admin-table">

                            <thead>

                                <tr>
                                    <th>POND</th>
                                    <th>FARMER</th>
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

                                        <td class="admin-table-primary">
                                            {{ $pond->pond_name }}
                                        </td>


                                        <td>
                                            {{ $pond->farmer?->name ?? 'Unassigned' }}
                                        </td>


                                        <td>

                                            @if ($doReading)

                                                <span class="admin-table-primary">
                                                    {{ number_format((float) $doReading->value, 2) }}
                                                </span>

                                                {{ $doReading->unit }}

                                            @else

                                                <span class="admin-table-muted">
                                                    No readings
                                                </span>

                                            @endif

                                        </td>


                                        <td>

                                            @if ($tempReading)

                                                <span class="admin-table-primary">
                                                    {{ number_format((float) $tempReading->value, 2) }}
                                                </span>

                                                {{ $tempReading->unit }}

                                            @else

                                                <span class="admin-table-muted">
                                                    No readings
                                                </span>

                                            @endif

                                        </td>


                                        <td>

                                            <span class="admin-status
                                                {{ $pond->status === 'active'
                                                    ? 'admin-status-active'
                                                    : ($pond->status === 'maintenance'
                                                        ? 'admin-status-maintenance'
                                                        : 'admin-status-inactive') }}">

                                                {{ ucfirst($pond->status) }}

                                            </span>

                                        </td>

                                    </tr>


                                @empty

                                    <tr>
                                        <td colspan="5" class="admin-empty">
                                            No ponds have been registered yet.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>


            <!-- ======================================
                 RECENT ALERTS AND SENSOR READINGS
            ======================================= -->

            <section class="admin-section">

                <div class="admin-two-column">


                    <!-- RECENT ALERTS -->
                    <div class="admin-panel">

                        <div class="admin-panel-header">

                            <div>

                                <h2 class="admin-panel-title">
                                    Recent Alerts
                                </h2>

                                <p class="admin-panel-description">
                                    The latest pond monitoring alerts.
                                </p>

                            </div>

                            <a href="{{ route('alerts.index') }}"
                               class="admin-panel-link">
                                View All →
                            </a>

                        </div>


                        <div class="admin-alert-list">

                            @forelse ($recentAlerts as $alert)

                                @php
                                    $isCritical = $alert->severity === 'critical';
                                @endphp


                                <div class="admin-alert-item">

                                    <span class="admin-alert-indicator {{ $isCritical ? 'critical' : 'warning' }}">
                                    </span>


                                    <div class="admin-alert-content">

                                        <h3 class="admin-alert-title">
                                            {{ $alert->title }}
                                        </h3>

                                        <p class="admin-alert-description">

                                            {{ $alert->pond?->pond_name ?? 'Unknown pond' }}

                                            ·

                                            {{ ucfirst(str_replace('_', ' ', $alert->sensor_type)) }}

                                        </p>


                                        <div class="admin-alert-meta">

                                            <span class="admin-status {{ $isCritical ? 'admin-status-critical' : 'admin-status-warning' }}">
                                                {{ ucfirst($alert->severity) }}
                                            </span>

                                            <span class="admin-alert-state">
                                                {{ ucfirst($alert->status) }}
                                            </span>

                                        </div>


                                        <p class="admin-alert-time">
                                            {{ $alert->created_at->diffForHumans() }}
                                        </p>

                                    </div>

                                </div>


                            @empty

                                <div class="admin-empty">
                                    No alerts recorded yet.
                                </div>

                            @endforelse

                        </div>

                    </div>


                    <!-- LATEST SENSOR READINGS -->
                    <div class="admin-panel">

                        <div class="admin-panel-header">

                            <div>

                                <h2 class="admin-panel-title">
                                    Latest Sensor Readings
                                </h2>

                                <p class="admin-panel-description">
                                    Most recent measurements from pond sensors.
                                </p>

                            </div>

                            <a href="{{ route('sensors.index') }}"
                               class="admin-panel-link">
                                View Sensors →
                            </a>

                        </div>


                        <div class="admin-table-scroll">

                            <table class="admin-table">

                                <thead>

                                    <tr>
                                        <th>POND</th>
                                        <th>SENSOR</th>
                                        <th>READING</th>
                                        <th>DATE</th>
                                    </tr>

                                </thead>


                                <tbody>

                                    @forelse ($recentReadings as $reading)

                                        <tr>

                                            <td class="admin-table-primary">
                                                {{ $reading->pond?->pond_name ?? 'Unknown pond' }}
                                            </td>


                                            <td>
                                                {{ ucfirst(str_replace('_', ' ', $reading->sensor?->sensor_type ?? 'Unknown')) }}
                                            </td>


                                            <td class="admin-table-primary">
                                                {{ number_format((float) $reading->value, 2) }}
                                                {{ $reading->unit }}
                                            </td>


                                            <td class="admin-table-muted">
                                                {{ $reading->measured_at->format('M d, Y h:i A') }}
                                            </td>

                                        </tr>


                                    @empty

                                        <tr>
                                            <td colspan="4" class="admin-empty">
                                                No sensor readings available.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>


                </div>

            </section>


            <!-- ======================================
                 RECENT SYSTEM ACTIVITIES
            ======================================= -->

            <section class="admin-section">

                <div class="admin-panel">


                    <div class="admin-panel-header">

                        <div>

                            <h2 class="admin-panel-title">
                                Recent System Activities
                            </h2>

                            <p class="admin-panel-description">
                                A record of the latest actions performed across FeedSense.
                            </p>

                        </div>


                        <a href="{{ route('admin.audit-logs.index') }}"
                           class="admin-panel-link">
                            View Audit Logs →
                        </a>

                    </div>


                    <div class="admin-activity-list">

                        @forelse ($recentActivities as $activity)


                            <div class="admin-activity-item">

                                <div class="admin-activity-icon">
                                    {{ strtoupper(substr($activity->user?->name ?? 'S', 0, 1)) }}
                                </div>


                                <div class="admin-activity-content">

                                    <h3 class="admin-activity-title">

                                        {{ $activity->user?->name ?? 'System' }}

                                        <span style="font-weight:500;color:#718399;">
                                            · {{ ucfirst(str_replace('_', ' ', $activity->action)) }}
                                        </span>

                                    </h3>


                                    <p class="admin-activity-description">
                                        {{ $activity->description }}
                                    </p>


                                    <p class="admin-activity-time">

                                        {{ $activity->created_at->format('M d, Y h:i A') }}

                                        ·

                                        {{ $activity->module }}

                                    </p>

                                </div>

                            </div>


                        @empty

                            <div class="admin-empty">
                                No system activities recorded.
                            </div>

                        @endforelse

                    </div>

                </div>

            </section>


        </div>

    </div>

</x-app-layout>
