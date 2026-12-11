
@extends('layouts.public')

@section('title', 'Hardware Package and Pricing | FeedSense')

@section('description', 'Explore the FeedSense Basic Package, hardware inclusions, price, and installation.')

@section('content')

<style>
    .hardware-page {
        font-family: 'Figtree', sans-serif;
        color: #374151;
    }

    .hardware-page *,
    .hardware-page *::before,
    .hardware-page *::after {
        box-sizing: border-box;
    }

    .hw-section {
        width: 100%;
        padding: 88px 24px;
    }

    .hw-white {
        background: #ffffff;
    }

    .hw-blue {
        background: #F1F6FC;
    }

    .hw-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .hw-narrow {
        max-width: 900px;
    }

    .hw-center {
        text-align: center;
    }

    .hw-label {
        display: block;
        margin-bottom: 22px;
        color: #2585C7;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 2px;
        line-height: 1.5;
        text-transform: uppercase;
    }

    .hw-title {
        max-width: 950px;
        margin: 0 auto;
        color: #142D4A;
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 800;
        line-height: 1.2;
    }

    .hw-heading {
        margin: 0 auto;
        color: #142D4A;
        font-size: clamp(28px, 3vw, 38px);
        font-weight: 800;
        line-height: 1.25;
    }

    .hw-copy {
        max-width: 760px;
        margin: 22px auto 0;
        color: #64748B;
        font-size: 17px;
        line-height: 1.9;
    }


    /* DARK BLUE HERO */
    .hw-hero {
        position: relative;
        display: flex;
        min-height: 345px;
        align-items: center;
        overflow: hidden;
        isolation: isolate;
        padding: 58px 24px;
        background: #142D4A;
    }

    .hw-hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .hw-hero-text {
        max-width: 780px;
    }

    .hw-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 16px;
        border: 1px solid rgba(191,219,254,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.10);
        color: #BFE4FF;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.1px;
    }

    .hw-hero-dot {
        width: 9px;
        height: 9px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #38BDF8;
        box-shadow: 0 0 10px rgba(56,189,248,.55);
    }

    .hw-hero-title {
        margin-top: 25px;
        color: white;
        font-size: clamp(34px,4vw,46px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.8px;
    }

    .hw-highlight {
        color: #7DD3FC;
    }

    .hw-hero-description {
        max-width: 700px;
        margin-top: 18px;
        color: #DCEBFA;
        font-size: 17px;
        line-height: 1.8;
    }

    .hw-hero-decor {
        position: absolute;
        z-index: 0;
        border: 34px solid rgba(125,211,252,.10);
        border-radius: 50%;
        pointer-events: none;
    }

    .hw-circle-one {
        width: 380px;
        height: 380px;
        top: -185px;
        right: -110px;
    }

    .hw-circle-two {
        width: 365px;
        height: 365px;
        right: 24%;
        bottom: -255px;
        border-width: 32px;
        border-color: rgba(125,211,252,.09);
    }

    .hw-circle-three {
        width: 260px;
        height: 260px;
        top: -180px;
        right: 36%;
        border-width: 25px;
        border-color: rgba(255,255,255,.045);
    }

    .hw-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-start;
        gap: 14px;
        margin-top: 28px;
    }

    .hw-button {
        display: inline-flex;
        min-width: 230px;
        min-height: 56px;
        align-items: center;
        justify-content: center;
        padding: 14px 25px;
        border: 2px solid #2585C7;
        border-radius: 10px;
        background: #2585C7;
        color: white;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.4;
        text-align: center;
        text-decoration: none;
        transition: all .2s ease;
    }

    .hw-button:hover {
        transform: translateY(-2px);
        background: #1D6FA8;
        border-color: #1D6FA8;
    }

    .hw-button-outline {
        background: transparent;
        border-color: rgba(255,255,255,.8);
        color: white;
    }

    .hw-button-outline:hover {
        background: white;
        border-color: white;
        color: #142D4A;
    }

    .hw-hero-benefits {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 24px;
        margin-top: 27px;
        color: #DCEBFA;
        font-size: 13px;
    }

    .hw-hero-benefit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .hw-hero-benefit span {
        color: #7DD3FC;
        font-size: 16px;
        font-weight: 800;
    }


    /* HARDWARE INCLUSIONS */
    .hw-section-heading {
        margin-bottom: 50px;
        text-align: center;
    }

    .hw-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 28px;
    }

    .hw-card {
        height: 100%;
        padding: 34px;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        background: white;
        box-shadow: 0 5px 18px rgba(20,45,74,.045);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .hw-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(20,45,74,.08);
    }

    .hw-icon {
        display: flex;
        width: 64px;
        height: 64px;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #E6F2FC;
        font-size: 30px;
    }

    .hw-card-title {
        margin-top: 25px;
        color: #142D4A;
        font-size: 21px;
        font-weight: 800;
        line-height: 1.35;
    }

    .hw-card-description {
        margin-top: 15px;
        color: #64748B;
        font-size: 15px;
        line-height: 1.85;
    }

    .hw-feature-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-top: 24px;
        padding: 0;
        list-style: none;
    }

    .hw-feature-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #475569;
        font-size: 14px;
        line-height: 1.7;
    }

    .hw-check {
        display: flex;
        width: 23px;
        height: 23px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E4F2FC;
        color: #2585C7;
        font-size: 13px;
        font-weight: 800;
    }


    /* BASIC PACKAGE AND PRICE */
    .hw-pricing-card {
        width: 100%;
        max-width: 900px;
        margin: 50px auto 0;
        overflow: hidden;
        border: 1px solid #DCEAF7;
        border-radius: 22px;
        background: white;
        box-shadow: 0 12px 35px rgba(20,45,74,.08);
    }

    .hw-pricing-header {
        padding: 40px 30px;
        background: #142D4A;
        text-align: center;
    }

    .hw-available-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 20px;
        border-radius: 30px;
        background: #E4F2FC;
        color: #2585C7;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .hw-package-name {
        margin-top: 23px;
        color: white;
        font-size: 34px;
        font-weight: 800;
        line-height: 1.25;
    }

    .hw-package-tagline {
        margin-top: 13px;
        color: #DCEBFA;
        font-size: 16px;
        line-height: 1.7;
    }

    .hw-price-area {
        padding: 42px 30px;
        border-bottom: 1px solid #E5E7EB;
        background: #F8FBFF;
        text-align: center;
    }

    .hw-price-label {
        color: #64748B;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .hw-price-value {
        margin-top: 18px;
        color: #142D4A;
        font-size: clamp(34px,5vw,48px);
        font-weight: 800;
        line-height: 1.2;
    }

    .hw-price-pending {
        margin-top: 18px;
        color: #2585C7;
        font-size: clamp(26px,4vw,36px);
        font-weight: 800;
        line-height: 1.3;
    }

    .hw-price-note {
        max-width: 550px;
        margin: 16px auto 0;
        color: #64748B;
        font-size: 14px;
        line-height: 1.8;
    }

    .hw-pricing-body {
        padding: 40px;
    }

    .hw-includes-title {
        color: #142D4A;
        font-size: 21px;
        font-weight: 800;
    }

    .hw-package-summary {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 20px 30px;
        margin-top: 28px;
    }

    .hw-summary-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #475569;
        font-size: 15px;
        line-height: 1.7;
    }

    .hw-pricing-cta {
        margin-top: 38px;
        padding-top: 32px;
        border-top: 1px solid #E5E7EB;
        text-align: center;
    }

    .hw-pricing-cta p {
        max-width: 600px;
        margin: 17px auto 0;
        color: #64748B;
        font-size: 13px;
        line-height: 1.8;
    }


    /* PURCHASE PROCESS */
    .hw-process-grid {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 25px;
    }

    .hw-process-card {
        height: 100%;
        padding: 32px;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        background: white;
    }

    .hw-process-number {
        display: flex;
        width: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E4F2FC;
        color: #2585C7;
        font-size: 18px;
        font-weight: 800;
    }

    .hw-process-title {
        margin-top: 23px;
        color: #142D4A;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.35;
    }

    .hw-process-copy {
        margin-top: 14px;
        color: #64748B;
        font-size: 15px;
        line-height: 1.85;
    }


    /* FINAL CTA */
    .hw-final {
        padding: 90px 24px;
        background: #142D4A;
        text-align: center;
    }

    .hw-final .hw-label {
        color: #93C5FD;
    }

    .hw-final .hw-heading {
        color: white;
    }

    .hw-final .hw-copy {
        color: #DCEBFA;
    }

    .hw-final .hw-button-outline {
        border-color: white;
        background: white;
        color: #142D4A;
    }

    .hw-final .hw-button-outline:hover {
        background: #EAF4FC;
    }


    /* RESPONSIVE */
    @media (max-width: 850px) {
        .hw-process-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .hw-section {
            padding: 65px 20px;
        }

        .hw-hero {
            min-height: auto;
            padding: 65px 22px;
        }

        .hw-final {
            padding: 75px 20px;
        }

        .hw-grid,
        .hw-package-summary {
            grid-template-columns: 1fr;
        }

        .hw-card {
            padding: 26px;
        }

        .hw-pricing-header {
            padding: 34px 22px;
        }

        .hw-pricing-body {
            padding: 27px 22px;
        }

        .hw-price-area {
            padding: 34px 22px;
        }

        .hw-package-name {
            font-size: 29px;
        }

        .hw-actions {
            flex-direction: column;
            align-items: flex-start;
        }

        .hw-button {
            width: 100%;
            max-width: 330px;
        }

        .hw-hero-title {
            font-size: 34px;
        }

        .hw-hero-description {
            font-size: 16px;
        }

        .hw-hero-benefits {
            flex-direction: column;
            gap: 9px;
        }

        .hw-circle-one {
            right: -260px;
        }

        .hw-circle-two {
            right: -160px;
        }
    }
</style>


<div class="hardware-page">


    <!-- ======================================
         HERO
    ======================================= -->

    <section class="hw-section hw-hero">

        <div class="hw-hero-decor hw-circle-one" aria-hidden="true"></div>
        <div class="hw-hero-decor hw-circle-two" aria-hidden="true"></div>
        <div class="hw-hero-decor hw-circle-three" aria-hidden="true"></div>

        <div class="hw-hero-content">

            <div class="hw-hero-text">

                <span class="hw-hero-badge">
                    <span class="hw-hero-dot"></span>
                    FEEDSENSE FARMER PROGRAM
                </span>

                <h1 class="hw-hero-title">
                    Everything Your Fishpond Needs to Stay
                    <span class="hw-highlight">Connected.</span>
                </h1>

                <p class="hw-hero-description">
                    Explore the FeedSense Basic Package, including
                    automated fish feeding, mobile app control,
                    system connectivity, and installation.
                </p>

                <div class="hw-actions">

                    <a href="{{ asset('FeedSense.apk') }}"
                       class="hw-button">
                        Download Android APK
                    </a>

                    <a href="#package-pricing"
                       class="hw-button hw-button-outline">
                        View Basic Package Price
                    </a>

                </div>

                <div class="hw-hero-benefits">

                    <div class="hw-hero-benefit">
                        <span>✓</span>
                        Active Pond Monitoring
                    </div>

                    <div class="hw-hero-benefit">
                        <span>✓</span>
                        Automated Fish Feeding
                    </div>

                    <div class="hw-hero-benefit">
                        <span>✓</span>
                        Installation Included
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ======================================
         PACKAGE OVERVIEW
    ======================================= -->

    <section class="hw-section hw-white">

        <div class="hw-container hw-narrow hw-center">

            <span class="hw-label">
                Package Overview
            </span>

            <h2 class="hw-heading">
                One Complete System for Fishpond Management
            </h2>

            <p class="hw-copy">
                The FeedSense Basic Package combines essential
                mobile-controlled automated fish feeding and live pond monitoring.
                Its connected components help farmers observe
                pond conditions and organize routine feeding activities.
            </p>

        </div>

    </section>


    <!-- ======================================
         HARDWARE AND SYSTEM INCLUSIONS
    ======================================= -->

    <section class="hw-section hw-blue">

        <div class="hw-container">

            <div class="hw-section-heading">

                <span class="hw-label">
                    Hardware and System Inclusions
                </span>

                <h2 class="hw-heading">
                    What Is Included in FeedSense
                </h2>

                <p class="hw-copy">
                    The package brings together four essential
                    functions for monitoring, feeding, connectivity,
                    and installation.
                </p>

            </div>


            <div class="hw-grid">


                <!-- POND FEEDER MONITORING -->
                <article class="hw-card">

                    <div class="hw-icon">📡</div>

                    <h3 class="hw-card-title">
                        Active Pond Monitoring
                    </h3>

                    <p class="hw-card-description">
                        Monitor active paired ponds and live ESP32 feeder connectivity
                        directly from the web dashboard.
                    </p>

                    <ul class="hw-feature-list">

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Wi-Fi &amp; Bluetooth feeder control</span>
                        </li>

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Eco Sleep battery optimization</span>
                        </li>

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Recorded monitoring information</span>
                        </li>

                    </ul>

                </article>


                <!-- AUTOMATED FEEDING -->
                <article class="hw-card">

                    <div class="hw-icon">🐟</div>

                    <h3 class="hw-card-title">
                        Automated Fish Feeding
                    </h3>

                    <p class="hw-card-description">
                        Organize feeding activities through scheduled
                        feeding and automated feeder operation.
                    </p>

                    <ul class="hw-feature-list">

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Scheduled feeding management</span>
                        </li>

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Automated feeder operation</span>
                        </li>

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Feeding activity records</span>
                        </li>

                    </ul>

                </article>


                <!-- CONNECTIVITY -->
                <article class="hw-card">

                    <div class="hw-icon">📡</div>

                    <h3 class="hw-card-title">
                        System Control and Connectivity
                    </h3>

                    <p class="hw-card-description">
                        Connect monitoring and feeding functions
                        with the FeedSense management application.
                    </p>

                    <ul class="hw-feature-list">

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Communication between system components</span>
                        </li>

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Connection to the monitoring application</span>
                        </li>

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Centralized fishpond information</span>
                        </li>

                    </ul>

                </article>


                <!-- INSTALLATION -->
                <article class="hw-card">

                    <div class="hw-icon">🛠️</div>

                    <h3 class="hw-card-title">
                        Hardware Setup and Installation
                    </h3>

                    <p class="hw-card-description">
                        Installation is included to help prepare
                        the system for use at the farmer's fishpond.
                    </p>

                    <ul class="hw-feature-list">

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Hardware setup</span>
                        </li>

                        <li>
                            <span class="hw-check">✓</span>
                            <span>System connection and configuration</span>
                        </li>

                        <li>
                            <span class="hw-check">✓</span>
                            <span>Installation at the fishpond</span>
                        </li>

                    </ul>

                </article>


            </div>

        </div>

    </section>


    <!-- ======================================
         BASIC PACKAGE AND PRICING
    ======================================= -->

    <section id="package-pricing" class="hw-section hw-white">

        <div class="hw-container">

            <div class="hw-center">

                <span class="hw-label">
                    Package and Pricing
                </span>

                <h2 class="hw-heading">
                    FeedSense Basic
                </h2>

                <p class="hw-copy">
                    One package containing the essential tools
                    for smarter fishpond monitoring and feeding.
                </p>

            </div>


            <!-- BASIC PACKAGE CARD -->
            <div class="hw-pricing-card">


                <!-- PACKAGE HEADER -->
                <div class="hw-pricing-header">

                    <span class="hw-available-badge">
                        Currently Available
                    </span>

                    <h3 class="hw-package-name">
                        FeedSense Basic
                    </h3>

                    <p class="hw-package-tagline">
                        Essential tools for smarter fishpond management
                    </p>

                </div>


                <!-- PRICE -->
                <div class="hw-price-area">

                    <p class="hw-price-label">
                        Package Price
                    </p>

                    @if(isset($packagePrice) && is_numeric($packagePrice) && $packagePrice !== '')

                        <div class="hw-price-value">
                            ₱{{ number_format((float) $packagePrice, 2) }}
                        </div>

                        <p class="hw-price-note">
                            Official FeedSense Basic Package price
                        </p>

                    @else

                        <div class="hw-price-pending">
                            Price to be announced
                        </div>

                        <p class="hw-price-note">
                            The official package amount will be published
                            once confirmed by the FeedSense team.
                        </p>

                    @endif

                </div>


                <!-- PACKAGE SUMMARY -->
                <div class="hw-pricing-body">

                    <h4 class="hw-includes-title">
                        Your Basic Package Includes
                    </h4>

                    <div class="hw-package-summary">

                        <div class="hw-summary-item">
                            <span class="hw-check">✓</span>
                            <span>
                                ESP32 automated feeder with servo jam-recovery and mobile app control
                            </span>
                        </div>

                        <div class="hw-summary-item">
                            <span class="hw-check">✓</span>
                            <span>
                                Automated fish feeding and schedule management
                            </span>
                        </div>

                        <div class="hw-summary-item">
                            <span class="hw-check">✓</span>
                            <span>
                                FeedSense monitoring and management application
                            </span>
                        </div>

                        <div class="hw-summary-item">
                            <span class="hw-check">✓</span>
                            <span>
                                Alerts and notifications
                            </span>
                        </div>

                        <div class="hw-summary-item">
                            <span class="hw-check">✓</span>
                            <span>
                                Hardware setup and installation
                            </span>
                        </div>

                    </div>


                    <!-- APPLY CTA -->
                    <div class="hw-pricing-cta">

                        <a href="{{ asset('FeedSense.apk') }}"
                           class="hw-button">
                            Download Android APK
                        </a>

                        <p>
                            Submitting an application does not mean
                            a package has been purchased. Applications
                            are reviewed before approval and payment
                            instructions are provided.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ======================================
         APPLICATION AND PAYMENT PROCESS
    ======================================= -->

    <section class="hw-section hw-blue">

        <div class="hw-container">

            <div class="hw-section-heading">

                <span class="hw-label">
                    Application and Payment
                </span>

                <h2 class="hw-heading">
                    How to Get Your FeedSense Package
                </h2>

                <p class="hw-copy">
                    The application is reviewed first.
                    Payment follows after approval.
                </p>

            </div>


            <div class="hw-process-grid">


                <!-- STEP 1 -->
                <div class="hw-process-card">

                    <div class="hw-process-number">1</div>

                    <h3 class="hw-process-title">
                        Submit Your Application
                    </h3>

                    <p class="hw-process-copy">
                        Provide your personal and fishpond information
                        through the FeedSense application form.
                    </p>

                </div>


                <!-- STEP 2 -->
                <div class="hw-process-card">

                    <div class="hw-process-number">2</div>

                    <h3 class="hw-process-title">
                        Wait for Application Approval
                    </h3>

                    <p class="hw-process-copy">
                        The FeedSense administrator reviews your
                        application and provides the decision
                        and next instructions.
                    </p>

                </div>


                <!-- STEP 3 -->
                <div class="hw-process-card">

                    <div class="hw-process-number">3</div>

                    <h3 class="hw-process-title">
                        Complete Payment
                    </h3>

                    <p class="hw-process-copy">
                        Follow the payment instructions provided
                        after approval and complete the package
                        purchase process.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- ======================================
         FINAL CTA
    ======================================= -->

    <section class="hw-section hw-final">

        <div class="hw-container hw-narrow">

            <span class="hw-label">
                Get Started
            </span>

            <h2 class="hw-heading">
                Bring Smarter Technology to Your Fishpond
            </h2>

            <p class="hw-copy">
                Explore the FeedSense Basic Package and submit
                your application to begin the review process.
            </p>

            <div class="hw-actions" style="justify-content:center;">

                <a href="{{ asset('FeedSense.apk') }}"
                   class="hw-button hw-button-outline">
                    Download Android APK
                </a>

            </div>

        </div>

    </section>


</div>

@endsection
