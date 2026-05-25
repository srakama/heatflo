#!/bin/bash
#
# Heatflo — ONE command for cPanel (public_html) deployment
#
# Upload the entire project into public_html, then SSH / cPanel Terminal:
#
#   cd ~/public_html
#   nano .env          # set DB_* and APP_URL first (copy from .env.example)
#   chmod +x deploy-cpanel.sh prepare-public-html.sh
#   ./deploy-cpanel.sh
#
# Options:
#   SKIP_PREPARE=1     Skip moving public/ to root (already done)
#   SKIP_DEMO=1        Skip demo catalog/content seeders
#   SKIP_SEED=1        Skip all seeding
#

set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

echo ""
echo "════════════════════════════════════════════════════════"
echo "  Heatflo — cPanel deploy (public_html)"
echo "  $(date '+%Y-%m-%d %H:%M:%S')"
echo "════════════════════════════════════════════════════════"
echo ""

# ── Requirements ─────────────────────────────────────────
if ! command -v php &>/dev/null; then
    echo "❌ PHP not found. Enable PHP 8.1+ in cPanel → MultiPHP Manager."
    exit 1
fi

PHP_VERSION=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')
echo "✓ PHP $PHP_VERSION"

if ! command -v composer &>/dev/null; then
    echo "❌ Composer not found."
    echo "   Install in cPanel Terminal: curl -sS https://getcomposer.org/installer | php"
    echo "   mv composer.phar ~/bin/composer && chmod +x ~/bin/composer"
    exit 1
fi
echo "✓ Composer"

# ── Step 1: Flatten public/ into public_html root ───────
if [ "${SKIP_PREPARE:-0}" != "1" ]; then
    echo ""
    echo "── Step 1/7: Prepare public_html layout ──"
    chmod +x prepare-public-html.sh 2>/dev/null || true
    ./prepare-public-html.sh
else
    echo ""
    echo "── Step 1/7: Skipped prepare (SKIP_PREPARE=1) ──"
fi

# ── Step 2: Composer ─────────────────────────────────────
echo ""
echo "── Step 2/7: Composer install (production) ──"
composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# ── Step 3: Environment ──────────────────────────────────
echo ""
echo "── Step 3/7: Environment & app key ──"
if [ ! -f .env ]; then
    cp .env.example .env
    echo "   Created .env from .env.example — configure DB_* before continuing if this is first run."
fi

set_env() {
    local key="$1"
    local val="$2"
    if grep -q "^${key}=" .env 2>/dev/null; then
        sed -i "s|^${key}=.*|${key}=${val}|" .env
    else
        echo "${key}=${val}" >> .env
    fi
}

set_env "PUBLIC_AT_DOCUMENT_ROOT" "true"
set_env "APP_ENV" "production"
set_env "QUEUE_CONNECTION" "sync"

if [ "${SKIP_DEMO:-0}" != "1" ] && [ "${SKIP_SEED:-0}" != "1" ]; then
    set_env "DEMO_CATALOG_SEED" "true"
    set_env "DEMO_CONTENT_SEED" "true"
fi

if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    php artisan key:generate --ansi --force
    echo "   ✓ Application key generated"
else
    echo "   ✓ Application key exists"
fi

# Quick DB check before migrate
if ! grep -q '^DB_DATABASE=.\+' .env 2>/dev/null || grep -q 'your_database' .env 2>/dev/null; then
    echo ""
    echo "⚠️  WARNING: DB_DATABASE still looks like a placeholder."
    echo "   Edit .env with cPanel MySQL credentials, then run this script again."
    echo "   Continuing anyway — migrate may fail."
fi

# ── Step 4: Database migrate ─────────────────────────────
echo ""
echo "── Step 4/7: Database migrations ──"
php artisan migrate --force

# ── Step 5: Seed ─────────────────────────────────────────
echo ""
if [ "${SKIP_SEED:-0}" = "1" ]; then
    echo "── Step 5/7: Seeding skipped (SKIP_SEED=1) ──"
else
    echo "── Step 5/7: Database seeding ──"
    php artisan db:seed --force
    echo "   ✓ Seeders finished (admin user, menus, demo catalog if enabled)"
fi

# ── Step 6: Assets & storage ─────────────────────────────
echo ""
echo "── Step 6/7: Assets & storage link ──"
mkdir -p storage/framework/{cache/data,sessions,views} storage/app/public/products bootstrap/cache
if [ -d public/storage ]; then
    cp -Rn public/storage/. storage/app/public/ 2>/dev/null || true
fi
php artisan vendor:publish --tag=laravel-assets --ansi --force 2>/dev/null || true
php artisan filament:assets 2>/dev/null || true

# Re-run prepare so new published assets in public/ land at web root
if [ "${SKIP_PREPARE:-0}" != "1" ] && [ -d public ]; then
    shopt -s dotglob nullglob
    for item in public/*; do
        name="$(basename "$item")"
        [ "$name" = "index.php" ] && continue
        cp -R "$item" "./$name" 2>/dev/null || true
    done
fi

php artisan storage:sync-public 2>/dev/null || true
php artisan products:fix-image-paths 2>/dev/null || true
php artisan storage:link --force 2>/dev/null || php artisan storage:link || true

if [ -f htaccess.public_html ] && [ -f .htaccess ]; then
    cp -f htaccess.public_html .htaccess
fi

# ── Step 7: Production cache ───────────────────────────────
echo ""
echo "── Step 7/7: Production caches ──"
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# ── Done ─────────────────────────────────────────────────
APP_URL=$(grep '^APP_URL=' .env 2>/dev/null | cut -d= -f2- | tr -d '"' || echo "https://yourdomain.com")
ADMIN_EMAIL=$(grep '^ADMIN_EMAIL=' .env 2>/dev/null | cut -d= -f2- | tr -d '"' || echo "admin@heatflo.co.zw")

echo ""
echo "════════════════════════════════════════════════════════"
echo "  ✨ Deployment complete!"
echo "════════════════════════════════════════════════════════"
echo ""
echo "  Site:    ${APP_URL}"
echo "  Admin:   ${APP_URL}/admin"
echo "  Email:   ${ADMIN_EMAIL}  (password: ADMIN_PASSWORD in .env, default: password)"
echo ""
echo "  Change ADMIN_PASSWORD in .env and re-run:"
echo "    php artisan db:seed --class=AdminUserSeeder --force"
echo ""
echo "  If something failed, check:"
echo "    tail -n 50 storage/logs/laravel.log"
echo ""
