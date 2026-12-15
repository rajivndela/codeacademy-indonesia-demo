#!/bin/sh
set -eu

if [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi

php artisan migrate --force
php artisan db:seed --class=DemoSeeder --force

exec apache2-foreground
