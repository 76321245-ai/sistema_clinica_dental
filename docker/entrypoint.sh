#!/bin/sh
set -e

# Ensure Laravel storage directories exist with write permissions
mkdir -p /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R ug+rwX /var/www/html/storage /var/www/html/bootstrap/cache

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
