FROM php:8.3-apache AS php-base

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libcurl4-openssl-dev \
        libonig-dev \
        libpng-dev \
        libpq-dev \
        libxml2-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" bcmath curl dom gd mbstring pdo_pgsql simplexml xml zip \
    && a2enmod headers rewrite \
    && rm -rf /var/lib/apt/lists/*

FROM php-base AS php-dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-progress --no-scripts
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions \
        storage/framework/testing storage/framework/views storage/logs storage/app/public storage/app/private \
    && composer dump-autoload --no-dev --optimize --no-scripts \
    && php artisan package:discover --ansi

FROM node:22-alpine AS frontend-assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY resources ./resources
COPY public ./public
COPY vite.config.js tailwind.config.js postcss.config.js ./
RUN npm run build

FROM php-base AS runtime
WORKDIR /var/www/html
COPY --from=php-dependencies /var/www/html /var/www/html
COPY --from=frontend-assets /app/public/build /var/www/html/public/build
COPY deploy/apache-demo.conf /etc/apache2/sites-available/000-default.conf
COPY deploy/demo-entrypoint.sh /usr/local/bin/demo-entrypoint
RUN sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf \
    && chmod +x /usr/local/bin/demo-entrypoint \
    && chown -R www-data:www-data storage bootstrap/cache

ENV PORT=10000
EXPOSE 10000
CMD ["demo-entrypoint"]
