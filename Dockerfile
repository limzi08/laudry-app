FROM serversideup/php:8.4-fpm-nginx

USER root
RUN install-php-extensions gd zip pdo_pgsql pgsql

WORKDIR /var/www/html
COPY --chown=www-data:www-data . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

USER www-data
