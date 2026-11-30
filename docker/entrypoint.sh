#!/bin/sh
set -e

echo "=== Initializing Gifts & Wraps Container ==="

# 1. Ensure .env exists inside container
if [ ! -f /var/www/html/.env ]; then
    if [ -f /var/www/html/.env.example ]; then
        echo "Creating .env from .env.example..."
        cp /var/www/html/.env.example /var/www/html/.env
    else
        echo "Creating default .env..."
        touch /var/www/html/.env
    fi
fi

# 2. Ensure APP_KEY is configured
if [ -n "${APP_KEY}" ]; then
    if grep -q "^APP_KEY=" /var/www/html/.env 2>/dev/null; then
        sed -i "s|^APP_KEY=.*|APP_KEY=${APP_KEY}|" /var/www/html/.env
    else
        echo "APP_KEY=${APP_KEY}" >> /var/www/html/.env
    fi
else
    if ! grep -q "^APP_KEY=base64:" /var/www/html/.env 2>/dev/null; then
        echo "Generating new APP_KEY..."
        php artisan key:generate --force || true
    fi
fi

# 3. Ensure SQLite database directory & file exist with full write permissions
if [ "${DB_CONNECTION}" = "sqlite" ] || [ -z "${DB_CONNECTION}" ]; then
    mkdir -p /var/www/html/database
    if [ ! -f /var/www/html/database/database.sqlite ]; then
        echo "Creating database.sqlite..."
        touch /var/www/html/database/database.sqlite
    fi
    chown -R www-data:www-data /var/www/html/database
    chmod -R 777 /var/www/html/database
    chmod 666 /var/www/html/database/database.sqlite 2>/dev/null || true
fi

# 4. Storage & Cache directories setup and permissions
mkdir -p /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache \
         /var/www/html/public/uploads

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/uploads
chmod -R 777 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/uploads

# 5. Generate storage link
php artisan storage:link --force || true

# 6. Automatic database migration (creates all tables if fresh sqlite)
echo "Running database migrations..."
php artisan migrate --force || true

# 7. Clear old caches
echo "Clearing application cache..."
php artisan optimize:clear || true

echo "=== Initialization complete! Starting Supervisor... ==="
exec "$@"
