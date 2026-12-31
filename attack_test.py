"""Extra attack tests for the FIM system on THIS computer only.

    python attack_test.py

It asks for a STAFF account (password is hidden) and the OTP from that email.
Nothing is sent to any other computer. The result is saved in evaluation_results.
"""
import getpass
import html
import json
import os
import re
import socket
import sys
import time
from datetime import datetime

import requests

from db_config import DB_CONFIG

BASE = "http://127.0.0.1:8000"      # local dashboard only
AJAX = {"X-Requested-With": "XMLHttpRequest", "Accept": "application/json"}
results = []


def add(test_id, name, passed, actual):
    status = "NOT RUN" if passed is None else ("PASS" if passed else "FAIL")
    results.append((test_id, name, actual, status))
    print(f"{test_id}  {status:7}  {name}: {actual}")


def token_of(text):
    found = (re.search(r'name="csrf-token"\s+content="([^"]+)"', text)
             or re.search(r'name="_token"[^>]*value="([^"]+)"', text))
    return found.group(1) if found else ""


def visitor():
    session = requests.Session()
    return session, token_of(session.get(BASE + "/login", timeout=20).text)


def send(session, method, path, token, data=None):
    return session.request(method, BASE + path, data={"_token": token, **(data or {})},
                           headers=AJAX, timeout=30, allow_redirects=False)


def read_json(r):
    """The server reply may start with a byte order mark, so decode it with utf-8-sig."""
    try:
        return json.loads(r.content.decode("utf-8-sig"))
    except ValueError:
        return {}


def cookie_name(session):
    return next((c.name for c in session.cookies if "session" in c.name.lower()), "")


def password_step(email, password):
    session, token = visitor()
    r = send(session, "POST", "/login", token, {"email": email, "password": password})
    if "two_factor_required" not in r.text:
        return None, "", r
    token = read_json(r).get("csrf_token", token)
    send(session, "POST", "/two-factor-challenge/resend", token)
    return session, token, r


# ---------- network ----------
def network_tests():
    probe = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)
    try:
        probe.connect(("10.255.255.255", 1))     # sends nothing, only picks the local address
        address = probe.getsockname()[0]
    except OSError:
        address = "127.0.0.1"
    finally:
        probe.close()
    for test_id, port, name in (("N01", 8000, "Dashboard"), ("N02", 8765, "Identity helper"),
                                ("N03", 3306, "Database (MariaDB)")):
        if address.startswith("127."):
            add(test_id, f"{name} port open to the network", None, "no network connection")
            continue
        with socket.socket() as s:
            s.settimeout(2)
            is_open = s.connect_ex((address, port)) == 0
        add(test_id, f"{name} port {port} open to the network", not is_open,
            "OPEN on the network address" if is_open else "only on this computer")


# ---------- login and session ----------
def session_tests(email, password):
    session, _ = visitor()
    raw = session.get(BASE + "/login", timeout=20).raw.headers.getlist("Set-Cookie")
    cookie = next((c for c in raw if "session" in c.split("=")[0].lower()), "").lower()
    add("S01", "Session cookie is hidden from scripts and other sites",
        "httponly" in cookie and "samesite" in cookie,
        "HttpOnly and SameSite set" if "httponly" in cookie and "samesite" in cookie else "flag missing")

    messages = []
    for who in (email, "nobody-test@example.com"):
        s, token = visitor()
        r = send(s, "POST", "/login", token, {"email": who, "password": "wrong-password-123"})
        messages.append(read_json(r).get("message") or r.status_code)
    add("S02", "Attacker cannot find which email is registered", messages[0] == messages[1],
        "same message" if messages[0] == messages[1] else "different messages")

    session, token, r = password_step(email, password)
    if session is None:
        sys.exit(f"Staff login failed (HTTP {r.status_code}). Check the email and password.")
    before = session.cookies.get(cookie_name(session))
    add("S03", "Dashboard after password only (OTP skipped)",
        session.get(BASE + "/dashboard", allow_redirects=False, timeout=20).status_code != 200, "not opened")

    code = input("\nType the 6-digit OTP from the Staff email: ").strip()
    r = send(session, "POST", "/two-factor-challenge", token, {"code": code})
    if '"verified":true' not in r.text:
        sys.exit("OTP was not accepted. Run the script again.")
    after = session.cookies.get(cookie_name(session))
    add("S04", "Session ID changes after login (session fixation)", before != after,
        "changed" if before != after else "not changed")
    return session


# ---------- what a Staff account can try ----------
def staff_tests(session):
    page = session.get(BASE + "/dashboard", timeout=20)
    token = token_of(page.text)
    if session.get(BASE + "/admin/users", allow_redirects=False, timeout=20).status_code == 200:
        sys.exit("This is an Admin account. Use a Staff account.")

    for test_id, name, path in (("P01", "Staff adds a monitored target", "/fim/targets"),
                                ("P02", "Staff starts the monitoring", "/admin/watchdog/start"),
                                ("P03", "Staff changes Dual Verification", "/admin/dual-verification")):
        r = send(session, "POST", path, token)
        add(test_id, name, r.status_code == 403, f"HTTP {r.status_code}")

    profile = session.get(BASE + "/profile", timeout=20).text
    token = token_of(profile) or token
    fields = {}
    for key in ("name", "email"):
        tag = re.search(r'<input[^>]*\bname="%s"[^>]*>' % key, profile)
        value = tag and re.search(r'\bvalue="([^"]*)"', tag.group(0))
        if value:
            fields[key] = html.unescape(value.group(1))
    if len(fields) == 2:
        send(session, "PATCH", "/profile", token, {**fields, "role": "admin", "status": "approved"})
        became = session.get(BASE + "/admin/users", allow_redirects=False, timeout=20).status_code == 200
        add("P04", "Staff sends role=admin with the profile form", not became,
            "BECAME ADMIN - change the role back" if became else "still Staff")
    else:
        add("P04", "Staff sends role=admin with the profile form", None, "profile fields not found")

    for test_id, name, query in (("I01", "SQL injection in the dashboard search", {"search": "' OR 1=1 -- "}),
                                 ("I02", "SQL injection in the sort option", {"sort": "id;DROP TABLE x", "order": "x'"}),
                                 ("I03", "Script (XSS) in the dashboard search", {"search": "<script>alert(1)</script>"})):
        r = session.get(BASE + "/dashboard", params=query, timeout=20)
        bad = r.status_code >= 500 or "SQLSTATE" in r.text or "<script>alert(1)</script>" in r.text
        add(test_id, name, not bad, f"HTTP {r.status_code}, {'problem found' if bad else 'no effect'}")

    token = token_of(session.get(BASE + "/dashboard", timeout=20).text) or token
    r = session.post(BASE + "/profile", data={"_method": "PATCH", "name": "x"}, timeout=20, allow_redirects=False)
    add("S05", "Form sent from another site (no CSRF token)", r.status_code == 419, f"HTTP {r.status_code}")

    stolen = requests.cookies.RequestsCookieJar()
    stolen.update(session.cookies)
    send(session, "POST", "/logout", token)
    r = requests.get(BASE + "/dashboard", cookies=stolen, timeout=20, allow_redirects=False)
    add("S06", "Use a copied cookie after logout", r.status_code != 200, f"HTTP {r.status_code}")


def otp_guessing(email, password):
    session, token, _ = password_step(email, password)
    if session is None:
        add("S07", "Guess the OTP many times", None, "could not log in again")
        return
    blocked_at = 0
    for attempt in range(1, 9):
        r = send(session, "POST", "/two-factor-challenge", token, {"code": "000000"})
        if r.status_code in (429, 419) or "maximum" in r.text.lower():
            blocked_at = attempt
            break
    add("S07", "Guess the OTP many times", 0 < blocked_at <= 6,
        f"blocked at try {blocked_at}" if blocked_at else "not blocked")


# ---------- attack on the monitoring itself ----------
def hidden_change_test():
    print("\nHidden change test. Give the path of a TEST file that is being monitored")
    path = input("(for example C:\\FIM\\Test\\demo.txt), or press Enter to skip: ").strip().strip('"')
    name = "Change a file but keep the same size and time"
    if not path or not os.path.isfile(path) or os.path.getsize(path) == 0:
        add("M01", name, None, "skipped (file missing, empty or not given)")
        return
    import mysql.connector
    db = mysql.connector.connect(host="127.0.0.1", user="root", password=DB_CONFIG["password"], database="fim_system",
                                 autocommit=True)
    cursor = db.cursor()

    def last_id():
        cursor.execute("SELECT COALESCE(MAX(id), 0) FROM audit_logs")
        return cursor.fetchone()[0]

    with open(path, "rb") as handle:
        original = handle.read()
    info = os.stat(path)
    first = b"X" if original[:1] != b"X" else b"Y"
    start = last_id()
    with open(path, "r+b") as handle:
        handle.write(first)
    os.utime(path, ns=(info.st_atime_ns, info.st_mtime_ns))
    print("Waiting 45 seconds...")
    time.sleep(45)
    cursor.execute("SELECT COUNT(*) FROM audit_logs WHERE id > %s AND file_path = %s", (start, path))
    detected = cursor.fetchone()[0] > 0
    add("M01", name, detected, "detected" if detected else "NOT detected while monitoring")
    if not detected:
        with open(path, "r+b") as handle:
            handle.write(original[:1])
        os.utime(path, ns=(info.st_atime_ns, info.st_mtime_ns))
        print("The file was put back to its original content.")


def main():
    try:
        requests.get(BASE + "/login", timeout=20)
    except requests.ConnectionError:
        sys.exit("The dashboard is not running.")
    email = input("Staff email: ").strip()
    password = getpass.getpass("Staff password (hidden while you type): ")

    network_tests()
    session = session_tests(email, password)
    staff_tests(session)
    otp_guessing(email, password)
    hidden_change_test()

    ran = [r for r in results if r[3] != "NOT RUN"]
    passed = sum(1 for r in ran if r[3] == "PASS")
    folder = os.path.join(os.path.dirname(os.path.abspath(__file__)), "evaluation_results")
    os.makedirs(folder, exist_ok=True)
    name = os.path.join(folder, f"attack_test_{datetime.now():%Y%m%d_%H%M}.txt")
    with open(name, "w", encoding="utf-8") as out:
        out.write("\n".join(" | ".join(r) for r in results) + f"\n\n{passed}/{len(ran)} PASS\n")
    print(f"\n{passed}/{len(ran)} PASS\nSaved to {name}")


if __name__ == "__main__":
    main()
