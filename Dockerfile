# syntax=docker/dockerfile:1
#
# Portal Penjaminan Mutu — Laravel 13 + FrankenPHP
# Untuk Vercel Container Runtime (framework preset: container, port 80).
# Tidak ada .env atau secret yang disalin ke image; seluruh kredensial dibaca
# dari Environment Variables saat container berjalan.

# ---------------------------------------------------------------------------
# Stage 1: Bangun aset Vite / Tailwind CSS v4
# ---------------------------------------------------------------------------
FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# ---------------------------------------------------------------------------
# Stage 2: Base PHP + FrankenPHP + ekstensi PostgreSQL
# ---------------------------------------------------------------------------
FROM dunglas/frankenphp:1.14-php8.4-trixie AS php-base
RUN install-php-extensions \
        pdo_pgsql \
        pgsql \
        pdo_mysql \
        mbstring \
        openssl \
        fileinfo \
        zip \
        gd \
        intl \
        bcmath \
        opcache \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'upload_max_filesize=12M\npost_max_size=13M\nmemory_limit=256M\n' > "$PHP_INI_DIR/conf.d/portal.ini"
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# ---------------------------------------------------------------------------
# Stage 3: Dependensi Composer (production only)
# ---------------------------------------------------------------------------
FROM php-base AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-scripts \
        --prefer-dist \
        --no-interaction \
        --no-progress \
        --optimize-autoloader

# ---------------------------------------------------------------------------
# Stage 4: Image final
# ---------------------------------------------------------------------------
FROM php-base AS runtime

ENV APP_ENV=production \
    APP_DEBUG=false \
    PORT=80 \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning \
    APP_MAINTENANCE_DRIVER=file

WORKDIR /app

COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build
COPY . .
COPY Caddyfile /etc/frankenphp/Caddyfile

# Pertahanan tambahan: pastikan tidak ada file .env di dalam image.
RUN rm -f .env .env.local .env.production .env.staging \
    && mkdir -p \
        storage/app/private \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && php artisan package:discover --no-interaction \
    && php artisan route:cache --no-interaction \
    && php artisan view:cache --no-interaction

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
