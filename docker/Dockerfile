# syntax=docker/dockerfile:1
# ==========================================================================
#  CORE Tenant - Dockerfile multi-stage
#  Target:
#    app : kontainer core-app  (PHP-FPM + Laravel, user www-data)
#    web : kontainer core-web  (Nginx unprivileged, aset statis)
# ==========================================================================

ARG PHP_VERSION=8.3
ARG NODE_VERSION=20

# --------------------------------------------------------------------------
# Stage 1: build aset frontend (Vite) -> public/build
# --------------------------------------------------------------------------
FROM node:${NODE_VERSION}-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js postcss.config.js tailwind.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# --------------------------------------------------------------------------
# Stage 2: core-app (PHP-FPM)
# --------------------------------------------------------------------------
FROM php:${PHP_VERSION}-fpm-alpine AS app

# Ekstensi PHP yang dibutuhkan Laravel, dompdf, dan PhpSpreadsheet
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql gd zip intl bcmath opcache exif

WORKDIR /var/www/html

# Dependensi Composer (tanpa paket dev) - layer terpisah agar cache build efektif
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress

# Kode aplikasi (dimiliki root, sehingga proses www-data tidak bisa mengubah kode)
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev \
 && rm /usr/bin/composer \
 && mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions \
             storage/framework/views storage/logs bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache

COPY docker/php/zz-hardening.ini /usr/local/etc/php/conf.d/zz-hardening.ini
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint && chmod 755 /usr/local/bin/entrypoint

# Least privilege: proses berjalan sebagai www-data, bukan root
USER www-data
EXPOSE 9000
ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]

# --------------------------------------------------------------------------
# Stage 3: core-web (Nginx, berjalan sebagai user non-root)
# --------------------------------------------------------------------------
FROM nginxinc/nginx-unprivileged:stable-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=assets /app/public /var/www/html/public
EXPOSE 8080 8443
