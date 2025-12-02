@echo off
echo =========================================
echo BoardingHub Installation Script
echo =========================================
echo.

REM Check if .env exists
if not exist .env (
    echo Creating .env file...
    copy .env.example .env
    echo [92m√ .env file created[0m
) else (
    echo [93m! .env file already exists[0m
)

REM Install Composer dependencies
echo.
echo Installing Composer dependencies...
call composer install
if %errorlevel% neq 0 (
    echo [91mX Failed to install Composer dependencies[0m
    pause
    exit /b 1
)
echo [92m√ Composer dependencies installed[0m

REM Install NPM dependencies
echo.
echo Installing NPM dependencies...
call npm install
if %errorlevel% neq 0 (
    echo [91mX Failed to install NPM dependencies[0m
    pause
    exit /b 1
)
echo [92m√ NPM dependencies installed[0m

REM Generate application key
echo.
echo Generating application key...
php artisan key:generate
if %errorlevel% neq 0 (
    echo [91mX Failed to generate application key[0m
    pause
    exit /b 1
)
echo [92m√ Application key generated[0m

REM Create storage link
echo.
echo Creating storage link...
php artisan storage:link
echo [92m√ Storage link created[0m

REM Build frontend assets
echo.
echo Building frontend assets...
call npm run build
if %errorlevel% neq 0 (
    echo [91mX Failed to build frontend assets[0m
    pause
    exit /b 1
)
echo [92m√ Frontend assets built[0m

echo.
echo [92m==========================================[0m
echo [92mInstallation Complete![0m
echo [92m==========================================[0m
echo.
echo [93mNext Steps:[0m
echo 1. Configure your database in .env file
echo 2. Run: php artisan migrate --seed
echo 3. Run: php artisan serve
echo 4. Visit: http://localhost:8000
echo.
echo [93mDemo Accounts:[0m
echo Landlord: landlord@boardinghub.com / password123
echo Tenant: tenant@boardinghub.com / password123
echo.
pause
