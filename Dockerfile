# Made by NEST Ship for Laravel 12.0: Apache + PHP 8.3, document root public/.
# On start (docker/nest-start.sh): the database is migrated (and seeded the first time), caches are built,
# and Apache listens on $PORT. Works with SQLite (default) or a DB_URL / DB_* database.
FROM php:8.3-apache
COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions bcmath intl opcache pdo_mysql pdo_pgsql zip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public PORT=8080 COMPOSER_ALLOW_SUPERUSER=1 LOG_CHANNEL=stderr
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri -e 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 && sed -ri -e 's!^Listen 80$!Listen ${PORT}!' /etc/apache2/ports.conf \
 && sed -ri -e 's!<VirtualHost \*:80>!<VirtualHost *:${PORT}>!' /etc/apache2/sites-available/000-default.conf \
 && printf 'SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on\nServerName localhost\n' > /etc/apache2/conf-enabled/nest-proxy.conf \
 && a2enmod rewrite headers \
 && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
WORKDIR /var/www/html
COPY composer.json composer.lock* ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader --no-progress
COPY . .
RUN rm -f bootstrap/cache/*.php \
 && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs database \
 && composer dump-autoload --no-dev --optimize --no-interaction \
 && sed -i 's/\r$//' docker/nest-start.sh && chmod +x docker/nest-start.sh \
 && chown -R www-data:www-data storage bootstrap/cache database
EXPOSE 8080
CMD ["docker/nest-start.sh"]
