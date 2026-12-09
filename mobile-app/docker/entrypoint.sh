#!/bin/sh
set -eu
cd /var/www/html
if [ ! -f .env ]; then cp .env.example .env; fi
mkdir -p storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
set_env() {
    key="$1"
    value="$2"
    if grep -q "^$key=" .env; then
        sed -i "s|^$key=.*|$key=$value|" .env
    else
        printf '%s=%s\n' "$key" "$value" >> .env
    fi
}
set_env APP_NAME FeedSense
set_env APP_ENV "${APP_ENV:-local}"
set_env APP_DEBUG "${APP_DEBUG:-true}"
set_env APP_URL "${APP_URL:-http://localhost:8001}"
set_env DB_CONNECTION mysql
set_env DB_HOST db
set_env DB_PORT 3306
set_env DB_DATABASE feedsense_mobile
set_env DB_USERNAME feedsense
set_env DB_PASSWORD feedsense_local_pw
set_env SESSION_DRIVER file
set_env SESSION_SECURE_COOKIE "${SESSION_SECURE_COOKIE:-false}"
set_env CACHE_STORE file
set_env QUEUE_CONNECTION sync
set_env FEEDSENSE_DEVICE_ID pond-feeder-01
if grep -q '^FEED_MILLISECONDS_PER_GRAM=80$' .env; then
    set_env FEED_MILLISECONDS_PER_GRAM 28.22
fi
set_env MQTT_WS_URL ws://localhost:9001
composer install --no-dev --no-interaction --prefer-dist
if ! grep -q '^APP_KEY=base64:' .env; then php artisan key:generate --force; fi
npm ci --no-audit --no-fund
rm -f public/hot
npm run build
php artisan migrate --force
php artisan db:seed --force
exec php artisan serve --host=0.0.0.0 --port=8000
