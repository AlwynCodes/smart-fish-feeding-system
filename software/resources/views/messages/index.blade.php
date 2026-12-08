
<x-app-layout>

    <style>
        .messages-page {
            min-height: 100vh;
            background: #F1F6FC;
        }

        /* Conversation list */
        .messages-panel {
            overflow: hidden;
            border: 1px solid #E3EBF3;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 4px 18px rgba(20, 45, 74, .045);
        }

        .conversation-row {
            display: flex;
            align-items: center;
            gap: 16px;
            width: 100%;
            min-width: 0;
            padding: 16px 24px;
            border-bottom: 1px solid #EDF2F7;
            text-decoration: none;
            transition: background .18s ease;
            box-sizing: border-box;
        }

        .conversation-row:last-child {
            border-bottom: none;
        }

        .conversation-row:hover {
            background: #F7FAFD;
        }

        /* FIXED AVATAR DIMENSIONS */
        .messages-page .conversation-avatar {
            display: flex !important;
            align-items: center;
            justify-content: center;

            width: 48px !important;
            height: 48px !important;
            min-width: 48px !important;
            min-height: 48px !important;
            max-width: 48px !important;
            max-height: 48px !important;

            flex: 0 0 48px !important;
            overflow: hidden !important;

            border-radius: 50% !important;
            background: #142D4A;
            color: #fff;

            font-size: 15px;
            font-weight: 800;
            text-align: center;
            box-sizing: border-box;
        }

        .messages-page .conversation-avatar img {
            display: block !important;

            width: 48px !important;
            height: 48px !important;
            min-width: 48px !important;
            min-height: 48px !important;
            max-width: 48px !important;
            max-height: 48px !important;

            flex: 0 0 48px !important;

            object-fit: cover !important;
            object-position: center !important;
            border-radius: 50% !important;
        }

        /* Conversation name and preview */
        .conversation-copy {
            flex: 1 1 0%;
            min-width: 0;
            overflow: hidden;
        }

        .conversation-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-width: 0;
        }

        .conversation-name {
            overflow: hidden;
            color: #142D4A;
            font-size: 13px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-time {
            flex-shrink: 0;
            color: #94A3B8;
            font-size: 10px;
            white-space: nowrap;
        }

        .conversation-preview {
            overflow: hidden;
            margin-top: 5px;
            color: #718399;
            font-size: 11px;
            line-height: 1.6;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-unread {
            display: flex;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            min-width: 23px;
            height: 23px;
            padding: 0 6px;
            border-radius: 999px;
            background: #2585C7;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
        }

        /* Empty state */
        .conversation-empty {
            padding: 65px 24px;
            text-align: center;
        }

        .conversation-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto;
            border-radius: 16px;
            background: #EAF4FC;
            color: #2585C7;
        }

        /* Privacy notice */
        .messages-privacy {
            margin-top: 24px;
            padding: 17px 20px;
            border: 1px solid #DCEBF7;
            border-radius: 12px;
            background: #F4F9FD;
        }

        @media (max-width: 640px) {
            .conversation-row {
                gap: 12px;
                padding: 14px 15px;
            }

            .messages-page .conversation-avatar,
            .messages-page .conversation-avatar img {
                width: 44px !important;
                height: 44px !important;
                min-width: 44px !important;
                min-height: 44px !important;
                max-width: 44px !important;
                max-height: 44px !important;
                flex-basis: 44px !important;
            }

            .conversation-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 2px;
            }

            .conversation-time {
                font-size: 9px;
            }

            .conversation-name {
                max-width: 100%;
            }
        }
    </style>

    <div class="messages-page px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-5xl">

            {{-- HEADER --}}
            <div class="mb-7">
                <p class="text-[10px] font-extrabold uppercase tracking-[.13em] text-[#2585C7]">
                    FeedSense Community
                </p>

                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#142D4A]">
                    Messages
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Private conversations with fellow aquaculture farmers.
                </p>
            </div>

            {{-- MESSAGES PANEL --}}
            <section class="messages-panel">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-sm font-extrabold text-[#142D4A]">
                        Your Conversations
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Ask questions, share experience, and exchange aquaculture knowledge.
                    </p>
                </div>

                @forelse ($conversations as $conversation)

                    @php
                        $otherFarmer = $conversation->first_farmer_id === auth()->id()
                            ? $conversation->secondFarmer
                            : $conversation->firstFarmer;

                        $otherProfile = $otherFarmer->farmerProfile;

                        $otherName = $otherProfile?->display_name ?: $otherFarmer->name;

                        $otherPhoto = $otherProfile?->profile_photo_path;

                        $initial = strtoupper(substr($otherName, 0, 1));

                        $latestMessage = $conversation->latestMessage;
                    @endphp

                    <a
                        href="{{ route('messages.show', $conversation) }}"
                        class="conversation-row"
                    >

                        {{-- FIXED AVATAR --}}
                        <div class="conversation-avatar">

                            @if ($otherPhoto)
                                <img
                                    src="{{ asset('storage/' . $otherPhoto) }}"
                                    alt="{{ $otherName }} profile photo"
                                    loading="lazy"
                                >
                            @else
                                {{ $initial }}
                            @endif

                        </div>

                        {{-- CONVERSATION DETAILS --}}
                        <div class="conversation-copy">

                            <div class="conversation-heading">

                                <h3 class="conversation-name">
                                    {{ $otherName }}
                                </h3>

                                @if ($latestMessage)
                                    <span class="conversation-time">
                                        {{ $latestMessage->created_at->diffForHumans() }}
                                    </span>
                                @endif

                            </div>

                            <p class="conversation-preview">

                                @if ($latestMessage)

                                    @if ($latestMessage->sender_id === auth()->id())
                                        <span class="font-bold text-slate-500">You:</span>
                                    @endif

                                    {{ \Illuminate\Support\Str::limit($latestMessage->body, 90) }}

                                @else

                                    Start a conversation with {{ $otherName }}.

                                @endif

                            </p>

                        </div>

                        {{-- UNREAD COUNT --}}
                        @if ($conversation->unread_count > 0)

                            <span class="conversation-unread">
                                {{ $conversation->unread_count > 99 ? '99+' : $conversation->unread_count }}
                            </span>

                        @endif

                    </a>

                @empty

                    {{-- EMPTY STATE --}}
                    <div class="conversation-empty">

                        <div class="conversation-empty-icon">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="26"
                                height="26"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.5 8.5 0 0 1-4-.99L3 21l1.99-5.5A8.5 8.5 0 1 1 21 11.5Z"/>
                            </svg>
                        </div>

                        <h3 class="mt-4 text-sm font-extrabold text-[#142D4A]">
                            No conversations yet
                        </h3>

                        <p class="mx-auto mt-2 max-w-md text-xs leading-6 text-slate-500">
                            Visit another farmer's public profile and select
                            Message Farmer to start your first conversation.
                        </p>

                        <a
                            href="{{ route('farmers.discover') }}"
                            class="mt-5 inline-flex items-center justify-center rounded-lg bg-[#2585C7] px-5 py-3 text-xs font-bold text-white transition hover:bg-[#1D6FA8]"
                        >
                            Discover Farmers
                        </a>

                    </div>

                @endforelse

            </section>

            {{-- PAGINATION --}}
            @if ($conversations->hasPages())
                <div class="mt-6">
                    {{ $conversations->links() }}
                </div>
            @endif

            {{-- PRIVACY NOTICE --}}
            <div class="messages-privacy">
                <p class="text-xs font-bold text-[#142D4A]">
                    Your conversations are private
                </p>

                <p class="mt-1 text-xs leading-5 text-slate-600">
                    Messages are visible only to the two farmers participating in each conversation.
                </p>
            </div>

        </div>
    </div>

</x-app-layout>
