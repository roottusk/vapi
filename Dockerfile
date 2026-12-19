FROM php:8.4-cli-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
        zlib1g-dev \
        default-mysql-client \
    && docker-php-ext-install pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html/vapi

# Dependency layer (rebuilds only when composer.json / composer.lock change)
COPY ./vapi/composer.json ./vapi/composer.lock /var/www/html/vapi/
RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader \
    && composer dump-autoload --optimize --no-scripts

# App source (compose also bind-mounts ./vapi for live edits)
COPY ./vapi /var/www/html/vapi
COPY ./docker/entrypoint.sh /usr/local/bin/vapi-entrypoint.sh

RUN chmod +x /usr/local/bin/vapi-entrypoint.sh \
    && if [ -f composer.json ]; then composer install --no-interaction --prefer-dist --optimize-autoloader; fi \
    && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache

# Lab SSRF target
RUN echo "flag{ssrf_e0pgt3az9zeqdd4fhatc}" > /flag.txt

ENV APP_DIR=/var/www/html/vapi \
    SERVER_PORT=80 \
    APP_SERVE_HOST=0.0.0.0 \
    COMPOSER_ALLOW_SUPERUSER=1

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/vapi-entrypoint.sh"]
