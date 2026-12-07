# FeedSense — Smart Fishpond Management System

An ESP32-powered fish feeding system and web-based fishpond management platform designed for small-scale fish farmers.

## Project Overview

FeedSense aims to improve fishpond management through automated feeding, feeding schedules, feeding records, and centralized monitoring.

## Current Software Features

- User authentication and role-based access (Administrator and Farmer)
- Fishpond registration and management
- Sensor monitoring with simulated readings
- Water-quality thresholds and alert management
- Feeding schedules and feeding records
- Feeding reports and analytics
- Notifications and audit logs
- Automatic feeding schedule detection
- Feeding execution tracking

## Technology Stack

- **Backend:** Laravel 12
- **Language:** PHP 8.2+
- **Database:** MySQL
- **Frontend:** Blade, JavaScript, CSS
- **Hardware platform:** ESP32
- **Servo:** SG90 for the automatic feeder prototype

## Development Status

The repository contains the original pond-management web app, ESP32 firmware, and a separate mobile-first Laravel app for remote feeder control. The mobile app supports cloud control through EMQX, nearby Bluetooth control, scheduled feeding, activity history, and a responsive login and registration flow.

The mobile project has a Docker Compose setup in `mobile-app/`. See [mobile-app/README.md](mobile-app/README.md) for startup, database, and MQTT configuration. Keep local `.env` files and firmware `secrets.h` files private; use the checked-in example files to configure your own credentials.

### Android APK

A debug APK for testing is included at [`mobile-app/public/FeedSense.apk`](mobile-app/public/FeedSense.apk). Install it on an Android phone after downloading the file. It loads the mobile Laravel app, so cloud login and features require the app to be available at the HTTPS URL used when the APK was built. This APK currently uses a temporary Quick Tunnel URL and will need to be rebuilt when that URL changes. The APK can also be downloaded from `/FeedSense.apk` while the Laravel app is running. See [mobile-app/android/README.md](mobile-app/android/README.md) to rebuild it. A signed release APK is needed for production distribution.

## Local Setup

1. Clone the repository.
2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install frontend dependencies:

   ```bash
   npm install
   ```

4. Create your environment file:

   ```bash
   copy .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your MySQL database in `.env`.
7. Run migrations:

   ```bash
   php artisan migrate
   ```

8. Build frontend assets:

   ```bash
   npm run build
   ```

9. Start the application:

   ```bash
   php artisan serve
   ```

## Team Project

**Repository:** [automatic-fish-feeding-system](https://github.com/AlwynCodes/automatic-fish-feeding-system)

Developed as a smart fishpond management and automatic feeding system for small-scale fish farmers.
