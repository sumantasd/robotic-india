# PRODUCTION DEPLOYMENT CHECKLIST — ROBOTIC INDIA

## 1. Completed and Verified Items
- [x] Laravel 12.75.0 & PHP 8.4.27 architecture verified; 15 migrations `[Ran]` cleanly.
- [x] RBAC authentication, rate-limited Admin login, active-user enforcement, and Super Admin protections verified.
- [x] Exclusive Kitchen Chimneys scope (1 category: `Kitchen Chimneys`; 3 products: `ROBOTIC GALAXY`, `ROBOTIC NEXON`, `ROBOTIC KITCHEN CHIMNEY`).
- [x] Official horizontal ROBOTIC INDIA logo (`robotic-india-logo.png` / `.webp`) and favicon (`favicon.png`) integrated globally.
- [x] 3-slide responsive Kitchen Chimney hero slider + 3 editorial blog WebP images + 4-column Deep Navy footer with `"Developed By Tech Googly"` (`https://techgoogly.com`) + official WhatsApp brand icon.
- [x] Database-backed Enquiry CRM (search, filters, assignment, follow-up date/reminder, notes, status history, CSV export), Products/Categories CRUD, Media Library (WebP + safe delete), CMS, Testimonials, Newsletter, Users & Activity Logs.
- [x] Dynamic Global/Page/Product SEO, `/sitemap.xml`, `/robots.txt`, Organization & Product JSON-LD.
- [x] Queued Admin & Customer enquiry emails with fault-tolerant logging and Admin Test Email tool.
- [x] `SecurityHeaders` middleware, `public/.htaccess` hardening, `JSON_HEX_TAG` escaping, and public catalog/SEO caching with Admin invalidation.
- [x] Vite production build (`npm run build`) and PHPUnit suite (`php artisan test`: 38 passed) verified.

## 2. Items Requiring SMTP Credentials
- [ ] Set real `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, and `MAIL_ENCRYPTION` in production `.env`.
- [ ] Run **Send Test Email** from `/admin/email-settings` after configuring SMTP.

## 3. Items Requiring Hostinger / Server Access
- [ ] Provision production MySQL database & user and update `.env` (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
- [ ] Point domain `roboticindia29.com` document root to `public/` and enable SSL/HTTPS.
- [ ] Set `APP_ENV=production` and `APP_DEBUG=false` in production `.env` (generate/preserve unique `APP_KEY`).
- [ ] Run `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan storage:link`, and `config:cache` / `route:cache` / `view:cache`.
- [ ] Configure Hostinger Cron Job for `php artisan queue:work --stop-when-empty` (or supervisor).
- [ ] Set up automated MySQL (`mysqldump`) and `storage/app/public/` media backups outside `public/`.

## 4. Items Requiring Manual Browser Verification
- [ ] Visual inspection in Chrome/Safari/Firefox across `360px`, `375px`, `390px`, `414px`, `768px`, `1024px`, `1366px`, and `1440px` viewports (automated browser screenshots were blocked in local dev because Chrome DevTools `DevToolsActivePort` was not active).
- [ ] Verify browser console has zero JS/CSP errors on live domain.

## 5. Items Requiring Real Production Configuration / Owner Approval
- [ ] Change default Super Admin password (`admin@roboticindia29.com`) immediately after first login.
- [ ] Confirm third kitchen chimney sub-model name, exact chimney sizes, suction ratings, pricing, and warranty terms in `/admin/products`.
- [ ] Verify WhatsApp business number (`99329 08036`) and configure social media URLs in `/admin/cms` if desired.
- [ ] Upload verified customer testimonials in `/admin/testimonials` when available.
