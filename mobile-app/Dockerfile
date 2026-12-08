FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libonig-dev libzip-dev nodejs npm \
    && docker-php-ext-install bcmath mbstring pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/entrypoint.sh /usr/local/bin/feedsense-entrypoint
RUN chmod +x /usr/local/bin/feedsense-entrypoint

WORKDIR /var/www/html
EXPOSE 8000

ENTRYPOINT ["feedsense-entrypoint"]
