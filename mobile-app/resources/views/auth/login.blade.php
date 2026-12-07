
<x-guest-layout>

    <div class="guest-card-heading">
        <h1>Welcome Back</h1>
        <p>Sign in to access your FeedSense workspace.</p>
    </div>

    @if (session('status'))
        <div class="guest-session">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="guest-field">
            <label for="email" class="guest-label">
                Email Address
            </label>

            <input
                id="email"
                class="guest-input"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email address"
                required
                autofocus
                autocomplete="username"
            >

            @error('email')
                <p class="guest-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="guest-field">
            <label for="password" class="guest-label">
                Password
            </label>

            <input
                id="password"
                class="guest-input"
                type="password"
                name="password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            >

            @error('password')
                <p class="guest-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="remember_me" class="guest-remember">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                >

                <span>Remember me</span>
            </label>
        </div>

        <div class="guest-actions">

            @if (Route::has('password.request'))
                <a
                    class="guest-forgot"
                    href="{{ route('password.request') }}"
                >
                    Forgot your password?
                </a>
            @endif

            <button type="submit" class="guest-submit">
                Sign In →
            </button>

        </div>

    </form>

    @if (Route::has('register'))
        <p class="guest-auth-switch">
            Don’t have an account?
            <a href="{{ route('register') }}">Register</a>
        </p>
    @endif

</x-guest-layout>
