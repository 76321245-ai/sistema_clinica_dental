#!/bin/sh
set -e

# Ensure Laravel storage directories exist with write permissions
mkdir -p /var/www/html/backend/storage/framework/cache/data \
         /var/www/html/backend/storage/framework/sessions \
         /var/www/html/backend/storage/framework/views \
         /var/www/html/backend/storage/logs \
         /var/www/html/backend/bootstrap/cache

chown -R www-data:www-data /var/www/html/backend/storage /var/www/html/backend/bootstrap/cache
chmod -R ug+rwX /var/www/html/backend/storage /var/www/html/backend/bootstrap/cache

# If vendor does not exist, run composer install
# Cache application metadata once per container start, on the Linux filesystem.
if [ "$1" = "php-fpm" ]; then
    php artisan migrate --force
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    chown -R www-data:www-data storage bootstrap/cache
fi

# Execute CMD passed to entrypoint (default: php-fpm)
exec "$@"
