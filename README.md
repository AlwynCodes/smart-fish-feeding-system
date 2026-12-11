# FeedSense: Smart Fishpond Management and Automated Feeding System

FeedSense is a prototype that combines fishpond record management with remote and scheduled control of an automated fish feeder. This README is an implementation and architecture reference for the repository. It describes the current software and hardware scope; it is not a report of independently validated aquaculture outcomes.

## System scope

The system has three main parts:

1. A Laravel web platform for user accounts, pond records, feeding information, alerts, and feeder operations.
2. ESP32 firmware that receives feeding commands and operates a positional servo connected to a feed gate.
3. A mobile-first web application and Android WebView wrapper that support cloud access and nearby Bluetooth control.

Feed quantities are estimated from servo run time and a configurable per-feeder calibration rate. The prototype does not weigh dispensed feed. The web applications include water-quality sensor records, thresholds, alerts, and a sensor simulation command; the current ESP32 firmware does not acquire physical water-quality measurements. Simulated readings must not be presented as field measurements.

## Architecture

```mermaid
flowchart LR
    Farmer[Farmer or administrator] --> Browser[Web browser]
    Farmer --> Android[Android WebView app]
    Browser --> MainApp[software/: Laravel web and feeder platform]
    Browser --> MobileApp[mobile-app/: standalone mobile-first Laravel app]
    Android -->|HTTPS dashboard| MobileApp

    MainApp --> MainDB[(Main MySQL database)]
    MobileApp --> MobileDB[(Separate mobile MySQL database)]
    MainApp -->|MQTT over TLS| Broker[EMQX-compatible MQTT broker]
    MobileApp -->|MQTT over TLS| Broker
    Broker -->|commands and status events| ESP32[ESP32 feeder firmware]
    ESP32 --> Servo[SG90 positional servo and feed gate]
    Switches[Open and closed limit switches] --> ESP32
    Button[Manual feed button] --> ESP32
    Android -->|BLE GATT when nearby| ESP32
```

`software/` and `mobile-app/` are separately deployable Laravel applications with separate environment configuration and databases. They are not a single shared Laravel codebase, and their records do not synchronize automatically. Choose the deployment that matches the intended workflow; the Android wrapper is configured to load a hosted dashboard URL.

### Main data and control flow

1. A signed-in user selects a paired feeder and requests a feed or configures a schedule.
2. The Laravel application records the command/event and publishes a JSON command to the configured MQTT broker over TLS.
3. The ESP32 validates the command, operates the feeder, and publishes device status and command results.
4. The application's MQTT worker receives status and event messages and persists them for the web/mobile interface.
5. A server-side scheduler checks due mobile feeding schedules and publishes commands. Nearby Bluetooth operation uses the ESP32's BLE service directly and does not require the MQTT path.

The command protocol is implemented across the Laravel MQTT service and ESP32 firmware. Keep the device ID, passcode, broker credentials, topic permissions, and payload contract aligned. The standalone mobile documentation and the primary Laravel MQTT service currently describe/publish control actions on different command topics; confirm the topic expected by the firmware before configuring broker ACLs or commissioning devices.

### Interfaces

| Interface | Purpose |
| --- | --- |
| HTTPS | Browser access and the Android WebView's hosted dashboard |
| MQTT over TLS | Cloud feed/control commands, feeder status, and command results; broker host, port, and credentials are environment configuration |
| BLE GATT | Nearby direct control between the mobile client and ESP32 |

The BLE service UUID is `8d2f5a10-4c71-4f59-9e31-1b2e3d4c5a60`; its command and status characteristics are `8d2f5a11-4c71-4f59-9e31-1b2e3d4c5a60` and `8d2f5a12-4c71-4f59-9e31-1b2e3d4c5a60`, respectively.

## Components

### `software/` - primary web platform

The primary application is built with Laravel 12, PHP 8.2+, Blade, JavaScript, Vite, and MySQL. Its domain includes user roles, ponds, feeding schedules and records, feeder pairing/status, sensor readings, thresholds, alerts, notifications, and audit records. It also contains the mobile feeder dashboard and server-side MQTT and schedule services.

Development and production Docker Compose configurations are in this directory. The production stack includes the Laravel application, MySQL, Caddy HTTPS reverse proxy, MQTT listener, and scheduler.

### `mobile-app/` - standalone mobile-first application

This is an independently deployable Laravel application with its own MySQL database and Docker Compose configuration. It provides mobile-oriented feeder setup and control, schedule management, activity history, cloud MQTT operation, and browser-based Bluetooth support. See [mobile-app/README.md](mobile-app/README.md) for its setup notes and [mobile-app/android/README.md](mobile-app/android/README.md) for Android testing and build instructions.

The two Laravel applications contain overlapping features but have independent data stores. A change to one application's backend or database schema does not automatically update the other.

### `mobile-app/android/` - Android wrapper

The Android project wraps the hosted dashboard in a WebView and provides a native BLE bridge for nearby feeder control. Cloud login, schedules, and server-side history require the configured Laravel host. BLE control requires the ESP32 to be nearby and advertising its service; browser-based Web Bluetooth requires HTTPS or localhost.

### `hardware/` - ESP32 feeder

The PlatformIO firmware targets an ESP32 DevKit and uses the Arduino framework, ESP32Servo, PubSubClient, ArduinoJson, and NimBLE-Arduino. The prototype uses an SG90 positional servo on GPIO 18. The firmware also supports a manual button on GPIO 27, status LEDs on GPIOs 25 and 26, and endpoint switches on GPIO 32 (closed) and GPIO 33 (open).

The open target is 80 degrees. Each movement runs for up to 5 seconds and stops when its endpoint switch confirms the position. During closing, if the closed switch is not reached within 1 second, the firmware reverses to the fully open position and then retries closing. This repeats until closed is confirmed or the 5-second limit expires. If both endpoint switches report active, the firmware detaches the servo as a fault response. The normally-open switches connect their GPIO pin to GND and use the ESP32 internal pull-up. See [hardware/README.md](hardware/README.md) for wiring and safe test guidance.

## Data and measurement notes

- Pond, user, schedule, feeding, feeder, sensor, reading, threshold, alert, and audit data are stored by the selected Laravel application's MySQL database.
- Sensor simulation is available in the primary app through `php artisan sensors:simulate`. It can generate normal, warning, critical, or random readings for application testing.
- The default feed-duration calibration is 28.22 milliseconds per gram and can be changed per feeder. Treat this as a prototype calibration, not a universal feed rate: actual dispensed mass can vary with feed type, hopper geometry, gate design, and mechanical setup.
- The servo is positional, not a continuous-rotation motor. The open duration is a feeder-gate command duration; it is not direct measurement of dispensed mass.
- Cloud operation depends on network access and a reachable MQTT broker. BLE is a local alternative for nearby control; it does not provide cloud history or server-side schedules while disconnected.

## Development setup

Install Docker Desktop or Docker Engine with the Compose plugin. For local configuration, create private `.env` files from the relevant `.env.example` files and set application, database, and MQTT values. Do not commit `.env`, broker credentials, Android signing keys, or firmware `secrets.h`.

### Primary web platform

```bash
cd software
docker compose up --build
```

The application is available at `http://localhost:8000`. The development stack maps MySQL to `127.0.0.1:3307`. The Compose file also uses port 8001; if running the standalone mobile stack at the same time, change one application's host port to avoid a conflict.

### Standalone mobile application

```bash
cd mobile-app
docker compose up --build
```

The mobile application is available at `http://localhost:8001`; its development MySQL port is `3308`. The first startup prepares the Laravel application and database. See its README for broker configuration and Android-specific instructions.

### Production deployment

The production Compose stack is in `software/docker-compose.prod.yml`. After creating the production `.env` and setting the domain, application key, database credentials, and MQTT credentials, start it from `software/`:

```bash
docker compose -f docker-compose.prod.yml up -d --build
```

The domain's DNS must point to the server, and inbound TCP ports 80 and 443 must be available for Caddy's HTTPS setup. Keep SSH access restricted and do not expose the database port publicly.

### Firmware build

From the repository root, build the USB/serial firmware with PlatformIO:

```bash
pio run -d hardware/firmware -e esp32dev
```

The `esp32dev_ota` environment builds OTA-capable firmware. An IP address is required when uploading over OTA. Before energizing the mechanism, test with feed removed, confirm the switch positions and servo angles, and use an adequate regulated 5 V servo supply with a common ground to the ESP32.

### Tests and frontend assets

After installing each Laravel application's Composer dependencies, run its PHPUnit suite from that application directory:

```bash
vendor/bin/phpunit
```

Build frontend assets from the corresponding Laravel application directory with:

```bash
npm ci
npm run build
```

Build and install the Android debug APK through Android Studio or the Gradle wrapper described in [mobile-app/android/README.md](mobile-app/android/README.md).

## Production and security considerations

- Use HTTPS for the hosted application and MQTT over TLS for broker communication.
- Set unique, strong database and broker credentials. Replace prototype device passcodes before deployment; do not rely on defaults.
- Keep MySQL private to the application network, restrict inbound VM ports, and configure backups and log retention before production use.
- Configure the production deployment's domain and secrets before starting `software/docker-compose.prod.yml`; Caddy can provision HTTPS certificates when DNS and public ports are configured correctly.
- The development/demo configuration and prototype hardware have not, by themselves, established production reliability or validated fish-growth, water-quality, or feeding-efficiency outcomes.

## Repository layout

| Path | Purpose |
| --- | --- |
| `software/` | Primary Laravel web platform, MQTT services, database migrations, and production/development Docker Compose |
| `mobile-app/` | Standalone mobile-first Laravel deployment and Android WebView/BLE wrapper |
| `hardware/firmware/` | ESP32 firmware and PlatformIO configuration |
| `hardware/README.md` | Feeder wiring, servo, limit-switch, and upload instructions |
