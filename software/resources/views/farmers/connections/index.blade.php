
<x-app-layout>
    <div class="min-h-screen bg-[#F1F6FC] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-7xl">

            @php
                $isFollowersPage = $connectionType === 'followers';

                $pageTitle = $isFollowersPage
                    ? 'Your Followers'
                    : 'Farmers You Follow';

                $pageDescription = $isFollowersPage
                    ? 'See the farmers who follow your aquaculture journey and connect with your community.'
                    : 'Keep track of the farmers whose aquaculture journeys and knowledge you follow.';

                $activeTab = $isFollowersPage ? 'followers' : 'following';
            @endphp

            {{-- PAGE HEADER --}}
            <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <div class="mb-2 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-[#2585C7]"></span>

                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#2585C7]">
                            FeedSense Community
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold tracking-tight text-[#142D4A] sm:text-4xl">
                        {{ $pageTitle }}
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500 sm:text-base">
                        {{ $pageDescription }}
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

            {{-- CONNECTION TABS --}}
            <section class="mb-7 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex">

                    <a
                        href="{{ route('farmers.followers') }}"
                        class="flex flex-1 items-center justify-center gap-2 border-b-2 px-4 py-4 text-sm font-bold transition
                            {{ $activeTab === 'followers'
                                ? 'border-[#2585C7] bg-blue-50/60 text-[#2585C7]'
                                : 'border-transparent text-slate-500 hover:bg-slate-50 hover:text-[#142D4A]' }}"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="18"
                            height="18"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>

                        Followers
                    </a>

                    <a
                        href="{{ route('farmers.following') }}"
                        class="flex flex-1 items-center justify-center gap-2 border-b-2 px-4 py-4 text-sm font-bold transition
                            {{ $activeTab === 'following'
                                ? 'border-[#2585C7] bg-blue-50/60 text-[#2585C7]'
                                : 'border-transparent text-slate-500 hover:bg-slate-50 hover:text-[#142D4A]' }}"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="18"
                            height="18"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                            <path d="M19 8h4"/>
                            <path d="M21 6v4"/>
                        </svg>

                        Following
                    </a>

                </div>
            </section>

            {{-- RESULTS HEADER --}}
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-[#142D4A]">
                        {{ $isFollowersPage ? 'People following you' : 'People you follow' }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $farmers->total() }}
                        {{ \Illuminate\Support\Str::plural('farmer', $farmers->total()) }}
                        found
                    </p>
                </div>

                <span class="rounded-full bg-blue-50 px-4 py-2 text-xs font-bold text-[#2585C7]">
                    {{ number_format($farmers->total()) }}
                    {{ \Illuminate\Support\Str::plural('connection', $farmers->total()) }}
                </span>
            </div>

            {{-- FARMER CONNECTION LIST --}}
            @if ($farmers->count() > 0)

                <div class="space-y-4">

                    @foreach ($farmers as $farmer)

                        @php
                            $profile = $farmer->farmerProfile;

                            $displayName = $profile->display_name ?: $farmer->name;

                            $initial = strtoupper(substr($displayName, 0, 1));

                            $isFollowing = (bool) $farmer->is_followed_by_viewer;

                            $publicProfileUrl = route('farmers.show', $farmer);
                        @endphp

                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-blue-200 hover:shadow-md sm:p-6">

                            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                                {{-- CLICKABLE FARMER PROFILE PHOTO --}}
                                <div class="flex flex-shrink-0 items-center gap-4">

                                    <a
                                        href="{{ $publicProfileUrl }}"
                                        aria-label="View {{ $displayName }}'s public profile"
                                        class="flex h-16 w-16 flex-shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-blue-100 bg-[#142D4A] text-xl font-bold text-white transition hover:ring-2 hover:ring-[#2585C7]"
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

                                    {{-- FARMER DETAILS: MOBILE --}}
                                    <div class="min-w-0 sm:hidden">
                                        <h3 class="truncate text-base font-bold text-[#142D4A]">
                                            <a
                                                href="{{ $publicProfileUrl }}"
                                                class="transition hover:text-[#2585C7]"
                                            >
                                                {{ $displayName }}
                                            </a>
                                        </h3>

                                        <p class="mt-1 truncate text-sm text-[#2585C7]">
                                            {{ $profile->farm_name ?: 'Aquaculture Farmer' }}
                                        </p>
                                    </div>

                                </div>

                                {{-- FARMER INFORMATION --}}
                                <div class="min-w-0 flex-1">

                                    {{-- FARMER DETAILS: DESKTOP --}}
                                    <div class="hidden sm:block">
                                        <h3 class="truncate text-base font-bold text-[#142D4A]">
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
                                    </div>

                                    {{-- LOCATION --}}
                                    @if ($profile->general_location)
                                        <div class="mt-2 flex items-center gap-2 text-xs text-slate-500">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="14"
                                                height="14"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                                <circle cx="12" cy="10" r="2.5"/>
                                            </svg>

                                            {{ $profile->general_location }}
                                        </div>
                                    @endif

                                    {{-- BIOGRAPHY --}}
                                    @if ($profile->bio)
                                        <p class="mt-2 text-sm leading-5 text-slate-600">
                                            {{ \Illuminate\Support\Str::limit($profile->bio, 140) }}
                                        </p>
                                    @else
                                        <p class="mt-2 text-sm italic text-slate-400">
                                            No biography available.
                                        </p>
                                    @endif

                                    {{-- FARMER STATISTICS --}}
                                    <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-500">

                                        <span>
                                            <strong class="font-bold text-[#142D4A]">
                                                {{ number_format($farmer->followers_count) }}
                                            </strong>
                                            followers
                                        </span>

                                        <span>
                                            <strong class="font-bold text-[#142D4A]">
                                                {{ number_format($farmer->following_count) }}
                                            </strong>
                                            following
                                        </span>

                                        <span>
                                            <strong class="font-bold text-[#142D4A]">
                                                {{ $profile->experience_years ?? 0 }}
                                            </strong>
                                            years experience
                                        </span>

                                    </div>

                                </div>

                                {{-- FOLLOW / UNFOLLOW ACTION --}}
                                <div class="flex flex-shrink-0 items-center">

                                    @if ($isFollowing)

                                        <form
                                            action="{{ route('farmers.unfollow', $farmer) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to unfollow this farmer?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex min-w-[125px] items-center justify-center gap-2 rounded-xl border border-[#2585C7] bg-white px-5 py-3 text-xs font-bold text-[#2585C7] transition hover:bg-blue-50"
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
                                                class="inline-flex min-w-[125px] items-center justify-center gap-2 rounded-xl bg-[#2585C7] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#1D6FA8]"
                                            >
                                                <span aria-hidden="true">+</span>
                                                Follow
                                            </button>
                                        </form>

                                    @endif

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
                <section class="rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">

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
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>

                    </div>

                    <h3 class="mt-5 text-lg font-bold text-[#142D4A]">
                        {{ $isFollowersPage ? 'No followers yet' : 'You are not following anyone yet' }}
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        @if ($isFollowersPage)
                            When other farmers follow your public profile, they will appear here.
                        @else
                            Connect with other aquaculture farmers to build your FeedSense community.
                        @endif
                    </p>

                    <a
                        href="{{ route('farmers.discover') }}"
                        class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-[#2585C7] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#1D6FA8]"
                    >
                        <span aria-hidden="true">+</span>
                        Find Farmers
                    </a>

                </section>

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
                            Only active farmers with public profiles are displayed in these lists.
                            Private profiles and inactive accounts are excluded.
                            Following another farmer does not grant access to their private ponds,
                            sensor readings, alerts, or monitoring records.
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
