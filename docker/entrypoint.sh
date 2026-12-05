#!/bin/sh
set -e

# Render tells us which port to listen on
PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Make sure writable folders exist, then restore the demo product images
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/public/phones
cp -n database/seed-images/phones/* storage/app/public/phones/ 2>/dev/null || true
php artisan storage:link --force >/dev/null 2>&1 || true
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
