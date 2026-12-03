# PROJECT ARCHITECTURE — ROBOTIC INDIA

## Technology Stack
- **Backend:** Laravel 12.75.0 (`laravel/framework: ^12.0`), PHP 8.4.27
- **Database:** MySQL / MariaDB 10.11.16 (`robotic_india` database)
- **Frontend:** Blade Templates, Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js, Lucide Icons, Vite 6
- **Testing:** PHPUnit 11 (in-memory SQLite configured in `phpunit.xml` for isolated test runs)

## Directory & Layer Architecture
- `app/Http/Controllers/Admin/` — Admin panel controllers (`Auth/AuthenticatedSessionController`, `DashboardController`)
- `app/Http/Middleware/` — Security & authorization middleware (`EnsureAdminAccess`, `CheckPermission`)
- `app/Http/Requests/Admin/Auth/` — FormRequest validation & rate-limited authentication (`LoginRequest`)
- `app/Models/` — Eloquent models (`User`, `Role`, `Permission`, `ActivityLog`)
- `config/robotic.php` — Centralized verified company metadata & ISO 9001:2015 reference constants
- `routes/web.php` — Public routes entrypoint
- `routes/admin.php` — Prefixed `/admin` routes protected by `auth`, `admin`, and `permission:*` middleware
- `resources/css/app.css` — Tailwind CSS v4 `@theme` brand palette tokens (`#062B59`, `#031C3D`, `#0757A6`, `#D6A529`, `#F1D477`, `#111318`, `#F7F8FA`, `#252B35`)
- `resources/js/app.js` — Alpine.js & Lucide icons initialization

## Authentication & RBAC Security Model
- **Roles:** `super-admin`, `admin`, `editor`, `sales-manager`
- **Permissions:** Granular module-scoped permissions (`dashboard.view`, `products.manage`, `categories.manage`, `dealer_crm.manage`, `enquiries.manage`, `blogs.manage`, `pages.manage`, `media.manage`, `seo.manage`, `iso.manage`, `settings.manage`, `users.manage`, `roles.manage`, `activity_logs.view`)
- **Guards & Protections:**
  - `EnsureAdminAccess` verifies active user status (`is_active`) and assigned role membership.
  - `CheckPermission` enforces per-route permission checks (`super-admin` bypasses via `User::hasPermission()`).
  - `LoginRequest` enforces 5-attempts/minute rate limiting per email + IP and logs failed/successful attempts to `activity_logs`.
  - Session ID regeneration on login and session invalidation + CSRF token regeneration on logout.

## Phase 2 Frontend Architecture
- `app/Services/FrontendCatalogService.php` — Provides the 11 official product categories, reference RIVA/GALAXY/NEXON/PREMIUM models (without unverified pricing/specs), technology applicability tags, FAQs, and demonstration journal articles.
- `app/Http/Controllers/Frontend/` — `PageController`, `ProductController`, `BlogController`, `FormPreviewController`.
- `resources/views/frontend/` — Organized into `layouts/`, `components/` (registered under the `frontend::` anonymous component namespace in `AppServiceProvider`), `pages/`, `products/`, `blog/`, and `partials/`.
- **Pending Backend Connections (Phase 3/5):**
  - Contact, Dealer Enquiry, and Newsletter forms currently validate input and return session flash feedback (`FormPreviewController`); MySQL persistence, CRM lead IDs, and Laravel Mail notifications will be wired in Phase 3 & Phase 5.
  - Product catalogue, FAQs, Testimonials, Company Highlights, and Blog articles currently read from `FrontendCatalogService` and will be migrated to MySQL Eloquent models in Phase 3.

## Phase 4 Admin Panel Architecture — 2026-12-03
- **Controllers (`app/Http/Controllers/Admin/`):** `DashboardController`, `ProductController`, `CategoryController`, `EnquiryController`, `CmsController`, `MediaController`, `TestimonialController`, `NewsletterController`, `UserController`, `ActivityLogController`.
- **RBAC Protection:** Every `/admin/*` route group in `routes/admin.php` enforces `auth`, `admin` (`EnsureAdminAccess`), and granular `permission:*` middleware (`dashboard.view`, `products.manage`, `categories.manage`, `enquiries.manage`, `homepage.manage`, `media.manage`, `testimonials.manage`, `users.manage`, `activity_logs.view`). Super Admin accounts are protected against modification/assignment by non-Super-Admins.
- **Admin Layout:** `resources/views/admin/layouts/app.blade.php` with permission-gated sidebar, responsive mobile drawer, breadcrumbs, flash alerts, and confirmation prompts.

## Phase 5 SEO & Email Architecture — 2026-12-03
- **SEO Engine (`app/Services/SeoService.php` & `AppServiceProvider`):** Resolves Global SEO (`website_settings` `group = 'seo'`), Page-wise SEO (`SeoPage`), and Product SEO overrides with XSS stripping, `noindex` control, Google verification, optional GA4, dynamic `/robots.txt`, and `/sitemap.xml` (only indexable public pages & active products).
- **Email Integration (`app/Mail/`):** Queued `AdminEnquiryNotificationMail` and `CustomerEnquiryAcknowledgementMail` dispatched from `EnquiryController` inside a fault-tolerant `try/catch` block so mail failures never interrupt enquiry persistence. `AdminTestMail` provides synchronous SMTP verification from Admin Email Settings (`Admin\EmailSettingsController`), with `.env` SMTP passwords never exposed.

## Phase 6 Security & Performance Hardening — 2026-12-03
- **HTTP Security Headers (`app/Http/Middleware/SecurityHeaders.php`):** Applied globally to the `web` middleware group in `bootstrap/app.php` (`X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-Frame-Options: SAMEORIGIN`, `Permissions-Policy`, and `Content-Security-Policy`).
- **Server Hardening (`public/.htaccess`):** Blocks access to dotfiles (`.env`, `.git`, `.htaccess`), `.sql`, `.log`, `.bak`, `.old`, `.sh`, and blocks PHP execution inside `public/storage/`.
- **JSON-LD XSS Hardening:** Added `JSON_HEX_TAG` to Organization & Product JSON-LD scripts.
- **Public Caching & Invalidation:** `FrontendCatalogService` (`robotic.hero_slides`, `robotic.settings`, `robotic.categories`, `robotic.products`) and `SeoService` (`robotic.seo_settings`, `robotic.seo_pages`) cache public reads for 1 hour and automatically invalidate on Admin Product, Category, CMS, or SEO updates. Admin & customer enquiry data are never cached.
