# Deploying Alumni Portal to Hostinger (`thetadynamics.in`)

This guide outlines the exact steps to publish the Laravel Alumni Portal on a Hostinger shared hosting plan and map it to **thetadynamics.in**. Follow the steps in order—each builds on the previous one.

---

## 1. Prerequisites
- Hostinger plan with SSH access enabled for the account that owns `thetadynamics.in`.
- PHP 8.1+ and Composer 2 installed locally (to build artifacts before uploading).
- Node.js 18+ and npm 9+ for compiling the Vite assets.
- A MySQL/MariaDB database created inside hPanel (note the host, db name, user, and password).
- Local `.env.production` file configured (see below) so the build that gets uploaded already contains production settings.

---

## 2. Prepare a clean production build locally
```bash
# from the repository root
cp .env.example .env.production
# edit .env.production -> set real DB + mail creds + APP_URL=https://thetadynamics.in
php artisan key:generate --env=production --ansi --force
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan storage:link
php artisan migrate --force --env=production
php artisan config:cache --env=production
php artisan route:cache --env=production
php artisan view:cache --env=production
```
> Tip: keep `.env.production` out of Git; only store it locally.

When the commands finish you should have: `vendor/`, `public/build/`, cached config/routes/views files, and the `storage/app/public` symlink.

---

## 3. Production `.env` template
Use the expanded `.env.example` as a base. For Hostinger, the important lines are:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://thetadynamics.in
APP_TIMEZONE=Asia/Kolkata
SESSION_DOMAIN=.thetadynamics.in
SESSION_SECURE_COOKIE=true

DB_CONNECTION=mysql
DB_HOST=mysql.hostinger.in        # replace with value from hPanel
DB_PORT=3306
DB_DATABASE=alumni_portal_prod    # replace
DB_USERNAME=u123456789_project    # replace
DB_PASSWORD=****************      # replace

MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=no-reply@thetadynamics.in
MAIL_PASSWORD=****************
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=no-reply@thetadynamics.in
MAIL_FROM_NAME="Alumni Portal"

CURRENT_INSTITUTION_ID=1
```
Place this file on the server as `/home/<username>/alumni_portal/.env` after uploading the code.

---

## 4. Upload to Hostinger
1. **Zip the build** locally, excluding development artifacts:
   - Keep: `app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`, `storage`, `vendor`, `artisan`, `composer.json`, `composer.lock`, `.env.production` (rename to `.env` after upload).
   - Exclude: `node_modules`, `.git`, `tests`, `docs` (optional), `*.md` if you want to minimize size.
2. Upload the zip through **hPanel → Files → File Manager** or via SFTP to `/home/<username>/`.
3. Extract to `/home/<username>/alumni_portal` (or any folder name you prefer; the rest of this guide assumes this exact path).
4. Rename the uploaded `.env.production` to `.env` and double-check the values.

---

## 5. Point `thetadynamics.in` to `/public`
1. In **hPanel → Domains → thetadynamics.in → Edit Website Path**, set the document root to `/home/<username>/alumni_portal/public`.
2. Wait for Hostinger to re-provision the symlink (usually < 5 minutes).
3. Enable the free SSL certificate for the domain and toggle **Force HTTPS**.

---

## 6. Finalize on the server via SSH
```bash
# connect
ssh <username>@<hostinger-ip>
cd /home/<username>/alumni_portal
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```
- If the storage symlink fails (rare on shared hosting), create it manually in File Manager by linking `public/storage` → `storage/app/public`.
- Confirm permissions: folders (`storage`, `bootstrap/cache`) should be `775`; files `664`.

---

## 7. Cron jobs & queue workers
Even if the project currently has no scheduled commands, set up the standard Laravel cron so future schedules work automatically.

**hPanel → Advanced → Cron Jobs → Add Cron Job**
- *Schedule:* `* * * * *`
- *Command:* `php /home/<username>/alumni_portal/artisan schedule:run >> /home/<username>/logs/cron.log 2>&1`

If you later switch `QUEUE_CONNECTION` to `database` or `redis`, create an additional cron that runs every minute:
- `php /home/<username>/alumni_portal/artisan queue:work --tries=3 --max-time=3600 >> /home/<username>/logs/queue.log 2>&1`

Hostinger automatically rotates logs; keep them under the `logs/` directory in your home folder.

---

## 8. Post-deployment checklist
- Browse to `https://thetadynamics.in` and ensure pages load without debug traces.
- Hit `/login`, register, and submit an event to confirm DB + mail + storage.
- Check `storage/logs/laravel.log` for errors.
- In hPanel, enable automatic daily backups.
- After each release, repeat the build + upload steps and run `php artisan migrate --force` before switching traffic.

Following this process keeps the app in sync with production best practices (cached config, optimized autoloader, compiled assets, backups, SSL, and cron) while staying compatible with Hostinger's shared hosting environment.