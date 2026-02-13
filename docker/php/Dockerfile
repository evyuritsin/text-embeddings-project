FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    git curl libpng-dev libxml2-dev zip unzip \
    oniguruma-dev libzip-dev icu-dev

RUN docker-php-ext-install \
    pdo_mysql mysqli mbstring exif pcntl bcmath gd intl zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN addgroup -g 1000 www && adduser -u 1000 -G www -s /bin/sh -D www

WORKDIR /var/www

COPY docker/php/docker-entrypoint.sh /docker-entrypoint.sh
RUN chmod +x /docker-entrypoint.sh

COPY --chown=www:www src/ /var/www/

# Create required directories
RUN mkdir -p /var/www/bootstrap/cache /var/www/storage/framework/cache/data \
    /var/www/storage/framework/sessions /var/www/storage/framework/views \
    /var/www/storage/logs && \
    chmod -R 775 /var/www/bootstrap/cache /var/www/storage

USER www
EXPOSE 9000
ENTRYPOINT ["/docker-entrypoint.sh"]
