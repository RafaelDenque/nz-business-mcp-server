FROM node:26-alpine AS assets

WORKDIR /app

COPY .npmrc package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources/ resources/
RUN npm run build

FROM php:8.5-fpm-alpine3.24

LABEL org.opencontainers.image.description="An open-source MCP server for NZ business lookups and GST validation, served by Nginx and managed by Supervisor"
LABEL org.opencontainers.image.licenses="MIT"
LABEL org.opencontainers.image.source="https://github.com/RafaelDenque/nz-business-mcp-server"
LABEL org.opencontainers.image.title="nz-business-mcp-server"

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apk upgrade --no-cache \
 && apk add --no-cache \
    git \
    nginx \
    supervisor \
 && apk add --no-cache --virtual cache $PHPIZE_DEPS \
 && docker-php-ext-install pdo_mysql \
 && pecl install redis \
 && docker-php-ext-enable redis \
 && apk del --no-network cache \
 && rm -rf /tmp/pear \
 && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && ln -s /var/www/artisan /usr/local/bin/artisan \
 && rm -rf /var/www/html /var/www/localhost

WORKDIR /var/www

COPY --chown=www-data:www-data . /var/www
COPY --from=assets /app/public/build/ /var/www/public/build/
COPY resources/docker/etc/nginx/ /etc/nginx/
COPY resources/docker/etc/supervisor.d/ /etc/supervisor.d/
COPY resources/docker/usr/local/ /usr/local/

RUN composer install --no-dev --no-interaction --no-progress \
 && composer clear-cache \
 && chown -R www-data:www-data bootstrap/cache storage

EXPOSE 80

HEALTHCHECK --interval=30s --start-period=60s --timeout=5s \
    CMD wget -q --spider http://127.0.0.1/up

ENTRYPOINT ["entrypoint"]
