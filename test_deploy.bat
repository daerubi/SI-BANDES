@echo off
set PHP_BIN=c:\xampp\php\php.exe

echo Running Integrity Checks...
if exist "%PHP_BIN%" (
    "%PHP_BIN%" -v
    echo Checking Syntax...
    "%PHP_BIN%" -l index.php
) else (
    echo PHP not found at %PHP_BIN%, skipping syntax check.
)

if exist "web\assets\js\mobile.bundle.js" (
    echo [OK] Mobile Bundle exists.
) else (
    echo [FAIL] Mobile Bundle missing.
)

if exist "config\database.php" (
    echo [INFO] config\database.php exists (System might be already installed locally).
) else (
    echo [INFO] config\database.php not found (Clean install ready).
)

echo Checks Done.
