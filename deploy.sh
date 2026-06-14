#!/bin/bash
set -e

# ============================================================
# Deploy Web CMS KbrBaik — untuk VPS baru
# Usage: bash deploy.sh
# ============================================================

DIR="/var/www/radio"
USER="www-data"

echo "=== 1. Copy files ==="
sudo cp -r . "$DIR"
sudo chown -R $USER:$USER "$DIR"

echo "=== 2. Install Composer ==="
cd "$DIR"
sudo -u $USER composer install --no-dev --optimize-autoloader

echo "=== 3. Setup .env ==="
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
fi

echo "=== 4. Storage link ==="
php artisan storage:link

echo "=== 5. Database (SQLite) ==="
touch database/radio.db
touch database/station.db
php artisan migrate --force

echo "=== 6. Cache ==="
php artisan optimize:clear
php artisan optimize

echo "=== 7. Permissions ==="
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R $USER:$USER storage bootstrap/cache

echo "=== 8. Restart PHP ==="
sudo systemctl restart php8.3-fpm
sudo systemctl reload nginx

echo ""
echo "✅ Deploy selesai!"
echo "   Domain: https://kbrbaik.live"
echo "   Admin:  https://kbrbaik.live/admin"
