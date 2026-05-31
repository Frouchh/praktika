# Овощебаза — интернет-магазин (Laravel 11)

Учебный/практический проект: каталог овощей и фруктов, корзина, заказы, админ-панель.

**Репозиторий:** https://github.com/Frouchh/praktika

---

## Быстрый старт на другом компьютере

### 1. Клонировать проект

```bash
git clone git@github.com:Frouchh/praktika.git
cd praktika
```

или HTTPS:

```bash
git clone https://github.com/Frouchh/praktika.git
cd praktika
```

### 2. Установить окружение

Нужны: **PHP 8.2+**, **Composer**, **MySQL**.  
Подробный список — в файле **[DEPENDENCIES.md](DEPENDENCIES.md)**.

На Windows проще всего поставить **XAMPP** и указать путь к PHP в скриптах (по умолчанию `C:\xampp\php\php.exe`).

В `php.ini` включите расширение **gd** (для обработки фото товаров):

```ini
extension=gd
```

### 3. Автоустановка

**Windows (CMD):**

```bat
setup.bat
```

**Windows (PowerShell):**

```powershell
powershell -ExecutionPolicy Bypass -File setup.ps1
```

Скрипт:

- создаёт `.env` из `.env.example`;
- ставит `composer install`;
- генерирует `APP_KEY`;
- создаёт БД `ovoshchebaza` (если есть mysql в XAMPP);
- запускает миграции и сидеры;
- создаёт ссылку `public/storage`.

### 4. Ручная установка (если скрипт не подошёл)

```bash
cp .env.example .env          # Windows: copy .env.example .env
composer install
php artisan key:generate
# Создайте БД ovoshchebaza в MySQL
php artisan migrate --seed
php artisan storage:link
```

Настройте `.env`:

```env
DB_DATABASE=ovoshchebaza
DB_USERNAME=root
DB_PASSWORD=
APP_URL=http://127.0.0.1:8000
```

### 5. Фото товаров (после установки)

```bash
php artisan products:download-images --fresh --force
```

Скачивает изображения с Wikimedia Commons в `storage/app/public/products/`.

### 6. Запуск

```bash
php artisan serve
```

или двойной клик по **`start.bat`** (путь к PHP в файле нужно поправить под свой XAMPP).

Откройте: **http://127.0.0.1:8000**

Перед запуском включите **MySQL** (в XAMPP Control Panel).

---

## Учётные записи (после `db:seed`)

| Роль | Email | Пароль |
|------|-------|--------|
| Администратор | admin@ovoshchebaza.ru | admin123 |
| Покупатель | customer@ovoshchebaza.ru | customer123 |

Админка: http://127.0.0.1:8000/admin/products

---

## Google reCAPTCHA v3 (опционально)

1. Создайте ключи v3: https://www.google.com/recaptcha/admin  
2. Добавьте в `.env`:

```env
RECAPTCHA_SITE_KEY=ваш_site_key
RECAPTCHA_SECRET_KEY=ваш_secret_key
RECAPTCHA_MIN_SCORE=0.5
```

3. Укажите домен `127.0.0.1` или свой хост.

Без ключей вход и регистрация работают без капчи.

---

## Структура проекта

```
app/              — модели, контроллеры, сервисы
database/         — миграции и сидеры
public/           — css, logo, точка входа
resources/views/  — Blade-шаблоны
routes/web.php    — маршруты
storage/          — загрузки, логи, фото товаров
```

---

## Полезные команды

```bash
php artisan migrate:fresh --seed   # пересоздать БД
php artisan products:download-images --force
php artisan config:clear
php artisan view:clear
```

---

## Возможные проблемы

| Проблема | Решение |
|----------|---------|
| `php` не найден | Добавьте PHP в PATH или используйте полный путь `C:\xampp\php\php.exe` |
| Ошибка подключения к MySQL | Запустите MySQL, проверьте `.env` |
| Нет картинок товаров | `php artisan storage:link` и `products:download-images --force` |
| 500 после клона | `composer install`, `php artisan key:generate` |
| reCAPTCHA не работает | Проверьте ключи в `.env` и домен в консоли Google |

---

## Лицензия

Учебный проект.
