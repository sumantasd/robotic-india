# SETUP GUIDE — ROBOTIC INDIA

## Prerequisites
- PHP 8.3+ (tested on PHP 8.4.27)
- Composer 2.x
- Node.js 20+ & npm
- MySQL 8.0+ or MariaDB 10.11+

## Local Installation Steps
1. **Install PHP & JS dependencies:**
   ```bash
   composer install
   npm install
   ```
2. **Environment configuration:**
   Copy `.env.example` to `.env` if needed and configure:
   ```env
   APP_NAME="ROBOTIC INDIA"
   APP_TIMEZONE=Asia/Kolkata
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=robotic_india
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. **Create database & run migrations/seeders:**
   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```
4. **Build frontend assets:**
   ```bash
   npm run build
   ```
5. **Run local server:**
   ```bash
   php artisan serve
   ```
6. **Admin Login (Development Default):**
   - URL: `http://127.0.0.1:8000/admin/login`
   - Email: `admin@roboticindia29.com` (override via `ADMIN_DEFAULT_EMAIL`)
   - Password: `Robotic@2026!` (override via `ADMIN_DEFAULT_PASSWORD` — **change immediately in production**)

## Running Tests
```bash
php artisan test
```

## Production SMTP & Queue Configuration (Phase 5)

### SMTP Environment Variables (`.env`)
Configure real SMTP credentials in `.env` (never commit secrets):
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="roboticindia29@gmail.com"
MAIL_FROM_NAME="ROBOTIC INDIA"
```

### Queue Worker for Queued Enquiry Emails
`AdminEnquiryNotificationMail` and `CustomerEnquiryAcknowledgementMail` implement `ShouldQueue` using `QUEUE_CONNECTION=database`. In production, run a supervised queue worker:
```bash
php artisan queue:work --sleep=3 --tries=3 --max-time=3600
```

## Hostinger Shared Hosting Deployment, Backup & Rollback (Phase 6)

### Safe Production Deployment Sequence
1. Upload application files (excluding `node_modules` and local `.env`) and point the domain document root to `public/`.
2. Configure production `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://roboticindia29.com`, MySQL credentials, SMTP credentials, `QUEUE_CONNECTION=database`).
3. Run non-destructive production commands:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. Set directory permissions (`755` for directories, `644` for files, writable `storage/` and `bootstrap/cache/`).
5. Configure Cron for Laravel scheduler/queue if needed (`* * * * * php /path/to/artisan queue:work --stop-when-empty`).

### Backup & Rollback Procedure
- **Database Backup:** `mysqldump -u DB_USER -p DB_NAME > backup_$(date +%F).sql` (store outside `public/`).
- **Media Backup:** Archive `storage/app/public/` and `public/images/` before updates.
- **Rollback:** Restore previous release directory, run `php artisan config:clear && php artisan route:clear && php artisan view:clear`, and restore DB dump only if a migration rollback (`php artisan migrate:rollback --step=1`) is required.
