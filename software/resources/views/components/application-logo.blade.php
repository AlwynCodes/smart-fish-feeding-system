<a href="{{ auth()->check()
    ? (auth()->user()->isAdmin()
        ? route('admin.dashboard')
        : route('farmer.dashboard'))
    : route('login') }}"
   {{ $attributes->merge(['class' => 'inline-flex items-center']) }}>
    <img
        src="{{ asset('images/feedsense-logo.webp') }}"
        alt="FeedSense"
        class="block h-10 w-auto object-contain"
    >
</a>
