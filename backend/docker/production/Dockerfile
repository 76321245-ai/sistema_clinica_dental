FROM php:8.3-fpm-alpine

# Set working directory
WORKDIR /var/www/html/backend

# Install system dependencies
RUN apk add --no-cache \
    bash \
    curl \
    git \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libxml2-dev \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    shadow \
    mysql-client

# Configure & Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Keep dependency installation cached when only the application changes.
COPY backend/composer.json backend/composer.lock ./
RUN --mount=type=cache,id=clinica-composer,target=/tmp/composer-cache \
    COMPOSER_CACHE_DIR=/tmp/composer-cache composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader
COPY backend /var/www/html/backend
COPY frontend /var/www/html/frontend
RUN composer dump-autoload --no-dev --optimize
COPY backend/docker/production/php.ini /usr/local/etc/php/conf.d/zz-performance.ini

# Copy entrypoint script and make it executable
COPY backend/docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

# Ensure storage and bootstrap/cache permissions
RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

COPY backend/docker/production/pool.conf /usr/local/etc/php-fpm.d/zz-pool.conf
