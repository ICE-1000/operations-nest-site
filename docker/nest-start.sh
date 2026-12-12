#!/bin/sh
# Made by NEST Ship: prepares the Laravel app, then starts Apache.
set -e
cd /var/www/html
export APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost:${PORT}}}"
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ] && [ -z "${DB_URL}" ]; then
  DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
  mkdir -p "$(dirname "$DB_FILE")"
  [ -f "$DB_FILE" ] || touch "$DB_FILE"
  chown www-data:www-data "$DB_FILE" "$(dirname "$DB_FILE")"
fi
if php artisan migrate:status >/dev/null 2>&1; then
  php artisan migrate --force
else
  php artisan migrate --force
  php artisan db:seed --force || echo "NEST: seeding failed; the site starts without seed data"
fi
php artisan storage:link >/dev/null 2>&1 || true
php artisan config:cache
php artisan route:cache || true
php artisan view:cache || true
chown -R www-data:www-data storage bootstrap/cache
if [ -f database/database.sqlite ]; then chown www-data:www-data database database/database.sqlite; fi
exec apache2-foreground
