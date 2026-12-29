"""
Dual identity verification: Windows audit record + dashboard session.

Two separate answers:
  identity       Verified / Identity Mismatch / Unverified / Pending Review
  authorization  Authorized / Unauthorized
Identity never gives permission by itself.
"""
import json
import ntpath
import os
import time
from datetime import datetime, timedelta

VERIFIED = "Verified"
MISMATCH = "Identity Mismatch"
UNVERIFIED = "Unverified"
PENDING = "Pending Review"

SESSION_ALIVE_SECONDS = 150   # same limit as the dashboard (hidden tabs ping once a minute)
LOOK_BACK_SECONDS = 30        # how old a Windows record may be for this change
WAIT_SECONDS = 10             # how long to wait for the helper to save the record

_last_used = {}     # path -> time of the records already used
_self_writes = []   # (path, start, end) of writes made by the monitor itself


def enabled(cursor):
    cursor.execute("SELECT setting_value FROM system_settings WHERE setting_key = 'dual_verification' LIMIT 1")
    row = cursor.fetchone()
    return bool(row) and str(row[0]).strip().lower() == "on"


def audit_problem(cursor):
    """Why Windows auditing cannot be trusted right now, or "" when it is healthy."""
    cursor.execute("SELECT setting_value FROM system_settings WHERE setting_key = 'audit_health' LIMIT 1")
    row = cursor.fetchone()
    try:
        data = json.loads(row[0])
        if time.time() - data["at"] > 30:
            return "The identity helper is not running."
        return "" if data["ok"] else str(data["problem"])
    except (TypeError, ValueError, KeyError):
        return "The identity helper has never reported."


def _norm(path):
    return ntpath.normcase(ntpath.normpath(path))


def note_self_write(path, start):
    """The monitor restored or removed this path: ignore its own Windows records."""
    now = datetime.now()
    _self_writes.append((_norm(path), start, now))
    _self_writes.append((_norm(ntpath.dirname(path)), start, now))
    del _self_writes[:-400]


def _own_account():
    """Ask Windows itself: a process started by the web server may have no USERNAME variable."""
    if os.name == "nt":
        import ctypes
        name, size = ctypes.create_unicode_buffer(257), ctypes.c_ulong(257)
        if ctypes.windll.advapi32.GetUserNameW(name, ctypes.byref(size)):
            return name.value.lower()
    return os.environ.get("USERNAME", "").lower()


def _is_own_write(path, account, program, when):
    if account != _own_account():
        return False
    if not ntpath.basename(program or "").lower().startswith("python"):
        return False
    slack = timedelta(seconds=1)
    return any(path == done and start - slack <= when <= end + slack
               for done, start, end in _self_writes)


def _records(cursor, path, since):
    cursor.execute("SELECT windows_account, logon_id, process_name, event_time FROM windows_events "
                   "WHERE object_name = %s AND event_time > %s ORDER BY event_time", (path, since))
    return [{"account": account.lower(), "logon_id": logon, "process": program, "time": when}
            for account, logon, program, when in cursor.fetchall()
            if not _is_own_write(_norm(path), account.lower(), program, when)]


def _find_records(cursor, db, path, action):
    since = datetime.now() - timedelta(seconds=LOOK_BACK_SECONDS)
    since = max(since, _last_used.get(_norm(path), since))
    paths = [path]
    if action != "EDIT":          # create, delete, rename, move may only be recorded on the folder
        paths.append(ntpath.dirname(path))
    deadline = time.time() + WAIT_SECONDS
    while True:
        for candidate in paths:
            db.commit()           # start a fresh read so new rows are visible
            if _records(cursor, candidate, since):
                time.sleep(1)     # let related records arrive
                db.commit()
                found = _records(cursor, candidate, since)
                _last_used[_norm(path)] = found[-1]["time"]
                return found
        if time.time() >= deadline:
            return []
        time.sleep(0.5)


def decide_identity(records, mapped_user, sessions):
    """
    records      Windows audit records for this change
    mapped_user  {"id", "name", "role", "status"} mapped to the Windows account, or None
    sessions     active dashboard sessions opened from that Windows account
    """
    result = {"identity": PENDING, "windows_account": None, "logon_id": None, "process": None,
              "user_id": None, "user": None, "role": None, "session_id": None, "reason": ""}

    accounts = sorted({record["account"] for record in records})
    if not accounts:
        result["reason"] = "No Windows audit record was found for this change."
        return result
    if len(accounts) > 1:
        result["windows_account"] = ", ".join(accounts)[:100]
        result["reason"] = "More than one Windows account touched this item."
        return result

    latest = records[-1]
    result.update(windows_account=accounts[0], logon_id=latest["logon_id"], process=latest["process"])

    own = [s for s in sessions if mapped_user and s["user_id"] == mapped_user["id"]]
    chosen = own[0] if own else (sessions[0] if sessions else None)
    if chosen:
        result.update(user_id=chosen["user_id"], user=chosen["name"], role=chosen["role"],
                      session_id=chosen["session_id"])

    if not mapped_user:
        result.update(identity=UNVERIFIED, reason="This Windows account is not mapped to any FIM user.")
    elif own and mapped_user["status"] == "approved":
        result.update(identity=VERIFIED, reason="Windows account and dashboard session match.")
    elif sessions:
        result.update(identity=MISMATCH,
                      reason="The dashboard login from this Windows account belongs to a different user.")
    else:
        result.update(identity=UNVERIFIED, reason="No active dashboard session from this Windows account.")
    return result


def verify(db, cursor, path, action):
    records = _find_records(cursor, db, path, action)
    accounts = {record["account"] for record in records}
    mapped, sessions = None, []
    if len(accounts) == 1:
        account = next(iter(accounts))
        cursor.execute("SELECT id, name, role, status FROM users WHERE windows_account = %s LIMIT 1", (account,))
        row = cursor.fetchone()
        if row:
            mapped = {"id": row[0], "name": row[1], "role": str(row[2] or "").lower(),
                      "status": str(row[3] or "").lower()}
        cursor.execute(
            "SELECT s.id, u.id, u.name, u.role FROM fim_sessions s JOIN users u ON u.id = s.user_id "
            "WHERE s.windows_account = %s AND s.ended_at IS NULL AND s.last_seen_at >= %s "
            "AND u.status = 'approved' ORDER BY s.last_seen_at DESC",
            (account, datetime.now() - timedelta(seconds=SESSION_ALIVE_SECONDS)))
        sessions = [{"session_id": s, "user_id": u, "name": name, "role": str(role or "").lower()}
                    for s, u, name, role in cursor.fetchall()]
    result = decide_identity(records, mapped, sessions)
    if not records:
        db.commit()
        problem = audit_problem(cursor)
        if problem:
            result.update(identity=UNVERIFIED, reason=f"Windows auditing unavailable: {problem}")
    return result


def authorize(cursor, result, path, staff_may_change):
    """True only for a verified user who has permission for this path."""
    if result["identity"] != VERIFIED:
        return False
    if result["role"] == "admin":
        return True
    if result["role"] in ("staff", "basic", "user"):
        return staff_may_change(cursor, path, result["user_id"])
    return False