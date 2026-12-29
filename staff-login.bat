@echo off
rem Opens a separate Chrome window as the Staff Windows account (qimy).
rem Run start-fim.bat first.
title Staff login
echo Type the Windows password for qimy, then press Enter.
echo The password will not show while you type.
runas /user:qimy "\"C:\Program Files\Google\Chrome\Application\chrome.exe\" --user-data-dir=C:\Users\Public\fim-chrome-qimy http://127.0.0.1:8000"
if errorlevel 1 pause
