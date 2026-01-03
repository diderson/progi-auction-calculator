FROM php:8.4-fpm-alpine
RUN apk add --no-cache git unzip icu-dev libzip-dev postgresql-dev openssl  && docker-php-ext-install intl pdo pdo_pgsql zip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
CMD ["php-fpm", "-F"]
