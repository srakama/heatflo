# cPanel: whole app in `public_html`

Use this guide when you upload the **entire Laravel project** into `public_html` (not a separate folder + document root).

## 1. Upload

Upload all project files into:

```
/home/USERNAME/public_html/
```

Include: `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `storage/`, `artisan`, `composer.json`, etc.

Do **not** upload: `node_modules/`, local `.env` with secrets.

## 2. Create database (cPanel)

1. **MySQL® Databases** → create database + user  
2. Add user to database with **ALL PRIVILEGES**

## 3. Configure `.env`

In Terminal or File Manager:

```bash
cd ~/public_html
cp .env.example .env
nano .env
```

Set at minimum:

| Variable | Example |
|----------|---------|
| `APP_URL` | `https://yourdomain.com` |
| `APP_DEBUG` | `false` |
| `DB_HOST` | `localhost` |
| `DB_DATABASE` | `cpaneluser_heatflo` |
| `DB_USERNAME` | `cpaneluser_dbuser` |
| `DB_PASSWORD` | *(from cPanel)* |
| `ADMIN_PASSWORD` | *(strong password)* |

## 4. Run ONE command

```bash
cd ~/public_html && chmod +x deploy-cpanel.sh prepare-public-html.sh && ./deploy-cpanel.sh
```

This single script will:

1. Copy `public/*` → `public_html` root (`index.php`, `css/`, `.htaccess`, Filament assets)
2. Install secure root `.htaccess` (blocks `/app`, `/vendor`, `.env`, etc.)
3. `composer install --no-dev`
4. Generate `APP_KEY` if missing
5. `php artisan migrate --force`
6. `php artisan db:seed --force` (admin user, menus, demo catalog)
7. `php artisan storage:link`
8. Cache config, routes, and views for production

## 5. Verify

- Homepage: `https://yourdomain.com`
- Admin: `https://yourdomain.com/admin`
- Login: email from `ADMIN_EMAIL` (default `admin@heatflo.co.zw`)

## Options

```bash
# Already ran prepare / public files already at root:
SKIP_PREPARE=1 ./deploy-cpanel.sh

# No demo products/content:
SKIP_DEMO=1 ./deploy-cpanel.sh

# Migrations only, no seed:
SKIP_SEED=1 ./deploy-cpanel.sh
```

## If Composer is missing

```bash
cd ~
curl -sS https://getcomposer.org/installer | php
mkdir -p ~/bin
mv composer.phar ~/bin/composer
chmod +x ~/bin/composer
export PATH="$HOME/bin:$PATH"
cd ~/public_html && ./deploy-cpanel.sh
```

## Troubleshooting

```bash
tail -n 80 ~/public_html/storage/logs/laravel.log
```

- **500 error** → check `storage/` and `bootstrap/cache/` permissions: `chmod -R 775 storage bootstrap/cache`
- **404 on all routes** → ensure `.htaccess` exists in `public_html` root
- **CSS missing** → confirm `css/site.css` exists in `public_html` (not only inside `public/`)
