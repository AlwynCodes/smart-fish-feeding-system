
@extends('layouts.public')

@section('title', 'Farmer Application | FeedSense')

@section('description', 'Apply for FeedSense smart fishpond monitoring and management.')

@section('content')

<div class="min-h-screen bg-[#F1F6FC]">

    <!-- Hero -->
    <section class="relative overflow-hidden bg-[#142D4A]">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute -right-20 -top-24 h-96 w-96 rounded-full border-[45px] border-white"></div>
            <div class="absolute -bottom-40 right-1/4 h-96 w-96 rounded-full border-[35px] border-white"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6 py-14 sm:py-16">
            <div class="max-w-3xl">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2">
                    <span class="h-2 w-2 rounded-full bg-sky-400"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-sky-200">
                        FeedSense Farmer Program
                    </span>
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-white sm:text-5xl">
                    Let's Get Your Fishpond
                    <span class="text-sky-300">Connected.</span>
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-blue-100 sm:text-lg">
                    Take the first step toward smarter aquaculture management.
                    Tell us about yourself and your farm so our team can evaluate
                    your application.
                </p>

                <div class="mt-8 flex flex-wrap gap-6 text-sm text-blue-100">
                    <div class="flex items-center gap-2">
                        <span class="text-sky-300">✓</span>
                        No payment required to apply
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sky-300">✓</span>
                        Admin-reviewed applications
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sky-300">✓</span>
                        Installation included
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="mx-auto max-w-7xl px-5 py-10 sm:px-6 lg:py-14">

        <!-- Notice -->
        <div class="mb-8 flex gap-4 rounded-xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xl">
                ℹ️
            </div>

            <div>
                <h2 class="font-bold text-[#142D4A]">
                    Important: Read before applying
                </h2>
                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                    Submitting this application does not require payment and does not
                    guarantee approval. Our team will review your information first.
                    Payment and installation arrangements will follow only after approval.
                </p>
            </div>
        </div>

        <!-- Errors -->
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                <p class="font-bold text-red-800">
                    Please review the following errors:
                </p>

                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid items-start gap-8 lg:grid-cols-3">

            <!-- Application Form -->
            <div class="lg:col-span-2">
                <div class="overflow-hidden rounded-2xl border border-[#E1EAF3] bg-white shadow-sm">

                    <div class="border-b border-[#E8EEF5] px-6 py-6 sm:px-8">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#2585C7]">
                            Application Form
                        </p>

                        <h2 class="mt-2 text-2xl font-bold text-[#142D4A]">
                            Farmer Information
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Complete the information below to apply for FeedSense.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('applications.store') }}" class="p-6 sm:p-8">
                        @csrf

                        <!-- Applicant Information -->
                        <div>
                            <div class="mb-6 flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 font-bold text-[#2585C7]">
                                    01
                                </div>

                                <div>
                                    <h3 class="font-bold text-[#142D4A]">
                                        Applicant Information
                                    </h3>
                                    <p class="text-xs text-slate-500">
                                        Your personal and contact details
                                    </p>
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">

                                <div class="sm:col-span-2">
                                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Full Name <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        required
                                        maxlength="255"
                                        autocomplete="name"
                                        placeholder="Enter your full name"
                                        class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-[#2585C7] focus:bg-white focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>

                                <div>
                                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Email Address <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        maxlength="255"
                                        autocomplete="email"
                                        placeholder="example@email.com"
                                        class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-[#2585C7] focus:bg-white focus:ring-2 focus:ring-blue-100"
                                    >

                                    <p class="mt-2 text-xs text-slate-500">
                                        A verification link will be sent to this address.
                                    </p>
                                </div>

                                <div>
                                    <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Phone Number <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        required
                                        maxlength="30"
                                        autocomplete="tel"
                                        placeholder="Enter your contact number"
                                        class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-[#2585C7] focus:bg-white focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>

                            </div>
                        </div>

                        <div class="my-9 border-t border-slate-100"></div>

                        <!-- Farm Information -->
                        <div>
                            <div class="mb-6 flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 font-bold text-[#2585C7]">
                                    02
                                </div>

                                <div>
                                    <h3 class="font-bold text-[#142D4A]">
                                        Farm Information
                                    </h3>
                                    <p class="text-xs text-slate-500">
                                        Details about the fishpond you want to connect
                                    </p>
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">

                                <div class="sm:col-span-2">
                                    <label for="farm_name" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Farm or Fishpond Name <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="farm_name"
                                        name="farm_name"
                                        value="{{ old('farm_name') }}"
                                        required
                                        maxlength="255"
                                        placeholder="Enter your farm name"
                                        class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-[#2585C7] focus:bg-white focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="farm_location" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Farm Location <span class="text-red-500">*</span>
                                    </label>

                                    <textarea
                                        id="farm_location"
                                        name="farm_location"
                                        rows="3"
                                        required
                                        maxlength="1000"
                                        placeholder="Barangay, Municipality, Province"
                                        class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-[#2585C7] focus:bg-white focus:ring-2 focus:ring-blue-100"
                                    >{{ old('farm_location') }}</textarea>
                                </div>

                                <div>
                                    <label for="pond_count" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Number of Fishponds <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="pond_count"
                                        name="pond_count"
                                        value="{{ old('pond_count') }}"
                                        min="1"
                                        max="65535"
                                        required
                                        placeholder="Example: 3"
                                        class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-[#2585C7] focus:bg-white focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>

                                <div>
                                    <label for="fish_species" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Fish Species <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="fish_species"
                                        name="fish_species"
                                        value="{{ old('fish_species') }}"
                                        required
                                        maxlength="255"
                                        placeholder="Tilapia, Bangus, Catfish"
                                        class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-[#2585C7] focus:bg-white focus:ring-2 focus:ring-blue-100"
                                    >

                                    <p class="mt-2 text-xs text-slate-500">
                                        List the fish species raised on your farm.
                                    </p>
                                </div>

                            </div>
                        </div>

                        <div class="my-9 border-t border-slate-100"></div>

                        <!-- Package -->
                        <div>
                            <div class="mb-6 flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 font-bold text-[#2585C7]">
                                    03
                                </div>

                                <div>
                                    <h3 class="font-bold text-[#142D4A]">
                                        Package Selection
                                    </h3>
                                    <p class="text-xs text-slate-500">
                                        Confirm the package you are applying for
                                    </p>
                                </div>
                            </div>

                            <div class="rounded-xl border-2 border-[#2585C7] bg-blue-50/60 p-5 sm:p-6">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <span class="text-xs font-bold uppercase tracking-widest text-[#2585C7]">
                                            Selected Package
                                        </span>

                                        <h4 class="mt-2 text-2xl font-bold text-[#142D4A]">
                                            FeedSense Basic
                                        </h4>
                                    </div>

                                    <span class="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-bold text-[#1E65A0]">
                                        Basic Plan
                                    </span>
                                </div>

                                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                    Smart fishpond monitoring and management with
                                    hardware installation included.
                                </p>

                                <div class="mt-5 border-t border-blue-100 pt-4">
                                    <p class="text-sm font-semibold text-[#142D4A]">
                                        Payment details will be provided after approval.
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Applying does not mean purchasing or reserving hardware.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="mt-9">
                            <button
                                type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#2585C7] px-6 py-4 text-sm font-bold text-white shadow-sm transition hover:bg-[#176DAA] focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2"
                            >
                                Submit Farmer Application
                                <span aria-hidden="true">→</span>
                            </button>

                            <p class="mt-4 text-center text-xs leading-relaxed text-slate-500">
                                By submitting, you confirm that the information provided is accurate.
                                You must verify your email before your application can be reviewed.
                            </p>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="space-y-6">

                <!-- Application Process -->
                <div class="rounded-2xl border border-[#E1EAF3] bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-[#142D4A]">
                        Application Process
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Here's what happens after you apply.
                    </p>

                    <div class="mt-7 space-y-7">

                        <div class="relative flex gap-4">
                            <div class="relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-[#2585C7]">
                                1
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-[#142D4A]">
                                    Submit Application
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                    Provide your personal and farm information.
                                </p>
                            </div>
                        </div>

                        <div class="relative flex gap-4">
                            <div class="relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-[#2585C7]">
                                2
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-[#142D4A]">
                                    Verify Email
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                    Confirm ownership of your email address.
                                </p>
                            </div>
                        </div>

                        <div class="relative flex gap-4">
                            <div class="relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-[#2585C7]">
                                3
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-[#142D4A]">
                                    Admin Review
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                    Our team evaluates your application.
                                </p>
                            </div>
                        </div>

                        <div class="relative flex gap-4">
                            <div class="relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-[#2585C7]">
                                4
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-[#142D4A]">
                                    Payment & Installation
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                    Approved applicants receive payment and installation instructions.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Package Summary -->
                <div class="overflow-hidden rounded-2xl bg-[#142D4A] p-6 text-white shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-xl">
                        🐟
                    </div>

                    <p class="mt-5 text-xs font-bold uppercase tracking-widest text-sky-300">
                        Your Selected Package
                    </p>

                    <h3 class="mt-2 text-xl font-bold">
                        FeedSense Basic
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-blue-100">
                        A smarter way to monitor and manage your fishpond operations.
                    </p>

                    <div class="mt-5 border-t border-white/15 pt-4">
                        <div class="flex items-center gap-2 text-sm text-blue-100">
                            <span class="text-sky-300">✓</span>
                            Smart fishpond monitoring
                        </div>

                        <div class="mt-3 flex items-center gap-2 text-sm text-blue-100">
                            <span class="text-sky-300">✓</span>
                            Hardware installation included
                        </div>
                    </div>
                </div>

                <!-- Assistance -->
                <div class="rounded-2xl border border-[#E1EAF3] bg-white p-6 shadow-sm">
                    <h3 class="font-bold text-[#142D4A]">
                        Need Assistance?
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Contact the FeedSense team if you have questions about the application process.
                    </p>
                </div>

            </aside>

        </div>
    </section>
</div>

@endsection
