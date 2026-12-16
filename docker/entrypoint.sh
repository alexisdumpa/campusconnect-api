#!/bin/sh
set -e

cd /var/www/html

# Make Apache listen on the port Render gives us
PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Remove any old cache files, then rebuild them cleanly
rm -f bootstrap/cache/*.php
php artisan package:discover --ansi

if [ -z "${APP_KEY}" ]; then
  echo "WARNING: APP_KEY is empty. Add it in Render > Environment."
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
  php artisan migrate --force
fi

if [ "${RUN_SEEDERS:-false}" = "true" ]; then
  if [ -n "${SEED_CLASS}" ]; then
    for cls in $(echo "${SEED_CLASS}" | tr ',' ' '); do
      php artisan db:seed --force --class="${cls}" || echo "WARNING: ${cls} failed, continuing"
    done
  else
    php artisan db:seed --force || echo "WARNING: seeding failed, starting the app anyway"
  fi
fi

php artisan config:cache
php artisan route:cache || true
php artisan view:cache || true

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
