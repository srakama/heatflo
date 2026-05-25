# Heatflo — Repo tidy, push and deploy quickstart

This file provides concise commands to prepare this repository, push it to GitHub, and deploy to cPanel using SSH.

1) Tidy the repo (untrack sensitive & large files)

```bash
# interactive: review changes before pushing
bash REPO_CLEANUP.sh
# or auto-confirm
bash REPO_CLEANUP.sh --yes
```

2) Add the GitHub remote and push

```bash
# replace the URL and branch if needed
bash push-to-github.sh git@github.com:RAKAMATECH/heatflo_fullstack.git main
```

Notes:
- Ensure you have SSH keys configured with GitHub, or use the HTTPS URL and provide credentials.
- The repo's `.gitignore` already excludes `.env`, `vendor`, `node_modules`, and other development artifacts.

3) Deploy to cPanel via SSH

On your server (SSH into your cPanel account), place the repository under the desired path (recommended: `/home/USERNAME/heatflo_fullstack`), then:

```bash
cd /home/USERNAME/heatflo_fullstack
# Install Composer deps (if composer available on server)
composer install --no-dev --optimize-autoloader --no-interaction

# Create .env from example and set production values (or edit via cPanel File Manager)
cp .env.example .env
php artisan key:generate --ansi
sed -i 's/^APP_DEBUG=.*/APP_DEBUG=false/' .env

# Run the unified deploy helper (creates dirs, links storage, rebuilds caches)
# Run the unified deploy helper (creates dirs, links storage, rebuilds caches)
bash deploy-single.sh

# If your web host requires public_html flattening, run the helper
bash prepare-public-html.sh

# (Optional) Run migrations
RUN_MIGRATIONS=1 bash deploy-single.sh
```

4) Post-deploy checks
- Tail logs: `tail -n 200 storage/logs/laravel.log`
- Check file permissions: `ls -ld storage bootstrap/cache`
- Add cron for scheduler: `* * * * * php /home/USERNAME/heatflo_fullstack/artisan schedule:run >> /dev/null 2>&1`

If you want, I can: run the cleanup scripts here (non-destructively), or help you prepare a GitHub Actions workflow to auto-deploy on push.

GitHub Actions auto-deploy
-------------------------

This repository includes a GitHub Actions workflow at `.github/workflows/deploy.yml` that will deploy the project to your cPanel server on pushes to `main`.

Required repository secrets (set in GitHub: Settings → Secrets → Actions):

- `CPANEL_HOST` — server hostname or IP
- `CPANEL_USER` — SSH username (your cPanel user)
- `CPANEL_SSH_KEY` — private SSH key (PEM format) for that user
- `CPANEL_SSH_PASSPHRASE` — optional passphrase for the SSH key (leave empty if none)
- `CPANEL_PORT` — SSH port (default `22`)
- `CPANEL_TARGET` — absolute path on server where repo will be uploaded (e.g. `/home/USERNAME/heatflo_fullstack`)

Server setup notes:

- Add the public key corresponding to `CPANEL_SSH_KEY` to `/home/USERNAME/.ssh/authorized_keys` on the server.
- Ensure the SSH user has write permission to `CPANEL_TARGET` and can run `bash` and `php` commands.
- The workflow uploads a `repo.zip`, unpacks it, and runs `deploy-single.sh` — ensure that file exists and is executable in this repo.

