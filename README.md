# Kinotower Admin (Laravel 12)

Административная панель и база данных для кинопортала **Kinotower** на базе **Laravel 12**, **MySQL 8.4** и **AdminLTE 3** (подключение стилей и скриптов через CDN — запуск Node/Vite не требуется).

## Стек и особенности

- **PHP:** 8.4 (также совместим с PHP 8.3; указано в `.osp/project.ini`)
- **Фреймворк:** Laravel 12
- **База данных:** MySQL 8.4 (`kinotower`, хост `mysql-8.4:3306`)
- **UI админки:** AdminLTE 3.2, Bootstrap 4.6, Font Awesome 5, jQuery 3.7 (CDN, без сборки Vite/npm)
- **Сессии:** драйвер `database` (таблица `sessions`)
- **Аутентификация админа:** отдельный guard `admin` и модель `App\Models\Admin`

## Доступ в админ-панель

- **URL админки:** `/admin` (неавторизованных пользователей перенаправляет на `/admin/login`)
- **Страница входа:** `/admin/login`
- **Email по умолчанию:** `admin@kinotower.loc`
- **Пароль по умолчанию:** `admin123`

## Быстрое развёртывание на OpenServer Panel 6

В корне проекта уже добавлен файл `.osp/project.ini` с настройками `php_engine = PHP-8.4` и `public_dir = {base_dir}\public` для автоматического подхвата домена `kinotower.loc` в OpenServer 6 (при необходимости можно переключить `php_engine = PHP-8.3`).

1. Включите в OpenServer модуль **MySQL 8.4** (`mysql-8.4`) и нужную версию PHP (`PHP-8.4` или `PHP-8.3`).
2. Клонируйте проект в папку доменов OpenServer и перейдите в каталог проекта:
   ```powershell
   git clone <URL_РЕПОЗИТОРИЯ> kinotower.loc
   cd kinotower.loc
   ```
3. Установите зависимости Composer:
   ```powershell
   composer install
   ```
4. Создайте файл `.env` из примера (настройки `DB_HOST=mysql-8.4`, `DB_DATABASE=kinotower`, `DB_USERNAME=root`, `DB_PASSWORD=` уже прописаны в `.env.example`):
   ```powershell
   copy .env.example .env
   ```
5. Сгенерируйте ключ приложения:
   ```powershell
   php artisan key:generate
   ```
6. Создайте пустую базу данных `kinotower` в MySQL 8.4 (кодировка `utf8mb4_unicode_ci`), если она ещё не создана:
   ```powershell
   mysql -h mysql-8.4 -P 3306 -u root -e "CREATE DATABASE IF NOT EXISTS kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
7. Выполните миграции и заполнение начальными данными:
   ```powershell
   php artisan migrate --seed
   ```
8. Перезапустите проекты в OpenServer и откройте `http://kinotower.loc/admin`.

## Локальный запуск без OpenServer (`php artisan serve`)

Если MySQL 8.4 уже запущен локально на `mysql-8.4:3306` (или `127.0.0.1` с записью `127.0.0.1 mysql-8.4` в файле `hosts`), выполните:

```powershell
php artisan serve
```

После запуска админ-панель будет доступна по адресу `http://127.0.0.1:8000/admin` (перенаправит на `http://127.0.0.1:8000/admin/login`).

## Структура базы данных и сидеры

### Таблицы
- `genders` — справочник полов (`id`, `name`)
- `countries` — справочник стран (`id`, `name`)
- `categories` — иерархические категории/жанры с `parent_id` и `SoftDeletes`
- `users` — пользователи (`fio`, `birthday`, `gender_id`, `email`, `password`, timestamps, `SoftDeletes`)
- `films` — фильмы (`name`, `country_id`, `duration`, `year_of_issue`, `age`, `link_img`, `link_kinopoisk`, `link_video`, timestamps, `SoftDeletes`)
- `category_films` — связь фильмов и категорий (`category_id`, `film_id`)
- `reviews` — отзывы к фильмам (`film_id`, `user_id`, `message`, `is_approved`, timestamps, `SoftDeletes`)
- `ratings` — оценки фильмов (`film_id`, `user_id`, `ball`, timestamps)
- `admins` — администраторы панели управления (`name`, `email`, `password`, `remember_token`, timestamps)
- Системные таблицы Laravel: `password_reset_tokens`, `sessions`, `cache`, `jobs`, `personal_access_tokens`

### Сидеры (`DatabaseSeeder`)
- `GenderSeeder` — «Мужской», «Женский»
- `CountrySeeder` — 12 стран (Казахстан, США, Великобритания, Франция, Япония, Южная Корея и др.)
- `CategorySeeder` — 6 корневых жанров (Боевик, Комедия, Драма, Фантастика, Ужасы, Аниме) и 10 подкатегорий
- `AdminSeeder` — администратор `admin@kinotower.loc` / `admin123`

## Тестирование

```powershell
php artisan test
```
