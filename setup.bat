@echo off
echo ========================================
echo DADATA Laravel Website Setup
echo ========================================
echo.

echo Installing Composer dependencies...
composer install

echo.
echo Copying environment file...
if not exist .env (
    copy env.example .env
    echo Environment file created!
) else (
    echo Environment file already exists!
)

echo.
echo Generating application key...
php artisan key:generate

echo.
echo Creating storage directories...
if not exist storage\app\public mkdir storage\app\public
if not exist storage\framework\cache mkdir storage\framework\cache
if not exist storage\framework\sessions mkdir storage\framework\sessions
if not exist storage\framework\views mkdir storage\framework\views
if not exist storage\logs mkdir storage\logs

echo.
echo Creating bootstrap cache directory...
if not exist bootstrap\cache mkdir bootstrap\cache

echo.
echo Creating database directory...
if not exist database mkdir database

echo.
echo Creating public images directory...
if not exist public\images mkdir public\images

echo.
echo Copying logo...
if exist ..\1.png (
    copy ..\1.png public\images\logo.png
    echo Logo copied successfully!
) else (
    echo Logo file not found. Please copy 1.png to public\images\logo.png manually.
)

echo.
echo Setting permissions...
icacls storage /grant Everyone:F /T
icacls bootstrap\cache /grant Everyone:F /T

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo Next steps:
echo 1. Run: php artisan serve
echo 2. Open: http://localhost:8000
echo.
echo If you see any errors, try:
echo - php artisan config:clear
echo - php artisan cache:clear
echo.
pause