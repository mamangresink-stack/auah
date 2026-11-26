@echo off
title Server Web SMK Bina Kusuma Nanga Pinoh (http://localhost:8080)
echo ======================================================================
echo   MENJALANKAN WEBSITE SMK BINA KUSUMA NANGA PINOH
echo   URL: http://localhost:8080
echo ======================================================================
echo.
start http://localhost:8080
"C:\xampp\php\php.exe" -S localhost:8080 -t "%~dp0"
pause
