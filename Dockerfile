FROM php:8.2-cli-alpine AS base

RUN apk add --no-cache \
        libzip-dev \
        icu-dev \
        oniguruma-dev \
        $PHPIZE_DEPS \
    && docker-php-ext-install \
        pdo_mysql \
        bcmath \
        intl \
        zip \
        sockets \
    && apk del $PHPIZE_DEPS

WORKDIR /var/www/html

COPY composer.json composer.lock ./
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Camada de dependências isolada da camada de código: evita reinstalar tudo
# via composer sempre que um arquivo de app muda.
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

COPY . .

RUN composer dump-autoload --optimize \
    && php artisan config:clear

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
