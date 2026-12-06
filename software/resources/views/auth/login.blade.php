
<x-guest-layout>

    <style>
        .fs-login {
            width: 100%;
            color: #142D4A;
            font-family: 'Figtree', sans-serif;
        }

        .fs-login *,
        .fs-login *::before,
        .fs-login *::after {
            box-sizing: border-box;
        }

        /* Back navigation */
        .fs-login-back {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 30px;
            color: #2585C7;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: color .2s ease;
        }

        .fs-login-back:hover {
            color: #142D4A;
        }

        .fs-login-back span {
            font-size: 17px;
        }

        /* Heading */
        .fs-login-heading h1 {
            color: #142D4A;
            font-size: 28px;
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -.5px;
        }

        .fs-login-heading p {
            margin-top: 9px;
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
        }

        .fs-login-accent {
            width: 48px;
            height: 4px;
            margin-top: 20px;
            border-radius: 10px;
            background: #2585C7;
        }

        /* Status message */
        .fs-login-status {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-top: 25px;
            padding: 14px 16px;
            border: 1px solid #BFDBFE;
            border-radius: 11px;
            background: #EFF6FF;
            color: #1E5F91;
            font-size: 13px;
            line-height: 1.7;
        }

        /* Fields */
        .fs-login-form {
            margin-top: 30px;
        }

        .fs-login-field {
            margin-bottom: 23px;
        }

        .fs-login-label {
            display: block;
            margin-bottom: 9px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .fs-login-input {
            display: block;
            width: 100%;
            min-height: 55px;
            padding: 14px 16px;
            border: 1px solid #DCE4EC;
            border-radius: 11px;
            outline: none;
            background: #F8FAFC;
            color: #142D4A;
            font-family: inherit;
            font-size: 14px;
            transition: all .2s ease;
        }

        .fs-login-input::placeholder {
            color: #9AA8B8;
        }

        .fs-login-input:hover {
            border-color: #B8D5EC;
        }

        .fs-login-input:focus {
            border-color: #2585C7;
            background: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(37,133,199,.11);
        }

        .fs-login-input.is-invalid {
            border-color: #DC5555;
            background: #FFFafa;
        }

        .fs-login-error {
            margin-top: 8px;
            color: #DC4545;
            font-size: 12px;
            line-height: 1.6;
        }

        /* Remember me */
        .fs-login-remember {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #64748B;
            cursor: pointer;
            font-size: 13px;
        }

        .fs-login-remember input {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            accent-color: #2585C7;
            cursor: pointer;
        }

        /* Actions */
        .fs-login-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 32px;
        }

        .fs-login-forgot {
            color: #2585C7;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: color .2s ease;
        }

        .fs-login-forgot:hover {
            color: #142D4A;
            text-decoration: underline;
        }

        .fs-login-submit {
            display: inline-flex;
            min-width: 155px;
            min-height: 52px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 23px;
            border: 0;
            border-radius: 10px;
            background: #2585C7;
            color: #FFFFFF;
            font-family: inherit;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(37,133,199,.17);
            transition: all .2s ease;
        }

        .fs-login-submit:hover {
            transform: translateY(-2px);
            background: #1D6FA8;
            box-shadow: 0 8px 16px rgba(37,133,199,.23);
        }

        .fs-login-submit:focus-visible {
            outline: 3px solid #93C5FD;
            outline-offset: 3px;
        }

        .fs-login-submit:active {
            transform: translateY(0);
        }

        .fs-login-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #EEF2F6;
            color: #94A3B8;
            font-size: 11px;
            line-height: 1.7;
            text-align: center;
        }

        .fs-login-footer strong {
            color: #2585C7;
            font-weight: 700;
        }

        /* Mobile */
        @media (max-width: 480px) {
            .fs-login-heading h1 {
                font-size: 25px;
            }

            .fs-login-actions {
                flex-direction: column-reverse;
                align-items: stretch;
                gap: 20px;
            }

            .fs-login-submit {
                width: 100%;
            }

            .fs-login-forgot {
                text-align: center;
            }
        }
    </style>


    <div class="fs-login">


        <!-- BACK TO HOME -->
        <a href="{{ route('home') }}" class="fs-login-back">
            <span aria-hidden="true">←</span>
            Back to Home
        </a>


        <!-- LOGIN HEADING -->
        <div class="fs-login-heading">

            <h1>
                Welcome Back
            </h1>

            <p>
                Sign in to access your FeedSense workspace.
            </p>

            <div class="fs-login-accent"></div>

        </div>


        <!-- SESSION STATUS -->
        @if (session('status'))

            <div class="fs-login-status" role="status">

                <span aria-hidden="true">ℹ️</span>

                <span>
                    {{ session('status') }}
                </span>

            </div>

        @endif


        <!-- LOGIN FORM -->
        <form method="POST" action="{{ route('login') }}" class="fs-login-form">

            @csrf


            <!-- EMAIL ADDRESS -->
            <div class="fs-login-field">

                <label for="email" class="fs-login-label">
                    Email Address
                </label>

                <input
                    id="email"
                    class="fs-login-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email address"
                    required
                    autofocus
                    autocomplete="username"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    aria-describedby="email-error"
                >

                @error('email')

                    <p id="email-error" class="fs-login-error">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            <!-- PASSWORD -->
            <div class="fs-login-field">

                <label for="password" class="fs-login-label">
                    Password
                </label>

                <input
                    id="password"
                    class="fs-login-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                    aria-describedby="password-error"
                >

                @error('password')

                    <p id="password-error" class="fs-login-error">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            <!-- REMEMBER ME -->
            <div>

                <label for="remember_me" class="fs-login-remember">

                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        value="1"
                        @checked(old('remember'))
                    >

                    <span>Remember me</span>

                </label>

            </div>


            <!-- FORM ACTIONS -->
            <div class="fs-login-actions">


                @if (Route::has('password.request'))

                    <a
                        class="fs-login-forgot"
                        href="{{ route('password.request') }}"
                    >
                        Forgot your password?
                    </a>

                @endif


                <button type="submit" class="fs-login-submit">

                    Sign In

                    <span aria-hidden="true">→</span>

                </button>

            </div>


        </form>


        <!-- FOOTER -->
        <div class="fs-login-footer">
            Powered by <strong>FeedSense</strong> · Aquaculture Management System
        </div>


    </div>

</x-guest-layout>
