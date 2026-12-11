<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Notifications
            </h2>

            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                        Mark All as Read
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white p-5 rounded-xl shadow-sm border">
                    <p class="text-sm text-gray-500">Unread Notifications</p>
                    <p class="text-2xl font-bold text-blue-600">
                        {{ $unreadCount }}
                    </p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border">
                    <p class="text-sm text-gray-500">Total Notifications</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $notifications->total() }}
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

                @forelse($notifications as $notification)
                    @php
                        $data = $notification->data;
                        $isUnread = is_null($notification->read_at);
                        $severity = $data['severity'] ?? 'warning';
                    @endphp

                    <div class="p-5 border-b last:border-b-0
                        {{ $isUnread ? 'bg-blue-50' : 'bg-white' }}">

                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                            <div class="flex-1">

                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="font-semibold text-gray-900">
                                        {{ $data['title'] ?? 'Pond Alert' }}
                                    </h3>

                                    <span class="px-2 py-1 text-xs rounded-full font-semibold
                                        {{ $severity === 'critical'
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ ucfirst($severity) }}
                                    </span>

                                    @if($isUnread)
                                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                            New
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-2 text-sm text-gray-600">
                                    {{ $data['message'] ?? 'A system notification was generated.' }}
                                </p>

                                <div class="mt-3 text-xs text-gray-500 space-y-1">
                                    <p>
                                        Pond:
                                        {{ $data['pond_name'] ?? 'Unknown Pond' }}
                                    </p>

                                    <p>
                                        Triggered Value:
                                        {{ $data['triggered_value'] ?? 'N/A' }}
                                        {{ $data['unit'] ?? '' }}
                                    </p>

                                    <p>
                                        {{ $notification->created_at->format('M d, Y h:i A') }}
                                    </p>
                                </div>

                            </div>

                            <div class="flex items-center gap-2">

                                @if($isUnread)
                                    <form method="POST"
                                        action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                            Mark as Read
                                        </button>
                                    </form>
                                @endif

                                @if(!empty($data['url']))
                                    <a href="{{ $data['url'] }}"
                                        class="text-sm text-gray-700 hover:text-blue-600 font-medium">
                                        View Alert
                                    </a>
                                @endif

                            </div>
                        </div>
                    </div>

                @empty
                    <div class="p-12 text-center">
                        <div class="text-gray-400 text-4xl mb-3">
                            &#128276;
                        </div>

                        <h3 class="font-semibold text-gray-800">
                            No Notifications Yet
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Pond alerts and important updates will appear here.
                        </p>
                    </div>
                @endforelse

            </div>

            <div class="mt-6">
                {{ $notifications->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
