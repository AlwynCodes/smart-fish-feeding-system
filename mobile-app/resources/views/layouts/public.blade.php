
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
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-800">

    <!-- Public Navigation -->
    <header class="sticky top-0 z-50 border-b border-gray-200 bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="/" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/feedsense-logo-white.png') }}"
                    alt="FeedSense Logo"
                    class="h-10 w-10 object-contain"
                    style="filter: brightness(0) saturate(100%) invert(44%) sepia(90%) saturate(1300%) hue-rotate(174deg) brightness(91%) contrast(90%);"
                >
                <span class="text-xl font-bold tracking-tight text-[#2585C7]">
                    FeedSense
                </span>
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium text-gray-600 md:flex">
                <a href="/" class="transition hover:text-emerald-700">
                    Home
                </a>

                <a href="/how-it-works" class="transition hover:text-emerald-700">
                    How It Works
                </a>

                <a href="/hardware-package" class="transition hover:text-emerald-700">
                    Hardware Package
                </a>

                <a href="/pricing" class="transition hover:text-emerald-700">
                    Pricing
                </a>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}"
                   class="hidden text-sm font-semibold text-gray-700 transition hover:text-emerald-700 sm:inline-block">
                    Sign In
                </a>

                <a href="{{ route('applications.create') }}"
                    class="rounded-lg bg-[#2585C7] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition duration-200 hover:bg-[#1D6FA8]">
                    Apply Now
                </a>
            </div>

        </nav>
    </header>

    <!-- Main Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Public Footer -->
    <footer class="mt-16 border-t border-gray-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 py-12 md:grid-cols-3">

            <div>
                <h2 class="text-xl font-bold text-emerald-800">
                    FeedSense
                </h2>

                <p class="mt-3 max-w-sm text-sm leading-relaxed text-gray-500">
                    Smarter fishpond monitoring and management through
                    connected technology.
                </p>
            </div>

            <div>
                <h3 class="font-semibold text-gray-900">
                    Explore
                </h3>

                <ul class="mt-4 space-y-3 text-sm text-gray-500">
                    <li>
                        <a href="/" class="hover:text-emerald-700">Home</a>
                    </li>
                    <li>
                        <a href="/how-it-works" class="hover:text-emerald-700">
                            How It Works
                        </a>
                    </li>
                    <li>
                        <a href="/hardware-package" class="hover:text-emerald-700">
                            Hardware Package
                        </a>
                    </li>
                    <li>
                        <a href="/pricing" class="hover:text-emerald-700">
                            Pricing
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-gray-900">
                    Get Started
                </h3>

                <ul class="mt-4 space-y-3 text-sm text-gray-500">
                    <li>
                        <a href="{{ route('applications.create') }}"
                           class="hover:text-emerald-700">
                            Apply for FeedSense
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}"
                           class="hover:text-emerald-700">
                            Farmer Sign In
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="border-t border-gray-100">
            <div class="mx-auto max-w-7xl px-6 py-5 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} FeedSense. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
