#!/usr/bin/env bash
set -euo pipefail

echo "==> Starting production deployment..."

# 1. Put application in maintenance mode if already installed
php artisan down --render="errors::503" || true

# 2. Install optimized production PHP dependencies (skip dev packages)
if command -v composer >/dev/null 2>&1; then
  composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
fi

# 3. Generate key only if missing in .env
if [ -f .env ] && ! grep -q '^APP_KEY=base64:' .env; then
  php artisan key:generate --force
fi

# 4. Ensure upload & writable directories exist
mkdir -p \
  storage/framework/cache/data \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  bootstrap/cache \
  public/uploads/products \
  public/uploads/banners \
  public/uploads/categories \
  public/uploads/packages \
  public/uploads/brand \
  public/uploads/reels/videos

chmod -R 775 storage bootstrap/cache public/uploads

# 5. Create public/storage symlink if absent
php artisan storage:link || true

# 6. Run pending database migrations safely
php artisan migrate --force

# 7. Rebuild Laravel production caches
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 8. Bring application back live
php artisan up

echo "==> Production deployment complete!"
