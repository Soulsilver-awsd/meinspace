FROM php:8.4-cli-alpine

RUN apk add --no-cache git unzip postgresql-dev libzip-dev icu-dev nodejs npm \
 && docker-php-ext-install pdo_pgsql zip intl opcache pcntl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN { echo "opcache.enable=1"; echo "opcache.enable_cli=1"; echo "opcache.validate_timestamps=1"; echo "opcache.revalidate_freq=2"; } > /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /var/www/html
EXPOSE 8000