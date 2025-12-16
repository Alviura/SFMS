@echo off
echo ========================================
echo PFMS Bootstrap Cache Fix
echo ========================================
echo.

REM Navigate to project directory
cd /d "%~dp0"

echo Creating bootstrap\cache directory...
if not exist "bootstrap\cache" (
    mkdir "bootstrap\cache"
    echo Directory created successfully!
) else (
    echo Directory already exists.
)

echo.
echo Setting permissions...
icacls "bootstrap\cache" /grant Everyone:F /T
icacls "bootstrap" /grant Everyone:F

echo.
echo Creating .gitkeep files...
type nul > "bootstrap\cache\.gitkeep"

echo.
echo Clearing Laravel caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo Testing permissions...
echo test > "bootstrap\cache\test.txt"
if exist "bootstrap\cache\test.txt" (
    echo SUCCESS: Directory is writable!
    del "bootstrap\cache\test.txt"
) else (
    echo ERROR: Directory is still not writable!
    echo Please run this script as Administrator
)

echo.
echo ========================================
echo Fix Complete!
echo ========================================
echo.
echo Now you can run:
echo php artisan db:seed --class=PfmsPermissionsSeeder
echo.
pause
