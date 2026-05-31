# Ovoshchebaza setup (XAMPP)
$ErrorActionPreference = "Stop"
$ProjectRoot = $PSScriptRoot
$Php = "C:\xampp\php\php.exe"
$Mysql = "C:\xampp\mysql\bin\mysql.exe"

if (-not (Test-Path $Php)) {
    Write-Host "PHP not found. Install XAMPP from https://www.apachefriends.org/" -ForegroundColor Red
    exit 1
}

Set-Location $ProjectRoot

$Composer = Join-Path $ProjectRoot "composer.phar"
if (-not (Test-Path $Composer)) {
    Write-Host "Downloading Composer..."
    Invoke-WebRequest -Uri "https://getcomposer.org/download/latest-stable/composer.phar" -OutFile $Composer -UseBasicParsing
}

if (-not (Test-Path "vendor")) {
    Write-Host "Running composer install..."
    & $Php $Composer install --no-interaction --prefer-dist
}

if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
}

& $Php artisan key:generate --force

if (Test-Path $Mysql) {
    Write-Host "Creating database ovoshchebaza..."
    & $Mysql -u root -e "CREATE DATABASE IF NOT EXISTS ovoshchebaza CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
} else {
    Write-Host "Create database ovoshchebaza in phpMyAdmin manually." -ForegroundColor Yellow
}

Write-Host "Running migrations and seeders..."
& $Php artisan migrate --force
& $Php artisan db:seed --force
& $Php artisan storage:link --force 2>$null

Write-Host ""
Write-Host "Done! Start server with:" -ForegroundColor Green
Write-Host "  $Php artisan serve"
Write-Host "Open http://127.0.0.1:8000"
Write-Host "Admin: admin@ovoshchebaza.ru / admin123"
Write-Host "Start MySQL in XAMPP Control Panel first."
