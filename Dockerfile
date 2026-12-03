# Посещаемость по QR — образ для сервера: PHP 8.3 + Apache, SQLite по умолчанию (MySQL тоже поддерживается).

# 1) Зависимости PHP
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --no-dev --optimize --no-scripts

# 2) Рабочий образ
FROM php:8.3-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libpq-dev \
 && docker-php-ext-install pdo_mysql pdo_pgsql opcache \
 && rm -rf /var/lib/apt/lists/* \
 && a2enmod rewrite headers \
 && echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf && a2enconf servername

# Корень сайта — папка public, загрузка файлов до 25 МБ
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && printf "upload_max_filesize=25M\npost_max_size=30M\nmemory_limit=256M\nexpose_php=Off\nopcache.enable=1\nopcache.validate_timestamps=0\n" > "$PHP_INI_DIR/conf.d/app.ini"

WORKDIR /var/www/html
COPY --from=vendor /app /var/www/html
RUN rm -f .env bootstrap/cache/*.php \
 && chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Файлы заданий и работ, ключ приложения и (если выбрана SQLite) база лежат в одном томе.
# Настройки базы задаются переменными окружения при запуске (Coolify, docker-compose):
# DB_CONNECTION=mysql|mariadb|pgsql|sqlite, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD или одной строкой DB_URL.
# Если ничего не задано, используется SQLite в томе.
ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=database \
    CACHE_STORE=database
VOLUME ["/var/www/html/storage"]

EXPOSE 80
HEALTHCHECK --interval=30s --timeout=5s --start-period=20s CMD curl -fs http://localhost/up || exit 1
ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
