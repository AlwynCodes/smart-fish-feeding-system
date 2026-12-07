@extends('layouts.public')

@section('title', 'Application Submitted | FeedSense')

@section('content')

<section class="flex min-h-[65vh] items-center justify-center px-6 py-16">

    <div class="w-full max-w-xl rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-sm sm:p-10">

        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-100">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-10 w-10 text-emerald-700"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <p class="mt-6 text-sm font-semibold uppercase tracking-wider text-emerald-700">
            Application Received
        </p>

        <h1 class="mt-3 text-3xl font-bold text-gray-900">
            One More Step!
        </h1>

        <p class="mt-4 leading-relaxed text-gray-600">
            Thank you for applying to FeedSense. Your application information
            has been received. Please verify your email address to continue.
        </p>

        <div class="mt-8 rounded-xl border border-blue-200 bg-blue-50 p-5 text-left">

            <h2 class="font-semibold text-blue-900">
                Check your email
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-blue-800">
                We sent a verification link to the email address you provided.
                Open that email and click the verification link.
            </p>

            <p class="mt-3 text-xs leading-relaxed text-blue-700">
                If you cannot find the message, check your spam or junk folder.
                The verification link expires after one hour.
            </p>

        </div>

        <div class="mt-8 border-t border-gray-100 pt-6 text-left">

            <h2 class="font-semibold text-gray-900">
                What happens after verification?
            </h2>

            <ol class="mt-4 space-y-3 text-sm text-gray-600">
                <li class="flex gap-3">
                    <span class="font-bold text-emerald-700">1.</span>
                    Your email address is verified.
                </li>

                <li class="flex gap-3">
                    <span class="font-bold text-emerald-700">2.</span>
                    The FeedSense administrator reviews your application.
                </li>

                <li class="flex gap-3">
                    <span class="font-bold text-emerald-700">3.</span>
                    If approved, you receive the next instructions for payment and installation.
                </li>
            </ol>

        </div>

        <p class="mt-8 text-sm text-gray-500">
            No payment is required at this stage.
        </p>

        <a href="{{ route('login') }}"
           class="mt-6 inline-flex w-full items-center justify-center rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
            Return to Sign In
        </a>

    </div>

</section>

@endsection
