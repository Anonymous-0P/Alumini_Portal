# Alumni Portal (Laravel) - Project Skeleton

This repository is a **skeleton Laravel 10+ project** implementing the Multi‑Tenant Alumni Portal requirements you uploaded.  
It includes database migrations, models, controllers, middleware, role-based access, seeders, blade views, and a README with setup instructions.

IMPORTANT: This is a code skeleton. To run locally you **must** have PHP, Composer and a working MySQL/MariaDB instance.

## What's included
- `composer.json` (Laravel framework dependency)
- `.env.example`
- `app/` models, middleware, controllers
- `database/migrations/` migration files for core tables (institutions, users, departments, chapters, events, event_rsvps, news, stories, jobs, audit_logs)
- `database/seeders/` role & super admin seeders
- `routes/web.php` and `routes/api.php`
- `resources/views/` basic blade templates
- `README.md` (this file)

## Setup (on your machine)
1. Clone or unzip this project to your machine.
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy env and set DB:
   ```bash
   cp .env.example .env
   # edit .env -> set DB_DATABASE, DB_USERNAME, DB_PASSWORD
   ```
4. Generate app key:
   ```bash
   php artisan key:generate
   ```
5. Run migrations + seeders:
   ```bash
   php artisan migrate --seed
   ```
6. Serve:
   ```bash
   php artisan serve
   ```

## Notes & Tips
- Tenant resolution middleware expects `APP_URL` or subdomain routing. For local testing you may set `CURRENT_INSTITUTION_ID` in `.env` to simulate multi-tenancy, or update `TenantMiddleware` to resolve tenant by subdomain.
- Role-based access is enforced with `RoleMiddleware`. Roles: `super_admin`, `department_admin`, `chapter_admin`, `alumnus`, `guest`.
- Email/SMS features rely on SMTP config in `.env`.
- You will still need to run `composer install` to pull Laravel and vendor files.

If you'd like, I can:
- Add more controllers, blade designs, or a simple Vue/Livewire frontend.
- Prepare Docker Compose for fully reproducible local environment.

## Production deployment (Hostinger)

Need to launch this portal on Hostinger for the `thetadynamics.in` domain? Follow the step-by-step checklist in [docs/DEPLOYMENT_HOSTINGER.md](docs/DEPLOYMENT_HOSTINGER.md). It covers building optimized assets, uploading the release, wiring the `.env` file, pointing the domain to `public/`, enabling SSL, and adding the required cron jobs so the app stays production-ready.

