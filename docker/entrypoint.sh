#!/usr/bin/env bash
set -e

if [ -d /var/www/html/storage ] && [ -d /var/www/html/bootstrap/cache ]; then
    chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true
    chmod -R ug+rwx /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true
fi

if [ -f /var/www/html/artisan ] && [ ! -e /var/www/html/public/storage ]; then
    php /var/www/html/artisan storage:link || true
fi

exec "$@"
