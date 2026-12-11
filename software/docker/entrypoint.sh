#!/bin/sh
set -eu

cd /var/www/html

rm -f storage/framework/.app-ready
mkdir -p storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

if [ ! -f .env ]; then
    cp .env.example .env
fi

set_env() {
    key="$1"
    value="$2"

    if grep -q "^${key}=" .env; then
        sed -i "s|^${key}=.*|${key}=${value}|" .env
    else
        printf '%s=%s\n' "$key" "$value" >> .env
    fi
}

set_env APP_NAME FeedSense
set_env APP_URL "${APP_URL:-http://localhost:8000}"
set_env DB_CONNECTION mysql
set_env DB_HOST db
set_env DB_PORT 3306
set_env DB_DATABASE feedsense
set_env DB_USERNAME feedsense
set_env DB_PASSWORD feedsense_local_pw
set_env SESSION_DRIVER file
set_env CACHE_STORE file
set_env QUEUE_CONNECTION sync

if [ -n "${MQTT_HOST:-}" ]; then set_env MQTT_HOST "$MQTT_HOST"; fi
if [ -n "${MQTT_PORT:-}" ]; then set_env MQTT_PORT "$MQTT_PORT"; fi
if [ -n "${MQTT_USERNAME:-}" ]; then set_env MQTT_USERNAME "$MQTT_USERNAME"; fi
if [ -n "${MQTT_PASSWORD:-}" ]; then set_env MQTT_PASSWORD "$MQTT_PASSWORD"; fi
if [ -n "${FEEDSENSE_DEVICE_ID:-}" ]; then set_env FEEDSENSE_DEVICE_ID "$FEEDSENSE_DEVICE_ID"; fi
if [ -n "${FEED_MILLISECONDS_PER_GRAM:-}" ]; then set_env FEED_MILLISECONDS_PER_GRAM "$FEED_MILLISECONDS_PER_GRAM"; fi

if [ ! -d vendor/php-mqtt ]; then
    composer update php-mqtt/client --with-all-dependencies --no-dev --no-interaction --prefer-dist
else
    composer install --no-dev --no-interaction --prefer-dist
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi

npm ci --no-audit --no-fund
rm -f public/hot
npm run build

php artisan storage:link || true
php artisan migrate --force
php artisan db:seed --force || true
php artisan optimize:clear || true

touch storage/framework/.app-ready

exec php artisan serve --host=0.0.0.0 --port=8000
