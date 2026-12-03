# Посещаемость по QR-коду

Обычное приложение Laravel 13 для колледжа: отметка посещений по QR, списки групп, задания и сдача работ.

## Как это работает
1. Преподаватель создаёт группы и загружает список студентов. Каждому студенту программа выдаёт логин и пароль,
   их можно распечатать карточками и раздать.
2. На паре преподаватель выбирает группу и нажимает «Начать отметку». QR-код появляется на экране аудитории
   (проектор или компьютеры студентов, ссылка «Экран аудитории»).
3. Студент сканирует QR телефоном и входит под своим логином. У преподавателя он сразу отмечается в списке группы,
   видно, кто есть и кого нет.
4. После отметки студент видит задание к паре и отправляет выполненную работу. Преподаватель ставит оценку.

## Защита от отметок за других
- Отмечаться могут только студенты из списка группы этой пары.
- QR-код меняется каждые 10 секунд. Фото кода в чате быстро перестаёт работать.
- Студент отмечается на паре только один раз.
- С одного телефона на паре отмечается только один студент, даже если войти под другим логином.
- Задание видят только те, кто отметился.

## Требования к серверу
- PHP 8.3+ с расширениями: pdo_sqlite (или pdo_mysql), mbstring, fileinfo, openssl, ctype, tokenizer, xml.
- Composer.
- Веб-сервер (nginx + PHP-FPM или Apache), корень сайта — папка `public`.
- База: SQLite (по умолчанию, ничего ставить не нужно) или MySQL/MariaDB.
- Желательно домен и HTTPS.

## Развёртывание через Docker (проще всего)
На сервере нужен только Docker с Compose.

```bash
# распакуйте архив, например в /opt/attendance, и перейдите в папку
nano docker-compose.yml          # впишите свой домен в APP_URL
docker compose up -d --build
```

Сайт откроется на порту 8080 (`http://адрес-сервера:8080`). Порт меняется в `docker-compose.yml` (`"80:80"`, если других сайтов на сервере нет).
Для HTTPS поставьте перед контейнером nginx/Caddy/Traefik с сертификатом и направьте его на порт 8080.

При первом запуске контейнер сам создаёт ключ приложения, базу SQLite и таблицы. Все данные
(база, файлы заданий и работ, ключ) лежат в томе `attendance-data` и не пропадают при пересборке.
Чтобы использовать MySQL, раскомментируйте сервис `db` и переменные `DB_*` в `docker-compose.yml`.

Полезные команды:
```bash
docker compose logs -f app                                   # логи
docker compose exec app php artisan teacher:create "ФИО" login пароль
docker compose up -d --build                                 # обновление после замены файлов
docker run --rm -v attendance_attendance-data:/data -v "$PWD":/backup alpine tar czf /backup/backup.tgz -C /data .   # резервная копия
```

## Развёртывание без Docker
```bash
cd /var/www/attendance                 # сюда распакуйте архив или сделайте git clone
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

В `.env` поменяйте:
- `APP_URL=https://ваш-домен` — на этот адрес ведёт QR-код, поэтому он должен открываться с телефонов студентов.
- База данных. SQLite: `touch database/database.sqlite`. MySQL: `DB_CONNECTION=mysql` и `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- `APP_TIMEZONE` (по умолчанию `Asia/Almaty`).

Дальше:
```bash
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
sudo chown -R www-data:www-data storage bootstrap/cache database   # пользователь веб-сервера
```

Пример настройки nginx: `deploy/nginx.conf.example`. HTTPS проще всего получить через `certbot --nginx`.
В `php.ini` поставьте `upload_max_filesize=25M` и `post_max_size=30M`, если работы будут большими файлами.

Откройте сайт. При первом входе программа предложит создать аккаунт преподавателя.
Других преподавателей можно добавить в разделе «Преподаватели» или командой
`php artisan teacher:create "Иванова Анна" ivanova пароль`.

### Обычный хостинг (cPanel и т. п.)
Загрузите файлы, укажите корнем домена папку `public` (если панель не даёт, попросите поддержку хостинга).
Команды `composer install` и `php artisan ...` выполните через SSH или «Терминал» в панели. Если SSH нет,
выполните `composer install --no-dev` у себя на компьютере и загрузите папку `vendor` вместе с проектом.

### Обновление
```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## Первые шаги
1. «Группы и студенты» → создайте группу → вставьте список ФИО (по одному в строке, можно скопировать столбец из Excel).
2. «Распечатать логины и пароли» → раздайте карточки.
3. Ссылку «Экран аудитории» (страница «Пары») откройте на проекторе или компьютерах студентов.
4. «Пары» → новая пара → выберите группу, добавьте задание → «Начать отметку».

## Резервная копия
Данные: база (`database/database.sqlite` или ваша MySQL) и файлы заданий и работ в `storage/app/private`.

## Для разработчика
Локально: `composer install && cp .env.example .env && php artisan key:generate && touch database/database.sqlite &&
php artisan migrate --seed && php artisan serve`. Для локального запуска поставьте в `.env` `APP_URL=http://localhost:8000`,
`APP_ENV=local`, `APP_DEBUG=true`. Демо-данные из `--seed`: преподаватель `teacher` / `password`, студенты `student1..3` / `password`.

- `app/Support/QrToken.php` — меняющийся QR и проверка кода.
- `app/Http/Controllers/Student/ScanController.php` — отметка (только своя группа, один раз, одно устройство).
- `app/Http/Controllers/Teacher/GroupController.php` — группы, список студентов, логины и пароли.
- `app/Http/Controllers/Teacher/LessonController.php` — пары, отметка, работы, оценки, CSV.
- `app/Http/Controllers/ScreenController.php` — экран аудитории.
- `database/migrations/` — таблицы groups, users, lessons, attendances, submissions.
