# FeedSense Mobile

A mobile-first Laravel app for pond monitoring and feeder control. It is separate from the existing software app, has its own MySQL database, and uses EMQX for cloud MQTT. It reuses the FeedSense logo and Laravel conventions.

## Start from Ubuntu (WSL)

    cd /mnt/c/smart-fish-feeding-system/mobile-app
    docker compose up --build

Open http://localhost:8001, register a local account, and sign in. First startup installs dependencies, generates the Laravel app key, and runs migrations. The MQTT listener runs as a background Docker service. Stop the stack with Ctrl+C; use docker compose down to stop it.

## Protect the broker credentials

Put MQTT usernames and passwords in the ignored local .env file only. Do not add them to source files, Android resources, or browser JavaScript. Laravel sends commands to EMQX; the background worker receives feeder status and acknowledgements. The browser communicates with Laravel and never connects to the MQTT broker directly.

## MQTT topics and payload

For device ID pond-feeder-01:

- Commands: feedsense/pond-feeder-01/cmd/feed
- Status: feedsense/pond-feeder-01/status
- Feed acknowledgements: feedsense/pond-feeder-01/event/feed

Command JSON contains command_id, action, portion_g, duration_ms, and issued_at. The firmware deduplicates by command ID and reports started, completed, or failed. Status JSON can include online, feeding, food_percent, and next_feed.

The default dose mapping is 80 milliseconds per gram, so 25 g maps to the firmware's existing 2-second default. Calibrate this against the real dispenser before relying on gram amounts. The firmware connects to the configured EMQX TLS endpoint on port 8883. Keep the hardware credential scoped to its feeder topic prefix and the Laravel credential server-side, scoped to FeedSense topics.

## DBeaver

Use host 127.0.0.1, port 3308, database feedsense_mobile, username feedsense, and password feedsense_local_pw. Feed activity is stored in mobile_feed_events; feeder status is stored in feeder_statuses.

## Connection modes and Android

The mobile dashboard has Cloud and Bluetooth modes, plus a saved dark-mode option. Cloud mode uses Laravel and EMQX. Bluetooth mode connects directly to the ESP32 when nearby; it works in Android Chrome using Web Bluetooth on HTTPS/localhost, and the Android APK uses its native BLE bridge. The ESP32 firmware must be flashed with the BLE service in `hardware/firmware/src/main.cpp`. Bluetooth schedules and cloud history are unavailable while disconnected from Laravel.

The service worker caches the signed-in dashboard after it is loaded online, so the Android app can reopen the UI for nearby Bluetooth use while the server is unavailable. Cloud login, schedules, notifications, and server history still require the Laravel host. See [android/README.md](android/README.md) for Android Studio APK build steps and local browser testing. A public HTTPS deployment URL is needed before building a usable APK.
