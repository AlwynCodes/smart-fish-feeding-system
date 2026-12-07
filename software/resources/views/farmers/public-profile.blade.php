
<x-app-layout>
    <div class="min-h-screen bg-[#F1F6FC] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-6xl">

            {{-- BACK NAVIGATION --}}
            <div class="mb-6">
                <a
                    href="{{ route('farmers.discover') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-[#2585C7]"
                >
                    <span aria-hidden="true">&larr;</span>
                    Back to Farmer Search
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

            @php
                $displayName = $profile->display_name ?: $farmer->name;
                $initial = strtoupper(substr($displayName, 0, 1));
                $isOwnProfile = auth()->id() === $farmer->id;
            @endphp

            {{-- PROFILE HEADER --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- COVER PHOTO --}}
                <div class="relative h-48 overflow-hidden bg-gradient-to-r from-[#142D4A] via-[#1D5D86] to-[#2585C7] sm:h-64">

                    @if ($profile->cover_photo_path)
                        <img
                            src="{{ asset('storage/' . $profile->cover_photo_path) }}"
                            alt="{{ $displayName }} cover photo"
                            class="absolute inset-0 h-full w-full object-cover"
                        >
                    @else
                        <div class="absolute inset-0 opacity-20">
                            <div class="absolute -right-12 -top-20 h-64 w-64 rounded-full border-[30px] border-white"></div>
                            <div class="absolute -bottom-32 left-16 h-64 w-64 rounded-full border-[25px] border-white"></div>
                        </div>
                    @endif

                    <div class="absolute bottom-4 left-5 rounded-lg bg-black/30 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur-sm">
                        FeedSense Farmer Community
                    </div>
                </div>

                {{-- PROFILE DETAILS --}}
                <div class="px-5 pb-6 sm:px-8">

                    <div class="-mt-14 flex flex-col justify-between gap-5 sm:-mt-16 sm:flex-row sm:items-end">

                        {{-- PROFILE PHOTO --}}
                        <div class="flex h-28 w-28 flex-shrink-0 items-center justify-center overflow-hidden rounded-full border-4 border-white bg-[#142D4A] text-4xl font-bold text-white shadow-md sm:h-32 sm:w-32">

                            @if ($profile->profile_photo_path)
                                <img
                                    src="{{ asset('storage/' . $profile->profile_photo_path) }}"
                                    alt="{{ $displayName }} profile photo"
                                    class="h-full w-full rounded-full object-cover"
                                >
                            @else
                                {{ $initial }}
                            @endif

                        </div>

                        {{-- PROFILE ACTION --}}
                        <div class="flex flex-wrap items-center gap-3 sm:pb-2">

                            @if ($isOwnProfile)

                                <a
                                    href="{{ route('farmer-profile.edit') }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-[#142D4A] shadow-sm transition hover:border-[#2585C7] hover:text-[#2585C7]"
                                >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M12 20h9"/>
                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                    </svg>
                                    Edit My Profile
                                </a>

                            @elseif ($isFollowing)

                                <form
                                    action="{{ route('farmers.unfollow', $farmer) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to unfollow this farmer?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#2585C7] bg-white px-6 py-3 text-sm font-bold text-[#2585C7] transition hover:bg-blue-50"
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
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2585C7] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#1D6FA8]"
                                    >
                                        <span aria-hidden="true">+</span>
                                        Follow Farmer
                                    </button>
                                </form>

                            @endif

                        </div>
                    </div>

                    {{-- NAME AND FARM --}}
                    <div class="mt-5">
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="text-2xl font-bold tracking-tight text-[#142D4A] sm:text-3xl">
                                {{ $displayName }}
                            </h1>

                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">
                                Farmer
                            </span>
                        </div>

                        <p class="mt-2 text-base font-semibold text-[#2585C7]">
                            {{ $profile->farm_name ?: 'Aquaculture Farmer' }}
                        </p>

                        @if ($profile->general_location)
                            <div class="mt-3 flex items-center gap-2 text-sm text-slate-500">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="17"
                                    height="17"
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
                    </div>

                    {{-- CONNECTION STATISTICS --}}
                    <div class="mt-7 grid max-w-lg grid-cols-2 gap-3 border-t border-slate-100 pt-6">

                        <div class="rounded-xl bg-slate-50 p-4 text-center">
                            <div class="text-2xl font-bold text-[#142D4A]">
                                {{ number_format($followersCount) }}
                            </div>

                            <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Followers
                            </div>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4 text-center">
                            <div class="text-2xl font-bold text-[#142D4A]">
                                {{ number_format($followingCount) }}
                            </div>

                            <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Following
                            </div>
                        </div>

                    </div>

                </div>
            </section>

            {{-- ABOUT SECTION --}}
            <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#2585C7]">
                        Farmer Introduction
                    </p>

                    <h2 class="mt-1 text-xl font-bold text-[#142D4A]">
                        About {{ $displayName }}
                    </h2>
                </div>

                @if ($profile->bio)
                    <p class="whitespace-pre-line text-sm leading-7 text-slate-600">
                        {{ $profile->bio }}
                    </p>
                @else
                    <p class="text-sm italic text-slate-400">
                        This farmer has not added a biography yet.
                    </p>
                @endif

                {{-- EXPERIENCE --}}
                <div class="mt-7 border-t border-slate-100 pt-6">

                    <div class="flex items-center gap-4">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-[#2585C7]">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="23"
                                height="23"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M12 8v4l3 2"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Aquaculture Experience
                            </p>

                            <p class="mt-1 text-lg font-bold text-[#142D4A]">
                                @if ($profile->experience_years !== null)
                                    {{ $profile->experience_years }}
                                    {{ \Illuminate\Support\Str::plural('year', $profile->experience_years) }}
                                @else
                                    Not specified
                                @endif
                            </p>
                        </div>

                    </div>

                </div>

            </section>

            {{-- PRIVACY NOTICE --}}
            <section class="mt-6 rounded-xl border border-blue-100 bg-blue-50 px-5 py-4">

                <div class="flex items-start gap-3">

                    <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-white font-bold text-[#2585C7]">
                        i
                    </span>

                    <div>
                        <h3 class="text-sm font-bold text-[#142D4A]">
                            Your privacy matters
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-slate-600">
                            This profile displays only information the farmer chose to make public.
                            Private ponds, sensor readings, alerts, monitoring thresholds,
                            account credentials, and private farm records are not displayed here.
                        </p>
                    </div>

                </div>

            </section>

        </div>
    </div>
</x-app-layout>
