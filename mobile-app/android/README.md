# FeedSense Android APK

This Android WebView wrapper loads the hosted Laravel dashboard and adds a native BLE bridge for nearby ESP32 control. Before building the APK, Android Chrome can test BLE directly through the Web Bluetooth path if the site is opened on HTTPS or localhost. The dashboard assets are cached by the service worker after the signed-in dashboard has loaded online once, so Bluetooth control can be used nearby while the Laravel host is unreachable. Cloud schedules, server activity, and login still require the host.

## Test Bluetooth in Android Chrome before the APK

For a local Docker server, connect the phone to the laptop with USB, enable Android USB debugging, approve the computer prompt, then run this in the Windows terminal:

```powershell
adb devices
adb reverse tcp:8001 tcp:8001
```

Open `http://localhost:8001` in Android Chrome, sign in, choose **Settings > Bluetooth > Connect to feeder**, and select **FeedSense Feeder**. `localhost` is treated as a secure browser context, so Web Bluetooth can work without a public HTTPS host. Keep Docker running while loading/signing in; direct BLE feeding itself does not depend on the laptop server. The ESP32 must be powered and advertising its FeedSense BLE service.

## Build the APK

1. Install Android Studio and its Android SDK (API 35), then open this `android` folder in Android Studio.
2. Copy `local.properties.example` to `local.properties` and set `FEEDSENSE_WEB_URL` to the public HTTPS URL ending in `/dashboard`.
3. Let Android Studio sync Gradle, then choose **Build > Build Bundle(s) / APK(s) > Build APK(s)**.
4. Android Studio writes the debug APK under `app/build/outputs/apk/debug/`. Install that APK on an Android phone for testing.

Do not put Laravel, database, or MQTT passwords in the URL or Android project. Those credentials stay in Laravel's private environment settings. Release distribution requires a signed release APK; keep its signing key private and backed up.

## Bluetooth protocol

The firmware advertises a BLE GATT service named `FeedSense <feeder-id>` (for example `FeedSense pond-feeder-01`):

- Service: `8d2f5a10-4c71-4f59-9e31-1b2e3d4c5a60`
- Command (write): `8d2f5a11-4c71-4f59-9e31-1b2e3d4c5a60`
- Device status (read/notify): `8d2f5a12-4c71-4f59-9e31-1b2e3d4c5a60`

Feed command JSON is `{"action":"feed","duration_ms":564,"passcode":"123456"}` (plus `auth`, `identify`, `set_sleep`, and `set_passcode` control actions). The UI uses each feeder's calibrated rate (default **28.22 ms per gram**, configurable in **Settings > Dispenser Calibration**). BLE support must be flashed to the ESP32 before Bluetooth mode can control it. Cloud MQTT operation remains available independently.
