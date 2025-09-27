@echo off
echo Starting Student Portal Application...
echo.

REM Check if PHP is installed
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP is not installed or not in PATH
    echo.
    echo Please install PHP or use XAMPP:
    echo 1. Download XAMPP from https://www.apachefriends.org/
    echo 2. Install XAMPP
    echo 3. Copy this project to C:\xampp\htdocs\
    echo 4. Start Apache and MySQL in XAMPP Control Panel
    echo 5. Visit http://localhost/studentapp/install.php
    echo.
    pause
    exit /b 1
)

echo PHP is installed. Starting development server...
echo.
echo Application will be available at: http://localhost:8000
echo Press Ctrl+C to stop the server
echo.

REM Start PHP built-in server
php -S localhost:8000

pause
