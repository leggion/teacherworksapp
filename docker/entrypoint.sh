#!/bin/sh
set -e
cd /var/www/html

# Пустые переменные (например, DB_PORT="" из docker-compose) убираем, чтобы работали значения по умолчанию
for v in APP_KEY DB_CONNECTION DB_URL DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD; do
  eval "val=\${$v:-}"
  [ -z "$val" ] && unset "$v"
done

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

# База данных: берём из переменных окружения.
# Если задан только DB_URL (как даёт Coolify), тип базы определяем по его началу.
if [ -z "$DB_CONNECTION" ]; then
  case "$DB_URL" in
    mysql://*)                   export DB_CONNECTION=mysql ;;
    mariadb://*)                 export DB_CONNECTION=mariadb ;;
    postgres://*|postgresql://*|pgsql://*) export DB_CONNECTION=pgsql ;;
    *)                           export DB_CONNECTION=sqlite ;;
  esac
fi
if [ "$DB_CONNECTION" = "sqlite" ]; then
  export DB_DATABASE="${DB_DATABASE:-/var/www/html/storage/database/database.sqlite}"
  [ -f "$DB_DATABASE" ] || touch "$DB_DATABASE"
fi
echo "База данных: $DB_CONNECTION"

chown -R www-data:www-data storage bootstrap/cache
php artisan config:clear >/dev/null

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
