
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png"
          href="{{ asset('images/feedsense-logo-white.png') }}?v=2">

    <title>@yield('title', 'FeedSense | Smart Fishpond Management')</title>

    <meta name="description"
          content="@yield('description', 'FeedSense helps fish farmers monitor and manage their fishponds through smart technology.')">

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Figtree', sans-serif;
        }

        .public-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px 24px;
        }

        .public-nav-links {
            display: flex;
            flex: 1 1 auto;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 8px clamp(12px, 2vw, 28px);
        }

        .public-nav-link {
            display: inline-flex;
            align-items: center;
            padding: 10px 3px;
            color: #4B5563;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            transition: color 0.2s ease;
        }

        .public-nav-link:hover {
            color: #2585C7;
        }

        .public-nav-actions {
            display: flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 14px;
        }

        main section[id] {
            scroll-margin-top: 30px;
        }

        @media (max-width: 760px) {

            .public-nav {
                justify-content: space-between;
            }

            .public-nav-links {
                order: 3;
                flex-basis: 100%;
                justify-content: center;
                gap: 5px 20px;
                border-top: 1px solid #E5E7EB;
                padding-top: 10px;
            }

        }

        @media (max-width: 420px) {

            .public-nav {
                gap: 12px;
            }

            .public-nav-actions {
                gap: 9px;
            }

            .public-nav-actions a {
                font-size: 12px;
            }

        }

        @media (prefers-reduced-motion: reduce) {

            html {
                scroll-behavior: auto;
            }

        }

    </style>

</head>


<body class="bg-gray-50 font-sans antialiased text-gray-800">


    <!-- ======================================
         PUBLIC NAVIGATION
    ======================================= -->

    <header
        data-public-header
        class="sticky top-0 z-50 border-b border-gray-200 bg-white shadow-sm"
    >

        <nav class="public-nav mx-auto max-w-7xl px-5 py-4 sm:px-6">


            <!-- LOGO -->
            <a href="{{ route('home') }}"
               class="flex shrink-0 items-center gap-3"
               aria-label="FeedSense Home">

                <img
                    src="{{ asset('images/feedsense-logo-white.png') }}"
                    alt="FeedSense Logo"
                    class="h-10 w-10 object-contain"
                    style="filter: brightness(0) saturate(100%) invert(44%) sepia(90%) saturate(1300%) hue-rotate(174deg) brightness(91%) contrast(90%);"
                >

                <span class="text-xl font-extrabold tracking-tight text-[#2585C7] sm:text-2xl">
                    FeedSense
                </span>

            </a>


            <!-- NAVIGATION LINKS -->
            <div class="public-nav-links">

                <a href="{{ route('home') }}"
                   class="public-nav-link">
                    Home
                </a>

                <a href="{{ route('home') }}#how-it-works"
                   class="public-nav-link">
                    How It Works
                </a>

                <a href="{{ route('home') }}#hardware-package"
                   class="public-nav-link">
                    Hardware Package
                </a>

                <a href="{{ route('home') }}#pricing"
                   class="public-nav-link">
                    Pricing
                </a>

            </div>


            <!-- HEADER ACTIONS -->
            <div class="public-nav-actions">

                <a href="{{ route('login') }}"
                   class="text-sm font-semibold text-gray-700 transition hover:text-[#2585C7]">
                    Sign In
                </a>

                <a href="{{ route('applications.create') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-[#2585C7] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#1D6FA8]">
                    Apply Now
                </a>

            </div>

        </nav>

    </header>


    <!-- ======================================
         MAIN PAGE CONTENT
    ======================================= -->

    <main>
        @yield('content')
    </main>


    <!-- ======================================
         PUBLIC FOOTER
    ======================================= -->

    <footer class="border-t border-gray-200 bg-white">

        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-6 py-14 sm:grid-cols-2 md:grid-cols-3 md:gap-12">


            <!-- BRAND INFORMATION -->
            <div>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-3">

                    <img
                        src="{{ asset('images/feedsense-logo-white.png') }}"
                        alt="FeedSense Logo"
                        class="h-9 w-9 object-contain"
                        style="filter: brightness(0) saturate(100%) invert(44%) sepia(90%) saturate(1300%) hue-rotate(174deg) brightness(91%) contrast(90%);"
                    >

                    <span class="text-xl font-extrabold text-[#2585C7]">
                        FeedSense
                    </span>

                </a>

                <p class="mt-5 max-w-sm text-sm leading-7 text-gray-500">
                    Smarter fishpond monitoring and management through
                    connected technology.
                </p>

            </div>


            <!-- EXPLORE -->
            <div>

                <h3 class="text-base font-bold text-[#142D4A]">
                    Explore
                </h3>

                <ul class="mt-5 space-y-4 text-sm text-gray-600">

                    <li>
                        <a href="{{ route('home') }}"
                           class="transition hover:text-[#2585C7]">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}#how-it-works"
                           class="transition hover:text-[#2585C7]">
                            How It Works
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}#hardware-package"
                           class="transition hover:text-[#2585C7]">
                            Hardware Package
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}#pricing"
                           class="transition hover:text-[#2585C7]">
                            Pricing
                        </a>
                    </li>

                </ul>

            </div>


            <!-- GET STARTED -->
            <div>

                <h3 class="text-base font-bold text-[#142D4A]">
                    Get Started
                </h3>

                <ul class="mt-5 space-y-4 text-sm text-gray-600">

                    <li>
                        <a href="{{ route('applications.create') }}"
                           class="transition hover:text-[#2585C7]">
                            Apply for FeedSense
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('login') }}"
                           class="transition hover:text-[#2585C7]">
                            Farmer Sign In
                        </a>
                    </li>

                </ul>

            </div>

        </div>


        <!-- COPYRIGHT -->
        <div class="border-t border-gray-100">

            <div class="mx-auto max-w-7xl px-6 py-6 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} FeedSense. All rights reserved.
            </div>

        </div>

    </footer>


    <!-- ======================================
         CENTERED SECTION NAVIGATION
    ======================================= -->

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const homeUrl = new URL(
                @json(route('home')),
                window.location.origin
            );

            const header = document.querySelector('[data-public-header]');

            const allowedSections = [
                'home',
                'how-it-works',
                'hardware-package',
                'pricing'
            ];


            function centerSection(id, updateHistory = false) {

                const section = document.getElementById(id);

                if (!section) {
                    return false;
                }

                /*
                 * Center the section heading instead of the entire section.
                 * This works better for tall sections such as How It Works.
                 */
                const heading = section.querySelector('h1, h2') || section;

                const headerHeight = header
                    ? header.getBoundingClientRect().height
                    : 0;

                const headingRect = heading.getBoundingClientRect();

                const headingCenter =
                    window.scrollY +
                    headingRect.top +
                    (headingRect.height / 2);

                const availableHeight =
                    window.innerHeight - headerHeight;

                const visibleCenter =
                    headerHeight + (availableHeight / 2);

                let destination =
                    headingCenter - visibleCenter;

                const maximumScroll =
                    document.documentElement.scrollHeight -
                    window.innerHeight;

                destination = Math.max(
                    0,
                    Math.min(maximumScroll, destination)
                );

                window.scrollTo({
                    top: destination,
                    behavior: 'smooth'
                });

                if (updateHistory) {

                    if (window.location.hash !== '#' + id) {

                        history.pushState(
                            { section: id },
                            '',
                            '#' + id
                        );

                    }

                }

                return true;
            }


            /*
             * HANDLE NAVIGATION AND SECTION BUTTON CLICKS
             */
            document.addEventListener('click', function (event) {

                const link = event.target.closest('a[href]');

                if (!link) {
                    return;
                }

                const url = new URL(
                    link.href,
                    window.location.href
                );

                if (
                    url.origin !== homeUrl.origin ||
                    url.pathname !== homeUrl.pathname ||
                    !url.hash
                ) {
                    return;
                }

                const id = decodeURIComponent(
                    url.hash.substring(1)
                );

                if (!allowedSections.includes(id)) {
                    return;
                }

                /*
                 * Only intercept the click when the destination is
                 * already present on the current page.
                 *
                 * Otherwise, allow the browser to open the homepage
                 * and its requested section normally.
                 */
                if (!document.getElementById(id)) {
                    return;
                }

                event.preventDefault();

                centerSection(id, true);

            });


            /*
             * HANDLE DIRECT SECTION LINKS AND PAGE RELOADS
             */
            function handleInitialHash() {

                const id = decodeURIComponent(
                    window.location.hash.substring(1)
                );

                if (!allowedSections.includes(id)) {
                    return;
                }

                requestAnimationFrame(function () {

                    requestAnimationFrame(function () {

                        centerSection(id);

                    });

                });

            }


            /*
             * Wait for the page and its images to finish loading
             * before calculating the target position.
             */
            window.addEventListener(
                'load',
                handleInitialHash,
                { once: true }
            );


            /*
             * HANDLE BROWSER BACK/FORWARD BUTTONS
             */
            window.addEventListener('popstate', handleInitialHash);

            window.addEventListener('hashchange', handleInitialHash);

        });

    </script>

</body>

</html>
