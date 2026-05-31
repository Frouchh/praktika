# Зависимости проекта «Овощебаза»

## Системные требования

| Компонент | Версия | Зачем |
|-----------|--------|--------|
| **Windows** | 10/11 (или Linux/macOS с аналогами) | Окружение разработки |
| **PHP** | **8.2+** | Laravel 11 |
| **Composer** | 2.x | PHP-зависимости |
| **MySQL** | 5.7+ / **MariaDB 10.3+** | База данных |
| **Git** | любая актуальная | Клонирование репозитория |

Рекомендуется **XAMPP** (PHP + MySQL + Apache в одном установщике):  
https://www.apachefriends.org/

---

## Расширения PHP (обязательно)

В `php.ini` должны быть включены:

```ini
extension=curl
extension=fileinfo
extension=gd
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=tokenizer
extension=xml
extension=zip
```

Проверка:

```bash
php -m
```

---

## PHP-пакеты (Composer)

Устанавливаются командой `composer install` из `composer.json`:

| Пакет | Назначение |
|-------|------------|
| `laravel/framework` ^11 | Фреймворк |
| `laravel/tinker` ^2.9 | Консоль REPL |
| `barryvdh/laravel-dompdf` ^3.1 | PDF-счета для заказов |

**Dev-зависимости** (только для разработки):

- `fakerphp/faker`, `laravel/pint`, `phpunit/phpunit`, `mockery/mockery`, `nunomaduro/collision`

Полный список с версиями — в файле `composer.lock`.

---

## Внешние сервисы (по желанию)

| Сервис | Переменные в `.env` | Назначение |
|--------|---------------------|------------|
| **Google reCAPTCHA v3** | `RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY` | Защита входа и регистрации |
| **Интернет** | — | Команда `php artisan products:download-images` качает фото с Wikimedia Commons |

Без ключей reCAPTCHA сайт работает; проверка капчи отключается автоматически.

---

## База данных

- Имя БД по умолчанию: `ovoshchebaza`
- Кодировка: `utf8mb4_unicode_ci`
- Таблицы создаются миграциями: `php artisan migrate`
- Тестовые данные: `php artisan db:seed`

---

## Файлы окружения

| Файл | В репозитории | Описание |
|------|---------------|----------|
| `.env.example` | да | Шаблон настроек |
| `.env` | **нет** | Локальные секреты (создаётся при установке) |

---

## Node.js

**Не требуется** — фронтенд на Blade + CSS в `public/css/app.css`, без сборки npm.

---

## Быстрая установка зависимостей (Windows + XAMPP)

```bat
setup.bat
```

или PowerShell:

```powershell
powershell -ExecutionPolicy Bypass -File setup.ps1
```
