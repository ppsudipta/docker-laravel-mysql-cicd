FROM php:8.4-fpm-alpine
RUN apk upgrade --no-cache \
    && docker-php-ext-install pdo pdo_mysql
WORKDIR /var/www/html
COPY public/ ./public/
USER www-data
EXPOSE 9000
