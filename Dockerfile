FROM php:8.3-apache

WORKDIR /var/www/html

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

COPY apache/000-default.conf /etc/apache2/sites-available/000-default.conf