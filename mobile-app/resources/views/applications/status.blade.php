@extends('layouts.public')

@section('title', 'Application Status | FeedSense')

@section('description', 'Track the progress of your FeedSense farmer application.')

@section('content')

<section class="min-h-[65vh] bg-gray-50 px-6 py-14">

    <div class="mx-auto max-w-4xl">

        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-700">
                FeedSense Application
            </p>

            <h1 class="mt-3 text-3xl font-bold text-gray-900 sm:text-4xl">
                Application Status
            </h1>

            <p class="mt-3 text-gray-600">
                Here is the latest information about your application.
            </p>
        </div>

        <div class="mt-10 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 p-6 sm:p-8">

                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                    <div>
                        <p class="text-sm text-gray-500">Applicant</p>
                        <h2 class="mt-1 text-xl font-bold text-gray-900">
                            {{ $application->name }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $application->email }}
                        </p>
                    </div>

                    @if ($application->status === 'approved')
                        <span class="inline-flex w-fit rounded-full bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-800">
                            Approved
                        </span>
                    @elseif ($application->status === 'rejected')
                        <span class="inline-flex w-fit rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-800">
                            Rejected
                        </span>
                    @else
                        <span class="inline-flex w-fit rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-800">
                            Pending Review
                        </span>
                    @endif

                </div>

            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-2 sm:p-8">

                <div>
                    <p class="text-sm text-gray-500">Farm Name</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $application->farm_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Farm Location</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $application->farm_location }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Number of Ponds</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $application->pond_count }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Fish Species</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $application->fish_species }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Selected Package</p>
                    <p class="mt-1 font-semibold capitalize text-gray-900">
                        {{ $application->package }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Email Verification</p>
                    <p class="mt-1 font-semibold text-emerald-700">
                        Verified
                    </p>
                </div>

            </div>

            <div class="border-t border-gray-100 p-6 sm:p-8">

                <h3 class="text-lg font-bold text-gray-900">
                    Application Progress
                </h3>

                <div class="mt-6 space-y-5">

                    <div class="flex gap-4">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                            ✓
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">
                                Application Submitted
                            </p>
                            <p class="text-sm text-gray-500">
                                Your application has been received.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                            ✓
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">
                                Email Verified
                            </p>
                            <p class="text-sm text-gray-500">
                                Your email address has been verified.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full
                            {{ $application->status === 'pending' ? 'bg-blue-100 text-blue-700' : ($application->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700') }}">
                            @if ($application->status === 'pending')
                                3
                            @elseif ($application->status === 'rejected')
                                !
                            @else
                                ✓
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">
                                Administrator Review
                            </p>

                            @if ($application->status === 'pending')
                                <p class="text-sm text-gray-500">
                                    Your application is waiting for administrator review.
                                </p>
                            @elseif ($application->status === 'approved')
                                <p class="text-sm text-emerald-700">
                                    Your application has been approved.
                                </p>
                            @elseif ($application->status === 'rejected')
                                <p class="text-sm text-red-700">
                                    Your application was not approved.
                                </p>
                            @else
                                <p class="text-sm text-gray-500">
                                    Your application status is being updated. Please contact the FeedSense team for assistance.
                                </p>
                            @endif
                        </div>
                    </div>

                    @if ($application->status === 'approved')
                        <div class="flex gap-4">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                4
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">
                                    Payment and Installation
                                </p>
                                <p class="text-sm text-gray-500">
                                    Wait for the FeedSense team to provide payment and installation instructions.
                                </p>
                            </div>
                        </div>
                    @endif

                </div>

            </div>
                @if ($application->status === 'rejected' && $application->admin_notes)
                    <div class="border-t border-red-200 bg-red-50 p-6 sm:p-8">
                        <h3 class="font-semibold text-red-900">
                            Administrator's Note
                        </h3>
                        <p class="mt-2 whitespace-pre-line text-sm text-red-800">{{ $application->admin_notes }}</p>
                    </div>
                @endif
                <div class="border-t border-red-200 bg-red-50 p-6 sm:p-8">
                    <h3 class="font-semibold text-red-900">
                        Administrator's Note
                    </h3>
                    <p class="mt-2 whitespace-pre-line text-sm text-red-800">{{ $application->admin_notes }}</p>
                </div>
            @endif

        </div>

        <div class="mt-6 rounded-xl border border-blue-200 bg-blue-50 p-5">
            <p class="text-sm leading-relaxed text-blue-900">
                <strong>Important:</strong> Applying for FeedSense does not mean that your hardware package has been purchased. Payment instructions will only be provided after approval.
            </p>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('login') }}"
               class="text-sm font-semibold text-emerald-700 transition hover:text-emerald-900">
                Return to Sign In
            </a>
        </div>

    </div>

</section>

@endsection
