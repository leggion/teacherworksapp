#!/bin/sh
set -e
cd /var/www/html

# Том storage при первом запуске пустой: создаём нужные папки
mkdir -p storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs storage/database

# Ключ приложения: из переменной APP_KEY или создаём один раз и храним в томе
if [ -z "$APP_KEY" ]; then
  if [ ! -s storage/app_key ]; then
    php -r 'echo "base64:".base64_encode(random_bytes(32));' > storage/app_key
    echo "Создан новый APP_KEY (хранится в томе storage)."
  fi
  export APP_KEY="$(cat storage/app_key)"
fi

if [ "$DB_CONNECTION" = "sqlite" ] && [ ! -f "$DB_DATABASE" ]; then
  touch "$DB_DATABASE"
fi

chown -R www-data:www-data storage bootstrap/cache

# MySQL может подниматься дольше приложения: несколько попыток
i=0
until php artisan migrate --force; do
  i=$((i+1))
  [ "$i" -ge 10 ] && echo "Не удалось применить миграции" && exit 1
  echo "База недоступна, повтор через 3 с..."
  sleep 3
done

php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
