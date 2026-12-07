
@extends('layouts.public')

@section('title', 'Create Your Account | FeedSense')

@section('description', 'Create your FeedSense farmer account.')

@section('content')

<div class="min-h-screen bg-[#F1F6FC]">

    <!-- Hero -->
    <section class="bg-[#142D4A]">
        <div class="mx-auto max-w-5xl px-6 py-12 sm:py-16">
            <div class="max-w-3xl">
                <span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-widest text-sky-200">
                    FeedSense Farmer Account
                </span>

                <h1 class="mt-5 text-3xl font-bold tracking-tight text-white sm:text-5xl">
                    Create Your
                    <span class="text-sky-300">FeedSense Account.</span>
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-blue-100">
                    Your application has been approved! Set your password
                    to create your farmer account and prepare for your
                    FeedSense experience.
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="mx-auto max-w-5xl px-5 py-10 sm:px-6 lg:py-14">

        <div class="grid items-start gap-8 lg:grid-cols-3">

            <!-- Account Creation Form -->
            <div class="lg:col-span-2">

                <div class="overflow-hidden rounded-2xl border border-[#E1EAF3] bg-white shadow-sm">

                    <div class="border-b border-[#E8EEF5] px-6 py-6 sm:px-8">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#2585C7]">
                            Account Setup
                        </p>

                        <h2 class="mt-2 text-2xl font-bold text-[#142D4A]">
                            Set Your Password
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Your application details have already been verified.
                            Complete the form below to create your account.
                        </p>
                    </div>

                    <form method="POST"
                          action="{{ request()->fullUrl() }}"
                          class="p-6 sm:p-8">

                        @csrf

                        <!-- Applicant Name -->
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Full Name
                            </label>

                            <input
                                type="text"
                                value="{{ $application->name }}"
                                readonly
                                class="w-full rounded-lg border border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-600 outline-none"
                            >
                        </div>

                        <!-- Verified Email -->
                        <div class="mt-5">
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Verified Email Address
                            </label>

                            <input
                                type="email"
                                value="{{ $application->email }}"
                                readonly
                                class="w-full rounded-lg border border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-600 outline-none"
                            >

                            <p class="mt-2 text-xs text-emerald-700">
                                ✓ Your email address has already been verified.
                            </p>
                        </div>

                        <div class="my-8 border-t border-slate-100"></div>

                        <!-- Password -->
                        <div>
                            <label for="password"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Create Password
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Enter your password"
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-[#2585C7] focus:bg-white focus:ring-2 focus:ring-blue-100"
                            >

                            @error('password')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p class="mt-2 text-xs text-slate-500">
                                Choose a strong password to protect your account.
                            </p>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mt-5">
                            <label for="password_confirmation"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Confirm Password
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Re-enter your password"
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-[#2585C7] focus:bg-white focus:ring-2 focus:ring-blue-100"
                            >
                        </div>

                        <!-- Payment Notice -->
                        <div class="mt-8 rounded-xl border border-blue-200 bg-blue-50 p-5">
                            <h3 class="font-bold text-[#142D4A]">
                                Important: Account Activation
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                You can create your account now without
                                processing payment. However, your account
                                will remain inactive until the FeedSense
                                team verifies your payment and activates
                                your account.
                            </p>
                        </div>

                        <!-- Submit -->
                        <div class="mt-8">
                            <button
                                type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#2585C7] px-6 py-4 text-sm font-bold text-white shadow-sm transition hover:bg-[#176DAA] focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2"
                            >
                                Create My Account
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="space-y-6">

                <!-- Application Details -->
                <div class="rounded-2xl border border-[#E1EAF3] bg-white p-6 shadow-sm">

                    <h3 class="text-lg font-bold text-[#142D4A]">
                        Application Details
                    </h3>

                    <div class="mt-5 space-y-4">

                        <div>
                            <p class="text-xs text-slate-500">Farm Name</p>
                            <p class="mt-1 font-semibold text-[#142D4A]">
                                {{ $application->farm_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Selected Package</p>
                            <p class="mt-1 font-semibold capitalize text-[#142D4A]">
                                {{ $application->package }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Application Status</p>
                            <span class="mt-2 inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-800">
                                Approved
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Next Steps -->
                <div class="rounded-2xl border border-[#E1EAF3] bg-white p-6 shadow-sm">

                    <h3 class="text-lg font-bold text-[#142D4A]">
                        What's Next?
                    </h3>

                    <div class="mt-6 space-y-6">

                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                                ✓
                            </span>

                            <div>
                                <p class="text-sm font-bold text-[#142D4A]">
                                    Application Approved
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Your application passed administrator review.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-[#2585C7]">
                                2
                            </span>

                            <div>
                                <p class="text-sm font-bold text-[#142D4A]">
                                    Create Your Account
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Set your password using this form.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-500">
                                3
                            </span>

                            <div>
                                <p class="text-sm font-bold text-[#142D4A]">
                                    Payment Verification
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    The FeedSense team verifies your payment.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-500">
                                4
                            </span>

                            <div>
                                <p class="text-sm font-bold text-[#142D4A]">
                                    Account Activation
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Your account is activated after payment verification.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

            </aside>

        </div>

    </section>

</div>

@endsection
