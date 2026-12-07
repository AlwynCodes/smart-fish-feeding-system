<x-app-layout>

    @php
        $otherProfile = $otherFarmer->farmerProfile;
        $otherName = $otherProfile?->display_name ?: $otherFarmer->name;
        $otherPhoto = $otherProfile?->profile_photo_path;
        $initial = strtoupper(substr($otherName, 0, 1));
    @endphp

    <div class="min-h-screen bg-[#F1F6FC] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-4xl">

            {{-- BACK LINK --}}
            <div class="mb-5">
                <a
                    href="{{ route('messages.index') }}"
                    class="text-xs font-bold text-slate-500 transition hover:text-[#2585C7]"
                >
                    &larr; Back to Messages
                </a>
            </div>

            {{-- CONVERSATION HEADER --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-5 sm:px-6">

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

                    <div class="min-w-0 flex-1">
                        <h1 class="truncate text-base font-extrabold text-[#142D4A]">
                            {{ $otherName }}
                        </h1>

                        <p class="mt-1 text-xs text-slate-500">
                            {{ $otherProfile?->farm_name ?: 'Aquaculture Farmer' }}
                        </p>
                    </div>

                    <a
                        href="{{ route('farmers.show', $otherFarmer) }}"
                        class="hidden rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-bold text-[#2585C7] transition hover:bg-blue-50 sm:inline-flex"
                    >
                        View Profile
                    </a>

                </div>

                {{-- FLASH MESSAGE --}}
                @if (session('success'))
                    <div class="mx-5 mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800 sm:mx-6">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- MESSAGE HISTORY --}}
                <div
                    id="message-list"
                    class="space-y-4 overflow-y-auto bg-[#F8FAFD] px-4 py-6 sm:px-6"
                    style="min-height: 360px; max-height: 58vh;"
                >

                    @forelse ($messages as $message)

                        @php
                            $isMine = $message->sender_id === auth()->id();
                        @endphp

                        <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">

                            <div class="max-w-[85%] sm:max-w-[72%]">

                                <div class="mb-1 {{ $isMine ? 'text-right' : 'text-left' }} text-[9px] font-bold text-slate-400">
                                    {{ $isMine ? 'You' : $otherName }}
                                </div>

                                <div class="rounded-2xl px-4 py-3 text-sm leading-6 shadow-sm
                                    {{ $isMine
                                        ? 'rounded-br-sm bg-[#2585C7] text-white'
                                        : 'rounded-bl-sm border border-slate-200 bg-white text-[#26384A]' }}"
                                >
                                    <p class="whitespace-pre-line break-words">{{ $message->body }}</p>
                                </div>

                                <div class="mt-1 {{ $isMine ? 'text-right' : 'text-left' }} text-[9px] text-slate-400">
                                    {{ $message->created_at->format('M d, Y · h:i A') }}
                                </div>

                            </div>
                        </div>

                    @empty

                        <div class="flex min-h-[300px] flex-col items-center justify-center text-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-[#2585C7]">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="23"
                                    height="23"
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

                            <h2 class="mt-4 text-sm font-extrabold text-[#142D4A]">
                                Start the conversation
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                Send {{ $otherName }} a message about aquaculture.
                            </p>
                        </div>

                    @endforelse

                </div>

                {{-- MESSAGE FORM --}}
                <div class="border-t border-slate-100 bg-white p-4 sm:p-5">

                    @if ($errors->any())
                        <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form
                        action="{{ route('messages.store', $conversation) }}"
                        method="POST"
                    >
                        @csrf

                        <label for="body" class="mb-2 block text-xs font-bold text-[#142D4A]">
                            Write a message
                        </label>

                        <textarea
                            id="body"
                            name="body"
                            rows="3"
                            maxlength="5000"
                            required
                            placeholder="Ask about fish species, feeding, pond management, water quality, or share your experience..."
                            class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-[#142D4A] placeholder:text-slate-400 focus:border-[#2585C7] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100"
                        >{{ old('body') }}</textarea>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[10px] text-slate-400">
                                Private conversation · Maximum 5,000 characters
                            </p>

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2585C7] px-5 py-3 text-xs font-extrabold text-white shadow-sm transition hover:bg-[#1D6FA8]"
                            >
                                Send Message
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>

                    </form>
                </div>

            </section>

            <div class="mt-5 rounded-xl border border-blue-100 bg-blue-50 px-5 py-4">
                <p class="text-xs font-bold text-[#142D4A]">
                    Keep your aquaculture conversations helpful
                </p>

                <p class="mt-1 text-xs leading-5 text-slate-600">
                    Share practical experiences and ask questions respectfully.
                    Avoid sharing passwords or sensitive account information.
                </p>
            </div>

        </div>
    </div>

</x-app-layout>