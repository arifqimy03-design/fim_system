"""Access and attack tests for the FIM dashboard on THIS computer only.

Run with the dashboard open (php artisan serve):
    python web_test.py
No password or token is needed. The result is saved in evaluation_results.
"""
import os
import re
import sys
from datetime import datetime

import requests

BASE = "http://127.0.0.1:8000"      # local dashboard only
AJAX = {"X-Requested-With": "XMLHttpRequest", "Accept": "application/json"}
results = []


def add(test_id, name, expected, actual, passed):
    results.append((test_id, name, expected, actual, "PASS" if passed else "FAIL"))
    print(f"{test_id}  {'PASS' if passed else 'FAIL'}  {name}: {actual}")


def get(path, session=None, **kwargs):
    kwargs.setdefault("allow_redirects", False)
    return (session or requests).get(BASE + path, timeout=20, **kwargs)


def login_page():
    """A new visitor with the CSRF token of the login page."""
    session = requests.Session()
    page = session.get(BASE + "/login", timeout=20)
    found = (re.search(r'name="_token"[^>]*value="([^"]+)"', page.text)
             or re.search(r'name="csrf-token"\s+content="([^"]+)"', page.text))
    if not found:
        sys.exit("No CSRF token found on the login page. Send this message to check the script.")
    return session, found.group(1)


def post_login(session, token, email, password):
    return session.post(BASE + "/login", data={"_token": token, "email": email, "password": password},
                        headers=AJAX, timeout=20, allow_redirects=False)


def signed_in(session):
    return get("/dashboard", session).status_code == 200


def main():
    try:
        get("/login")
    except requests.ConnectionError:
        sys.exit("The dashboard is not running. Start it with: php artisan serve")

    for test_id, path in (("W01", "/dashboard"), ("W02", "/analytics"),
                          ("W03", "/fim/targets"), ("W04", "/admin/users")):
        r = get(path)
        where = r.headers.get("Location", "")
        add(test_id, f"Open {path} without login", "Sent to login page",
            f"HTTP {r.status_code} {'to /login' if '/login' in where else where}",
            r.status_code in (301, 302) and "/login" in where)

    r = requests.post(BASE + "/login", data={"email": "a@b.com", "password": "x"},
                      timeout=20, allow_redirects=False)
    add("W05", "Login form sent without CSRF token", "Rejected (HTTP 419)",
        f"HTTP {r.status_code}", r.status_code == 419)

    for test_id, email, password in (("W06", "' OR '1'='1", "' OR '1'='1"),
                                     ("W07", "admin@test.com", "' OR '1'='1' -- ")):
        session, token = login_page()
        r = post_login(session, token, email, password)
        inside = signed_in(session) or "two_factor_required" in r.text
        add(test_id, "SQL injection in the " + ("email box" if test_id == "W06" else "password box"),
            "Login refused", f"HTTP {r.status_code}, {'ACCEPTED' if inside else 'refused'}",
            not inside and r.status_code in (401, 422, 429))

    session, token = login_page()
    attack = "<script>alert(1)</script>"
    r = post_login(session, token, attack, "x")
    page = session.get(BASE + "/login", timeout=20).text
    add("W08", "Script (XSS) in the email box", "Script not returned as code",
        f"HTTP {r.status_code}, {'script found in page' if attack in page else 'not found in page'}",
        attack not in page)

    session, token = login_page()
    blocked_at = 0
    for attempt in range(1, 11):
        r = post_login(session, token, "nobody@test.com", "wrong-password")
        if r.status_code == 429 or "too many" in r.text.lower() or "seconds" in r.text.lower():
            blocked_at = attempt
            break
    add("W09", "Many wrong passwords (brute force)", "Blocked within 10 tries",
        f"blocked at try {blocked_at}" if blocked_at else "not blocked after 10 tries", blocked_at > 0)

    session, token = login_page()
    r = session.post(BASE + "/two-factor-challenge", data={"_token": token, "code": "123456"},
                     headers=AJAX, timeout=20, allow_redirects=False)
    add("W10", "Send OTP code without entering password", "Rejected",
        f"HTTP {r.status_code}", r.status_code in (401, 403, 419, 422) and not signed_in(session))

    exposed = [p for p in ("/.env", "/.git/config", "/storage/logs/laravel.log", "/composer.json")
               if get(p).status_code == 200]
    add("W11", "Open secret files through the browser", "Not available",
        "opened: " + ", ".join(exposed) if exposed else "none opened", not exposed)

    r = get("/two-factor-challenge", headers={"Accept": "text/html"})
    leak = any(word in r.text for word in ("Stack trace", "vendor\\laravel", "vendor/laravel", "Ignition"))
    add("W12", "Cause an error page", "No internal details shown",
        f"HTTP {r.status_code}, {'internal details shown' if leak else 'no details'}", not leak)

    headers = get("/login").headers
    missing = [h for h in ("X-Frame-Options", "X-Content-Type-Options") if h not in headers]
    add("W13", "Security headers on the login page", "Headers present",
        "missing: " + ", ".join(missing) if missing else "present", not missing)

    passed = sum(1 for row in results if row[4] == "PASS")
    folder = os.path.join(os.path.dirname(os.path.abspath(__file__)), "evaluation_results")
    os.makedirs(folder, exist_ok=True)
    name = os.path.join(folder, f"web_test_{datetime.now():%Y%m%d_%H%M}.txt")
    with open(name, "w", encoding="utf-8") as out:
        out.write("\n".join(" | ".join(row) for row in results) + f"\n\n{passed}/{len(results)} PASS\n")
    print(f"\n{passed}/{len(results)} PASS\nSaved to {name}")


if __name__ == "__main__":
    main()
