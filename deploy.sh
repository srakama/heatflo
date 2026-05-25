#!/bin/bash
# Heatflo — cPanel / shared hosting deployment script
# Run from project root via SSH or cPanel Terminal after uploading files.
#
# Usage:
#   chmod +x deploy.sh
#   ./deploy.sh
#
# Optional: run migrations
#   RUN_MIGRATIONS=1 ./deploy.sh

set -euo pipefail

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_ROOT"

echo "═══════════════════════════════════════════"
echo "  Heatflo — Production deployment"
echo "  $(date '+%Y-%m-%d %H:%M:%S')"
echo "═══════════════════════════════════════════"

if ! command -v php &>/dev/null; then
    echo "❌ PHP not found. Install PHP 8.1+ or use cPanel's PHP selector."
    exit 1
fi

if ! command -v composer &>/dev/null; then
    echo "❌ Composer not found. Install via cPanel or https://getcomposer.org"
    exit 1
fi

PHP_VERSION=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')
echo "✓ PHP $PHP_VERSION"

echo ""
echo "📦 Installing Composer dependencies (production)..."
# Ensure bootstrap/cache exists and is writable (Composer/Artisan expect it)
mkdir -p bootstrap/cache
chmod -R 775 bootstrap/cache || true

composer install --no-dev --optimize-autoloader --no-interaction --no-progress

if [ ! -f ".env" ]; then
    echo ""
    echo "⚠️  .env not found — creating from .env.example"
    cp .env.example .env
    php artisan key:generate --ansi
    echo "   → Edit .env with your database and mail settings, then re-run this script."
fi

if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    echo ""
    echo "🔑 Generating application key..."
    php artisan key:generate --ansi --force
fi

if [ "${RUN_MIGRATIONS:-0}" = "1" ]; then
    echo ""
    echo "🗄️  Running database migrations..."
    php artisan migrate --force
else
    echo ""
    echo "ℹ️  Skipping migrations (set RUN_MIGRATIONS=1 ./deploy.sh to run)"
fi

echo ""
echo "🖼️  Publishing Laravel & Filament assets..."
php artisan vendor:publish --tag=laravel-assets --ansi --force 2>/dev/null || true
php artisan filament:assets 2>/dev/null || true

echo ""
echo "✅ Caching for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ""
echo "🔗 Storage symlink..."
if [ ! -L public/storage ]; then
    php artisan storage:link || true
fi

echo ""
echo "🔐 Setting permissions on storage & cache..."
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

echo ""
echo "═══════════════════════════════════════════"
echo "  ✨ Deployment complete!"
echo "═══════════════════════════════════════════"
echo ""
echo "Next steps:"
echo "  1. Point domain document root to: $PROJECT_ROOT/public"
echo "  2. Verify .env: APP_URL, DB_*, MAIL_*, APP_DEBUG=false"
echo "  3. Visit your site and /admin (Filament)"
echo "  4. See README-cpanel.md and DEPLOY_CHECKLIST.md"
echo ""
