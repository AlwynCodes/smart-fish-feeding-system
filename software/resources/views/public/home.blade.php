
@extends('layouts.public')

@section('title', 'FeedSense | Smart Fishpond Management')

@section('description', 'Monitor your fishpond, manage feeding, and keep track of water quality with FeedSense smart technology.')

@section('content')

<style>
    .fs-button {
        display: inline-flex;
        min-width: 220px;
        min-height: 54px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 26px;
        border: 2px solid transparent;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.4;
        text-align: center;
        text-decoration: none;
        white-space: normal;
        transition: all 0.2s ease;
    }

    .fs-button:hover {
        transform: translateY(-2px);
    }

    .fs-button-primary {
        background-color: #2585C7;
        border-color: #2585C7;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(37, 133, 199, 0.15);
    }

    .fs-button-primary:hover {
        background-color: #1D6FA8;
        border-color: #1D6FA8;
    }

    .fs-button-outline {
        background-color: #ffffff;
        border-color: #2585C7;
        color: #2585C7;
    }

    .fs-button-outline:hover {
        background-color: #2585C7;
        color: #ffffff;
    }

    .fs-section-label {
        display: inline-block;
        color: #2585C7;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .fs-card {
        height: 100%;
        padding: 30px;
        border: 1px solid #E5E7EB;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 3px 12px rgba(20, 45, 74, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .fs-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(20, 45, 74, 0.08);
    }

    .fs-section-copy {
        max-width: 680px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.85;
    }

    @media (max-width: 640px) {
        .fs-button {
            width: 100%;
            max-width: 320px;
        }

        .fs-card {
            padding: 24px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .fs-button,
        .fs-card {
            transition: none;
        }
    }
</style>


<!-- ==========================================
     HERO SECTION
=========================================== -->

<section id="home" class="overflow-hidden bg-white">

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 md:grid-cols-2 md:gap-16 md:py-20 lg:py-24">

        <!-- HERO TEXT -->
        <div class="max-w-2xl">

            <span class="inline-flex rounded-full bg-blue-50 px-5 py-3 text-sm font-semibold text-[#2585C7]">
                Smart Fishpond Management System
            </span>

            <h1 class="mt-7 text-4xl font-extrabold leading-tight tracking-tight text-[#142D4A] sm:text-5xl lg:text-6xl">
                Smarter Fishpond Management Starts Here.
            </h1>

            <p class="mt-7 max-w-xl text-lg leading-8 text-gray-600">
                Take better control of your fishpond through smart monitoring,
                automated feeding, and real-time water quality information.
                FeedSense helps make fishpond management more convenient and informed.
            </p>

            <div class="mt-9 flex flex-wrap items-center gap-4">

                <a href="{{ route('applications.create') }}"
                   class="fs-button fs-button-primary">
                    Apply Now
                </a>

                <a href="#how-it-works"
                   class="fs-button fs-button-outline">
                    Discover How It Works
                </a>

            </div>

            <p class="mt-7 text-sm leading-6 text-gray-500">
                Designed to support smarter and more efficient fishpond management.
            </p>

        </div>


        <!-- HERO VISUAL -->
        <div class="relative mx-auto w-full max-w-xl">

            <div class="absolute -inset-5 rounded-full bg-blue-100 opacity-60 blur-3xl"></div>

            <div class="relative rounded-3xl border border-blue-100 bg-[#F1F6FC] p-5 shadow-xl sm:p-7">

                <img
                    src="{{ asset('images/feedsense-hero.png') }}"
                    alt="FeedSense smart fishpond monitoring system"
                    class="aspect-[4/3] w-full rounded-2xl object-cover"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >

                <!-- FALLBACK VISUAL -->
                <div class="hidden aspect-[4/3] flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-blue-100 to-blue-200 text-center">

                    <div class="px-8">
                        <div class="text-6xl">🐟</div>

                        <p class="mt-5 text-3xl font-bold text-[#142D4A]">
                            FeedSense
                        </p>

                        <p class="mt-3 text-base text-blue-800">
                            Smart Fishpond Monitoring
                        </p>
                    </div>

                </div>


                <!-- MONITORING HIGHLIGHTS -->
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="rounded-xl bg-white p-5 shadow-sm">
                        <p class="text-sm text-gray-500">
                            Water Quality
                        </p>

                        <p class="mt-2 text-lg font-bold text-[#2585C7]">
                            Monitoring
                        </p>
                    </div>

                    <div class="rounded-xl bg-white p-5 shadow-sm">
                        <p class="text-sm text-gray-500">
                            Fish Feeding
                        </p>

                        <p class="mt-2 text-lg font-bold text-[#2585C7]">
                            Automation
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ==========================================
     ABOUT FEEDSENSE
=========================================== -->

<section class="bg-[#F1F6FC] px-6 py-16 md:py-20">

    <div class="mx-auto max-w-4xl text-center">

        <span class="fs-section-label">
            About FeedSense
        </span>

        <h2 class="mt-5 text-3xl font-bold leading-tight text-[#142D4A] sm:text-4xl">
            Technology That Helps You Manage Your Fishpond Better
        </h2>

        <p class="fs-section-copy mt-7 text-lg text-gray-600">
            Managing a fishpond requires attention to feeding practices and
            water conditions. FeedSense brings these important tasks together
            through an integrated system designed to help fish farmers monitor
            their ponds and manage daily operations more efficiently.
        </p>

    </div>

</section>


<!-- ==========================================
     FEATURES
=========================================== -->

<section class="bg-white px-6 py-16 md:py-20">

    <div class="mx-auto max-w-7xl">

        <div class="text-center">

            <span class="fs-section-label">
                What FeedSense Offers
            </span>

            <h2 class="mt-5 text-3xl font-bold leading-tight text-[#142D4A] sm:text-4xl">
                Essential Tools for Smarter Fish Farming
            </h2>

            <p class="fs-section-copy mt-5 text-gray-600">
                Monitor important pond conditions and simplify everyday
                fishpond management with connected technology.
            </p>

        </div>


        <!-- FEATURE CARDS -->
        <div class="mt-12 grid grid-cols-1 gap-7 md:grid-cols-3">

            <!-- WATER QUALITY -->
            <div class="fs-card">

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 text-3xl">
                    💧
                </div>

                <h3 class="mt-7 text-xl font-bold leading-snug text-[#142D4A]">
                    Water Quality Monitoring
                </h3>

                <p class="mt-4 leading-7 text-gray-600">
                    Keep track of important water conditions, including
                    dissolved oxygen and temperature, to help you make
                    informed pond management decisions.
                </p>

            </div>


            <!-- AUTOMATED FEEDING -->
            <div class="fs-card">

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 text-3xl">
                    🐟
                </div>

                <h3 class="mt-7 text-xl font-bold leading-snug text-[#142D4A]">
                    Automated Fish Feeding
                </h3>

                <p class="mt-4 leading-7 text-gray-600">
                    Manage feeding schedules and use automated feeding
                    functionality to support more organized feeding practices.
                </p>

            </div>


            <!-- ALERTS -->
            <div class="fs-card">

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 text-3xl">
                    🔔
                </div>

                <h3 class="mt-7 text-xl font-bold leading-snug text-[#142D4A]">
                    Alerts and Notifications
                </h3>

                <p class="mt-4 leading-7 text-gray-600">
                    Receive notifications about important pond conditions
                    so you can respond when attention is needed.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- ==========================================
     HOW IT WORKS
=========================================== -->

<section id="how-it-works" class="bg-[#F1F6FC] px-6 py-16 md:py-20">

    <div class="mx-auto grid max-w-7xl items-center gap-12 md:grid-cols-2 md:gap-16">

        <!-- PROCESS INTRODUCTION -->
        <div>

            <span class="fs-section-label">
                Simple Process
            </span>

            <h2 class="mt-5 text-3xl font-bold leading-tight text-[#142D4A] sm:text-4xl">
                Getting Started with FeedSense
            </h2>

            <p class="mt-6 text-lg leading-8 text-gray-600">
                From application to installation, FeedSense provides a
                straightforward process for farmers who want to use smart
                technology in managing their fishponds.
            </p>

            <a href="{{ route('applications.create') }}"
               class="fs-button fs-button-primary mt-8">
                Start Your Application
            </a>

        </div>


        <!-- PROCESS STEPS -->
        <div class="space-y-5">

            <!-- STEP 1 -->
            <div class="flex items-start gap-5 rounded-2xl bg-white p-6 shadow-sm">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-[#2585C7]">
                    1
                </div>

                <div class="min-w-0">
                    <h3 class="text-lg font-bold text-[#142D4A]">
                        Submit an Application
                    </h3>

                    <p class="mt-2 leading-7 text-gray-600">
                        Provide your personal and fishpond information.
                    </p>
                </div>

            </div>


            <!-- STEP 2 -->
            <div class="flex items-start gap-5 rounded-2xl bg-white p-6 shadow-sm">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-[#2585C7]">
                    2
                </div>

                <div class="min-w-0">
                    <h3 class="text-lg font-bold text-[#142D4A]">
                        Application Review
                    </h3>

                    <p class="mt-2 leading-7 text-gray-600">
                        Verify your email and wait for administrator approval.
                    </p>
                </div>

            </div>


            <!-- STEP 3 -->
            <div class="flex items-start gap-5 rounded-2xl bg-white p-6 shadow-sm">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-[#2585C7]">
                    3
                </div>

                <div class="min-w-0">
                    <h3 class="text-lg font-bold text-[#142D4A]">
                        Account and Payment
                    </h3>

                    <p class="mt-2 leading-7 text-gray-600">
                        Follow the account setup and payment instructions after approval.
                    </p>
                </div>

            </div>


            <!-- STEP 4 -->
            <div class="flex items-start gap-5 rounded-2xl bg-white p-6 shadow-sm">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-[#2585C7]">
                    4
                </div>

                <div class="min-w-0">
                    <h3 class="text-lg font-bold text-[#142D4A]">
                        Installation and Monitoring
                    </h3>

                    <p class="mt-2 leading-7 text-gray-600">
                        Have your hardware installed and begin monitoring your fishpond.
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- ==========================================
     HARDWARE PACKAGE PREVIEW
=========================================== -->

<section id="hardware-package" class="bg-white px-6 py-16 md:py-20">

    <div class="mx-auto max-w-4xl text-center">

        <span class="fs-section-label">
            The FeedSense System
        </span>

        <h2 class="mt-5 text-3xl font-bold leading-tight text-[#142D4A] sm:text-4xl">
            Explore the Hardware Package
        </h2>

        <p class="fs-section-copy mt-6 text-lg text-gray-600">
            Discover the hardware and technology included in the FeedSense
            package and how they work together to support fishpond management.
        </p>

        <div class="mt-9 flex justify-center">

            <a href="{{ route('pages.hardware-package') }}"
               class="fs-button fs-button-primary">
                View Hardware Package
            </a>

        </div>

    </div>

</section>


<!-- ==========================================
     PRICING PREVIEW
=========================================== -->

<section id="pricing" class="bg-[#F1F6FC] px-6 py-16 md:py-20">

    <div class="mx-auto max-w-4xl text-center">

        <span class="fs-section-label">
            Package and Pricing
        </span>

        <h2 class="mt-5 text-3xl font-bold leading-tight text-[#142D4A] sm:text-4xl">
            Find the Right Package for Your Fishpond
        </h2>

        <p class="fs-section-copy mt-6 text-lg text-gray-600">
            Explore the current FeedSense package, its inclusions, and
            pricing information before submitting your application.
        </p>

        <div class="mt-9 flex justify-center">

            <a href="{{ route('pages.pricing') }}"
               class="fs-button fs-button-outline">
                View Pricing
            </a>

        </div>

    </div>

</section>


<!-- ==========================================
     FINAL CALL TO ACTION
=========================================== -->

<section class="bg-[#142D4A] px-6 py-16 md:py-20">

    <div class="mx-auto max-w-4xl text-center">

        <h2 class="text-3xl font-bold leading-tight text-white sm:text-4xl">
            Ready to Manage Your Fishpond Smarter?
        </h2>

        <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-blue-100">
            Take the first step toward smarter fishpond management.
            Submit your application and let the FeedSense team review your information.
        </p>

        <div class="mt-9 flex justify-center">

            <a href="{{ route('applications.create') }}"
               class="fs-button border-2 border-white bg-white text-[#142D4A] hover:bg-blue-50">
                Apply for FeedSense
            </a>

        </div>

    </div>

</section>


@endsection
