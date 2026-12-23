# syntax=docker/dockerfile:1

# --- Assets (Vite/Tailwind) -------------------------------------------------
FROM node:22-alpine AS assets
WORKDIR /app
COPY src/package.json src/package-lock.json ./
RUN npm ci
COPY src/vite.config.js src/postcss.config.js src/tailwind.config.js ./
COPY src/resources ./resources
COPY src/public ./public
RUN npm run build

# --- Builder: dependencias PHP sin herramientas de desarrollo ---------------
FROM php:8.4-cli-alpine AS builder
RUN apk add --no-cache git unzip autoconf g++ make linux-headers postgresql-dev libzip-dev icu-dev \
    && docker-php-ext-install pdo_pgsql zip intl opcache pcntl \
    && pecl install redis \
    && docker-php-ext-enable redis
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN { echo "opcache.enable=1"; echo "opcache.enable_cli=1"; echo "opcache.validate_timestamps=1"; echo "opcache.revalidate_freq=2"; } > /usr/local/etc/php/conf.d/opcache.ini
WORKDIR /var/www/html
COPY src ./
RUN composer install --no-dev --optimize-autoloader --no-interaction

# --- Runtime: solo código ejecutable y vendor, sin root ---------------------
FROM php:8.4-cli-alpine AS runtime
RUN apk add --no-cache libpq icu-libs libzip \
    && addgroup -S appgroup -g 10001 \
    && adduser -S appuser -u 10001 -G appgroup
COPY --from=builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
WORKDIR /var/www/html
COPY --from=builder --chown=appuser:appgroup /var/www/html ./
COPY --from=assets --chown=appuser:appgroup /app/public/build ./public/build
COPY docker/app/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && chown -R appuser:appgroup storage bootstrap/cache
USER appuser
EXPOSE 8000
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
