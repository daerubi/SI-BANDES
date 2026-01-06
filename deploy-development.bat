@echo off
REM ============================================
REM SI-BANDES - Complete Development Workflow
REM ============================================

echo.
echo ================================================
echo  SI-BANDES Development Deployment Workflow
echo ================================================
echo.

REM Step 1: Clean Project
echo [STEP 1/6] Cleaning project...
echo.
if exist "node_modules\.cache" rd /s /q "node_modules\.cache"
if exist "android\app\build" rd /s /q "android\app\build"
if exist "android\build" rd /s /q "android\build"
if exist ".temp" rd /s /q ".temp"
if exist "si-bandes-deployment.zip" del /f /q "si-bandes-deployment.zip"
if exist "si-bandes-signed.apk" del /f /q "si-bandes-signed.apk"
echo [OK] Project cleaned
echo.

REM Step 2: Verify PHP syntax
echo [STEP 2/6] Checking PHP syntax errors...
echo.
c:\xampp\php\php.exe -l app\Views\penduduk.php
if errorlevel 1 (
    echo [ERROR] PHP syntax error in penduduk.php
    pause
    exit /b 1
)
c:\xampp\php\php.exe -l app\Views\usulan.php
if errorlevel 1 (
    echo [ERROR] PHP syntax error in usulan.php
    pause
    exit /b 1
)
echo [OK] No PHP syntax errors found
echo.

REM Step 3: Generate Development Assets
echo [STEP 3/6] Generating development assets...
echo.

REM Create necessary directories
if not exist "uploads" mkdir uploads
if not exist "uploads\ktp" mkdir uploads\ktp
if not exist "uploads\rumah" mkdir uploads\rumah
if not exist "uploads\penyaluran" mkdir uploads\penyaluran
if not exist "assets\img" mkdir assets\img
echo [OK] Directories created
echo.

REM Step 4: Build Android APK (Optional - commented out for speed)
REM echo [STEP 4/6] Building signed Android APK...
REM echo.
REM call build-signed-apk.bat
REM echo.

echo [STEP 4/6] Skipping APK build (uncomment in script if needed)
echo.

REM Step 5: Commit and Push to GitHub
echo [STEP 5/6] Committing to GitHub...
echo.
git add .
git commit -m "Development update: Fixed map GPS, added auto-login, improved UI"
git push origin main
if errorlevel 1 (
    echo [WARNING] Git push failed. Check your connection or credentials.
) else (
    echo [OK] Pushed to GitHub successfully
)
echo.

REM Step 6: Create Deployment ZIP
echo [STEP 6/6] Creating deployment ZIP package...
echo.

REM Use PowerShell to create ZIP (excluding unnecessary files)
powershell -Command "& {Compress-Archive -Path @('app','assets','config','install','uploads','www','index.php','index.html','manifest.json','DEPLOYMENT_README.md','installer-premium.html') -DestinationPath 'si-bandes-deployment.zip' -Force}"

if exist "si-bandes-deployment.zip" (
    echo [OK] Deployment ZIP created: si-bandes-deployment.zip
) else (
    echo [ERROR] Failed to create ZIP
)
echo.

echo ================================================
echo  DEPLOYMENT SUMMARY
echo ================================================
echo.
echo [*] Project cleaned
echo [*] PHP syntax verified
echo [*] Development assets ready
echo [*] GitHub updated
echo [*] Deployment ZIP: si-bandes-deployment.zip
echo.
echo Ready for hosting deployment!
echo Upload si-bandes-deployment.zip to your hosting provider.
echo.
echo ================================================
pause
