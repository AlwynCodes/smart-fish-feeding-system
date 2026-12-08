<x-guest-layout>
    <div class="guest-card-heading">
        <h1>Create your account</h1>
        <p>Register to manage your FeedSense feeder.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="guest-field">
            <label for="name" class="guest-label">Name</label>
            <input id="name" class="guest-input" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your name" required autofocus autocomplete="name">
            @error('name') <p class="guest-error">{{ $message }}</p> @enderror
        </div>

        <div class="guest-field">
            <label for="email" class="guest-label">Email address</label>
            <input id="email" class="guest-input" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email address" required autocomplete="username">
            @error('email') <p class="guest-error">{{ $message }}</p> @enderror
        </div>

        <div class="guest-field">
            <label for="password" class="guest-label">Password</label>
            <input id="password" class="guest-input" type="password" name="password" placeholder="Create a password" required autocomplete="new-password">
            @error('password') <p class="guest-error">{{ $message }}</p> @enderror
        </div>

        <div class="guest-field">
            <label for="password_confirmation" class="guest-label">Confirm password</label>
            <input id="password_confirmation" class="guest-input" type="password" name="password_confirmation" placeholder="Enter your password again" required autocomplete="new-password">
            @error('password_confirmation') <p class="guest-error">{{ $message }}</p> @enderror
        </div>

        <div class="guest-register-actions">
            <button type="submit" class="guest-submit">Create account</button>
        </div>
    </form>

    <p class="guest-auth-switch">
        Already have an account?
        <a href="{{ route('login') }}">Log in</a>
    </p>
</x-guest-layout>
