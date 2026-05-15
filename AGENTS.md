# Toko Bangunan — Agent Guide

## Stack
- **App:** Laravel 8 (PHP ^7.3), MySQL (`toko_bangunan`), Blade + Bootstrap 4 + jQuery
- **Auth:** Laravel UI 3.0 (Bootstrap scaffold), role-based (`User.role` enum: `admin`|`user`)
- **Frontend build:** Laravel Mix / webpack (npm scripts)
- **No Vue/React:** `vue-template-compiler` listed in devDeps but no Vue components exist

## Domain
E-commerce for building materials — Products (categories, discount via `discount_price`, stock, image), Cart & Wishlist (per-user), Transactions (payment proof upload, status tracking, invoice), Reviews (per product, linked to transaction).

## Commands
| Action | Command |
|---|---|
| Dev server | `php artisan serve` |
| Frontend dev build | `npm run dev` |
| Frontend watch | `npm run watch` |
| Frontend production | `npm run production` |
| Run tests | `./vendor/bin/phpunit` |
| Run single test | `phpunit tests/Unit/FooTest.php` |
| Migrate | `php artisan migrate` |
| Seed | `php artisan db:seed` |
| Storage link | `php artisan storage:link` (needed for product images) |

## Routes & Auth
- All meaningful routes in `routes/web.php` (no API routes beyond boilerplate)
- Auth routes via `Auth::routes()`; post-login redirect is `/` (`RouteServiceProvider::HOME`)
- Admin routes under `/admin` with `admin` middleware (returns 403 via `User::isAdmin()`)
- Public category listing: `GET /kategori/{slug}` → `CategoryController@show` (auth required)

## Code structure
- **Models** in `app/Models/` — 8 models: User, Product, Category, Cart, Wishlist, Transaction, TransactionDetail, Review
- **Controllers** in `app/Http/Controllers/` — `Admin/` subdir for admin-only
- **Views** in `resources/views/` — Blade, organized by feature
- **Tests** in `tests/Unit/` and `tests/Feature/` (only `ExampleTest.php` in each)

## Seeded credentials
```
Admin: admin@toko.com / admin123
User:   user@toko.com / user123
```
Seeder: `database/seeders/AdminUserSeeder.php`

## Testing quirks
- phpunit.xml: `APP_ENV=testing`, `CACHE_DRIVER=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`
- DB default is **MySQL** (sqlite/:memory: is commented out) — tests need a working MySQL DB unless you uncomment the sqlite config
- Only `UserFactory` exists; no Product/Category/etc. factories yet

## Notable
- `public/storage` symlink does **not** exist — run `php artisan storage:link` before testing image uploads
- `Category` model has unused `use Cviebrock\EloquentSluggable\Sluggable` import (trait never used); `category.slug` is unique (from migration)
- `.env` auto-copied from `.env.example` on `composer install`; actual DB name is `toko_bangunan`
- Products now have `brand`, `include_ppn`, `free_shipping` fields (migration `2021_01_01_000011`)
- Category listing page at `/kategori/{slug}` uses `views/categories/show.blade.php` with sorting, pagination, badges, related categories, FAQ
- Reusable product card partial at `views/products/_card.blade.php`
- No CI workflows, no pre-commit hooks, no codegen scripts

## Admin Panel
- **Template:** AdminLTE 4 (Bootstrap 5, Font Awesome 6)
- **Layout:** `resources/views/layouts/admin.blade.php` — sidebar, navbar, breadcrumb, footer
- **Compiled assets:** `public/css/admin.css` (BS5 + FA6), `public/css/adminlte.min.css`, `public/js/admin.js` (BS5 JS), `public/js/adminlte.min.js`
- **Build:** Part of `npm run dev` / `npm run production` via `webpack.mix.js`
- **Admin views** (10 total) extend `layouts.admin`:
  - `admin/dashboard/index.blade.php` — stat cards (small-box), tables for recent transactions, low stock, best sellers
  - `admin/categories/{index,create,edit}.blade.php` — table + form with BS5 cards
  - `admin/products/{index,create,edit}.blade.php` — filter buttons, table, file upload
  - `admin/transactions/{index,show}.blade.php` — status filter, order management, payment confirmation
  - `admin/reports/index.blade.php` — export form with date range + status filter
- **Pagination:** Admin uses `pagination::bootstrap-5` explicitly (global default is Tailwind for frontend)
