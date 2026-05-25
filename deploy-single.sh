#!/usr/bin/env bash
# Unified, idempotent one-command deploy helper for shared hosting / cPanel.
# Usage (from project root):
#   bash deploy-single.sh
# To run migrations too (destructive):
#   RUN_MIGRATIONS=1 bash deploy-single.sh

set -euo pipefail

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_ROOT"

echo "▶ Unified deploy helper — project root: $PROJECT_ROOT"

echo "→ Ensuring directories and permissions..."
mkdir -p bootstrap/cache storage/logs storage/framework/{cache/data,sessions,views} storage/app/public/products
if [ -d public/storage ]; then
  cp -Rn public/storage/. storage/app/public/ 2>/dev/null || true
fi
chmod -R 775 storage bootstrap/cache || true

echo "→ Ensuring .env and APP_DEBUG=false..."
if [ ! -f .env ]; then
  if [ -f .env.example ]; then
    cp .env.example .env
    echo "   → .env created from .env.example"
  else
    echo "   ⚠️  No .env or .env.example found — create .env manually."
  fi
fi

# Set APP_DEBUG=false in .env for production (if key exists)
if [ -f .env ]; then
  if grep -q '^APP_DEBUG=' .env 2>/dev/null; then
    sed -i 's/^APP_DEBUG=.*/APP_DEBUG=false/' .env || true
  else
    echo 'APP_DEBUG=false' >> .env
  fi
fi

echo "→ Ensuring APP_KEY exists..."
if [ -f artisan ]; then
  if ! grep -q '^APP_KEY=' .env 2>/dev/null || grep -q '^APP_KEY=$' .env 2>/dev/null; then
    php artisan key:generate --ansi || true
  fi
fi

echo "→ Composer install (if available)..."
if command -v composer >/dev/null 2>&1; then
  mkdir -p bootstrap/cache
  chmod -R 775 bootstrap/cache || true
  composer install --no-dev --optimize-autoloader --no-interaction --no-progress || true
else
  echo "   ⚠️  Composer not found — skipping composer install. Use cPanel terminal or install composer."
fi

echo "→ Publishing assets, storage link, and caching..."
php artisan vendor:publish --tag=laravel-assets --ansi --force 2>/dev/null || true
php artisan filament:assets 2>/dev/null || true
php artisan storage:link 2>/dev/null || true

php artisan config:clear 2>/dev/null || true
php artisan cache:clear 2>/dev/null || true
php artisan config:cache 2>/dev/null || true
php artisan route:cache 2>/dev/null || true
php artisan view:cache 2>/dev/null || true

if [ "${RUN_MIGRATIONS:-0}" = "1" ]; then
  echo "→ Running migrations (FORCE)..."
  php artisan migrate --force || true
fi

echo "✔ Deployment helper finished. Check storage/logs/laravel.log and webserver logs if issues remain."
