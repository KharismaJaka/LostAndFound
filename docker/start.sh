#!/usr/bin/env bash
set -e

cd /app

mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

ln -sfn ../storage/app/public public/storage

if [ -z "${DB_CONNECTION:-}" ] && { [ -n "${DATABASE_URL:-}" ] || [ -n "${PGHOST:-}" ]; }; then
    export DB_CONNECTION=pgsql
fi

if [ -z "${APP_URL:-}" ] && [ -n "${RAILWAY_PUBLIC_DOMAIN:-}" ]; then
    export APP_URL="https://${RAILWAY_PUBLIC_DOMAIN}"
fi

if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    echo "WARNING: APP_KEY was not set; generated an ephemeral key for this boot. Set APP_KEY in Railway Variables for persistent sessions." >&2
fi

php artisan optimize:clear || true

attempt=1
until php artisan migrate --force; do
    if [ "$attempt" -ge 5 ]; then
        echo "Database migration failed after ${attempt} attempts." >&2
        exit 1
    fi
    attempt=$((attempt + 1))
    echo "Waiting for database before migration retry (${attempt}/5)..."
    sleep 3
done

if [ "${SKIP_AUTO_SEED:-false}" != "true" ]; then
    user_count=$(php -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        echo (int) Illuminate\Support\Facades\DB::table("users")->count();
    ' 2>/dev/null || echo "0")

    if [ "$user_count" = "0" ]; then
        echo "Empty users table detected; running initial database seeder..."
        php artisan db:seed --force
    fi
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec frankenphp run --config /app/docker/Caddyfile --adapter caddyfile
