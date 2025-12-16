@echo off
echo Setting up KingSmart Farm for Production...
echo.

REM Clear existing caches
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear

REM Install production dependencies
composer install --optimize-autoloader --no-dev

REM Generate application key if not exists
php artisan key:generate --force

REM Cache configurations for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

REM Build assets for production
npm run build

echo.
echo Production setup completed successfully!
echo Remember to:
echo 1. Copy .env.production to .env on your server
echo 2. Update database credentials in .env
echo 3. Set APP_URL to your domain
echo 4. Run migrations on your server
echo.
pause
