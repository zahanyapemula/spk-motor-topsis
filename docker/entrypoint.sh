#!/bin/sh
set -e

PORT="${PORT:-8080}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80/:${PORT}/g" /etc/apache2/sites-available/*.conf

php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true
php artisan view:cache || true

exec apache2-foreground
