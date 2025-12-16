@echo off
set PHP_BIN=c:\xampp\php\php.exe

echo "--- PHP Version ---" > test_run_report.txt
"%PHP_BIN%" -v >> test_run_report.txt 2>&1

echo. >> test_run_report.txt
echo "--- Syntax Check (Lint) ---" >> test_run_report.txt
for /r %%f in (*.php) do (
    "%PHP_BIN%" -l "%%f" >> test_run_report.txt 2>&1
)

echo. >> test_run_report.txt
echo "--- PHPUnit Tests ---" >> test_run_report.txt
if exist "vendor\bin\phpunit" (
    "%PHP_BIN%" "vendor\bin\phpunit" >> test_run_report.txt 2>&1
) else (
    echo "PHPUnit binary not found in vendor\bin\phpunit" >> test_run_report.txt
)

echo "--- Done ---" >> test_run_report.txt
