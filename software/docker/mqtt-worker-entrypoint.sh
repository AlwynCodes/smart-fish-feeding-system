#!/bin/sh
set -eu
cd /var/www/html
while [ ! -f storage/framework/.app-ready ]; do
    sleep 2
done
exec php artisan feedsense:mqtt-listen
