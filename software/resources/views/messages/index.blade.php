<x-app-layout>

    <div class="min-h-screen bg-[#F1F6FC] px-4 py-8 sm:px-6 lg:px-8">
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
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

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
                        class="flex items-center gap-4 border-b border-slate-100 px-5 py-4 transition hover:bg-slate-50 sm:px-6"
                    >

                        {{-- AVATAR --}}
                        <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#142D4A] text-sm font-bold text-white">
                            @if ($otherPhoto)
                                <img
                                    src="{{ asset('storage/' . $otherPhoto) }}"
                                    alt="{{ $otherName }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                {{ $initial }}
                            @endif
                        </div>

                        {{-- CONVERSATION DETAILS --}}
                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="truncate text-sm font-extrabold text-[#142D4A]">
                                    {{ $otherName }}
                                </h3>

                                @if ($latestMessage)
                                    <span class="text-[10px] text-slate-400">
                                        {{ $latestMessage->created_at->diffForHumans() }}
                                    </span>
                                @endif
                            </div>

                            <p class="mt-1 truncate text-xs text-slate-500">
                                @if ($latestMessage)
                                    @if ($latestMessage->sender_id === auth()->id())
                                        You:
                                    @endif

                                    {{ \Illuminate\Support\Str::limit($latestMessage->body, 90) }}
                                @else
                                    Start a conversation with {{ $otherName }}.
                                @endif
                            </p>
                        </div>

                        {{-- UNREAD COUNT --}}
                        @if ($conversation->unread_count > 0)
                            <span class="flex h-6 min-w-6 flex-shrink-0 items-center justify-center rounded-full bg-[#2585C7] px-2 text-[10px] font-extrabold text-white">
                                {{ $conversation->unread_count > 99 ? '99+' : $conversation->unread_count }}
                            </span>
                        @endif

                    </a>

                @empty

                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-[#2585C7]">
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

                    </div>

                @endforelse

            </section>

            <div class="mt-6">
                {{ $conversations->links() }}
            </div>

            {{-- PRIVACY NOTICE --}}
            <div class="mt-6 rounded-xl border border-blue-100 bg-blue-50 px-5 py-4">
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