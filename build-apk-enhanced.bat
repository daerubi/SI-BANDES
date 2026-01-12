@echo off
echo ========================================
echo  SiBansos Desa Plus - APK Builder
echo  Signed Release Build
echo ========================================
echo.

REM Check if Android SDK is available
where gradlew >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Gradle not found in PATH
    echo Please ensure Android Studio and Gradle are installed
    pause
    exit /b 1
)

echo [1/6] Cleaning previous builds...
cd android
call gradlew clean
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Clean failed
    cd ..
    pause
    exit /b 1
)

echo.
echo [2/6] Syncing Capacitor...
cd ..
call npx cap sync android
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Capacitor sync failed
    pause
    exit /b 1
)

echo.
echo [3/6] Copying web assets...
call npx cap copy android
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Asset copy failed
    pause
    exit /b 1
)

echo.
echo [4/6] Building signed release APK...
cd android
call gradlew assembleRelease
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Build failed
    cd ..
    pause
    exit /b 1
)

echo.
echo [5/6] Verifying APK signature...
cd app\build\outputs\apk\release
if exist app-release.apk (
    echo APK found: app-release.apk
    jarsigner -verify -verbose -certs app-release.apk
) else (
    echo ERROR: APK not found
    cd ..\..\..\..\..\..
    pause
    exit /b 1
)

echo.
echo [6/6] Copying APK to downloads folder...
cd ..\..\..\..\..\..
if not exist downloads mkdir downloads
copy android\app\build\outputs\apk\release\app-release.apk downloads\sibandes-plus-v1.0.apk
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Failed to copy APK
    pause
    exit /b 1
)

echo.
echo ========================================
echo  BUILD SUCCESSFUL!
echo ========================================
echo.
echo APK Location: downloads\sibandes-plus-v1.0.apk
echo.
echo APK Details:
echo - Package: com.sibandes.plus
echo - Version: 1.0
echo - Signed: Yes (sibandes-release.keystore)
echo - Ready for installation
echo.
echo To install on device:
echo 1. Enable "Unknown Sources" in Android settings
echo 2. Transfer APK to device
echo 3. Open and install
echo.
echo Google Play Protect:
echo - APK is self-signed
echo - Users may see warning
echo - Click "Install Anyway" to proceed
echo.
pause
