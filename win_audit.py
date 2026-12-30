"""
Reads Windows Security event 4663 for the monitored targets and saves who
touched what into the windows_events table. Used by identity_helper.py, which
runs as Administrator.

A 4663 event only shows that an account USED write or delete access on an
object. It does not prove the content changed: the FIM monitor still decides
that with SHA3-256.
"""
import json
import ntpath
import os
import re
import subprocess
import time
import xml.etree.ElementTree as ET
from datetime import datetime, timezone

import mysql.connector

DB_CONFIG = {'host': '127.0.0.1', 'user': 'root', 'password': '', 'database': 'fim_system'}

SYSTEM32 = os.path.join(os.environ.get("SystemRoot", r"C:\Windows"), "System32")
POWERSHELL = os.path.join(SYSTEM32, "WindowsPowerShell", "v1.0", "powershell.exe")
FILE_SYSTEM_SUBCATEGORY = "{0CCE921D-69AE-11D9-BED3-505054503030}"  # works in any Windows language

WRITE_BITS = 0x2 | 0x4            # WriteData / AppendData (on a folder: add file / add folder)
DELETE_BITS = 0x10000 | 0x40      # DELETE / delete child
NS = "{http://schemas.microsoft.com/win/2004/08/events/event}"

# Health check: a test file is written regularly; its event 4663 must show up
CANARY = os.path.join(os.path.dirname(os.path.abspath(__file__)), "storage", "app", "fim_canary.txt")
CANARY_EVERY_SECONDS = 20
CANARY_LIMIT_SECONDS = 70

# The path travels in an environment variable, so it is never part of the command text
AUDIT_SCRIPT = r"""
$ErrorActionPreference = 'Stop'
$everyone = New-Object System.Security.Principal.SecurityIdentifier('S-1-1-0')
$acl = Get-Acl -LiteralPath $env:FIM_PATH -Audit
$rule = New-Object System.Security.AccessControl.FileSystemAuditRule($everyone,
    'Write, Delete, DeleteSubdirectoriesAndFiles', $env:FIM_INHERIT, $env:FIM_PROPAGATE, 'Success')
$acl.AddAuditRule($rule)
Set-Acl -LiteralPath $env:FIM_PATH -AclObject $acl
"""


def normalise(path):
    return ntpath.normcase(ntpath.normpath(path))


def is_monitored(object_name, targets):
    """targets is a list of (path, 'file' | 'folder')."""
    name = normalise(object_name)
    for path, kind in targets:
        target = normalise(path)
        if name == target or (kind == "folder" and name.startswith(target.rstrip("\\") + "\\")):
            return True
    return False


def operation_of(access_mask):
    if access_mask & DELETE_BITS:
        return "delete"      # also used by rename and move
    if access_mask & WRITE_BITS:
        return "write"
    return None


def parse_events(xml_text, computer):
    """Turn wevtutil XML into dictionaries, keeping only local user accounts using files."""
    events = []
    for block in re.findall(r"<Event[ >].*?</Event>", xml_text, re.DOTALL):
        try:
            root = ET.fromstring(block)
        except ET.ParseError:
            continue
        system = root.find(f"{NS}System")
        data = {item.get("Name"): (item.text or "") for item in root.iter(f"{NS}Data")}
        if data.get("ObjectType") != "File" or data.get("SubjectDomainName", "").lower() != computer.lower():
            continue
        if data.get("SubjectUserName", "").endswith("$"):
            continue
        mask = int(data.get("AccessMask", "0") or "0", 16)
        operation = operation_of(mask)
        if operation is None:
            continue
        stamp = system.find(f"{NS}TimeCreated").get("SystemTime")[:26].rstrip("Z")
        when = datetime.fromisoformat(stamp).replace(tzinfo=timezone.utc).astimezone().replace(tzinfo=None)
        events.append({
            "record_id": int(system.find(f"{NS}EventRecordID").text),
            "event_time": when,
            "windows_account": data["SubjectUserName"].lower(),
            "windows_sid": data.get("SubjectUserSid", ""),
            "logon_id": data.get("SubjectLogonId", ""),
            "process_name": data.get("ProcessName", "")[:500],
            "object_name": data.get("ObjectName", "")[:1000],
            "access_mask": mask,
            "operation": operation,
        })
    return events


def query_log(*arguments):
    raw = subprocess.run([os.path.join(SYSTEM32, "wevtutil.exe"), "qe", "Security", *arguments,
                          "/f:xml", "/uni:true"], capture_output=True, timeout=20, check=True).stdout
    return raw.decode("utf-16" if b"\x00" in raw else "utf-8", errors="replace")


def record_ids(xml_text):
    return [int(value) for value in re.findall(r"<EventRecordID>(\d+)</EventRecordID>", xml_text)]


def newest_record_id():
    return max(record_ids(query_log("/c:1", "/rd:true")), default=0)


def enable_audit_policy():
    result = subprocess.run([os.path.join(SYSTEM32, "auditpol.exe"), "/set",
                             f"/subcategory:{FILE_SYSTEM_SUBCATEGORY}", "/success:enable"],
                            capture_output=True, timeout=20)
    return result.returncode == 0


def add_audit_rule(path, inherit="None", propagate="None"):
    environment = dict(os.environ, FIM_PATH=path, FIM_INHERIT=inherit, FIM_PROPAGATE=propagate)
    result = subprocess.run([POWERSHELL, "-NoProfile", "-NonInteractive", "-Command", AUDIT_SCRIPT],
                            env=environment, capture_output=True, text=True, errors="replace", timeout=120)
    if result.returncode != 0:
        print(f"[audit] Could not set audit rule on {path}: {result.stderr.strip()[:300]}")
    return result.returncode == 0


def audit_target(path, kind):
    if kind == "folder":
        return add_audit_rule(path, "ContainerInherit, ObjectInherit")
    # A file target: also watch its folder (direct files only), so a replaced file stays audited
    parent_ok = add_audit_rule(ntpath.dirname(path), "ObjectInherit", "NoPropagateInherit")
    return add_audit_rule(path) and parent_ok


def save_events(cursor, events):
    columns = ("record_id", "event_time", "windows_account", "windows_sid", "logon_id",
               "process_name", "object_name", "access_mask", "operation")
    cursor.executemany(
        f"INSERT IGNORE INTO windows_events ({', '.join(columns)}) "
        f"VALUES ({', '.join(['%s'] * len(columns))})",
        [tuple(event[column] for column in columns) for event in events])


def health_of(now, canary_seen, failed_rules):
    """Return (ok, problem) for the dashboard."""
    if now - canary_seen > CANARY_LIMIT_SECONDS:
        return False, "Windows is not recording file events (auditing off or Security log unreadable)."
    if failed_rules:
        return False, f"Audit rule failed on {len(failed_rules)} item(s): {sorted(failed_rules)[0]}"[:150]
    return True, ""


def save_health(cursor, ok, problem):
    value = json.dumps({"at": int(time.time()), "ok": ok, "problem": problem})
    cursor.execute("INSERT INTO system_settings (setting_key, setting_value) VALUES ('audit_health', %s) "
                   "ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)", (value,))


def write_canary():
    with open(CANARY, "w", encoding="ascii") as handle:
        handle.write(str(time.time()))


def run_forever():
    computer = os.environ.get("COMPUTERNAME", "")
    applied, targets, shown = {}, [], {}
    identities = {}   # path -> file ID that got the audit rule
    last_id, next_refresh, next_cleanup = None, 0, 0
    failed, canary_seen, next_canary, next_health, next_canary_rule = set(), 0, 0, 0, 0

    if not enable_audit_policy():
        print("[audit] WARNING: could not enable Windows file auditing.")

    while True:
        try:
            db = mysql.connector.connect(**DB_CONFIG, autocommit=True)
            cursor = db.cursor()
            while True:
                now = time.time()
                if now >= next_refresh:
                    cursor.execute("SELECT target_path, target_type FROM monitored_files")
                    targets = [(path, kind) for path, kind in cursor.fetchall() if path]
                    for path, kind in targets:
                        # New targets at once; all rules are checked again every 10 minutes.
                        # A new file ID means it was deleted and made again, so the rule is gone.
                        if not os.path.exists(path):
                            continue
                        file_id = os.stat(path).st_ino
                        if now - applied.get(path, 0) > 600 or file_id != identities.get(path):
                            if audit_target(path, kind):
                                identities[path] = file_id
                                if path not in applied:
                                    print(f"[audit] watching {path}")
                                applied[path] = now
                                failed.discard(path)
                            else:
                                failed.add(path)
                    failed &= {path for path, _ in targets}
                    if last_id is not None and newest_record_id() < last_id:
                        last_id = 0  # the Security log was cleared
                    next_refresh = now + 10

                if last_id is None:
                    last_id = newest_record_id()
                    print("[audit] reading new Windows events")

                if now >= next_canary:
                    if now >= next_canary_rule or not os.path.exists(CANARY):
                        os.makedirs(os.path.dirname(CANARY), exist_ok=True)
                        write_canary()
                        add_audit_rule(CANARY)
                        next_canary_rule = now + 600
                    write_canary()
                    next_canary = now + CANARY_EVERY_SECONDS

                xml_text = query_log(f"/q:*[System[(EventID=4663) and (EventRecordID>{last_id})]]", "/c:500")
                found = parse_events(xml_text, computer)
                if any(normalise(event["object_name"]) == normalise(CANARY) for event in found):
                    canary_seen = time.time()
                wanted = [event for event in found if is_monitored(event["object_name"], targets)]
                if wanted:
                    save_events(cursor, wanted)
                    for event in wanted:
                        key = (event["windows_account"], event["object_name"], event["operation"])
                        if now - shown.get(key, 0) > 5:
                            print(f"[audit] {event['windows_account']} {event['operation']}: {event['object_name']}")
                        shown[key] = now
                last_id = max(record_ids(xml_text), default=last_id)

                if now >= next_health:
                    save_health(cursor, *health_of(time.time(), canary_seen, failed))
                    next_health = now + 5

                if now >= next_cleanup:
                    cursor.execute("DELETE FROM windows_events WHERE event_time < NOW() - INTERVAL 7 DAY")
                    next_cleanup = now + 3600
                time.sleep(1)
        except Exception as error:  # keep running: database restarts, busy log, and so on
            print(f"[audit] problem, trying again in 5 seconds: {error}")
            time.sleep(5)
