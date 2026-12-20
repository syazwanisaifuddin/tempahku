#!/bin/sh
set -e

[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64' .env || php artisan key:generate --force

if [ "$DB_CONNECTION" = "mysql" ]; then
    echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."
    until php -r "new PDO('mysql:host=${DB_HOST};port=${DB_PORT:-3306}', '${DB_USERNAME}', '${DB_PASSWORD}');" 2>/dev/null; do
        sleep 2
    done
fi

# Seed demo data only on first boot (when the services table is empty or missing).
php artisan migrate --force
if [ "$(php artisan tinker --execute='echo \App\Models\Service::count();' 2>/dev/null | tail -n1)" = "0" ]; then
    php artisan db:seed --force
fi

php artisan package:discover --ansi >/dev/null
exec "$@"
