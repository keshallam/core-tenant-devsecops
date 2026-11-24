#!/bin/sh
# Entrypoint core-app: menyiapkan cache Laravel lalu menjalankan php-fpm.
set -e
cd /var/www/html

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs

if [ -n "$APP_KEY" ]; then
    php artisan config:cache
    php artisan route:cache || echo "[entrypoint] route:cache gagal, dilanjutkan tanpa cache rute" >&2
    php artisan view:cache  || echo "[entrypoint] view:cache gagal, dilanjutkan tanpa cache view" >&2
else
    echo "[entrypoint] APP_KEY kosong: cache Laravel dilewati." >&2
fi

exec "$@"
