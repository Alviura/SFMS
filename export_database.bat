@echo off
REM Database Export Script for KingSmart Farm
REM This exports your local database to a SQL file for production upload

echo ============================================
echo KingSmart Farm - Database Export Script
echo ============================================
echo.

REM Set your local database credentials here
set DB_NAME=kingsmart_farm
set DB_USER=root
set DB_PASS=
set DB_HOST=localhost

REM Output file
set OUTPUT_FILE=database_export.sql

echo Exporting database: %DB_NAME%
echo.

REM Export the database
if "%DB_PASS%"=="" (
    mysqldump -h %DB_HOST% -u %DB_USER% %DB_NAME% > %OUTPUT_FILE%
) else (
    mysqldump -h %DB_HOST% -u %DB_USER% -p%DB_PASS% %DB_NAME% > %OUTPUT_FILE%
)

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ============================================
    echo SUCCESS: Database exported successfully!
    echo ============================================
    echo.
    echo File created: %OUTPUT_FILE%
    echo.
    echo Next steps:
    echo 1. Upload this file to your server
    echo 2. Import it using cPanel phpMyAdmin
    echo.
) else (
    echo.
    echo ============================================
    echo ERROR: Database export failed!
    echo ============================================
    echo.
    echo Please check:
    echo 1. MySQL is running
    echo 2. Database name is correct
    echo 3. Credentials are correct
    echo 4. mysqldump is in your PATH
    echo.
)

pause
