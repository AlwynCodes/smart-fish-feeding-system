# FeedSense Mobile

A mobile-first Laravel app for pond monitoring and feeder control. It is separate from the existing software app, has its own MySQL database, and uses EMQX for cloud MQTT. It reuses the FeedSense logo and Laravel conventions.

## Start from Ubuntu (WSL)

    cd /mnt/c/smart-fish-feeding-system/mobile-app
    docker compose up --build

Open http://localhost:8001, register a local account, and sign in. First startup installs dependencies, generates the Laravel app key, and runs migrations. The MQTT listener runs as a background Docker service. Stop the stack with Ctrl+C; use docker compose down to stop it.

## Protect the broker credentials

Put MQTT usernames and passwords in the ignored local .env file only. Do not add them to source files, Android resources, or browser JavaScript. Laravel sends commands to EMQX; the background worker receives feeder status and acknowledgements. The browser communicates with Laravel and never connects to the MQTT broker directly.

## Default credentials and pairing

First startup seeds a default farmer account (`farmer@feedsense.test` / `Farmer@12345`) and the default feeder (`pond-feeder-01` / passcode `123456`). Both the login credentials and the feeder passcode can be changed inside **Settings** without being overwritten on container restarts. Newly registered users must enter a matching Feeder ID and Feeder Passcode in the app to unlock access to a feeder. Holding the physical feeder button (`GPIO 27`) for 10 seconds resets the ESP32 passcode back to `123456`.

## MQTT topics and payload

For device ID `pond-feeder-01`:

- Feed commands: `feedsense/pond-feeder-01/cmd/feed`
- Control commands (`identify`, `set_sleep`, `set_passcode`): `feedsense/pond-feeder-01/cmd/control`
- Status: `feedsense/pond-feeder-01/status`
- Feed acknowledgements: `feedsense/pond-feeder-01/event/feed`

Command JSON contains `command_id`, `action`, `portion_g`, `duration_ms`, `passcode`, and `issued_at`. The firmware verifies the feeder passcode, deduplicates by command ID, and reports `started`, `completed`, or `failed`. Status JSON includes `online`, `feeding`, `sleeping`, `feeder`, and optional `food_percent`.

The baseline dose mapping is calibrated to **28.22 milliseconds per gram** (from a 6-trial 20 g test averaging 56.7 g at 1,600 ms) and can be recalibrated anytime per feeder in **Settings > Dispenser Calibration**. Eco Sleep mode turns off status LEDs, detaches servo idle power, and enables Wi-Fi modem sleep while waking immediately from the app, night schedule, or physical button.

## DBeaver

Use host 127.0.0.1, port 3308, database feedsense_mobile, username feedsense, and password feedsense_local_pw. Feed activity is stored in mobile_feed_events; feeder status is stored in feeder_statuses.

## Connection modes and Android

The mobile dashboard has Cloud and Bluetooth modes, plus a saved dark-mode option. Cloud mode uses Laravel and EMQX. Bluetooth mode connects directly to the ESP32 when nearby; it works in Android Chrome using Web Bluetooth on HTTPS/localhost, and the Android APK uses its native BLE bridge. The ESP32 firmware must be flashed with the BLE service in `hardware/firmware/src/main.cpp`. Bluetooth schedules and cloud history are unavailable while disconnected from Laravel.

The service worker caches the signed-in dashboard after it is loaded online, so the Android app can reopen the UI for nearby Bluetooth use while the server is unavailable. Cloud login, schedules, notifications, and server history still require the Laravel host. See [android/README.md](android/README.md) for Android Studio APK build steps and local browser testing. A public HTTPS deployment URL is needed before building a usable APK.
