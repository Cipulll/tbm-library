Deployment checklist — Hostinger / Domainesia
===========================================

Follow these steps to prepare and deploy the app to shared hosting (Hostinger / Domainesia) or a VPS.

1. Prepare server
   - PHP >= 8.1, Composer installed
   - MySQL or MariaDB database
   - Node.js (optional for asset build) or build assets locally

2. Clone repo & checkout branch
   - git clone <repo>
   - git checkout main

3. Install dependencies
   - composer install --no-dev --optimize-autoloader
   - (optional) npm ci && npm run build

4. Environment
   - Copy `.env.example` to `.env` and set production values
   - Set `APP_DEBUG=false` and configure `APP_URL`
   - Generate key: `php artisan key:generate`

5. Storage & permissions
   - php artisan storage:link
   - Ensure `storage/` and `bootstrap/cache` writable by web server

6. Database
   - php artisan migrate --force
   - php artisan db:seed --class=CleanDatabaseSeeder --force (if needed)

7. Optimizations
   - php artisan config:cache
   - php artisan route:cache
   - php artisan view:cache

8. Cron / Scheduler
   - Set up `php artisan schedule:run` every minute with cron on VPS

9. SSL and domain
   - Configure domain in Hostinger/Domainesia panel
   - Enable HTTPS (Let's Encrypt) via control panel

Notes
- We ignore `public/uploads/` to avoid storing generated barcodes/qr in repo. Use storage or external object storage for persistent files.
- Use the CI workflow added in `.github/workflows/ci.yml` to verify PRs before merging.
