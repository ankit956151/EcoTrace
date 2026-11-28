@echo off
echo ========================================================
echo   EcoTrace E-Waste Management System - Local Launcher
echo ========================================================
echo.
echo 1. Ensuring Tailwind CSS is compiled...
call .\tailwind-build.bat

echo.
echo 2. Starting Tailwind CSS Watcher in background window...
start "EcoTrace Tailwind Watcher" cmd /k ".\tailwind-watch.bat"

echo.
echo 3. Starting Laravel Server on http://127.0.0.1:8000 ...
echo Press Ctrl+C in this window to stop the server.
echo.
php artisan serve
