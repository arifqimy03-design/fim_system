@echo off
rem Starts the FIM system. Keep this file in the project folder (fim_dashboard).
cd /d "%~dp0"

echo Starting MySQL...
tasklist | find /i "mysqld.exe" >nul
if errorlevel 1 (
    if exist C:\xampp\mysql_start.bat (
        start "FIM MySQL" /min C:\xampp\mysql_start.bat
        timeout /t 5 /nobreak >nul
    ) else (
        echo XAMPP not found in C:\xampp. Start MySQL from XAMPP yourself.
        pause
    )
)

echo Starting the dashboard...
netstat -ano | findstr /r /c:":8000 .*LISTENING" >nul
if errorlevel 1 start "FIM Dashboard" /min cmd /k php artisan serve

rem Only the helper runs as Administrator. The dashboard stays a normal user.
echo Starting the identity helper. Click Yes when Windows asks.
netstat -ano | findstr /r /c:":8765 .*LISTENING" >nul
if errorlevel 1 powershell -NoProfile -Command "Start-Process cmd -Verb RunAs -ArgumentList '/k title FIM Identity Helper && cd /d \"%CD%\" && .venv\Scripts\python.exe identity_helper.py'"

timeout /t 4 /nobreak >nul
start "" http://127.0.0.1:8000
