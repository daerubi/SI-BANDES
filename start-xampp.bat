@echo off
echo ========================================
echo   CMS BANSOS DESA - START XAMPP
echo ========================================
echo.

REM Check if XAMPP exists
if exist "C:\xampp\xampp-control.exe" (
    echo [OK] XAMPP ditemukan
    echo [INFO] Membuka XAMPP Control Panel...
    start "" "C:\xampp\xampp-control.exe"
    echo.
    echo [INFO] Silakan start Apache dan MySQL dari Control Panel
    echo.
    timeout /t 5
    echo [INFO] Membuka browser...
    start "" "http://localhost/SI-BANDES/install/"
    echo.
    echo [OK] Selesai!
) else (
    echo [ERROR] XAMPP tidak ditemukan
    echo.
    echo Silakan install XAMPP terlebih dahulu:
    echo https://www.apachefriends.org/
    echo.
    pause
)
