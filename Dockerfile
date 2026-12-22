FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y libpq-dev \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install mysqli pdo pdo_mysql pgsql pdo_pgsql \
    && a2enmod rewrite

COPY . /var/www/html/

RUN mkdir -p /var/www/html/upload \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80