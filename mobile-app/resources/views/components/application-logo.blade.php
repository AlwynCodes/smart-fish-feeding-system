
<a href="{{ auth()->check()
    ? (auth()->user()->isAdmin()
        ? route('admin.dashboard')
        : route('farmer.dashboard'))
    : route('login') }}"
   {{ $attributes->merge(['class' => 'inline-flex items-center justify-center']) }}>
    <img
        src="{{ asset('images/feedsense-logo-white.png') }}"
        alt="FeedSense"
        class="block w-full h-full object-contain"
    >
</a>
