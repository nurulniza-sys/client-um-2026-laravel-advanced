#!/bin/sh
set -e

if [ ! -f /app/vendor/autoload.php ]; then
    echo "ERROR: /app/vendor is missing inside the container."
    echo "From the project root on your machine, run: composer install"
    echo "Then: docker compose up -d --force-recreate app"
    exit 1
fi

cd /app/public
exec php -S 0.0.0.0:8000 /app/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php