
<x-app-layout>
    <div class="min-h-screen bg-[#F1F6FC] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-7xl">

            {{-- PAGE HEADER --}}
            <div class="mb-8">
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-[#2585C7]"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#2585C7]">
                        FeedSense Community
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight text-[#142D4A] sm:text-4xl">
                            Discover Farmers
                        </h1>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500 sm:text-base">
                            Connect with fellow aquaculture farmers, exchange knowledge,
                            and grow together through the FeedSense community.
                        </p>
                    </div>

                    <a
                        href="{{ route('farmer.dashboard') }}"
                        class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-[#142D4A] shadow-sm transition hover:border-[#2585C7] hover:text-[#2585C7]"
                    >
                        <span aria-hidden="true">&larr;</span>
                        Back to Dashboard
                    </a>
                </div>
            </div>

            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            {{-- DISCOVERY SEARCH --}}
            <section class="mb-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <form method="GET" action="{{ route('farmers.discover') }}">
                    <label
                        for="search"
                        class="mb-2 block text-sm font-bold text-[#142D4A]"
                    >
                        Find your fellow farmers
                    </label>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="19"
                                    height="19"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                >
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.35-4.35"></path>
                                </svg>
                            </span>

                            <input
                                id="search"
                                type="search"
                                name="search"
                                value="{{ $search }}"
                                maxlength="255"
                                placeholder="Search by farmer, farm name, location, or interests..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-[#142D4A] placeholder:text-slate-400 focus:border-[#2585C7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-[#2585C7] px-7 py-3 text-sm font-bold text-white transition hover:bg-[#1D6FA8]"
                        >
                            Search Farmers
                        </button>

                        @if ($search !== '')
                            <a
                                href="{{ route('farmers.discover') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                            >
                                Clear
                            </a>
                        @endif
                    </div>

                    <p class="mt-3 text-xs text-slate-400">
                        Search public farmer profiles by name, farm, location, or biography.
                    </p>
                </form>
            </section>

            {{-- RESULTS HEADER --}}
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-[#142D4A]">
                        Community Farmers
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        @if ($search !== '')
                            Showing search results for "{{ $search }}"
                        @else
                            Meet farmers who are part of the FeedSense community.
                        @endif
                    </p>
                </div>

                <span class="rounded-full bg-blue-50 px-4 py-2 text-xs font-bold text-[#2585C7]">
                    {{ $farmers->total() }} {{ Str::plural('farmer', $farmers->total()) }}
                </span>
            </div>

            {{-- FARMER CARDS --}}
            @if ($farmers->count() > 0)
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                    @foreach ($farmers as $farmer)
                        @php
                            $profile = $farmer->farmerProfile;
                            $displayName = $profile->display_name ?: $farmer->name;
                            $initial = strtoupper(substr($displayName, 0, 1));
                            $isFollowing = (bool) $farmer->is_followed_by_viewer;
                            $publicProfileUrl = route('farmers.show', $farmer);
                        @endphp

                        <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">

                            {{-- COVER AREA --}}
                            <div class="relative h-28 overflow-hidden bg-gradient-to-r from-[#142D4A] to-[#2585C7]">
                                @if ($profile->cover_photo_path)
                                    <img
                                        src="{{ asset('storage/' . $profile->cover_photo_path) }}"
                                        alt="{{ $displayName }} cover photo"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="absolute inset-0 opacity-20">
                                        <div class="absolute -right-8 -top-12 h-40 w-40 rounded-full border-[20px] border-white"></div>
                                        <div class="absolute -bottom-16 left-8 h-36 w-36 rounded-full border-[16px] border-white"></div>
                                    </div>
                                @endif
                            </div>

                            <div class="px-5 pb-5">

                                {{-- PROFILE PHOTO AND FOLLOW BUTTON --}}
                                <div class="-mt-11 flex items-end justify-between gap-3">

                                    {{-- CLICKABLE PROFILE PHOTO --}}
                                    <a
                                        href="{{ $publicProfileUrl }}"
                                        aria-label="View {{ $displayName }}'s public profile"
                                        class="flex h-20 w-20 flex-shrink-0 items-center justify-center overflow-hidden rounded-full border-4 border-white bg-[#142D4A] text-2xl font-bold text-white shadow-sm transition hover:ring-2 hover:ring-[#2585C7]"
                                    >
                                        @if ($profile->profile_photo_path)
                                            <img
                                                src="{{ asset('storage/' . $profile->profile_photo_path) }}"
                                                alt="{{ $displayName }} profile photo"
                                                class="h-full w-full rounded-full object-cover"
                                            >
                                        @else
                                            {{ $initial }}
                                        @endif
                                    </a>

                                    {{-- FOLLOW / UNFOLLOW --}}
                                    @if ($isFollowing)
                                        <form
                                            action="{{ route('farmers.unfollow', $farmer) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="mb-1 inline-flex items-center justify-center gap-2 rounded-xl border border-[#2585C7] bg-white px-4 py-2.5 text-xs font-bold text-[#2585C7] transition hover:bg-blue-50"
                                                onclick="return confirm('Are you sure you want to unfollow this farmer?')"
                                            >
                                                <span aria-hidden="true">✓</span>
                                                Following
                                            </button>
                                        </form>
                                    @else
                                        <form
                                            action="{{ route('farmers.follow', $farmer) }}"
                                            method="POST"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="mb-1 inline-flex items-center justify-center gap-2 rounded-xl bg-[#2585C7] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#1D6FA8]"
                                            >
                                                <span aria-hidden="true">+</span>
                                                Follow
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                {{-- FARMER INFORMATION --}}
                                <div class="mt-4">

                                    {{-- CLICKABLE DISPLAY NAME --}}
                                    <h3 class="truncate text-lg font-bold text-[#142D4A]">
                                        <a
                                            href="{{ $publicProfileUrl }}"
                                            class="transition hover:text-[#2585C7]"
                                        >
                                            {{ $displayName }}
                                        </a>
                                    </h3>

                                    <p class="mt-1 truncate text-sm font-medium text-[#2585C7]">
                                        {{ $profile->farm_name ?: 'Aquaculture Farmer' }}
                                    </p>

                                    @if ($profile->general_location)
                                        <div class="mt-3 flex items-center gap-2 text-xs text-slate-500">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="15"
                                                height="15"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path>
                                                <circle cx="12" cy="10" r="2.5"></circle>
                                            </svg>

                                            <span>{{ $profile->general_location }}</span>
                                        </div>
                                    @endif

                                    <p class="mt-4 min-h-[60px] text-sm leading-6 text-slate-600">
                                        @if ($profile->bio)
                                            {{ \Illuminate\Support\Str::limit($profile->bio, 120) }}
                                        @else
                                            <span class="italic text-slate-400">
                                                This farmer hasn't added a biography yet.
                                            </span>
                                        @endif
                                    </p>
                                </div>

                                {{-- FARMER STATISTICS --}}
                                <div class="mt-5 grid grid-cols-3 divide-x divide-slate-100 border-t border-slate-100 pt-4 text-center">
                                    <div>
                                        <p class="text-lg font-bold text-[#142D4A]">
                                            {{ number_format($farmer->followers_count) }}
                                        </p>
                                        <p class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                            Followers
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-lg font-bold text-[#142D4A]">
                                            {{ number_format($farmer->following_count) }}
                                        </p>
                                        <p class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                            Following
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-lg font-bold text-[#142D4A]">
                                            {{ $profile->experience_years ?? 0 }}
                                        </p>
                                        <p class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                            Years Exp.
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </article>
                    @endforeach

                </div>

                {{-- PAGINATION --}}
                <div class="mt-8">
                    {{ $farmers->links() }}
                </div>

            @else
                {{-- EMPTY STATE --}}
                <div class="rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-[#2585C7]">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="30"
                            height="30"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.6"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                            <path d="M8 11h6M11 8v6"></path>
                        </svg>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-[#142D4A]">
                        No farmers found
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        We couldn't find any public farmer profiles matching your search.
                        Try a different name, farm, or location.
                    </p>

                    @if ($search !== '')
                        <a
                            href="{{ route('farmers.discover') }}"
                            class="mt-5 inline-flex rounded-xl bg-[#2585C7] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#1D6FA8]"
                        >
                            View All Farmers
                        </a>
                    @endif
                </div>
            @endif

            {{-- PRIVACY NOTICE --}}
            <div class="mt-8 rounded-xl border border-blue-100 bg-blue-50 px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-white font-bold text-[#2585C7]">
                        i
                    </span>

                    <div>
                        <h3 class="text-sm font-bold text-[#142D4A]">
                            Your privacy matters
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-slate-600">
                            Only active farmers with public profiles appear here.
                            Following another farmer does not give them access to your
                            private ponds, sensor readings, alerts, or monitoring records.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
