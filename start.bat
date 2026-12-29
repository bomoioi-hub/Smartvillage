@echo off
rem Menyalakan penjadwal dan layanan AI. Logikanya ada di scripts\kelola.php.
setlocal
chcp 65001 >nul
title Smart Village AI - start
cd /d "%~dp0"
set "PHP=%PHP_BIN%"
if not defined PHP if exist "%~dp0..\..\php\php.exe" set "PHP=%~dp0..\..\php\php.exe"
if not defined PHP if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"
if not defined PHP for %%i in (php.exe) do set "PHP=%%~$PATH:i"
if not defined PHP (
  echo PHP tidak ditemukan. Pasang XAMPP, atau isi variabel PHP_BIN dengan lokasi php.exe.
  pause
  exit /b 1
)
"%PHP%" "%~dp0scripts\kelola.php" start
set "KODE=%ERRORLEVEL%"
echo.
if not defined SV_TANPA_JEDA pause
exit /b %KODE%
