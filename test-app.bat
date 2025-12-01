@echo off
echo ========================================
echo   Testing SIPADU Application
echo ========================================
echo.

echo [1/3] Clearing Laravel cache...
php artisan view:clear
php artisan cache:clear
php artisan config:clear
echo.

echo [2/3] Checking for syntax errors...
php artisan route:list --path=/ >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Route error detected!
    php artisan route:list --path=/
    pause
    exit /b 1
)
echo No syntax errors found!
echo.

echo [3/3] Starting development server...
echo.
echo ========================================
echo   Server is running at:
echo   http://localhost:8000
echo ========================================
echo.
echo IMPORTANT:
echo 1. Press Ctrl+F5 in browser to hard refresh
echo 2. Open Developer Console (F12)
echo 3. Check for errors in Console tab
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

php artisan serve
