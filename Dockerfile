# Gunakan PHP image
FROM php:8.2-fpm

# Install extension Laravel butuh
RUN apt-get update && apt-get install -y \
    zip unzip curl git libpng-dev libonig-dev libxml2-dev && \
    docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy semua project
COPY . /var/www/html

WORKDIR /var/www/html

# Install dependency
RUN composer install --no-dev --optimize-autoloader

# Generate key
RUN php artisan key:generate

CMD php artisan serve --host=0.0.0.0 --port=10000
