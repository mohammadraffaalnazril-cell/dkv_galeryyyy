#!/bin/sh
set -eu

if command -v composer >/dev/null 2>&1; then
  composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --ignore-platform-reqs
else
  echo "composer missing, skip php deps"
fi

if [ ! -d node_modules ]; then
  npm install --ignore-scripts
fi

npx vite build

mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    storage/app/public \
    bootstrap/cache

if command -v php >/dev/null 2>&1; then
  php artisan package:discover --ansi || true
fi
