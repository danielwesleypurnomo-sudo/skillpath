# ================= SKILLPATH TESTING — BUKA INI DULU =================
# Pemakaian: klik dua kali file ini, atau jalankan dari CMD.
# Script akan: (1) cek MySQL, (2) start server Laravel, (3) buka browser.
# ======================================================================

@echo off
title SkillPath V3.0.0 — Testing Server
echo ============================================================
echo   SKILLPATH V3.0.0 - TESTING SERVER (M0)
echo ============================================================
echo.

REM --- 1. Cek MySQL ---
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I "mysqld.exe" >NUL
if %ERRORLEVEL% NEQ 0 (
    echo [!] MySQL belum jalan. Menjalankan MySQL...
    start "" /MIN C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini
    timeout /t 6 /nobreak >NUL
)
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I "mysqld.exe" >NUL
if %ERRORLEVEL% EQU 0 (echo [OK] MySQL berjalan di port 3306) else (echo [X] MySQL GAGAL start - buka XAMPP Control Panel manual)
echo.

REM --- 2. Cek server Laravel (jika sudah jalan, tidak perlu start lagi) ---
curl -s -o NUL --max-time 3 http://127.0.0.1:8000/ 2>NUL
if %ERRORLEVEL% EQU 0 (
    echo [OK] Server Laravel sudah berjalan di port 8000
) else (
    echo [i] Menjalankan server Laravel di port 8000...
    start "" /MIN cmd /c "cd /d C:\xampp\htdocs\skillpath-v3 && C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000"
    timeout /t 5 /nobreak >NUL
)
echo.

REM --- 3. Verifikasi cepat ---
curl -s -o NUL --max-time 5 http://127.0.0.1:8000/ 2>NUL
if %ERRORLEVEL% EQU 0 (
    echo [OK] Aplikasi SIAP DITES
) else (
    echo [X] Aplikasi belum bisa diakses - hubungi Daniel
)
echo.

REM --- 4. Buka browser ke halaman login ---
start http://127.0.0.1:8000/login

echo ============================================================
echo   AKUN TESTING:
echo    User  : skillpath.demo01@gmail.com / SkillPathDemo2026!
echo    Admin : admin@skillpath.local / AdminSkillPath123
echo.
echo   CATATAN: Fitur pembelajaran (profesi/asesmen/materi)
echo   belum di-port — sesi ini menguji akses akun dan
echo   proteksi halaman. Panduan lengkap ada di
echo   documentation\USER_TESTING_GUIDELINE_M0.md
echo ============================================================
echo.
echo Server berjalan di jendela terpisah (MINIMIZED). Jangan ditutup
echo selama testing berlangsung. Untuk berhenti: tutup jendela server
echo atau jalankan tombol Ctrl+C di jendela tersebut.
pause
