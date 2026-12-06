
<x-app-layout>
    <style>
        .application-page {
            background: #F1F6FC;
            min-height: 100vh;
            padding: 30px 24px 45px;
            color: #1D2B3A;
        }

        .application-container {
            max-width: 1100px;
            margin: auto;
        }

        .application-card {
            background: #fff;
            border: 1px solid #E1EAF3;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(20, 45, 74, .04);
        }

        .application-heading {
            font-size: 25px;
            font-weight: 750;
            color: #142D4A;
        }

        .application-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 6px;
        }

        .application-value {
            color: #243B53;
            font-size: 15px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .application-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .application-input {
            width: 100%;
            border: 1px solid #D7E2ED;
            border-radius: 8px;
            padding: 11px 13px;
            margin-top: 8px;
            color: #243B53;
        }

        .application-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-decoration: none;
        }

        .button-blue { background: #2585C7; color: white; }
        .button-red { background: #DC4C4C; color: white; }
        .button-orange { background: #E99A35; color: white; }
        .button-gray { background: #E9EFF5; color: #34495E; }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-pending { background: #FFF3D6; color: #946200; }
        .status-approved { background: #DDF5E7; color: #197044; }
        .status-rejected { background: #FCE3E3; color: #A52B2B; }
        

        .application-section-title {
            font-size: 17px;
            font-weight: 750;
            color: #142D4A;
            margin-bottom: 20px;
        }

        @media (max-width: 650px) {
            .application-page { padding: 20px 12px; }
            .application-card { padding: 18px; }
            .application-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="application-page">
        <div class="application-container">

            <div style="margin-bottom: 22px;">
                <a href="{{ route('admin.applications.index') }}"
                   class="text-sm font-semibold"
                   style="color: #2585C7;">
                    ← Back to Applications
                </a>

                <div class="flex flex-wrap items-center justify-between gap-3 mt-4">
                    <div>
                        <p class="text-xs font-bold tracking-widest"
                           style="color: #2585C7;">
                            ADMINISTRATION
                        </p>
                        <h1 class="application-heading mt-1">
                            Application Review
                        </h1>
                        <p class="text-sm mt-1" style="color: #718096;">
                            Review the farmer's information and application status.
                        </p>
                    </div>

                    <span class="status-badge status-{{ $application->status }}">
                        {{ ucwords(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>
            </div>

            @if(session('success'))
                <div class="application-card"
                     style="border-left: 4px solid #239B56; color: #197044;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('email_notice'))
                <div class="application-card"
                    style="border-left: 4px solid #2585C7; color: #245B85;">
                    {{ session('email_notice') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="application-card"
                    style="border-left: 4px solid #E99A35; color: #946200;">
                    {{ session('warning') }}
                </div>
            @endif

            @if(session('error'))
                <div class="application-card"
                     style="border-left: 4px solid #DC4C4C; color: #A52B2B;">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="application-card"
                     style="border-left: 4px solid #DC4C4C;">
                    <p class="font-bold mb-2" style="color: #A52B2B;">
                        Please correct the following:
                    </p>
                    <ul class="list-disc pl-5 text-sm" style="color: #A52B2B;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Applicant Information -->
            <div class="application-card">
                <h2 class="application-section-title">
                    Applicant Information
                </h2>

                <div class="application-grid">
                    <div>
                        <span class="application-label">Full Name</span>
                        <p class="application-value">{{ $application->name }}</p>
                    </div>

                    <div>
                        <span class="application-label">Email Address</span>
                        <p class="application-value">{{ $application->email }}</p>
                    </div>

                    <div>
                        <span class="application-label">Phone Number</span>
                        <p class="application-value">{{ $application->phone }}</p>
                    </div>

                    <div>
                        <span class="application-label">Email Verification</span>
                        @if($application->hasVerifiedEmail())
                            <span class="status-badge status-approved">
                                Verified
                            </span>
                        @else
                            <span class="status-badge status-pending">
                                Not Verified
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Farm Information -->
            <div class="application-card">
                <h2 class="application-section-title">
                    Farm Information
                </h2>

                <div class="application-grid">
                    <div>
                        <span class="application-label">Farm Name</span>
                        <p class="application-value">{{ $application->farm_name }}</p>
                    </div>

                    <div>
                        <span class="application-label">Number of Ponds</span>
                        <p class="application-value">{{ $application->pond_count }}</p>
                    </div>

                    <div>
                        <span class="application-label">Fish Species</span>
                        <p class="application-value">{{ $application->fish_species }}</p>
                    </div>

                    <div>
                        <span class="application-label">Requested Package</span>
                        <p class="application-value">
                            {{ ucfirst($application->package) }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <span class="application-label">Farm Location</span>
                        <p class="application-value">{{ $application->farm_location }}</p>
                    </div>
                </div>
            </div>

            <!-- Application Record -->
            <div class="application-card">
                <h2 class="application-section-title">
                    Application Record
                </h2>

                <div class="application-grid">
                    <div>
                        <span class="application-label">Application Number</span>
                        <p class="application-value">#{{ $application->id }}</p>
                    </div>

                    <div>
                        <span class="application-label">Date Submitted</span>
                        <p class="application-value">
                            {{ $application->created_at->format('F d, Y h:i A') }}
                        </p>
                    </div>

                    <div>
                        <span class="application-label">Last Reviewed</span>
                        <p class="application-value">
                            {{ $application->reviewed_at
                                ? $application->reviewed_at->format('F d, Y h:i A')
                                : 'Not yet reviewed' }}
                        </p>
                    </div>

                    <div>
                        <span class="application-label">Reviewed By</span>
                        <p class="application-value">
                            {{ $application->reviewer?->name ?? 'Not yet assigned' }}
                        </p>
                    </div>
                </div>

                @if($application->admin_notes)
                    <div class="mt-6 p-4 rounded-lg"
                         style="background: #F5F8FC;">
                        <span class="application-label">Administrator Notes</span>
                        <p class="text-sm mt-1" style="color: #34495E;">
                            {{ $application->admin_notes }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Review Actions -->
            @if($application->status === 'pending')
                <div class="application-card">
                    <h2 class="application-section-title">
                        Review Decision
                    </h2>

                    @if(!$application->hasVerifiedEmail())
                        <div class="p-4 rounded-lg text-sm"
                             style="background: #FFF3D6; color: #946200;">
                            This applicant must verify their email address before
                            you can approve, reject, or request additional information.
                        </div>
                    @else
                        <p class="text-sm mb-6" style="color: #718096;">
                            Review the application carefully before making a decision.
                            Approval does not automatically activate the farmer's account
                            or complete payment and hardware installation.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- Approve -->
                            <div class="p-4 rounded-lg"
                                 style="background: #F2F9FF; border: 1px solid #DCEBFA;">
                                <h3 class="font-bold mb-2" style="color: #142D4A;">
                                    Approve Application
                                </h3>
                                <p class="text-sm mb-4" style="color: #718096;">
                                    Accept this farmer's application. Payment and
                                    account activation will be handled separately.
                                </p>

                                <form method="POST"
                                      action="{{ route('admin.applications.approve', $application) }}"
                                      onsubmit="return confirm('Are you sure you want to approve this application?');">
                                    @csrf
                                    <button type="submit"
                                            class="application-button button-blue w-full">
                                        Approve Application
                                    </button>
                                </form>
                            </div>

                            <!-- Reject -->
                            <div class="p-4 rounded-lg"
                                 style="background: #FFF7F7; border: 1px solid #F3DDDD;">
                                <h3 class="font-bold mb-2" style="color: #A52B2B;">
                                    Reject Application
                                </h3>
                                <p class="text-sm mb-3" style="color: #718096;">
                                    Provide a reason for rejecting this application.
                                </p>

                                <form method="POST"
                                      action="{{ route('admin.applications.reject', $application) }}">
                                    @csrf
                                    <textarea name="admin_notes"
                                              class="application-input"
                                              rows="3"
                                              maxlength="2000"
                                              placeholder="Enter rejection reason..."
                                              required>{{ old('admin_notes') }}</textarea>

                                    <button type="submit"
                                            class="application-button button-red w-full mt-3"
                                            onclick="return confirm('Are you sure you want to reject this application?');">
                                        Reject Application
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="application-card">
                    <h2 class="application-section-title">
                        Review Completed
                    </h2>
                    <p class="text-sm" style="color: #718096;">
                        This application has already been reviewed. The review actions
                        are no longer available.
                    </p>
                </div>
            @endif

            <p class="text-xs text-center mt-6" style="color: #94A3B8;">
                FeedSense Administration · Farmer Application Management
            </p>
        </div>
    </div>
</x-app-layout>
