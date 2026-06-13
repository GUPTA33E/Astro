@echo off
REM AstroVision Application Startup Script

title AstroVision Development Server

REM Check if PHP is installed
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo.
    echo ============================================
    echo ERROR: PHP is not installed or not in PATH
    echo ============================================
    echo.
    echo Please install PHP 8.0+ first:
    echo.
    echo Option 1: Using Microsoft Edge WebView2 Runtime with PHP
    echo   Visit: https://windows.php.net/download/
    echo   Download: PHP 8.2 or 8.1 (Thread Safe or Non-Thread Safe)
    echo.
    echo Option 2: Using XAMPP (All-in-one solution with Apache, PHP, MySQL)
    echo   Visit: https://www.apachefriends.org/
    echo.
    echo After installation, restart this script.
    echo.
    pause
    exit /b 1
)

REM Get the script directory
cd /d "%~dp0"

echo.
echo ============================================
echo AstroVision Development Server
echo ============================================
echo.
echo Starting PHP development server...
echo.
echo Access the application at:
echo   http://localhost:8000
echo.
echo Press Ctrl+C to stop the server
echo.

REM Start PHP built-in server with routing support
php -S localhost:8000 -t public public/router.php

pause
