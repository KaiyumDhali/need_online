#!/usr/bin/env bash
# Run on the server after pulling new code:  bash deploy.sh
set -e
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache || true
echo "Done. Also make sure .env has APP_DEBUG=false and APP_ENV=production"
