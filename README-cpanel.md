# Deploying Heatflo to cPanel

This Laravel app is optimized for **shared hosting** — no Node.js build is required on the server. The public site uses Tailwind via CDN and `public/css/site.css`.

## Quick start (recommended)

### 1. Upload files

Upload the entire `full_Stack` folder to your account, e.g.:

```
/home/USERNAME/heatflo/
```

Do **not** upload `node_modules/` or local `.env` with secrets.

### 2. Set document root

In **cPanel → Domains** (or Subdomains), set the document root to:

```
/home/USERNAME/heatflo/public
```

### 3. Create database

1. cPanel → **MySQL® Databases** — create database and user
2. Assign user to database with **ALL PRIVILEGES**

### 4. Configure environment

```bash
cd /home/USERNAME/heatflo
cp .env.example .env
nano .env   # or use File Manager
```

Set at minimum:

| Variable | Example |
|----------|---------|
| `APP_URL` | `https://heatflo.co.zw` |
| `APP_DEBUG` | `false` |
| `APP_ENV` | `production` |
| `DB_DATABASE` | `cpanel_user_heatflo` |
| `DB_USERNAME` | `cpanel_user_dbuser` |
| `DB_PASSWORD` | *(from cPanel)* |
| `MAIL_*` | Your cPanel email SMTP settings |

### 5. Run deployment script

```bash
chmod +x deploy.sh
./deploy.sh
```

With migrations (first deploy):

```bash
RUN_MIGRATIONS=1 ./deploy.sh
```

### 6. Verify

See [DEPLOY_CHECKLIST.md](DEPLOY_CHECKLIST.md) for the full verification list.

---

## Alternative: public_html only

If you **cannot** change the document root:

1. Upload the project to `/home/USERNAME/heatflo`
2. Copy everything from `public/` into `public_html/`
3. Replace `public_html/index.php` with `public/cpanel-index.php.example`
4. Edit `HEATFLO_ROOT` in that file to `/home/USERNAME/heatflo`
5. Run `./deploy.sh` from the project root (not public_html)

---

## PHP requirements

- PHP **8.1** or higher
- Extensions: `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `curl`

Enable these in **cPanel → Select PHP Version → Extensions**.

---

## Cron (optional)

```
* * * * * cd /home/USERNAME/heatflo && php artisan schedule:run >> /dev/null 2>&1
```

---

## Admin panel

Filament admin is at: `https://yourdomain.com/admin`

Create an admin user (first time only):

```bash
php artisan make:filament-user
```

---

## Troubleshooting

| Issue | Fix |
|-------|-----|
| 500 error | Check `storage/logs/laravel.log` and cPanel error log |
| Blank CSS | Ensure `public/css/site.css` exists; CDN needs outbound HTTPS |
| Permission denied | `chmod -R 775 storage bootstrap/cache` |
| Routes 404 | Run `php artisan route:cache` and confirm `.htaccess` in `public/` |
| HTTPS redirect loop | Set `APP_URL` to `https://...` and check SSL in cPanel |

---

## Security

- Never commit `.env` with real credentials
- Keep `APP_DEBUG=false` in production
- Use HTTPS (Let's Encrypt in cPanel → SSL/TLS)
