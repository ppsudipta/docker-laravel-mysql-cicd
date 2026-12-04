FROM php:8.3-cli-alpine AS runtime

RUN docker-php-ext-install pdo pdo_mysql

WORKDIR /var/www/html
COPY public/ ./public/

EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]
