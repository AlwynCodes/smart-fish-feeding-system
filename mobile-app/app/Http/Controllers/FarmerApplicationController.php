<?php

namespace App\Http\Controllers;

use App\Models\FarmerApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FarmerApplicationController extends Controller
{
    /**
     * Display the farmer application form.
     */
    public function create(): View
    {
        return view('applications.create');
    }

    /**
     * Submit a new farmer application.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'lowercase', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'farm_name' => ['required', 'string', 'max:255'],
            'farm_location' => ['required', 'string', 'max:1000'],
            'pond_count' => ['required', 'integer', 'min:1', 'max:65535'],
            'fish_species' => ['required', 'string', 'max:255'],
        ]);

        $email = Str::lower($validated['email']);

        if (User::where('email', $email)->exists()) {
            throw ValidationException::withMessages([
                'email' => 'An account already exists with this email address. Please sign in instead.',
            ]);
        }

        $existingApplication = FarmerApplication::where('email', $email)
            ->whereIn('status', [
                FarmerApplication::STATUS_PENDING,
                FarmerApplication::STATUS_APPROVED,
                FarmerApplication::STATUS_INFORMATION_REQUESTED,
            ])
            ->exists();

        if ($existingApplication) {
            throw ValidationException::withMessages([
                'email' => 'An application already exists with this email address. Please check your application status.',
            ]);
        }

        $plainToken = Str::random(64);

        $application = FarmerApplication::create([
            'name' => $validated['name'],
            'email' => $email,
            'phone' => $validated['phone'],
            'farm_name' => $validated['farm_name'],
            'farm_location' => $validated['farm_location'],
            'pond_count' => $validated['pond_count'],
            'fish_species' => $validated['fish_species'],
            'package' => FarmerApplication::PACKAGE_BASIC,
            'status' => FarmerApplication::STATUS_PENDING,
            'email_verification_token' => Hash::make($plainToken),
            'email_verification_expires_at' => now()->addHour(),
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'applications.verify',
            now()->addHour(),
            [
                'application' => $application->id,
                'token' => $plainToken,
            ]
        );

        try {
            Mail::raw(
                "Hello {$application->name},\n\n"
                . "Thank you for applying to FeedSense!\n\n"
                . "Please verify your email address by opening the link below:\n\n"
                . "{$verificationUrl}\n\n"
                . "This verification link expires in one hour.\n\n"
                . "If you did not submit this application, you can ignore this email.\n\n"
                . "FeedSense Team",
                function ($message) use ($application) {
                    $message->to($application->email)
                        ->subject('Verify your FeedSense application');
                }
            );
        } catch (\Throwable $exception) {
            report($exception);

            return back()
                ->withInput($request->except(['_token']))
                ->with('error', 'Your application was saved, but we could not send the verification email. Please try again later or contact FeedSense support.');
        }

        return redirect()
            ->route('applications.submitted')
            ->with('success', 'Your application has been submitted. Please check your email to verify your address.');
    }

    /**
     * Verify an applicant's email address.
     */
    public function verifyEmail(
        Request $request,
        FarmerApplication $application,
        string $token
    ): RedirectResponse {
        if ($application->email_verified_at !== null) {
            return $this->redirectToStatus(
                $application,
                'Your email address has already been verified.'
            );
        }

        if (
            !$application->email_verification_expires_at
            || $application->email_verification_expires_at->isPast()
        ) {
            throw ValidationException::withMessages([
                'email' => 'Your verification link has expired. Please request a new verification link.',
            ]);
        }

        if (
            !$application->email_verification_token
            || !Hash::check($token, $application->email_verification_token)
        ) {
            abort(403, 'Invalid email verification link.');
        }

        $application->update([
            'email_verified_at' => now(),
            'email_verification_token' => null,
            'email_verification_expires_at' => null,
        ]);

        return $this->redirectToStatus(
            $application,
            'Your email has been verified. Your application is now awaiting administrator review.'
        );
    }

    /**
     * Display an application status page through a valid signed URL.
     */
    public function status(
        Request $request,
        FarmerApplication $application
    ): View {
        if (!$application->hasVerifiedEmail()) {
            abort(403, 'Please verify your email address first.');
        }

        return view('applications.status', compact('application'));
    }

    /**
     * Generate a temporary signed application-status URL.
     */
    private function redirectToStatus(
        FarmerApplication $application,
        string $message
    ): RedirectResponse {
        $statusUrl = URL::temporarySignedRoute(
            'applications.status',
            now()->addDays(30),
            ['application' => $application->id]
        );

        return redirect($statusUrl)->with('success', $message);
    }
}
