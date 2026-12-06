#!/bin/sh
set -e

if [ -z "$APP_KEY" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p /app/database
    touch /app/database/database.sqlite
    chmod 666 /app/database/database.sqlite
fi

php artisan migrate --force

# Seed initial catalog & demo accounts only when users table is empty.
if php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit(App\Models\User::count() === 0 ? 0 : 1);"; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-7860}"
