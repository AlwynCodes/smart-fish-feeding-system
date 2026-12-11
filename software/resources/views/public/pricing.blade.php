
@extends('layouts.public')

@section('title', 'Pricing | FeedSense')

@section('description', 'Explore the FeedSense Basic Package, its inclusions, installation, and application process.')

@section('content')

<style>
    .pricing-page {
        font-family: 'Figtree', sans-serif;
        color: #374151;
    }

    .pricing-page *,
    .pricing-page *::before,
    .pricing-page *::after {
        box-sizing: border-box;
    }

    .pr-section {
        display: block;
        width: 100%;
        padding: 88px 24px !important;
    }

    .pr-hero {
        padding-top: 100px !important;
        padding-bottom: 100px !important;
        background: #F1F6FC;
    }

    .pr-white {
        background: #ffffff;
    }

    .pr-blue {
        background: #F1F6FC;
    }

    .pr-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .pr-narrow {
        max-width: 900px;
    }

    .pr-center {
        text-align: center;
    }

    .pr-label {
        display: block;
        margin-bottom: 22px;
        color: #2585C7;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 2px;
        line-height: 1.5;
        text-transform: uppercase;
    }

    .pr-title {
        max-width: 950px;
        margin: 0 auto;
        color: #142D4A;
        font-size: clamp(32px, 4vw, 48px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.8px;
    }

    .pr-heading {
        margin: 0 auto;
        color: #142D4A;
        font-size: clamp(28px, 3vw, 38px);
        font-weight: 800;
        line-height: 1.25;
    }

    .pr-description {
        max-width: 780px;
        margin: 25px auto 0;
        color: #64748B;
        font-size: 17px;
        line-height: 1.9;
    }

    .pr-hero-description {
        max-width: 800px;
        margin: 28px auto 0;
        color: #556477;
        font-size: 18px;
        line-height: 1.9;
    }

    .pr-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-top: 42px;
    }

    .pr-button {
        display: inline-flex;
        min-width: 245px;
        min-height: 58px;
        align-items: center;
        justify-content: center;
        padding: 15px 28px;
        border: 2px solid #2585C7;
        border-radius: 11px;
        background: #2585C7;
        color: white;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.4;
        text-align: center;
        text-decoration: none;
        transition: all .2s ease;
    }

    .pr-button:hover {
        transform: translateY(-2px);
        background: #1D6FA8;
        border-color: #1D6FA8;
    }

    .pr-button-outline {
        background: white;
        color: #2585C7;
    }

    .pr-button-outline:hover {
        background: #2585C7;
        color: white;
    }

    .pr-section-heading {
        margin-bottom: 55px;
        text-align: center;
    }

    /* MAIN PACKAGE CARD */
    .pr-package-card {
        width: 100%;
        max-width: 850px;
        margin: 55px auto 0;
        overflow: hidden;
        border: 1px solid #DCEAF7;
        border-radius: 22px;
        background: white;
        box-shadow: 0 12px 35px rgba(20, 45, 74, .08);
    }

    .pr-package-header {
        padding: 42px 32px;
        background: #142D4A;
        text-align: center;
    }

    .pr-available {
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

    .pr-package-name {
        margin-top: 25px;
        color: white;
        font-size: 34px;
        font-weight: 800;
        line-height: 1.25;
    }

    .pr-package-tagline {
        margin-top: 14px;
        color: #DCEBFA;
        font-size: 16px;
        line-height: 1.7;
    }

    /* PRICE AREA */
    .pr-price-area {
        padding: 42px 30px;
        border-bottom: 1px solid #E5E7EB;
        background: #F8FBFF;
        text-align: center;
    }

    .pr-price-label {
        color: #64748B;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .pr-price-value {
        margin-top: 20px;
        color: #142D4A;
        font-size: clamp(32px, 5vw, 48px);
        font-weight: 800;
        line-height: 1.2;
    }

    .pr-price-pending {
        margin-top: 20px;
        color: #2585C7;
        font-size: clamp(25px, 4vw, 36px);
        font-weight: 800;
        line-height: 1.3;
    }

    .pr-price-note {
        max-width: 550px;
        margin: 17px auto 0;
        color: #64748B;
        font-size: 14px;
        line-height: 1.8;
    }

    /* PACKAGE DETAILS */
    .pr-package-body {
        padding: 42px;
    }

    .pr-subheading {
        color: #142D4A;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.35;
    }

    .pr-body-copy {
        margin-top: 15px;
        color: #64748B;
        font-size: 15px;
        line-height: 1.85;
    }

    .pr-feature-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 30px;
        margin-top: 35px;
    }

    .pr-feature {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        color: #475569;
        font-size: 15px;
        line-height: 1.7;
    }

    .pr-check {
        display: flex;
        width: 25px;
        height: 25px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E4F2FC;
        color: #2585C7;
        font-size: 14px;
        font-weight: 800;
    }

    .pr-package-cta {
        margin-top: 45px;
        padding-top: 38px;
        border-top: 1px solid #E5E7EB;
        text-align: center;
    }

    .pr-package-cta p {
        max-width: 560px;
        margin: 18px auto 0;
        color: #64748B;
        font-size: 13px;
        line-height: 1.8;
    }

    /* PURCHASE PROCESS */
    .pr-process-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
    }

    .pr-process-card {
        height: 100%;
        padding: 32px;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        background: white;
    }

    .pr-process-number {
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

    .pr-process-title {
        margin-top: 24px;
        color: #142D4A;
        font-size: 20px;
        font-weight: 800;
        line-height: 1.35;
    }

    .pr-process-copy {
        margin-top: 15px;
        color: #64748B;
        font-size: 15px;
        line-height: 1.85;
    }

    /* FAQ */
    .pr-faq-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 48px;
    }

    .pr-faq {
        padding: 24px 27px;
        border: 1px solid #E2E8F0;
        border-radius: 13px;
        background: white;
    }

    .pr-faq summary {
        color: #142D4A;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.6;
        cursor: pointer;
    }

    .pr-faq p {
        margin-top: 18px;
        color: #64748B;
        font-size: 15px;
        line-height: 1.85;
    }

    /* FINAL CTA */
    .pr-final {
        padding: 92px 24px !important;
        background: #142D4A;
        text-align: center;
    }

    .pr-final .pr-title {
        color: white;
    }

    .pr-final .pr-hero-description {
        color: #DCEBFA;
    }

    .pr-final .pr-label {
        color: #93C5FD;
    }

    .pr-final .pr-button-outline {
        border-color: white;
        background: white;
        color: #142D4A;
    }

    .pr-final .pr-button-outline:hover {
        background: #EAF4FC;
    }

    @media (max-width: 850px) {
        .pr-process-grid {
            grid-template-columns: 1fr;
        }

        .pr-process-card {
            padding: 27px;
        }
    }

    @media (max-width: 640px) {
        .pr-section {
            padding: 65px 20px !important;
        }

        .pr-hero {
            padding-top: 75px !important;
            padding-bottom: 75px !important;
        }

        .pr-final {
            padding: 75px 20px !important;
        }

        .pr-feature-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .pr-package-header {
            padding: 34px 22px;
        }

        .pr-package-body {
            padding: 27px 22px;
        }

        .pr-price-area {
            padding: 34px 22px;
        }

        .pr-package-name {
            font-size: 29px;
        }

        .pr-actions {
            flex-direction: column;
        }

        .pr-button {
            width: 100%;
            max-width: 330px;
        }

        .pr-faq {
            padding: 21px;
        }
    }
</style>


<div class="pricing-page">


    <!-- ======================================
         PAGE HERO
    ======================================= -->

    <section class="pr-section pr-hero">

        <div class="pr-container pr-narrow pr-center">

            <span class="pr-label">
                FeedSense Package
            </span>

            <h1 class="pr-title">
                Simple and Transparent Pricing
            </h1>

            <p class="pr-hero-description">
                Explore the currently available FeedSense package
                and understand what is included before submitting
                your application.
            </p>

            <div class="pr-actions">

                <a href="{{ asset('FeedSense.apk') }}"
                   class="pr-button">
                    Download Android APK
                </a>

                <a href="{{ route('pages.hardware-package') }}"
                   class="pr-button pr-button-outline">
                    View Hardware Package
                </a>

            </div>

        </div>

    </section>


    <!-- ======================================
         AVAILABLE PACKAGE
    ======================================= -->

    <section class="pr-section pr-white">

        <div class="pr-container">

            <div class="pr-section-heading">

                <span class="pr-label">
                    Currently Available
                </span>

                <h2 class="pr-heading">
                    Choose Your FeedSense Package
                </h2>

                <p class="pr-description">
                    FeedSense currently offers one package that
                    brings essential fishpond monitoring and
                    automated feeding functions together.
                </p>

            </div>


            <!-- BASIC PACKAGE CARD -->
            <div class="pr-package-card">


                <!-- DARK PACKAGE HEADER -->
                <div class="pr-package-header">

                    <span class="pr-available">
                        Available Package
                    </span>

                    <h3 class="pr-package-name">
                        FeedSense Basic
                    </h3>

                    <p class="pr-package-tagline">
                        Essential tools for smarter fishpond management
                    </p>

                </div>


                <!-- PRICE DISPLAY -->
                <div class="pr-price-area">

                    <p class="pr-price-label">
                        Package Price
                    </p>

                    @if(isset($packagePrice) && is_numeric($packagePrice) && $packagePrice !== '')

                        <div class="pr-price-value">
                            ₱{{ number_format((float) $packagePrice, 2) }}
                        </div>

                        <p class="pr-price-note">
                            Official FeedSense package price
                        </p>

                    @else

                        <div class="pr-price-pending">
                            Price to be announced
                        </div>

                        <p class="pr-price-note">
                            The official package amount will be published
                            once confirmed by the FeedSense team.
                        </p>

                    @endif

                </div>


                <!-- PACKAGE INCLUSIONS -->
                <div class="pr-package-body">

                    <h4 class="pr-subheading">
                        What's Included
                    </h4>

                    <p class="pr-body-copy">
                        The FeedSense Basic Package is designed to
                        support important everyday fishpond management
                        functions.
                    </p>


                    <div class="pr-feature-grid">

                        <div class="pr-feature">
                            <span class="pr-check">✓</span>
                            <span>Active pond monitoring</span>
                        </div>

                        <div class="pr-feature">
                            <span class="pr-check">✓</span>
                            <span>Mobile app feeding &amp; schedules (Cloud &amp; Bluetooth)</span>
                        </div>

                        <div class="pr-feature">
                            <span class="pr-check">✓</span>
                            <span>Wi-Fi setup &amp; MAC-based pond pairing</span>
                        </div>

                        <div class="pr-feature">
                            <span class="pr-check">✓</span>
                            <span>Automated fish feeding</span>
                        </div>

                        <div class="pr-feature">
                            <span class="pr-check">✓</span>
                            <span>Feeding schedule management</span>
                        </div>

                        <div class="pr-feature">
                            <span class="pr-check">✓</span>
                            <span>Monitoring and management application</span>
                        </div>

                        <div class="pr-feature">
                            <span class="pr-check">✓</span>
                            <span>Alerts and notifications</span>
                        </div>

                        <div class="pr-feature">
                            <span class="pr-check">✓</span>
                            <span>Hardware installation</span>
                        </div>

                    </div>


                    <!-- PACKAGE CTA -->
                    <div class="pr-package-cta">

                        <a href="{{ asset('FeedSense.apk') }}"
                           class="pr-button">
                            Apply for This Package
                        </a>

                        <p>
                            Applications are reviewed before approval
                            and payment instructions are provided.
                            Submitting an application does not
                            automatically mean a purchase has been made.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ======================================
         APPLICATION AND PAYMENT PROCESS
    ======================================= -->

    <section class="pr-section pr-blue">

        <div class="pr-container">

            <div class="pr-section-heading">

                <span class="pr-label">
                    Application and Payment
                </span>

                <h2 class="pr-heading">
                    Understand the Purchase Process
                </h2>

                <p class="pr-description">
                    Submitting an application is the first step.
                    Payment takes place after the application has
                    been reviewed and approved.
                </p>

            </div>


            <div class="pr-process-grid">


                <!-- STEP 1 -->
                <div class="pr-process-card">

                    <div class="pr-process-number">
                        1
                    </div>

                    <h3 class="pr-process-title">
                        Submit an Application
                    </h3>

                    <p class="pr-process-copy">
                        Provide your personal and fishpond information
                        through the FeedSense application form.
                    </p>

                </div>


                <!-- STEP 2 -->
                <div class="pr-process-card">

                    <div class="pr-process-number">
                        2
                    </div>

                    <h3 class="pr-process-title">
                        Wait for Approval
                    </h3>

                    <p class="pr-process-copy">
                        The FeedSense administrator reviews your
                        application and provides the decision
                        and next instructions.
                    </p>

                </div>


                <!-- STEP 3 -->
                <div class="pr-process-card">

                    <div class="pr-process-number">
                        3
                    </div>

                    <h3 class="pr-process-title">
                        Complete Payment
                    </h3>

                    <p class="pr-process-copy">
                        Follow the payment instructions provided
                        after approval and complete the package
                        purchase process.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- ======================================
         FREQUENTLY ASKED QUESTIONS
    ======================================= -->

    <section class="pr-section pr-white">

        <div class="pr-container pr-narrow">

            <div class="pr-center">

                <span class="pr-label">
                    Helpful Information
                </span>

                <h2 class="pr-heading">
                    Frequently Asked Questions
                </h2>

                <p class="pr-description">
                    Find answers to common questions about
                    the FeedSense package and application process.
                </p>

            </div>


            <div class="pr-faq-list">


                <details class="pr-faq">

                    <summary>
                        Does submitting an application mean I have purchased a package?
                    </summary>

                    <p>
                        No. An application is submitted for review.
                        The purchase and payment process takes place
                        after the application is approved.
                    </p>

                </details>


                <details class="pr-faq">

                    <summary>
                        Is hardware installation included?
                    </summary>

                    <p>
                        Yes. Installation is included in the
                        FeedSense package.
                    </p>

                </details>


                <details class="pr-faq">

                    <summary>
                        What does FeedSense monitor on the website?
                    </summary>

                    <p>
                        The website monitors active paired ponds, live ESP32 feeder
                        online and Eco Sleep status, and recent mobile feeding activity.
                    </p>

                </details>


                <details class="pr-faq">

                    <summary>
                        Are other packages available?
                    </summary>

                    <p>
                        The Basic Package is the currently available
                        offering. Additional package options may
                        be introduced in the future.
                    </p>

                </details>


            </div>

        </div>

    </section>


    <!-- ======================================
         FINAL CALL TO ACTION
    ======================================= -->

    <section class="pr-section pr-final">

        <div class="pr-container pr-narrow">

            <span class="pr-label">
                Start Your Application
            </span>

            <h2 class="pr-title">
                Take the First Step Toward Smarter Fishpond Management
            </h2>

            <p class="pr-hero-description">
                Learn about the package, submit your application,
                and let the FeedSense team guide you through
                the process.
            </p>

            <div class="pr-actions">

                <a href="{{ asset('FeedSense.apk') }}"
                   class="pr-button pr-button-outline">
                    Download Android APK
                </a>

                <a href="{{ route('pages.hardware-package') }}"
                   class="pr-button pr-button-outline">
                    Explore Hardware
                </a>

            </div>

        </div>

    </section>

</div>

@endsection
