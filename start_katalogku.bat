@echo off
title KatalogKu - Server Lokal
cd /d "%~dp0"

echo [1/2] Memeriksa MySQL XAMPP...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo MySQL sudah berjalan.
) else (
    echo Menyalakan MySQL XAMPP...
    start "" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
    timeout /t 3 /nobreak >NUL
)

echo [2/2] Menyalakan CodeIgniter 4 Server di http://localhost:8000 ...
echo Tekan Ctrl+C untuk menghentikan server.
echo.
"C:\xampp\php\php.exe" spark serve --port 8000
pause
