<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FarmerApplication as FarmerApplicationModel;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Throwable;

class FarmerApplicationController extends Controller
{
    /**
     * Display and filter farmer applications.
     */
    public function index(Request $request): View
    {
        $applications = FarmerApplicationModel::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('farm_name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($request->status, [
                    FarmerApplicationModel::STATUS_PENDING,
                    FarmerApplicationModel::STATUS_APPROVED,
                    FarmerApplicationModel::STATUS_REJECTED,
                ], true),
                function ($query) use ($request) {
                    $query->where('status', $request->status);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalApplications = FarmerApplicationModel::count();

        $pendingApplications = FarmerApplicationModel::where('status', 'pending')
            ->whereNotNull('email_verified_at')
            ->count();

        $approvedApplications = FarmerApplicationModel::where('status', 'approved')
            ->count();

        $rejectedApplications = FarmerApplicationModel::where('status', 'rejected')
            ->count();

        return view('admin.applications.index', compact(
            'applications',
            'totalApplications',
            'pendingApplications',
            'approvedApplications',
            'rejectedApplications'
        ));
    }

    /**
     * Display an individual farmer application.
     */
    public function show(FarmerApplicationModel $application): View
    {
        return view('admin.applications.show', compact('application'));
    }

    /**
     * Approve a verified farmer application.
     */
    public function approve(
        Request $request,
        FarmerApplicationModel $application,
        AuditLogService $auditLog
    ): RedirectResponse {
        if (!$application->hasVerifiedEmail()) {
            return back()->with('error', 'This applicant must verify their email before approval.');
        }

        if (!$this->canReview($application)) {
            return back()->with('error', 'This application can no longer be approved.');
        }

        $oldStatus = $application->status;

        $application->update([
            'status' => FarmerApplicationModel::STATUS_APPROVED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'admin_notes' => null,
        ]);

        $auditLog->log(
            'approved',
            'Farmer Applications',
            "Approved the FeedSense application of {$application->name} ({$application->email}).",
            $application,
            ['status' => $oldStatus],
            ['status' => $application->status]
        );

        $emailSent = $this->sendApplicantEmail(
            $application,
            'Your FeedSense application has been approved',
            "Good news, {$application->name}!\n\n"
                . "Your FeedSense application for {$application->farm_name} has been approved.\n\n"
                . "You can now create your FeedSense account, even if your payment has not yet been processed.\n\n"
                . "Please use the secure account creation link below to set your password.\n\n"
                . "Important: Creating your account does not activate it. Your account will remain inactive until your payment is verified by the FeedSense team. Hardware fulfillment and installation will also remain pending until the required steps are completed.\n\n"
                . "After your account has been created, you will receive further instructions from FeedSense regarding payment and installation.",
            'applications.account.create'
        );

        $response = redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Farmer application approved successfully.');

        return $emailSent
            ? $response->with('email_notice', 'An account creation email was sent to the applicant.')
            : $response->with('warning', 'The application was approved, but the notification email could not be sent. Check your mail configuration and application logs.');
    }

    /**
     * Reject a farmer application.
     */
    public function reject(
        Request $request,
        FarmerApplicationModel $application,
        AuditLogService $auditLog
    ): RedirectResponse {
        $validated = $request->validate([
            'admin_notes' => ['required', 'string', 'max:2000'],
        ]);

        if (!$application->hasVerifiedEmail()) {
            return back()->with('error', 'This applicant must verify their email before review.');
        }

        if (!$this->canReview($application)) {
            return back()->with('error', 'This application can no longer be rejected.');
        }

        $oldStatus = $application->status;

        $application->update([
            'status' => FarmerApplicationModel::STATUS_REJECTED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'admin_notes' => $validated['admin_notes'],
        ]);

        $auditLog->log(
            'rejected',
            'Farmer Applications',
            "Rejected the FeedSense application of {$application->name} ({$application->email}).",
            $application,
            ['status' => $oldStatus],
            [
                'status' => $application->status,
                'admin_notes' => $application->admin_notes,
            ]
        );

        $emailSent = $this->sendApplicantEmail(
            $application,
            'Update about your FeedSense application',
            "Hello {$application->name},\n\n"
                . "Thank you for your interest in FeedSense.\n\n"
                . "After reviewing your application for {$application->farm_name}, "
                . "we regret to inform you that it was not approved.\n\n"
                . "Administrator's note:\n"
                . $application->admin_notes
                . "\n\nYou can view your application status using the link below:"
        );

        $response = redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Farmer application rejected.');

        return $emailSent
            ? $response->with('email_notice', 'A rejection email was sent to the applicant.')
            : $response->with('warning', 'The application was rejected, but the notification email could not be sent. Check your mail configuration and application logs.');
    }

    /**
     * Check whether an application can still be reviewed.
     */
    private function canReview(FarmerApplicationModel $application): bool
    {
        return $application->status === FarmerApplicationModel::STATUS_PENDING;
    }

    /**
     * Send an application decision email with a secure link.
     *
     * Approval emails use the account creation link.
     * Other decision emails use the application status link.
     */
    private function sendApplicantEmail(
        FarmerApplicationModel $application,
        string $subject,
        string $message,
        string $routeName = 'applications.status'
    ): bool {
        try {
            $secureUrl = URL::temporarySignedRoute(
                $routeName,
                now()->addDays(30),
                ['application' => $application->id]
            );

            Mail::raw(
                $message . "\n\n"
                    . $secureUrl . "\n\n"
                    . "Thank you,\nFeedSense Team",
                function ($mail) use ($application, $subject) {
                    $mail->to($application->email)
                        ->subject($subject);
                }
            );

            return true;
        } catch (Throwable $exception) {
            Log::error('FeedSense application notification email failed.', [
                'application_id' => $application->id,
                'recipient' => $application->email,
                'subject' => $subject,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
