@echo off
title SkillUp Academy
echo ========================================
echo    SkillUp Academy - Starting...
echo ========================================

REM 1) Start MySQL if not already running
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I "mysqld.exe" >NUL
if errorlevel 1 (
    echo Starting MySQL...
    start "" /B C:\xampp\mysql\bin\mysqld.exe --standalone
    timeout /t 5 /nobreak >NUL
) else (
    echo MySQL is already running.
)

REM 2) Open the website in the browser after a short delay
start "" cmd /c "timeout /t 3 /nobreak >NUL && start http://127.0.0.1:8000"

REM 3) Start the Laravel server (keep this window open)
echo.
echo ========================================
echo   Website: http://127.0.0.1:8000
echo   Keep this window OPEN while using it
echo   To stop: close this window (Ctrl+C)
echo ========================================
echo.
cd /d D:\programming\skillup-academy
php artisan serve --port=8000
pause
