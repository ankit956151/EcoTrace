# EcoTrace — Complete Project & Architecture Master Guide (Cloud AI Context)

> **Purpose of this file:** Give any cloud AI assistant (e.g., Claude) a complete, accurate, single-file understanding of **everything currently built in the EcoTrace project** (backend, database, routes, APIs, security, UI/UX, tests) **plus** the **Website Support Chatbot specification** from `Chatmodel.md` mapped onto this exact codebase.

---

## 1. Project Overview & Tech Stack

**EcoTrace** is a full-stack **E-Waste Collection, Chain-of-Custody Traceability & Certified Recycling Management System**.

- **Framework:** Laravel 12 (`laravel/framework: ^12.0`), PHP `^8.2`
- **Frontend:** Blade templates + Vanilla JavaScript (`public/js/app.js` + `public/js/pages/*.js`)
- **Styling:** Tailwind CSS compiled via standalone Windows CLI binary (no Node.js/Vite required):
  - Build: `.\bin\tailwindcss.exe -i resources/css/app.css -o public/css/app.css --minify` (or `composer run tailwind:build`)
  - Watch: `composer run tailwind:watch`
- **Database:** MySQL / MariaDB (InnoDB) in XAMPP, SQLite in-memory/file supported for PHPUnit tests
- **Testing:** PHPUnit 11 (`php artisan test`) — **69 passed (551 assertions)** verified

---

## 2. Core Business Flow & User Roles

EcoTrace coordinates the full lifecycle of electronic waste disposal:

`Customer Request → Admin Review & Approval → Admin Assigns Verified Partner → Partner Doorstep Pickup → Custody Handover & Processing Outcome → Official Recycling Certificate`

### Roles (`users.role`)
1. **`customer` (E-Waste Generator — Households & Corporate IT):**
   - Registers at `/register` (or logs in at `/login`), lands on `/customer/dashboard`.
   - Creates pickup requests (`/customer/requests/create`) with device categories, quantities, estimated weight, address, and preferred date.
   - Tracks milestones (`/customer/requests/{id}/track`) and downloads serialized recycling certificates (`/customer/history/{id}/certificate`).
2. **`seller` (Collection Partner / Recycler):**
   - Registers at `/register` with `company_name` and `registration_number` (`SPCB/CPCB`). Creates a `PartnerProfile` with `verification_status = 'pending'`.
   - Uploads statutory compliance documents (`/seller/documents`) for Admin verification.
   - Views assigned requests (`/seller/requests`), manages schedule (`/seller/schedule`), updates pickup statuses, and logs custody handoffs.
3. **`admin` (System Administrator):**
   - Accesses `/admin/dashboard`.
   - Verifies/rejects collection partners (`/admin/verifications`), approves/rejects/assigns pickup requests (`/admin/requests`), monitors chain-of-custody (`/admin/tracking`), records recycling outcomes (`/admin/outcomes`), manages Blog (`/admin/blog`) & Gallery (`/admin/gallery`), and exports CSV reports (`/admin/reports/export-csv`).

---

## 3. Complete Codebase Map

### 3.1 Eloquent Models (`app/Models/`)
- **Users & Partners:** `User`, `Organization`, `PartnerProfile`, `PartnerDocument`
- **E-Waste Operations:** `EwasteCategory`, `PickupRequest`, `PickupRequestItem`, `Assignment`, `PickupEvent`, `CustodyTransfer`, `ProcessingOutcome`, `RequestStatusHistory`, `EvidenceFile`
- **Public CMS & Governance:** `Service`, `HowItWorksStep`, `Faq`, `Testimonial`, `BlogArticle`, `GalleryImage`, `AuditLog`

### 3.2 Database Migrations (`database/migrations/`)
- `0001_01_01_000000_create_users_table.php`
- `0001_01_01_000001_create_cache_table.php`
- `0001_01_01_000002_create_jobs_table.php`
- `2026_10_29_000001_create_organizations_and_partners_tables.php`
- `2026_10_29_000002_create_ewaste_requests_and_items_tables.php`
- `2026_10_29_000003_create_assignments_and_events_tables.php`
- `2026_11_04_000001_add_image_and_icon_to_ewaste_categories_table.php`
- `2026_11_04_000002_create_homepage_content_tables.php`
- `2026_11_04_000003_create_blog_articles_table.php`
- `2026_11_05_000001_add_uuid_and_api_token_fields.php`
- `2026_11_16_000001_create_gallery_images_table.php`
- `2026_11_16_000002_add_document_number_to_partner_documents_table.php`
- `2026_11_16_000003_add_uuid_to_public_content_tables.php`
- `2026_11_16_000004_create_notifications_table.php`
- `2026_11_16_000005_add_unique_index_to_partner_profiles_user_id.php`

### 3.3 Seeders (`database/seeders/`)
- `DatabaseSeeder.php` (seeds default demo users: `customer@ecotrace.test`, `partner@ecotrace.test`, `admin@ecotrace.test`, etc.)
- `EwasteCategorySeeder.php`
- `HomepageContentSeeder.php` (services, how-it-works steps, FAQs, testimonials)
- `BlogArticleSeeder.php`
- `GalleryImageSeeder.php`

### 3.4 Controllers (`app/Http/Controllers/`)
- **Public & Docs:** `PublicController`, `ApiDocumentationController`
- **Auth:** `Auth\AuthController` (login, register, forgot/reset password, email verification, logout)
- **Portals (Web):** `Customer\CustomerDashboardController`, `Seller\SellerDashboardController`, `Admin\AdminDashboardController`, `Admin\AdminBlogController`, `Admin\AdminGalleryController`
- **REST API v1:** `Api\BaseApiController`, `Api\PublicApiController`, `Api\AuthApiController`, `Api\CustomerApiController`, `Api\SellerApiController`

---

## 4. Web & API Routes

### 4.1 Public Web Routes (`routes/web.php`)
- `GET /` → `PublicController@home` (`home`)
- `GET /about` → `PublicController@about` (`about`)
- `GET /services` → `PublicController@services` (`services`)
- `GET /how-it-works` → `PublicController@howItWorks` (`how-it-works`)
- `GET /gallery` → `PublicController@gallery` (`gallery`)
- `GET /blog` → `PublicController@blogIndex` (`blog.index`)
- `GET /blog/{slug}` → `PublicController@blogShow` (`blog.show`)
- `GET /contact` → `PublicController@contact` (`contact`)
- `GET /faq` → `PublicController@faq` (`faq`)
- `GET /privacy` → `PublicController@privacy` (`privacy`)
- `GET /terms` → `PublicController@terms` (`terms`)
- `GET /api-docs`, `GET /api-docs/openapi.json` → `ApiDocumentationController`

### 4.2 Auth & Portal Web Routes (`routes/web.php`)
- **Guest:** `/login`, `/register` (`throttle:5,1`), `/forgot-password`, `/reset-password/{token}`
- **Auth:** `/logout` (`POST`), `/verify-email`
- **Customer (`/customer/*`, middleware `auth`, `role:customer`, `no.cache`):** `dashboard`, `requests`, `requests/create`, `requests/{id}`, `requests/{id}/track`, `history`, `history/{id}/certificate`, `notifications`, `profile`
- **Seller (`/seller/*`, middleware `auth`, `role:seller`, `no.cache`):** `dashboard`, `requests`, `requests/{id}`, `schedule`, `history`, `documents`, `notifications`, `profile`
- **Admin (`/admin/*`, middleware `auth`, `role:admin`, `no.cache`):** `dashboard`, `customers`, `partners`, `verifications`, `requests`, `assignments`, `tracking`, `outcomes`, `gallery`, `blog`, `reports`, `notifications`, `settings`, `profile`

### 4.3 REST API v1 (`routes/api.php`)
- `GET /api/health`
- `GET /api/v1/categories`, `GET /api/v1/tracking/{reference_no}`
- `GET /api/v1/public/{home|about|services|how-it-works|faqs|gallery|blog|blog/{slug}|contact}`
- `POST /api/v1/public/contact`
- `POST /api/v1/auth/login`, `GET /api/v1/auth/me`, `POST /api/v1/auth/logout`
- Authenticated `/api/v1/customer/*` and `/api/v1/seller/*` endpoints (Bearer token or same-origin session + CSRF).

---

## 5. Frontend Architecture & Design System

### 5.1 Layouts (`resources/views/layouts/`)
- `base.blade.php` — Master HTML shell (SEO meta tags, JSON-LD, Bunny Fonts `Inter` + `Manrope`, `public/css/app.css`, `#toast-container`, `public/js/app.js`, `@stack('scripts')`). **Important:** EcoTrace uses `base.blade.php` and `public.blade.php` (there is no `layouts/app.blade.php`).
- `public.blade.php` — Wraps public pages with `<x-public-header />`, `<main id="main-content">`, and `<x-public-footer />`.
- `auth.blade.php` — Centered auth shell for forgot/reset password & verify-email.
- `customer.blade.php`, `seller.blade.php`, `admin.blade.php` — Role-specific dashboard shells.

### 5.2 Key Shared Components (`resources/views/components/`)
- `public-header.blade.php` — Sticky frosted-glass header with pill nav (`Home`, `About`, `Services`, `How It Works`, `Gallery`, `Blog`, `Contact`) and responsive mobile drawer.
- `public-footer.blade.php` — Clean 4-column `#06130D` footer with crisp white-pill logo (`images/brand/ecotrace-logo.png`), Quick Links, Customer Care, Contact Us, and Privacy/Terms/API Docs links.
- `page-hero.blade.php`, `cta-panel.blade.php`, `icon.blade.php`, `badge.blade.php`, `button.blade.php`, `card.blade.php`, `input.blade.php`, `modal.blade.php`, `stat-card.blade.php`.

### 5.3 Auth Pages (`/login` & `/register`)
- Both `resources/views/auth/register.blade.php` and `resources/views/auth/login.blade.php` extend `layouts.base` directly with a **no-scroll PC split-screen layout**:
  - **Left Panel (`#06130D`):** High-contrast white-pill logo, portal/role details, compliance badges (`CPCB Authorized`, `ISO 14001`, `NIST SP 800-88`).
  - **Right Panel:** Card-free clean white form canvas with multi-column grid inputs, real-time client validation, password visibility toggles, and (on `/register`) a 4-rule password strength checklist + honeypot field.

### 5.4 Dynamic JS Hydration (`public/js/pages/`)
Public pages render SSR shells and hydrate live DB data via `window.EcoTrace.api`:
- `public-home.js` (`/api/v1/public/home` → `#home-stat-*`, `#home-categories`, `#home-services`, `#home-articles`, `#home-testimonials`, `#home-faqs`)
- `public-about.js` (`/api/v1/public/about` → `#stat-weight`, `#stat-items`, `#stat-pickups`, `#stat-partners`)
- `public-services.js` (`/api/v1/public/services` → `#services-grid`, `#services-count`, `#services-faqs`)
- `public-how-it-works.js` (`/api/v1/public/how-it-works` → `#how-it-works-steps`, `#how-it-works-faqs`)
- `public-gallery.js` (`/api/v1/public/gallery` → `#gallery-feature`, `#ledger-*`, `#gallery-filters`, `#gallery-grid-wrap`, `#gallery-lightbox`)
- `public-blog-index.js` & `public-blog-show.js` (`/api/v1/public/blog`)
- `public-contact.js` (`POST /api/v1/public/contact`)

---

## 6. Security & Validation Standards

- **UUID Public Identifiers:** All `{id}` / `{uuid}` route parameters use UUIDs (`Route::pattern('id', ...)`), never sequential numeric IDs.
- **RBAC & IDOR Protection:** `role:*` and `api.role:*` middleware + ownership/assignee checks in controllers.
- **Auth Hardening (`AuthController`):**
  - Email normalization (`Str::lower(trim(...))`) on login and register.
  - Registration requires `Password::min(8)->mixedCase()->numbers()->symbols()`, `terms` accepted, strict `role` allowlist (`customer,seller`), and anti-bot honeypot (`website`).
  - Rate limiting: `throttle:5,1` on `/register`, `RateLimiter` on `/login`, `api-login`, `api-write`, `api-tracking`.
  - Session regeneration on login/register, session invalidation + API token revocation on logout, `no.cache` headers on all authenticated portals.
  - `AuditLog` entries for `user_login` and `user_registered`.

---

## 7. Planned Feature: Website Support Chatbot (from `Chatmodel.md`)

A floating AI customer-support widget is specified in `Chatmodel.md` to sit in the bottom-right corner of public pages and answer visitor questions **strictly from verified website content**.

### 7.1 Architecture & Model
- **Provider:** NVIDIA NIM Free API (`https://integrate.api.nvidia.com/v1/chat/completions`, OpenAI-compatible).
- **Model:** Configurable via `.env` (`NVIDIA_MODEL`, e.g., NVIDIA Nemotron Nano/Lightning instruct free endpoint; backup `meta/llama-3.2-11b-vision-instruct`).
- **Backend Flow:** `Visitor -> Tailwind/Vanilla JS Widget -> POST /chatbot/ask (CSRF + throttle) -> ChatbotController -> ChatbotService -> storage/app/chatbot/website_knowledge.txt -> Laravel Http::withToken() -> NVIDIA NIM API -> JSON response -> Widget`.

### 7.2 Exact Files to Create / Update in This Codebase
1. **`.env` & `config/services.php`:**
   - Add `nvidia` config array in `config/services.php`: `api_key`, `base_url`, `model`, `max_tokens` (500), `temperature` (0.2).
2. **`routes/web.php`:**
   - Add `POST /chatbot/ask` pointing to `ChatbotController@ask` with `throttle:20,1` middleware.
3. **`app/Http/Controllers/ChatbotController.php`:**
   - Validates `message` (`required|string|max:500`), calls `ChatbotService`, returns `{ reply: ... }` JSON with graceful error handling.
4. **`app/Services/ChatbotService.php`:**
   - Reads `storage/app/chatbot/website_knowledge.txt`, selects relevant `## Topic` sections by keyword matching (or full file if small), calls NVIDIA API via `Illuminate\Support\Facades\Http` with strict grounding system prompt.
5. **`storage/app/chatbot/website_knowledge.txt`:**
   - Plain-text knowledge base extracted from real EcoTrace pages (`/`, `/about`, `/services`, `/how-it-works`, `/gallery`, `/blog`, `/faq`, `/contact`, `/privacy`, `/terms`) using `## Topic Title` and `Page: /url` format.
6. **`resources/views/components/chatbot.blade.php`:**
   - Tailwind-styled floating bottom-right bubble + chat drawer with welcome message, 2–3 suggested questions, typing indicator, and vanilla JS `fetch()` (output escaped via `textContent` to prevent XSS).
7. **`resources/views/layouts/public.blade.php` (or `base.blade.php`):**
   - Include `<x-chatbot />` once so it loads across public pages (and rebuild Tailwind CSS afterwards via `.\bin\tailwindcss.exe -i resources/css/app.css -o public/css/app.css --minify`).

### 7.3 Chatbot Security Rules
- `NVIDIA_API_KEY` stays strictly in `.env` / `config('services.nvidia.api_key')` — never exposed to browser.
- CSRF token required on `POST /chatbot/ask` + `throttle:20,1`.
- Knowledge file stored privately in `storage/app/chatbot/`.
- Escape all rendered text in JS using `textContent` (never `innerHTML`).

---

## 8. Quick Verification Commands

```powershell
# Compile Tailwind CSS
.\bin\tailwindcss.exe -i resources/css/app.css -o public/css/app.css --minify

# Cache & verify all Blade templates
php artisan view:cache

# Run full test suite (69 tests / 551 assertions)
php artisan test
```
