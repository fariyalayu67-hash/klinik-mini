@echo off
REM Klinik Mini - Quick Access Opener
REM Automatically opens the quick access panel in browser

echo.
echo ====================================
echo   KLINIK MINI - QUICK ACCESS PANEL
echo ====================================
echo.

setlocal enabledelayedexpansion

REM Get the script directory
set "SCRIPT_DIR=%~dp0"
set "QUICK_ACCESS_FILE=%SCRIPT_DIR%quick-access.html"

REM Check if file exists
if not exist "!QUICK_ACCESS_FILE!" (
    echo [ERROR] File not found: !QUICK_ACCESS_FILE!
    echo.
    pause
    exit /b 1
)

REM Convert path to file URL
set "FILE_URL=file:///%QUICK_ACCESS_FILE:\=/%"

echo [INFO] Opening quick access panel...
echo [FILE] !QUICK_ACCESS_FILE!
echo.

REM Try to open with default browser
start "" "!QUICK_ACCESS_FILE!"

echo.
echo [SUCCESS] Quick access panel opened!
echo [INFO] If browser doesn't open, manually open: !QUICK_ACCESS_FILE!
echo.
echo [REMINDER] Make sure PHP server is running:
echo            php artisan serve
echo.
pause
