@echo off
SETLOCAL

:: ============================================================
:: Paradise Textiles — Local XAMPP Setup Script (Windows)
:: Run this ONCE after cloning / first-time setup
:: Double-click OR run in Command Prompt as Administrator
:: ============================================================

SET PHP=C:\xampp\php\php.exe
SET PROJECT=D:\paradise.textilesbd.com

echo.
echo ============================================================
echo  PARADISE TEXTILES — LOCAL SETUP
echo ============================================================
echo.

:: Check PHP
if not exist "%PHP%" (
    echo [ERROR] PHP not found at %PHP%
    echo        Please check your XAMPP installation path.
    pause
    exit /b 1
)

echo [1/6] Checking PHP version...
"%PHP%" -v
echo.

:: Check MySQL is running (XAMPP)
echo [2/6] Make sure XAMPP MySQL is running...
echo       (Open XAMPP Control Panel and start MySQL if not started)
echo       Press any key when MySQL is running...
pause > nul

:: Copy .env if needed
if not exist "%PROJECT%\.env" (
    echo [3/6] Creating .env from .env.example...
    copy "%PROJECT%\.env.example" "%PROJECT%\.env"
) else (
    echo [3/6] .env already exists — skipping copy.
)
echo.

:: Generate application key
echo [4/6] Generating application key...
cd /d "%PROJECT%"
"%PHP%" artisan key:generate --force
echo.

:: Run migrations
echo [5/6] Running database migrations...
"%PHP%" artisan migrate --force
echo.

:: Seed database
echo [5b] Seeding database with sample data...
"%PHP%" artisan db:seed --force
echo.

:: Create storage symlink
echo [6/6] Creating storage symlink...
"%PHP%" artisan storage:link
echo.

:: Cache config and routes
echo [Optional] Caching config and routes for performance...
"%PHP%" artisan config:clear
"%PHP%" artisan route:clear
"%PHP%" artisan view:clear
echo.

echo ============================================================
echo  SETUP COMPLETE!
echo ============================================================
echo.
echo  Admin Login:
echo    URL:      http://localhost:8000/login
echo    Email:    admin@paradise.textilesbd.com
echo    Password: admin1234
echo.
echo  Customer Login:
echo    Email:    customer@example.com
echo    Password: password
echo.
echo  Now start the development server with:
echo    cd /d D:\paradise.textilesbd.com
echo    C:\xampp\php\php.exe artisan serve
echo.
echo  Then visit: http://localhost:8000
echo ============================================================
pause
