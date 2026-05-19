@echo off
REM I-Gym Installation Script for Windows

echo ======================================
echo I-Gym Platform Installation Script
echo ======================================
echo.

REM Check PHP
echo Checking PHP installation...
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo PHP is not installed. Please install PHP 8.2 or later.
    exit /b 1
)
php -v | findstr /R "^PHP"
echo.

REM Check Composer
echo Checking Composer installation...
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo Composer is not installed. Please install Composer.
    exit /b 1
)
echo Composer found
echo.

REM Check Node
echo Checking Node.js installation...
node -v >nul 2>&1
if %errorlevel% neq 0 (
    echo Node.js is not installed. Please install Node.js 18 or later.
    exit /b 1
)
node -v
echo.

REM Check PostgreSQL
echo Checking PostgreSQL installation...
psql --version >nul 2>&1
if %errorlevel% neq 0 (
    echo Warning: PostgreSQL is not installed. Please install PostgreSQL 15 or later.
)
echo.

echo ======================================
echo Setting up Backend (Laravel)
echo ======================================
cd backend

echo Installing backend dependencies...
composer install

if not exist .env (
    echo Creating .env file...
    copy .env.example .env
    php artisan key:generate
    echo. Please configure your database in .env file
)

echo.
echo ======================================
echo Setting up Frontend (React)
echo ======================================

cd ..\frontend

echo Installing frontend dependencies...
call npm install

if not exist .env.local (
    echo Creating .env.local file...
    echo VITE_API_URL=http://localhost:8000/api > .env.local
    echo VITE_APP_NAME=I-Gym >> .env.local
)

echo.
echo ======================================
echo Installation Complete!
echo ======================================
echo.
echo Next steps:
echo 1. Configure your database in backend\.env
echo 2. Run: cd backend && php artisan migrate --seed
echo 3. Start backend: php artisan serve
echo 4. Start frontend: cd frontend && npm run dev
echo.
echo Backend URL: http://localhost:8000
echo Frontend URL: http://localhost:5173
echo.
pause
