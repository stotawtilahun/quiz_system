@echo off
title QuizSys - XAMPP Quick Start
color 0A

echo ========================================
echo    QuizSys - Wolda University
echo    XAMPP Quick Start Script
echo ========================================
echo.

echo [1/4] Checking XAMPP installation...
if exist "C:\xampp\xampp-control.exe" (
    echo [OK] XAMPP found at C:\xampp\
) else (
    echo [ERROR] XAMPP not found at C:\xampp\
    echo Please install XAMPP or update the path in this script.
    pause
    exit
)

echo.
echo [2/4] Starting XAMPP Control Panel...
start "" "C:\xampp\xampp-control.exe"
timeout /t 3 /nobreak >nul

echo.
echo [3/4] Waiting for services to start...
echo Please start Apache and MySQL in XAMPP Control Panel
echo (Click the START buttons next to Apache and MySQL)
echo.
pause

echo.
echo [4/4] Opening application in browser...
timeout /t 2 /nobreak >nul

echo.
echo ========================================
echo    Opening QuizSys Setup...
echo ========================================
echo.
echo If this is your first time, the setup page will open.
echo Otherwise, the login page will open.
echo.

REM Try to open setup page first
start "" "http://localhost:3037/quiz_system/setup_database.php"

timeout /t 3 /nobreak >nul

echo.
echo ========================================
echo    Quick Access Links:
echo ========================================
echo.
echo Setup Page:
echo http://localhost:3037/quiz_system/setup_database.php
echo.
echo Login Page:
echo http://localhost:3037/quiz_system/auth/login.php
echo.
echo Main Application:
echo http://localhost:3037/quiz_system/index1.php
echo.
echo phpMyAdmin:
echo http://localhost:3037/phpmyadmin
echo.
echo ========================================
echo    Default Login Credentials:
echo ========================================
echo.
echo Admin:   admin@wolda.edu / admin123
echo Teacher: teacher@wolda.edu / admin123
echo Student: student@wolda.edu / admin123
echo.
echo ========================================
echo.
echo Press any key to exit...
pause >nul
