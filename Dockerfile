FROM php:8.3-fpm-alpine

ADD ./.docker/php/php.ini /usr/local/etc/php/conf.d/40-custom.ini
ADD ./.docker/php/error_reporting.ini /usr/local/etc/php/conf.d/error_reporting.ini

WORKDIR /var/www/html

COPY .env /var/www/html/.env

RUN apk add --no-cache linux-headers libzip-dev curl-dev curl icu-dev libxml2-dev openssl bash \
    && docker-php-ext-install curl pdo pdo_mysql zip pcntl intl \
    && rm -rf /var/cache/apk/*

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN sed -i s/www-data:x:82/www-data:x:1000/ /etc/passwd \
    && chown -R www-data:www-data /var/www/html
