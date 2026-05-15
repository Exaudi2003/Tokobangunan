#!/bin/bash
set -e

echo "=== Deploy Toko Bangunan ==="

# 1. Pull latest code
git pull origin main

# 2. Install PHP dependencies
export COMPOSER_ALLOW_SUPERUSER=1
composer install --no-dev --optimize-autoloader

# 3. Install & build frontend assets
npm ci --production
npm run production

# 4. Cache Laravel config, routes, views
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Run migrations
php artisan migrate --force

# 6. Create storage link (if not exists)
php artisan storage:link --force

# 7. Restart queue worker
php artisan queue:restart

# 8. Clear old cached views
php artisan view:clear

echo "=== Deploy Selesai ==="
