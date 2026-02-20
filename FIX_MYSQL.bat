@echo off
title Fix MySQL Connection - QuizSys
color 0E

echo ========================================
echo    MySQL Connection Fix Tool
echo    QuizSys - Wolda University
echo ========================================
echo.

echo This tool will help you fix MySQL connection issues.
echo.
pause

echo.
echo [Step 1] Checking XAMPP installation...
echo.

if exist "C:\xampp\mysql\bin\mysqld.exe" (
    echo [OK] MySQL found at: C:\xampp\mysql\bin\mysqld.exe
) else (
    echo [ERROR] MySQL not found!
    echo Please install XAMPP from: https://www.apachefriends.org/
    pause
    exit
)

echo.
echo [Step 2] Stopping any running MySQL processes...
echo.

taskkill /F /IM mysqld.exe 2>nul
if %errorlevel% == 0 (
    echo [OK] Stopped existing MySQL processes
    timeout /t 3 /nobreak >nul
) else (
    echo [INFO] No MySQL processes were running
)

echo.
echo [Step 3] Checking for port conflicts...
echo.

netstat -ano | findstr :3307 >nul
if %errorlevel% == 0 (
    echo [WARNING] Port 3307 is in use!
    echo Another program might be using this port.
    echo.
    netstat -ano | findstr :3307
    echo.
    echo Do you want to kill the process using port 3307? (Y/N)
    set /p kill_process=
    if /i "%kill_process%"=="Y" (
        for /f "tokens=5" %%a in ('netstat -ano ^| findstr :3307') do (
            taskkill /F /PID %%a 2>nul
        )
        echo [OK] Killed processes using port 3307
        timeout /t 2 /nobreak >nul
    )
) else (
    echo [OK] Port 3307 is available
)

echo.
echo [Step 4] Starting XAMPP Control Panel...
echo.

start "" "C:\xampp\xampp-control.exe"
timeout /t 3 /nobreak >nul

echo.
echo ========================================
echo    IMPORTANT: Manual Steps Required
echo ========================================
echo.
echo In the XAMPP Control Panel window that just opened:
echo.
echo 1. Click the [START] button next to "MySQL"
echo 2. Wait until it shows "Running" in green
echo 3. Note the port number shown (usually 3306)
echo.
echo If MySQL fails to start:
echo    - Click [Logs] button to see error details
echo    - Try changing the port in Config -^> my.ini
echo    - Check if another MySQL service is running
echo.
pause

echo.
echo [Step 5] Testing MySQL connection...
echo.

timeout /t 2 /nobreak >nul

echo Opening connection test page in browser...
start "" "http://localhost/quiz_system/check_connection.php"

timeout /t 2 /nobreak >nul

echo.
echo ========================================
echo    Additional Help
echo ========================================
echo.
echo If MySQL still won't start, try these:
echo.
echo 1. Check MySQL error log:
echo    C:\xampp\mysql\data\mysql_error.log
echo.
echo 2. Reset MySQL data (WARNING: Deletes all databases):
echo    - Stop MySQL in XAMPP
echo    - Rename C:\xampp\mysql\data to data_old
echo    - Copy C:\xampp\mysql\backup to C:\xampp\mysql\data
echo    - Start MySQL again
echo.
echo 3. Reinstall XAMPP:
echo    - Download from: https://www.apachefriends.org/
echo    - Install to C:\xampp
echo.
echo 4. Check Windows Services:
echo    - Press Win+R, type: services.msc
echo    - Look for "MySQL" service
echo    - Stop it if running
echo    - Try starting XAMPP MySQL again
echo.
echo ========================================
echo.
echo Press any key to exit...
pause >nul
