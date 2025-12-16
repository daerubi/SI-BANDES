@echo off
echo ========================================
echo   CMS BANSOS DESA - DEPLOYMENT
echo ========================================
echo.

REM Run PowerShell script
powershell -ExecutionPolicy Bypass -File "%~dp0deploy.ps1"

pause
