#!/bin/sh
set -e
umask 000
cd /var/www/html

if [ "$1" = "php-fpm" ]; then
    if [ ! -d vendor ]; then
        composer install --no-interaction --prefer-dist
    fi
    [ -f .env ] || cp .env.example .env
    if ! grep -q '^APP_KEY=base64' .env && [ -z "$APP_KEY" ]; then
        php artisan key:generate --force
    fi

    echo "Waiting for database..."
    i=0
    until php -r 'new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT")?:3306).";dbname=".getenv("DB_DATABASE"), getenv("DB_USERNAME"), getenv("DB_PASSWORD"));' 2>/dev/null; do
        i=$((i+1)); [ $i -gt 60 ] && echo "Database not reachable" && exit 1
        sleep 2
    done

    php artisan migrate --force
    [ "${RUN_SEEDERS:-0}" = "1" ] && php artisan db:seed --force || true
    php artisan storage:link --force >/dev/null 2>&1 || true

    if [ "$APP_ENV" = "production" ]; then
        php artisan config:cache && php artisan route:cache && php artisan view:cache
    fi
    # Keep bind-mounted dev files writable by both the host user and php-fpm
    chmod -R a+rwX storage bootstrap/cache 2>/dev/null || true
fi

exec "$@"
