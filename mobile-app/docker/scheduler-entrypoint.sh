#!/bin/sh
set -eu
cd /var/www/html
while [ ! -f vendor/autoload.php ] || [ ! -f .env ]; do
    sleep 2
done
exec php artisan schedule:work
