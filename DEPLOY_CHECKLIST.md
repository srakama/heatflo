# Heatflo — Post-deploy checklist (cPanel)

Use this after running `./deploy.sh` on your server.

## Server setup

- [ ] Document root points to `full_Stack/public` (recommended)
- [ ] OR `public_html` uses `cpanel-index.php.example` with correct `HEATFLO_ROOT`
- [ ] PHP **8.1+** selected in cPanel MultiPHP Manager
- [ ] Required extensions: `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`

## Environment (`.env`)

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL=https://yourdomain.com` (HTTPS, no trailing slash)
- [ ] `APP_KEY` is set (run `php artisan key:generate` if empty)
- [ ] Database credentials from cPanel → MySQL® Databases
- [ ] Mail settings configured (cPanel email or SMTP)

## Application

- [ ] `./deploy.sh` completed without errors
- [ ] `RUN_MIGRATIONS=1 ./deploy.sh` if database is fresh
- [ ] `public/storage` symlink exists
- [ ] `storage/` and `bootstrap/cache/` are writable (775)

## Verify URLs

- [ ] Homepage loads: `/`
- [ ] Catalog: `/catalog`
- [ ] Category page: `/categories/solar-panels`
- [ ] Contact form submits: `/contact`
- [ ] Admin panel: `/admin`
- [ ] HTTPS redirect works (no mixed content warnings)

## Assets (no Node build required)

- [ ] `public/css/site.css` loads (custom styles)
- [ ] Tailwind CDN loads (check browser network tab)
- [ ] Filament admin assets load under `/admin`

## Cron (optional)

```
* * * * * cd /home/USERNAME/heatflo && php artisan schedule:run >> /dev/null 2>&1
```

## Logs if something fails

```bash
tail -n 100 storage/logs/laravel.log
```

Also check cPanel **Errors** log and ensure `storage/logs` is writable.
