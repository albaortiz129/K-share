FROM php:8.3-cli-bookworm AS php

WORKDIR /app

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader

COPY . .
RUN mkdir -p storage/app/private storage/app/public storage/framework/cache/data \
        storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --no-interaction --optimize \
    && ln -s /app/storage/app/private/docker.env .env \
    && ln -s /app/storage/app/public public/storage \
    && chown -R www-data:www-data storage bootstrap/cache

FROM node:22-bookworm-slim AS recursos

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY vite.config.js ./
COPY --from=php /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

FROM php AS codigo-produccion
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
COPY --from=recursos /app/public/build ./public/build

FROM php:8.3-fpm-bookworm AS produccion
WORKDIR /app
RUN docker-php-ext-install -j"$(nproc)" pdo_mysql opcache
COPY --from=codigo-produccion /app /app
COPY docker/iniciar.sh /usr/local/bin/kshare-iniciar
COPY docker/subidas.ini /usr/local/etc/php/conf.d/kshare-subidas.ini
RUN sed -i 's/\r$//' /usr/local/bin/kshare-iniciar && chmod 755 /usr/local/bin/kshare-iniciar
USER www-data
EXPOSE 9000
ENTRYPOINT ["/usr/local/bin/kshare-iniciar"]
CMD ["php-fpm", "-F"]

FROM caddy:2-alpine AS entrada-produccion
COPY public /app/public
COPY --from=recursos /app/public/build /app/public/build
COPY docker/Caddyfile /etc/caddy/Caddyfile

FROM php AS aplicacion

COPY --from=recursos /app/public/build ./public/build
COPY docker/iniciar.sh /usr/local/bin/kshare-iniciar
COPY docker/subidas.ini /usr/local/etc/php/conf.d/kshare-subidas.ini
RUN sed -i 's/\r$//' /usr/local/bin/kshare-iniciar && chmod 755 /usr/local/bin/kshare-iniciar

USER www-data
EXPOSE 8000
ENTRYPOINT ["/usr/local/bin/kshare-iniciar"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000", "--no-reload"]
