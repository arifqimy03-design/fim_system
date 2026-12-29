
Set WshShell = CreateObject("WScript.Shell")

WshShell.CurrentDirectory = "C:\Users\arifq\fim_dashboard"

WshShell.Run """C:\Users\arifq\fim_dashboard\.venv\Scripts\python.exe"" ""C:\Users\arifq\fim_dashboard\fim_supervisor.py""", 0, False
