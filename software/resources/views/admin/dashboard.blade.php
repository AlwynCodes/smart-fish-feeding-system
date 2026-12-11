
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
                    {{ now()->format('M d, Y Â· h:i A') }}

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


                    <!-- ONLINE FEEDERS -->
                    <article class="admin-stat-card">

                        <div class="admin-stat-icon green">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M5 12.55a11 11 0 0 1 14.08 0"/>
                                <path d="M1.42 9a16 16 0 0 1 21.16 0"/>
                                <path d="M8.53 16.11a6 6 0 0 1 6.95 0"/>
                                <circle cx="12" cy="20" r="1"/>

                            </svg>

                        </div>

                        <div class="admin-stat-content">

                            <p class="admin-stat-label">
                                Online Feeders
                            </p>

                            <p class="admin-stat-value">
                                {{ $onlineFeedersCount }}
                            </p>

                            <p class="admin-stat-note">
                                Active ESP32 ponds online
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
                            Account distribution, pond status, and active feeder connectivity.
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


                    <!-- ACTIVE FEEDER HEALTH -->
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

                                <h3>Feeder Connectivity</h3>

                                <p>Connected ESP32 feeders and active ponds</p>

                            </div>

                        </div>


                        <div class="admin-overview-rows">


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot"></span>
                                    Registered Feeders
                                </span>

                                <span class="admin-overview-number">
                                    {{ $activeFeederPonds->count() }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot green"></span>
                                    Online Feeders
                                </span>

                                <span class="admin-overview-number">
                                    {{ $onlineFeedersCount }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot red"></span>
                                    Offline Feeders
                                </span>

                                <span class="admin-overview-number">
                                    {{ max(0, $activeFeederPonds->count() - $onlineFeedersCount) }}
                                </span>

                            </div>


                            <div class="admin-overview-row">

                                <span class="admin-overview-row-label">
                                    <span class="admin-overview-dot orange"></span>
                                    Eco Sleep Mode
                                </span>

                                <span class="admin-overview-number">
                                    {{ $activeFeederPonds->where('sleeping', true)->count() }}
                                </span>

                            </div>


                        </div>

                    </article>


                </div>

            </section>


            <!-- ======================================
                 ACTIVE PONDS & FEEDER MONITORING
            ======================================= -->

            <section class="admin-section">

                <div class="admin-panel">

                    <div class="admin-panel-header">

                        <div>

                            <h2 class="admin-panel-title">
                                Feeder Monitoring
                            </h2>

                            <p class="admin-panel-description">
                                Organized overview of ESP32 feeders and pond names connected from the app.
                            </p>

                        </div>

                        <a href="{{ route('ponds.index') }}"
                           class="admin-panel-link">
                            View All Ponds ?
                        </a>

                    </div>


                    <div class="admin-table-scroll">

                        <table class="admin-table">

                            <thead>

                                <tr>
                                    <th>POND NAME</th>
                                    <th>USER</th>
                                    <th>ESP32 DEVICE ID</th>
                                    <th>WI-FI / IP</th>
                                    <th>LAST FEED</th>
                                    <th>STATUS</th>
                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($activeFeederPonds as $feederPond)

                                    <tr>

                                        <td class="admin-table-primary">
                                            {{ $feederPond->pond_name }}
                                        </td>

                                        <td>
                                            {{ $feederPond->owner_name }}
                                        </td>

                                        <td class="admin-table-muted">
                                            <code>{{ $feederPond->device_id }}</code></td><td>@if ($feederPond->wifi_ssid)<strong>{{ $feederPond->wifi_ssid }}</strong>@if ($feederPond->ip)<div class="admin-table-muted" style="font-size:12px;">{{ $feederPond->ip }}</div>@endif @else<span class="admin-table-muted">—</span>@endif
                                        </td>

                                        <td>
                                            @if ($feederPond->last_feed)
                                                <span class="admin-table-primary">{{ $feederPond->last_feed->portion_g }} g</span>
                                                <span class="admin-table-muted">({{ ucfirst($feederPond->last_feed->result) }})</span>
                                            @else
                                                <span class="admin-table-muted">No feeds yet</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($feederPond->online)
                                                <span class="admin-status admin-status-active">
                                                    {{ $feederPond->sleeping ? 'Online (Eco Sleep)' : 'Online' }}
                                                </span>
                                            @else
                                                <span class="admin-status admin-status-inactive">
                                                    Offline
                                                </span>
                                            @endif
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="admin-empty">
                                            No active ESP32 ponds connected yet.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>


            <!-- ======================================
                 RECENT MOBILE FEED ACTIVITY
            ======================================= -->

            <section class="admin-section">

                <div class="admin-panel">

                    <div class="admin-panel-header">

                        <div>

                            <h2 class="admin-panel-title">
                                Recent Mobile Feed Activity
                            </h2>

                            <p class="admin-panel-description">
                                Latest manual and scheduled feeds triggered from the mobile app.
                            </p>

                        </div>

                        <a href="{{ route('mobile.dashboard') }}"
                           class="admin-panel-link">
                            Open Mobile App ?
                        </a>

                    </div>


                    <div class="admin-table-scroll">

                        <table class="admin-table">

                            <thead>

                                <tr>
                                    <th>DEVICE ID</th>
                                    <th>USER</th>
                                    <th>PORTION</th>
                                    <th>SOURCE</th>
                                    <th>RESULT</th>
                                    <th>DATE</th>
                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($recentFeedEvents as $event)

                                    <tr>

                                        <td class="admin-table-primary">
                                            {{ $event->device_id }}
                                        </td>

                                        <td>
                                            {{ $event->user?->name ?? 'System' }}
                                        </td>

                                        <td class="admin-table-primary">
                                            {{ $event->portion_g }} g
                                        </td>

                                        <td>
                                            {{ ucfirst($event->source) }}
                                        </td>

                                        <td>
                                            <span class="admin-status {{ $event->result === 'completed' ? 'admin-status-active' : ($event->result === 'failed' ? 'admin-status-critical' : 'admin-status-maintenance') }}">
                                                {{ ucfirst($event->result) }}
                                            </span>
                                        </td>

                                        <td class="admin-table-muted">
                                            {{ $event->created_at->format('M d, Y h:i A') }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="admin-empty">
                                            No mobile feed events recorded yet.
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
