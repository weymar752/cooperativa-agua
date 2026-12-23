#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

php artisan config:clear

attempt=0
until php artisan migrate --seed --force; do
    attempt=$((attempt + 1))
    if [ "$attempt" -ge 30 ]; then
        echo "No se pudo conectar con la base de datos."
        exit 1
    fi
    echo "Esperando la base de datos... (${attempt}/30)"
    sleep 2
done

php artisan storage:link >/dev/null 2>&1 || true

exec "$@"
