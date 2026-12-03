# DATABASE STRUCTURE — ROBOTIC INDIA

**Database Engine:** MySQL / MariaDB (`utf8mb4_unicode_ci`)  
**Database Name:** `robotic_india`

## Phase 1 Tables Implemented

### 1. `users`
Standard Laravel users table extended with admin/security columns:
- `id`, `name`, `email` (unique), `phone` (`varchar(25)`, nullable), `email_verified_at`, `password`, `is_active` (`boolean`, indexed, default `true`), `remember_token`, `last_login_at`, `last_login_ip` (`varchar(45)`), `timestamps`.

### 2. `roles`
- `id`, `name`, `slug` (unique), `description`, `is_system` (`boolean`), `timestamps`.

### 3. `permissions`
- `id`, `name`, `slug` (unique), `module` (indexed), `description`, `timestamps`.

### 4. `role_user`
- `role_id` (FK -> `roles.id`, cascade delete), `user_id` (FK -> `users.id`, cascade delete), `timestamps`.
- Composite primary key: `['role_id', 'user_id']`.

### 5. `permission_role`
- `permission_id` (FK -> `permissions.id`, cascade delete), `role_id` (FK -> `roles.id`, cascade delete), `timestamps`.
- Composite primary key: `['permission_id', 'role_id']`.

### 6. `activity_logs`
- `id`, `user_id` (FK -> `users.id`, null on delete), `action` (indexed), `subject_type`, `subject_id`, `description`, `properties` (`json`), `ip_address`, `user_agent`, `timestamps`.
- Indexes: `['subject_type', 'subject_id']`, `created_at`.

### 7. Laravel System Tables
- `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`.

*Full domain tables (products, categories, specifications, enquiries, dealer CRM, blogs, SEO, settings, media) will be added in Phase 3.*

## Phase 3 Domain Tables & Relationships — 2026-12-03

### 8. `product_categories`
- `id`, `name`, `slug` (unique), `tagline`, `description`, `icon`, `display_order`, `is_featured`, `is_active`, `seo_title`, `seo_description`, `timestamps`.
- Index: `['is_active', 'display_order']`.
- Relationship: `hasMany(Product::class, 'product_category_id')`.

### 9. `products`
- `id`, `product_category_id` (FK -> `product_categories.id`, cascade delete), `name`, `slug` (unique), `model_number`, `short_description`, `full_description`, `main_image`, `main_image_fallback`, `available_sizes`, `warranty_info`, `installation_info`, `reference_note`, `display_order`, `is_featured`, `is_active`, `seo_title`, `seo_description`, `timestamps`.
- Index: `['is_active', 'is_featured', 'display_order']`.
- Relationships: `belongsTo(ProductCategory::class)`, `hasMany(ProductImage::class)`, `hasMany(ProductFeature::class)`, `hasMany(ProductSpecification::class)`, `hasMany(Enquiry::class)`.

### 10. `product_images`, `product_features`, `product_specifications`
- Child tables linked via `product_id` (FK -> `products.id`, cascade delete) with `display_order` indexes.

### 11. `enquiries`, `enquiry_notes`, `enquiry_status_histories`
- `enquiries`: `id`, `enquiry_code` (unique), `product_id` (nullable FK -> `products.id`, null on delete), `assigned_user_id` (nullable FK -> `users.id`, null on delete), `enquiry_type` (`general_product`, `individual_product`, `dealer`, `contact`), `customer_name`, `phone`, `email`, `business_name`, `business_type`, `city`, `state`, `pin_code`, `address`, `interested_categories` (`json`), `product_reference`, `subject`, `message`, `source_page`, `status` (`new`, `contacted`, `in_progress`, `converted`, `closed`), `admin_notes`, `consent`, `ip_address`, `user_agent`, `submission_hash`, `timestamps`.
- `enquiry_notes` & `enquiry_status_histories`: linked via `enquiry_id` (cascade delete) and `user_id` (null on delete).

### 12. `newsletter_subscribers`
- `id`, `name`, `email` (unique), `status` (`subscribed`, `unsubscribed`), `subscribed_at`, `ip_address`, `source_page`, `timestamps`.

### 13. `testimonials`
- `id`, `customer_name`, `location`, `content`, `image`, `rating`, `is_demonstration`, `display_order`, `is_active`, `timestamps`.
- Index: `['is_active', 'display_order']`.

## Phase 4 Admin & CMS Tables — 2026-12-03

### 14. `product_categories` & `enquiries` Extensions
- `product_categories`: added `image` (`varchar`, nullable).
- `enquiries`: added `follow_up_date` (`date`, nullable, indexed) and `follow_up_reminder` (`varchar`, nullable).

### 15. `media`
- `id`, `uploaded_by` (nullable FK -> `users.id`, null on delete), `title`, `file_name`, `file_path`, `webp_path`, `disk`, `mime_type`, `size_bytes`, `width`, `height`, `folder` (indexed), `alt_text`, `timestamps`.

### 16. `hero_slides` & `website_settings`
- `hero_slides`: `id`, `product_id` (nullable FK -> `products.id`, null on delete), `eyebrow`, `title`, `highlight`, `description`, `cta_label`, `cta_url`, `secondary_cta_label`, `secondary_cta_url`, `desktop_image`, `mobile_image`, `alt_text`, `display_order`, `is_active`, `timestamps`.
- `website_settings`: `id`, `group` (indexed), `key` (unique), `value` (`longText`), `type`, `label`, `timestamps`.

## Phase 5 SEO Tables & Extensions — 2026-12-03

### 17. `seo_pages`
- `id`, `page_key` (unique: `home`, `about`, `technology`, `why-robotic`, `contact`, `dealer-enquiry`), `page_name`, `route_name`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `is_indexable` (`boolean`, indexed), `timestamps`.

### 18. `products` SEO Extension
- Added `canonical_url` (`varchar`, nullable) and `og_image` (`varchar`, nullable) after `seo_description`.

## Phase 6 Database Review — 2026-12-03
- Reviewed all 15 migrations and indexes (`product_categories`, `products`, `enquiries`, `newsletter_subscribers`, `testimonials`, `media`, `hero_slides`, `website_settings`, `seo_pages`, RBAC & `activity_logs`). No duplicate or missing indexes required; eager loading verified across public and admin queries.
