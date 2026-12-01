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

# Patch keamanan paket OS (mis. libxml2 CVE-2026-86144 dari scan Trivy)
RUN apk upgrade --no-cache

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

# Patch paket OS terbaru di SETIAP build pipeline. Layer apk upgrade di atas bisa
# diambil dari cache build lama (cache gha), sehingga perbaikan CVE yang baru rilis
# tidak ikut terpasang. Pipeline mengisi OS_PATCH_REFRESH dengan run_id sehingga
# hanya layer ini yang dibangun ulang (cepat, +/- 5 detik).
ARG OS_PATCH_REFRESH=local
RUN echo "patch OS: ${OS_PATCH_REFRESH}" && apk upgrade --no-cache

# Least privilege: proses berjalan sebagai www-data, bukan root
USER www-data
EXPOSE 9000

# Health check bawaan image (Checkov CKV_DOCKER_2): PHP-FPM menerima koneksi di port 9000
HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
  CMD php -r 'exit(@fsockopen("127.0.0.1", 9000) ? 0 : 1);'
ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]

# --------------------------------------------------------------------------
# Stage 3: core-web (Nginx, berjalan sebagai user non-root UID 101)
#
# Memakai image resmi nginx yang dipin ke 1.30.7 (rilis 18 Nov 2026, menutup
# CVE-2026-123007/123633 HTTP/2, 118899 TLS, dll.). Image nginx-unprivileged
# belum merilis versi ini, sehingga mode non-root dikonfigurasi manual di sini.
# --------------------------------------------------------------------------
FROM nginx:1.30.7-alpine AS web

# Patch paket OS + ubah ke mode non-root:
#  - hapus direktif "user" (tidak relevan bila proses sudah non-root)
#  - file PID dipindah ke /tmp (tmpfs, karena root filesystem read-only)
#  - direktori cache diberikan ke UID 101 (user nginx)
RUN apk upgrade --no-cache \
 && sed -i -e '/^user /d' -e 's,^pid .*,pid /tmp/nginx.pid;,' /etc/nginx/nginx.conf \
 && chown -R 101:0 /var/cache/nginx \
 && chmod -R g+w /var/cache/nginx

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=assets /app/public /var/www/html/public

# Patch paket OS terbaru di SETIAP build pipeline. Layer apk upgrade di atas bisa
# diambil dari cache build lama (cache gha), sehingga perbaikan CVE yang baru rilis
# tidak ikut terpasang. Pipeline mengisi OS_PATCH_REFRESH dengan run_id sehingga
# hanya layer ini yang dibangun ulang (cepat, +/- 5 detik).
ARG OS_PATCH_REFRESH=local
RUN echo "patch OS: ${OS_PATCH_REFRESH}" && apk upgrade --no-cache

# Least privilege: Nginx berjalan sebagai UID 101, bukan root
USER 101
EXPOSE 8080 8443

# Health check bawaan image (Checkov CKV_DOCKER_2): endpoint /healthz di port 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
  CMD wget -q -O /dev/null http://127.0.0.1:8080/healthz || exit 1
