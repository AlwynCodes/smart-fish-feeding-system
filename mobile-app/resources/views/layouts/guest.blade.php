
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/feedsense-logo-white.png') }}?v=2">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'FeedSense') }} | Aquaculture Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            color: #142D4A;
            background: #F1F6FC;
        }

        .guest-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 10% 15%, rgba(98,182,232,.17), transparent 30%),
                radial-gradient(circle at 90% 85%, rgba(37,133,199,.13), transparent 30%),
                #F1F6FC;
        }

        .guest-decoration {
            position: absolute;
            border: 1px solid rgba(37,133,199,.10);
            border-radius: 50%;
            pointer-events: none;
        }

        .guest-decoration.one {
            width: 420px;
            height: 420px;
            top: -210px;
            right: -130px;
        }

        .guest-decoration.two {
            width: 300px;
            height: 300px;
            bottom: -160px;
            left: -100px;
        }

        .guest-wrapper {
            width: 100%;
            max-width: 455px;
            position: relative;
            z-index: 1;
        }

        .guest-brand {
            text-align: center;
            margin-bottom: 25px;
        }



        .guest-logo {
            width: 110px;
            height: 110px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            background: transparent;
            border-radius: 0;
            box-shadow: none;
            overflow: hidden;
        }

     .guest-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: brightness(0);
            mix-blend-mode: multiply;
        }



        .guest-brand-name {
            color: #142D4A;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .guest-brand-subtitle {
            color: #718399;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .guest-card {
            background: #fff;
            border: 1px solid #E0EAF2;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 15px 45px rgba(20,45,74,.09);
        }

        .guest-card-heading {
            margin-bottom: 26px;
        }

        .guest-card-heading h1 {
            color: #142D4A;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .guest-card-heading p {
            color: #8292A4;
            font-size: 13px;
            margin-top: 7px;
        }

        .guest-field {
            margin-bottom: 19px;
        }

        .guest-label {
            display: block;
            color: #334B63;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .guest-input {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            color: #142D4A;
            background: #F9FBFD;
            border: 1px solid #DCE6EF;
            border-radius: 9px;
            font-size: 13px;
            outline: none;
            transition: .2s ease;
        }

        .guest-input:focus {
            background: #fff;
            border-color: #2585C7;
            box-shadow: 0 0 0 3px rgba(37,133,199,.12);
        }

        .guest-input::placeholder {
            color: #A3B0BE;
        }

        .guest-error {
            color: #D14343;
            font-size: 11px;
            margin-top: 6px;
        }

        .guest-session {
            padding: 11px 13px;
            margin-bottom: 19px;
            color: #167A55;
            background: #E8F8EF;
            border: 1px solid #C9EED9;
            border-radius: 8px;
            font-size: 12px;
        }

        .guest-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #718399;
            font-size: 12px;
            cursor: pointer;
        }

        .guest-remember input {
            width: 15px;
            height: 15px;
            accent-color: #2585C7;
        }

        .guest-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 25px;
        }

        .guest-forgot {
            color: #2585C7;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .guest-forgot:hover {
            color: #142D4A;
            text-decoration: underline;
        }

        .guest-submit {
            min-width: 125px;
            height: 45px;
            padding: 0 20px;
            color: white;
            background: #2585C7;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 750;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(37,133,199,.18);
            transition: .2s ease;
        }

        .guest-submit:hover {
            background: #142D4A;
            transform: translateY(-1px);
        }

        .guest-footer {
            text-align: center;
            margin-top: 23px;
            color: #91A0AF;
            font-size: 11px;
        }

        .guest-footer strong {
            color: #55738C;
            font-weight: 700;
        }

        .guest-download {
            margin: 10px 0 0;
            color: #718399;
            font-size: 12px;
            text-align: center;
        }

        .guest-download a {
            color: #16749B;
            font-weight: 700;
            text-decoration: none;
        }

        .guest-auth-switch {
            margin: 21px 0 0;
            color: #718399;
            font-size: 13px;
            text-align: center;
        }

        .guest-auth-switch a {
            color: #16749B;
            font-weight: 700;
            text-decoration: none;
        }

        .guest-auth-switch a:hover {
            text-decoration: underline;
        }

        .guest-register-actions {
            margin-top: 23px;
        }

        .guest-register-actions .guest-submit {
            width: 100%;
        }

        @media(max-width: 480px) {
            .guest-page {
                min-height: 100svh;
                align-items: flex-start;
                padding: max(18px, env(safe-area-inset-top)) 14px max(18px, env(safe-area-inset-bottom));
            }

            .guest-card {
                padding: 23px 19px;
                border-radius: 16px;
            }

            .guest-wrapper { max-width: 430px; margin: auto 0; }

            .guest-brand { margin-bottom: 17px; }

            .guest-logo { width: 78px; height: 78px; margin-bottom: 7px; }

            .guest-brand-name {
                font-size: 24px;
            }

            .guest-brand-subtitle { font-size: 9px; letter-spacing: 1.5px; }

            .guest-card-heading { margin-bottom: 20px; }

            .guest-card-heading h1 { font-size: 22px; }

            .guest-field { margin-bottom: 16px; }

            .guest-input { height: 49px; font-size: 16px; }

            .guest-actions {
                align-items: stretch;
                flex-direction: column-reverse;
                margin-top: 20px;
            }

            .guest-submit {
                width: 100%;
            }

            .guest-footer { margin-top: 16px; }
        }
    </style>
</head>

<body>
    <main class="guest-page">
        <div class="guest-decoration one"></div>
        <div class="guest-decoration two"></div>

        <div class="guest-wrapper">

            <div class="guest-brand">
                <div class="guest-logo">
                    <x-application-logo />
                </div>

                <div class="guest-brand-name">FeedSense</div>

                <div class="guest-brand-subtitle">
                    Aquaculture Management System
                </div>
            </div>

            <section class="guest-card">
                {{ $slot }}
            </section>

            <footer class="guest-footer">
                © {{ date('Y') }} <strong>FeedSense</strong>.
                Aquaculture Management System.
            </footer>
            <p class="guest-download">Android app: <a href="{{ asset('FeedSense.apk') }}" download>Download FeedSense APK</a></p>

        </div>
    </main>
</body>
</html>
