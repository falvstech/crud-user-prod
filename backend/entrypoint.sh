#!/bin/sh

if [ -z "$APP_KEY" ] && grep -q "^APP_KEY=$" .env 2>/dev/null; then
    php artisan key:generate --no-interaction
fi

php artisan config:clear
php artisan route:clear
php artisan config:cache
php artisan route:cache
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction 2>/dev/null

PHP_CLI_SERVER_WORKERS=4 php artisan serve --host=0.0.0.0 --port=8000
