"""
FIM identity helper. Run in an Administrator PowerShell and leave it open.

1. Answers, on this computer only:
   "Which Windows account owns the browser connection from port N to the dashboard?"
2. Turns on Windows auditing for the monitored targets and records who touched
   them (see win_audit.py).
No command is ever taken from a request.
"""
import csv
import ctypes
import hashlib
import hmac
import io
import json
import os
import subprocess
import sys
import threading
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from urllib.parse import parse_qs, urlparse

import win_audit

HELPER_PORT = 8765
DASHBOARD_PORT = 8000
SYSTEM32 = os.path.join(os.environ.get("SystemRoot", r"C:\Windows"), "System32")
ENV_FILE = os.path.join(os.path.dirname(os.path.abspath(__file__)), ".env")


def app_key():
    with open(ENV_FILE, encoding="utf-8-sig") as handle:
        for line in handle:
            if line.startswith("APP_KEY="):
                return line.split("=", 1)[1].strip().strip('"')
    return ""


def pid_from_netstat(output, client_port):
    """Return the process id of the browser side of the connection, or None."""
    for line in output.splitlines():
        parts = line.split()
        if len(parts) >= 5 and parts[0] == "TCP":
            local, remote, pid = parts[1], parts[2], parts[-1]
            if (local.rsplit(":", 1)[-1] == str(client_port)
                    and remote.rsplit(":", 1)[-1] == str(DASHBOARD_PORT)
                    and pid.isdigit() and pid != "0"):
                return int(pid)
    return None


def account_from_tasklist(output):
    """Column 7 of 'tasklist /v /fo csv' is DOMAIN\\user."""
    for row in csv.reader(io.StringIO(output)):
        if len(row) >= 7 and "\\" in row[6]:
            return row[6].split("\\", 1)[1].strip().lower()
    return ""


def run(program, *arguments):
    return subprocess.run(
        [os.path.join(SYSTEM32, program), *arguments],
        capture_output=True, text=True, errors="replace", timeout=8,
    ).stdout


def owner_of(client_port):
    pid = pid_from_netstat(run("netstat.exe", "-ano", "-p", "TCP"), client_port)
    if pid is None:
        return ""
    return account_from_tasklist(run("tasklist.exe", "/v", "/fo", "csv", "/nh", "/fi", f"PID eq {pid}"))


class Handler(BaseHTTPRequestHandler):
    def do_GET(self):
        url = urlparse(self.path)
        query = parse_qs(url.query)
        port = query.get("port", [""])[0]
        nonce = query.get("nonce", [""])[0]

        if url.path != "/owner" or not port.isdigit() or not nonce.isalnum() or len(nonce) > 64:
            self.send_error(404)
            return

        try:
            account = owner_of(int(port))
        except (OSError, subprocess.SubprocessError) as error:
            print(f"Lookup failed: {error}")
            account = ""

        message = f"{nonce}|{int(port)}|{account}".encode()
        signature = hmac.new(app_key().encode(), message, hashlib.sha256).hexdigest()
        body = json.dumps({"account": account, "signature": signature}).encode()

        self.send_response(200)
        self.send_header("Content-Type", "application/json")
        self.send_header("Content-Length", str(len(body)))
        self.end_headers()
        self.wfile.write(body)
        print(f"port {port} -> {account or 'unknown'}")

    def log_message(self, *arguments):
        pass


def main():
    if os.name != "nt" or not ctypes.windll.shell32.IsUserAnAdmin():
        sys.exit("Run this helper in an Administrator PowerShell.")
    if not app_key():
        sys.exit("APP_KEY was not found in .env")
    print(f"FIM identity helper listening on 127.0.0.1:{HELPER_PORT} (Ctrl+C to stop)")
    threading.Thread(target=win_audit.run_forever, daemon=True).start()
    try:
        ThreadingHTTPServer(("127.0.0.1", HELPER_PORT), Handler).serve_forever()
    except KeyboardInterrupt:
        print("Stopped.")


if __name__ == "__main__":
    main()