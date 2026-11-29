# syntax=docker/dockerfile:1

FROM composer:2 AS vendor
WORKDIR /app


COPY composer.json composer.lock ./
RUN composer install \
      --no-dev --no-scripts --no-autoloader \
      --prefer-dist --no-interaction

COPY . .
RUN composer dump-autoload --no-dev --optimize --no-scripts

# ---------------------------------------------------------------
# Stage 2: Frontend assets (Vite build)
# ---------------------------------------------------------------
FROM node:26-alpine AS assets
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

FROM php:8.5-fpm-alpine AS app

# Pull in OS security patches the base image doesn't have yet
RUN apk upgrade --no-cache    

COPY --from=ghcr.io/mlocati/php-extension-installer:latest \
     /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_pgsql pcntl bcmath 

# Production PHP settings (no error display, sane defaults)
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php/opcache.ini "$PHP_INI_DIR/conf.d/opcache-prod.ini"

WORKDIR /var/www/html

COPY --from=vendor --chown=www-data:www-data /app ./
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build

RUN mkdir -p storage/framework/cache storage/framework/sessions \
             storage/framework/views storage/logs bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache

# Never run the app as root inside the container.
USER www-data

RUN php artisan package:discover --ansi

EXPOSE 9000
CMD ["php-fpm"]