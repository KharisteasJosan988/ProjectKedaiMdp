#!/bin/bash
set -e

if [ "$IS_LARAVEL" = "true" ]; then
  if [ "$RAILPACK_SKIP_MIGRATIONS" != "true" ]; then
    echo "Running migrations and seeding database ..."
    php artisan migrate --force
    php artisan db:seed --force
  fi

  php artisan storage:link || true

  php artisan optimize:clear
  php artisan config:cache
  php artisan event:cache
  php artisan view:cache
  # NOTE: route:cache sengaja DILEWATI — command ini bikin container crash
  # (OOM / segfault) berulang pada kombinasi Laravel/serializable-closure
  # tertentu. Aplikasi tetap berjalan normal tanpa route cache.

  echo "Starting Laravel server ..."
fi

docker-php-entrypoint --config /Caddyfile --adapter caddyfile 2>&1
