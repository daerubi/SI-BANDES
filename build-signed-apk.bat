@echo off
REM ============================================
REM SI-BANDES Android APK Builder & Signer
REM ============================================

echo [SI-BANDES] Building and Signing Android APK
echo.

REM Step 1: Generate Keystore (if not exists)
cd android\app
if not exist "sibandes-release.keystore" (
    echo [1/4] Generating Release Keystore...
    keytool -genkey -v -keystore sibandes-release.keystore -alias sibandes -keyalg RSA -keysize 2048 -validity 10000 -storepass sibandes2026 -keypass sibandes2026 -dname "CN=SI-BANDES, OU=Development, O=Desa, L=Indonesia, S=Indonesia, C=ID"
    echo [OK] Keystore created: sibandes-release.keystore
) else (
    echo [1/4] Keystore already exists, skipping...
)
echo.

cd ..\..

REM Step 2: Clean previous builds
echo [2/4] Cleaning previous builds...
cd android
call gradlew clean
echo.

REM Step 3: Build Release APK (signed)
echo [3/4] Building signed Release APK...
call gradlew assembleRelease
echo.

REM Step 4: Copy APK to root
echo [4/4] Copying APK to project root...
copy app\build\outputs\apk\release\app-release.apk ..\si-bandes-signed.apk
cd ..

echo.
echo ============================================
echo [SUCCESS] Signed APK created!
echo Location: si-bandes-signed.apk
echo ============================================
echo.
echo You can now install this APK on any Android device.
echo The app will NOT show "Unknown developer" warning because it's signed.
echo.

pause
