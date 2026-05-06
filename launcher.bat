@echo off
:start
echo Starting FIM Monitor...
python c:\your_path\fim_monitor.py
echo Monitor crashed or stopped. Restarting in 5 seconds...
timeout /t 5
goto start