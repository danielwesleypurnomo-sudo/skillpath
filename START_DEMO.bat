@echo off
title SkillPath Demo Server
echo ============================================
echo   SkillPath - Setup Demo (Milestone 3)
echo ============================================
echo.
echo [1/2] Memulai MySQL...
start /min "" "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
timeout /t 8 /nobreak >nul
echo [2/2] Memulai server Laravel di port 8002...
echo.
echo Buka di browser: http://127.0.0.1:8002
echo Login: alex@gmail.com / alex12345
echo.
C:\xampp\php83\php.exe artisan serve --port=8002
