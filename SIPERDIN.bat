@echo off
title SIPERDIN BPS KABUPATEN SLEMAN
color 0B

echo ========================================================
echo        SIPERDIN - BPS KABUPATEN SLEMAN
echo   Sistem Informasi Pengelolaan Perjalanan Dinas
echo ========================================================
echo.

cd /d "%~dp0"

:: 1. Deteksi executable PHP
set "PHP_CMD=php"
where php >nul 2>&1
if %ERRORLEVEL% EQU 0 goto PHP_OK

if exist "C:\xampp\php\php.exe" (
    set "PHP_CMD=C:\xampp\php\php.exe"
    goto PHP_OK
)

if exist "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe" (
    set "PHP_CMD=C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe"
    goto PHP_OK
)

echo [ERROR] PHP tidak ditemukan di sistem!
echo Silakan pastikan Laragon atau XAMPP sudah aktif.
echo.
pause
exit /b 1

:PHP_OK

:: 2. Bebaskan port 8000 jika ada sisa proses lama
powershell -NoProfile -Command "Get-NetTCPConnection -LocalPort 8000 -ErrorAction SilentlyContinue | ForEach-Object { Stop-Process -Id $_.OwningProcess -Force -ErrorAction SilentlyContinue }" >nul 2>&1

:: 3. Buka browser otomatis menggunakan 127.0.0.1 setelah jeda 3 detik
start "" cmd /c "timeout /t 3 /nobreak >nul && start http://127.0.0.1:8000/siperdin"

:: 4. Jalankan server Laravel
echo [INFO] Menjalankan server aplikasi SIPERDIN...
echo Akses Komputer Ini : http://127.0.0.1:8000/siperdin
echo Akses Jaringan LAN : http://0.0.0.0:8000/siperdin
echo.
echo Jendela ini harus tetap terbuka selama menggunakan aplikasi.
echo Tekan tombol Ctrl+C untuk menghentikan server.
echo ========================================================
echo.

"%PHP_CMD%" artisan serve --host=0.0.0.0 --port=8000

pause
