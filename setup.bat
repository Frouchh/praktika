@echo off
chcp 65001 >nul
set PHP=C:\xampp\php\php.exe
set PROJECT=%~dp0

echo ========================================
echo   Овощебаза — установка проекта
echo ========================================
echo.

if not exist "%PHP%" (
    echo [ОШИБКА] PHP не найден: %PHP%
    echo Установите XAMPP или измените путь к php.exe в setup.bat
    pause
    exit /b 1
)

cd /d "%PROJECT%"

if not exist ".env" (
    echo [1/6] Создание .env ...
    copy .env.example .env >nul
) else (
    echo [1/6] .env уже существует
)

if not exist "vendor" (
    echo [2/6] Установка зависимостей Composer ...
    if exist "composer.phar" (
        "%PHP%" composer.phar install --no-interaction
    ) else if exist "C:\ProgramData\ComposerSetup\bin\composer.bat" (
        call C:\ProgramData\ComposerSetup\bin\composer.bat install --no-interaction
    ) else (
        echo Composer не найден. Скачайте composer.phar:
        echo   https://getcomposer.org/download/
        echo Положите composer.phar в папку проекта и запустите setup.bat снова.
        pause
        exit /b 1
    )
) else (
    echo [2/6] vendor уже установлен
)

echo [3/6] Генерация APP_KEY ...
"%PHP%" artisan key:generate --force

echo [4/6] Миграции базы данных ...
echo Убедитесь, что MySQL запущен и база ovoshchebaza создана в phpMyAdmin!
"%PHP%" artisan migrate --force

echo [5/6] Заполнение тестовыми данными ...
"%PHP%" artisan db:seed --force

echo [6/6] Ссылка на storage ...
"%PHP%" artisan storage:link 2>nul

echo.
echo ========================================
echo   Готово! Запуск сервера:
echo   %PHP% artisan serve
echo   http://127.0.0.1:8000
echo ========================================
echo.
echo Админ: admin@ovoshchebaza.ru / admin123
echo Покупатель: customer@ovoshchebaza.ru / customer123
echo.
pause
