@echo off
echo ======================================================================
echo   DEPLOY WEBSITE SMK BINA KUSUMA NANGA PINOH KE XAMPP HTDOCS
echo ======================================================================
set SRC=%~dp0
set DEST=C:\xampp\htdocs\smk-binakusuma

echo Menyalin file proyek ke %DEST% ...
xcopy "%SRC%*" "%DEST%\" /E /I /Y /Q

echo.
echo [SUKSES] Proyek berhasil disalin ke C:\xampp\htdocs\smk-binakusuma
echo.
echo Langkah Menjalankan:
echo 1. Buka XAMPP Control Panel, klik START pada Apache dan MySQL.
echo 2. Buka browser dan akses: http://localhost/smk-binakusuma/
echo    (Database db_smk_binakusuma akan otomatis dibuat dan diisi pada saat pertama kali dibuka!)
echo.
pause
