import html
import json
import hashlib
import os
import shutil
import time
import socket
import logging
import threading
from datetime import datetime

import requests
import mysql.connector
from watchdog.observers.polling import PollingObserver as Observer
from watchdog.events import FileSystemEventHandler
from fpdf import FPDF

import audit_chain
import identity

# --- CONFIGURATION ---
# Only files and folders added on the dashboard are monitored.
WATCH_PATHS = []
WATCH_BACKUP = r'C:\FIM\BackUp'
ARCHIVE_PATH = r'C:\FIM\Archive'
REPORT_PATH = r'C:\Users\arifq\fim_dashboard\public\reports'
def env_value(name):
    """Read one value from the .env file, so secrets stay out of GitHub."""
    env_path = os.path.join(os.path.dirname(os.path.abspath(__file__)), ".env")
    with open(env_path, encoding="utf-8") as env_file:
        for line in env_file:
            if line.startswith(name + "="):
                return line.split("=", 1)[1].strip().strip('"')
    return ""


TELE_TOKEN = env_value("TELEGRAM_BOT_TOKEN")
TELE_CHAT_ID = env_value("TELEGRAM_CHAT_ID")
DB_CONFIG = {'host': '127.0.0.1', 'user': 'root', 'password': '', 'database': 'fim_system'}

DELETED = "DELETED"
LOCK = threading.RLock()
TARGETS = {}   # path added in the dashboard -> 'file' or 'folder'
SKIPPED = set()   # paused, stopped or waiting for approval: not touched


# --- HELPERS ---
def tele_card(title, path=None, rows=(), note=None):
    """A tidy Telegram message. Text from files is escaped so it cannot break the layout."""
    def safe(value, limit=200):
        value = str(value)
        if len(value) > limit:
            value = "..." + value[-limit:]
        return html.escape(value)

    text = [f"<b>{title}</b>", "━━━━━━━━━━━━━━"]
    if path:
        text += [f"📄 <b>{safe(os.path.basename(path) or path, 100)}</b>", f"<code>{safe(path)}</code>", ""]
    text += [f"{label}: <b>{safe(value, 80)}</b>" for label, value in rows]
    text.append(f"🕒 {datetime.now():%d/%m/%Y, %I:%M:%S %p}")
    if note:
        text += ["", f"<i>{safe(note, 250)}</i>"]
    return "\n".join(text)


def send_tele_text(message, buttons=None):
    extra = {'reply_markup': json.dumps(buttons)} if buttons else {}
    try:
        requests.post(f"https://api.telegram.org/bot{TELE_TOKEN}/sendMessage",
                      data={'chat_id': TELE_CHAT_ID, 'text': message, 'parse_mode': 'HTML', **extra}, timeout=10)
    except Exception as e:
        logging.error(f"Telegram text error: {e}")


def compute_sha3_256(file_path):
    h = hashlib.sha3_256()
    with open(file_path, "rb") as f:
        for chunk in iter(lambda: f.read(65536), b""):
            h.update(chunk)
    return h.hexdigest()


def file_hash(path):
    return compute_sha3_256(path) if os.path.isfile(path) else DELETED


# --- BACKUPS (FIX: full path is mirrored, so equal filenames never collide) ---
def backup_path(path):
    drive, rest = os.path.splitdrive(os.path.abspath(path))
    drive = drive.replace(':', '').strip('\\/')
    return os.path.join(WATCH_BACKUP, "mirror", drive, rest.lstrip('\\/'))


def save_backup(path):
    target = backup_path(path)
    os.makedirs(os.path.dirname(target), exist_ok=True)
    shutil.copy2(path, target)


def archive(path, tag):
    os.makedirs(ARCHIVE_PATH, exist_ok=True)
    name = f"{os.path.basename(path)}_{tag}_{time.time_ns()}"
    shutil.copy2(path, os.path.join(ARCHIVE_PATH, name))


# --- WHICH FILES ARE WATCHED ---
def norm(path):
    return os.path.normcase(os.path.abspath(path))


def inside(path, folder):
    return norm(path) == norm(folder) or norm(path).startswith(norm(folder).rstrip(os.sep) + os.sep)


def is_watched(path):
    if os.path.basename(path).startswith('~$'):
        return False
    if any(inside(path, p) for p in (WATCH_BACKUP, ARCHIVE_PATH, REPORT_PATH)):
        return False
    if any(inside(path, p) for p in list(SKIPPED)):
        return False
    if any(inside(path, p) for p in WATCH_PATHS):
        return True
    return any(inside(path, t) if kind == 'folder' else norm(path) == norm(t)
               for t, kind in list(TARGETS.items()))


def files_under(root):
    if os.path.isfile(root):
        yield os.path.abspath(root)
        return
    for folder, _, names in os.walk(root):
        for name in names:
            full = os.path.abspath(os.path.join(folder, name))
            if is_watched(full):
                yield full


# --- DATABASE ---
def get_active_login_user(cursor):
    """Resolve the user currently logged in to the web dashboard."""
    nobody = {"name": "unauthenticated", "role": "unauthorized", "authenticated": False}
    cursor.execute("SELECT setting_value FROM system_settings WHERE setting_key = 'active_fim_user' LIMIT 1")
    row = cursor.fetchone()
    if not row or not row[0]:
        return nobody
    try:
        data = json.loads(row[0])
    except Exception:
        return nobody
    user_id = data.get("id")
    if user_id:
        cursor.execute("SELECT name, role, status FROM users WHERE id = %s LIMIT 1", (user_id,))
        u = cursor.fetchone()
        if u:
            if (u[2] or "pending").strip().lower() != "approved":
                return {"name": u[0], "role": "unauthorized", "authenticated": False}
            return {"id": user_id, "name": u[0], "role": (u[1] or "staff").strip().lower(), "authenticated": True}
    return {"id": user_id, "name": data.get("name") or "unknown",
            "role": (data.get("role") or "unauthorized").strip().lower(),
            "authenticated": bool(user_id)}


def write_log(cursor, path, action, status, severity, user, details, old, new, extra=None):
    record = {"file_path": path, "access_type": action, "status": status, "severity": severity,
              "user_name": user, "ip_address": socket.gethostbyname(socket.gethostname()),
              "details": details, "hash_prev": old, "hash_new": new, "process_name": "fim_monitor.py"}
    record.update(extra or {})   # identity columns (part of the audit hash chain too)
    cursor.execute(
        f"INSERT INTO audit_logs (timestamp, {', '.join(record)}) "
        f"VALUES (NOW(), {', '.join(['%s'] * len(record))})",
        tuple(record.values()))


# --- SEVERITY (importance chosen by the Admin x detected event) ---
LEVELS = ("LOW", "MEDIUM", "HIGH", "CRITICAL")
SEVERITY_MATRIX = {            #  CREATE     MODIFY      DELETE
    "ORDINARY":  {"CREATE": "LOW",    "MODIFY": "LOW",      "DELETE": "MEDIUM"},
    "MODERATE":  {"CREATE": "LOW",    "MODIFY": "MEDIUM",   "DELETE": "HIGH"},
    "IMPORTANT": {"CREATE": "MEDIUM", "MODIFY": "HIGH",     "DELETE": "HIGH"},
    "CRITICAL":  {"CREATE": "HIGH",   "MODIFY": "CRITICAL", "DELETE": "CRITICAL"},
}


def event_category(action, old_hash, new_hash):
    """Rename and Move count as Modify. The audit log keeps the real event type."""
    if action == "DELETE":
        return "DELETE"
    if action == "CREATE" and old_hash == DELETED:
        return "CREATE"
    return "MODIFY"


def severity_of(importance, category, authorized):
    if authorized:
        return "LOW"
    return SEVERITY_MATRIX.get(importance, SEVERITY_MATRIX["MODERATE"])[category]


def importance_for(cursor, path):
    """Read from the database. The most specific dashboard item wins."""
    cursor.execute("SELECT target_path, target_type, importance FROM monitored_files")
    matches = [(len(norm(t)), level) for t, kind, level in cursor.fetchall()
               if (inside(path, t) if kind == 'folder' else norm(path) == norm(t))]
    return str(max(matches)[1]).upper() if matches else "MODERATE"


def staff_may_change(cursor, path, user_id):
    """Staff need an assignment on the most specific item. Critical items are Admin only."""
    try:
        cursor.execute("SELECT id, target_path, target_type, importance FROM monitored_files")
        matches = [(len(norm(t)), target_id, str(level).upper())
                   for target_id, t, kind, level in cursor.fetchall()
                   if (inside(path, t) if kind == 'folder' else norm(path) == norm(t))]
        if not matches:
            return False
        _, target_id, level = max(matches)
        if level == "CRITICAL":
            return False
        cursor.execute("SELECT 1 FROM monitored_file_assignments WHERE monitored_file_id = %s AND user_id = %s",
                       (target_id, user_id))
        return cursor.fetchone() is not None
    except mysql.connector.Error as error:
        print(f"[WARN] Staff access could not be checked: {error}")
        return False


def change_category(current, trusted):
    if current == DELETED:
        return "DELETE"
    return "CREATE" if trusted == DELETED else "MODIFY"


def real_action(action, current, trusted):
    """Word, Excel and Paint save by removing the file and writing a new one.
    The file is still there, so it is an edit and not a delete or a create."""
    if action in ("DELETE", "CREATE") and current != DELETED and trusted != DELETED:
        return "EDIT"
    return action


# --- REPORT (Audit report design) ---
NAVY, GOLD, RULE = (15, 35, 75), (170, 135, 60), (225, 225, 225)


def clean(value):
    return str(value).encode('latin-1', 'replace').decode('latin-1')


class ReportPDF(FPDF):
    def header(self):
        self.set_font("Times", 'B', 11)
        self.set_text_color(*NAVY)
        self.set_xy(20, 14)
        self.cell(110, 6, "FILE INTEGRITY MONITORING SYSTEM")
        self.set_text_color(150, 30, 30)
        self.cell(60, 6, "CONFIDENTIAL", align='R')
        self.set_draw_color(*NAVY)
        self.set_line_width(1)
        self.line(20, 23, 190, 23)
        self.set_draw_color(*GOLD)
        self.set_line_width(0.4)
        self.line(20, 24.6, 190, 24.6)
        self.set_xy(20, 30)

    def footer(self):
        self.set_draw_color(*NAVY)
        self.set_line_width(0.5)
        self.line(20, 278, 190, 278)
        self.set_xy(20, 280)
        self.set_font("Times", 'I', 8)
        self.set_text_color(110, 110, 110)
        self.cell(130, 5, "Generated automatically by the FIM System")
        self.cell(40, 5, f"Page {self.page_no()}", align='R')


def pdf_heading(pdf, number, title):
    if pdf.get_y() > 245:
        pdf.add_page()
    pdf.ln(5)
    pdf.set_x(20)
    pdf.set_font("Times", 'B', 13)
    pdf.set_text_color(*NAVY)
    pdf.cell(170, 7, f"{number}. {title}", ln=True)
    pdf.set_draw_color(*GOLD)
    pdf.set_line_width(0.2)
    pdf.line(20, pdf.get_y(), 190, pdf.get_y())
    pdf.ln(3)


def pdf_text(pdf, text):
    pdf.set_x(20)
    pdf.set_font("Times", '', 11)
    pdf.set_text_color(30, 30, 30)
    pdf.multi_cell(170, 5.5, clean(text))


def pdf_row(pdf, label, value, mono=False):
    """Label on the left; long paths and hashes wrap on the right."""
    pdf.set_font("Courier" if mono else "Times", '', 8 if mono else 10)
    lines, current = [], ""
    for char in clean(value):
        if pdf.get_string_width(current + char) > 124:
            lines.append(current)
            current = ""
        current += char
    lines.append(current)
    if pdf.get_y() + 5.5 * len(lines) > 270:
        pdf.add_page()
    y = pdf.get_y()
    pdf.set_text_color(30, 30, 30)
    pdf.set_xy(20, y)
    pdf.set_font("Times", 'B', 10)
    pdf.cell(40, 5.5, label)
    pdf.set_font("Courier" if mono else "Times", '', 8 if mono else 10)
    for number, text in enumerate(lines):
        pdf.set_xy(62, y + 5.5 * number)
        pdf.cell(128, 5.5, text)
    bottom = y + 5.5 * len(lines) + 1
    pdf.set_draw_color(*RULE)
    pdf.set_line_width(0.2)
    pdf.line(20, bottom, 190, bottom)
    pdf.set_y(bottom + 1)


def generate_pdf_report(path, title, summary, recommendation, rows, old_hash=None, new_hash=None,
                        severity=None, findings=()):
    """Everything printed here is passed in from the event that happened."""
    archive_id = str(time.time_ns())
    now = datetime.now()
    pdf = ReportPDF()
    pdf.set_margins(20, 20, 20)
    pdf.set_auto_page_break(auto=True, margin=25)
    pdf.add_page()

    pdf.set_font("Times", '', 22)
    pdf.set_text_color(*NAVY)
    pdf.cell(170, 11, clean(title), ln=True)
    pdf.set_font("Times", 'I', 10)
    pdf.set_text_color(90, 90, 90)
    reference = f"Reference FIM-{now:%Y%m%d}-{archive_id[-6:]}"
    pdf.cell(170, 6, reference + (f"   |   Severity: {severity}" if severity else ""), ln=True)

    pdf_heading(pdf, 1, "Executive Summary")
    pdf_text(pdf, summary)
    pdf_heading(pdf, 2, "Event Details")
    pdf_row(pdf, "Date and time", now.strftime("%d %B %Y, %I:%M:%S %p"))
    for label, value in rows:
        pdf_row(pdf, label, value)
    pdf_row(pdf, "Location", path)
    for name in findings:
        pdf_row(pdf, "Finding", name)

    number = 3
    if old_hash or new_hash:
        pdf_heading(pdf, number, "Cryptographic Evidence (SHA3-256)")
        show = lambda v: "No file" if v == DELETED else (v or "Not available")
        pdf_row(pdf, "Trusted baseline", show(old_hash), mono=True)
        pdf_row(pdf, "Detected", show(new_hash), mono=True)
        number += 1
    pdf_heading(pdf, number, "Recommendation")
    pdf_text(pdf, recommendation)

    name = f"report_{archive_id}.pdf"
    os.makedirs(REPORT_PATH, exist_ok=True)
    pdf.output(os.path.join(REPORT_PATH, name))
    return name


def send_document(report, message, buttons=None):
    if not report:
        send_tele_text(message, buttons)
        return
    extra = {'reply_markup': json.dumps(buttons)} if buttons else {}
    try:
        with open(os.path.join(REPORT_PATH, report), 'rb') as doc:
            requests.post(f"https://api.telegram.org/bot{TELE_TOKEN}/sendDocument",
                          data={'chat_id': TELE_CHAT_ID, 'caption': message, 'parse_mode': 'HTML', **extra},
                          files={'document': doc}, timeout=15)
    except Exception as e:
        logging.error(f"Telegram error: {e}")


def report_and_alert(message, buttons=None, **report_fields):
    """Make a PDF report, send it to Telegram, and return the file name."""
    report = None
    try:
        report = generate_pdf_report(**report_fields)
    except Exception as e:
        logging.error(f"Report error: {e}")
    threading.Thread(target=send_document, args=(report, message, buttons)).start()
    return report


def local_ip():
    return socket.gethostbyname(socket.gethostname())


def log_details(importance, note):
    return f"Importance: {importance} | {note}"[:255]


def requested_by(cursor, path, access_type):
    """Which Admin clicked the button."""
    cursor.execute("SELECT user_name, ip_address FROM audit_logs WHERE file_path = %s "
                   "AND access_type = %s ORDER BY id DESC LIMIT 1", (path, access_type))
    row = cursor.fetchone()
    return (row[0], row[1]) if row else ("admin", "unknown")


# --- EVENT HANDLING ---
def handle_change(path, action):
    path = os.path.abspath(path)
    if not is_watched(path):
        return
    with LOCK:
        saved = backup_path(path)
        current, trusted = file_hash(path), file_hash(saved)
        # FIX (restore loop): our own restores and duplicate events match the backup
        if current == trusted:
            return

        db = mysql.connector.connect(**DB_CONFIG)
        cursor = db.cursor(buffered=True)
        try:
            check = None
            if identity.enabled(cursor):
                check = identity.verify(db, cursor, path, action)
                current = file_hash(path)          # it may have changed while waiting
                if current == trusted:
                    return
                action = real_action(action, current, trusted)
                allowed = identity.authorize(cursor, check, path, staff_may_change)
                role = check["role"] or "unknown"
                user = {"name": check["user"] or "unverified"}
                if allowed:
                    u_role = "ADMIN" if role == "admin" else "USER"
                    status = f"AUTHORIZED CHANGE ({'GOLD' if role == 'admin' else 'STANDARD'})"
                else:
                    u_role = "UNAUTHORIZED"
                    status = ("UNAUTHORIZED: RESTRICTED ACCESS VIOLATION"
                              if check["identity"] == identity.VERIFIED else f"UNAUTHORIZED {action}")
            else:
                # Legacy mode: dual verification is switched off by the Admin setting
                action = real_action(action, current, trusted)
                user = get_active_login_user(cursor)
                role = user["role"]
                if not user["authenticated"] or role not in ("admin", "staff", "basic", "user"):
                    u_role, status = "UNAUTHORIZED", f"UNAUTHORIZED {action}"
                elif role == "admin":
                    u_role, status = "ADMIN", "AUTHORIZED CHANGE (GOLD)"
                elif not staff_may_change(cursor, path, user["id"]):
                    u_role, status = "UNAUTHORIZED", "UNAUTHORIZED: RESTRICTED ACCESS VIOLATION"
                else:
                    u_role, status = "USER", "AUTHORIZED CHANGE (STANDARD)"

            authorization = "Unauthorized" if u_role == "UNAUTHORIZED" else "Authorized"
            if check:
                who = [("Windows account", check["windows_account"] or "not found"),
                       ("Identity", check["identity"]), ("Authorization", authorization)]
                extra = {"dashboard_user_id": check["user_id"], "dashboard_role": check["role"],
                         "fim_session_id": check["session_id"], "windows_account": check["windows_account"],
                         "logon_id": check["logon_id"], "actor_process": check["process"],
                         "identity_status": check["identity"], "authorization_status": authorization}
                explanation = f"Identity: {check['identity']}. {check['reason']} "
            else:
                who = [("Identity check", "Off (legacy mode)")]
                extra = {}
                explanation = ""

            importance = importance_for(cursor, path)
            severity = severity_of(importance, event_category(action, trusted, current),
                                   u_role != "UNAUTHORIZED")

            # Protect the file first, then report
            if u_role == "UNAUTHORIZED":
                if current != DELETED:
                    archive(path, "EVIDENCE")
                restoring = datetime.now()
                if trusted != DELETED:
                    os.makedirs(os.path.dirname(path), exist_ok=True)
                    shutil.copy2(saved, path)
                elif os.path.isfile(path):
                    os.remove(path)   # evidence copy was saved above
                identity.note_self_write(path, restoring)
                if file_hash(path) != trusted:
                    outcome = "Restore FAILED: the file does not match the trusted baseline."
                    advice = "Check the file immediately and restore it from the archive."
                elif trusted == DELETED:
                    outcome = "The unrecognised file was removed from the monitored location."
                    advice = "Review the evidence copy in the archive and check who had access."
                else:
                    outcome = "The trusted version was restored and its SHA3-256 hash verified."
                    advice = "Review the evidence copy in the archive and check who had access."
            else:
                if current != DELETED:
                    save_backup(path)
                else:
                    archive(saved, "DELETED")
                    os.remove(saved)
                outcome = "The change was accepted and the baseline was updated."
                advice = "No action is required if this change was expected."

            report = None
            try:
                report = generate_pdf_report(
                    path,
                    "Unauthorized Change Report" if u_role == "UNAUTHORIZED" else "Authorized Change Report",
                    f"A {action} event was detected on {os.path.basename(path)}. "
                    f"Dashboard user: {user['name']} ({role}). {explanation}{outcome}",
                    advice,
                    [("Event type", action), ("Dashboard user", f"{user['name']} ({role})"),
                     *who, ("IP address", local_ip()), ("File name", os.path.basename(path)),
                     ("File importance", importance)],
                    trusted, current, severity)
            except Exception as e:
                logging.error(f"Report error: {e}")

            write_log(cursor, path, action, status, severity, user["name"],
                      log_details(importance, report), trusted, current, extra)
            cursor.execute(
                """UPDATE monitored_files SET sha3_256 = %s,
                   monitor_status = %s, last_checked_at = NOW() WHERE target_path = %s
                   AND monitor_status IN ('MONITORING', 'DRIFT')""",
                (file_hash(path),
                 "DRIFT" if u_role == "UNAUTHORIZED" else "MONITORING", path))
            # A file inside a monitored folder changed: recalculate that folder's hash
            for target, kind in list(TARGETS.items()):
                if kind == 'folder' and inside(path, target):
                    cursor.execute("UPDATE monitored_files SET sha3_256 = NULL WHERE target_path = %s",
                                   (target,))
            db.commit()
        finally:
            cursor.close()
            db.close()

    heading = {"UNAUTHORIZED": "🚨 UNAUTHORIZED CHANGE", "ADMIN": "✅ ADMIN CHANGE",
               "USER": "📝 STAFF CHANGE"}[u_role]
    if check and check["identity"] != identity.VERIFIED:
        heading = f"🚨 {check['identity'].upper()} CHANGE"
    send_document(report, tele_card(
        heading, path, [("⚡ Action", action), ("👤 User", f"{user['name']} ({role})"),
                        *[(f"🔐 {label}", value) for label, value in who],
                        ("⭐ Importance", importance),
                        ("⚠️ Severity", severity)], outcome))


class FimHandler(FileSystemEventHandler):
    def _run(self, path, action):
        time.sleep(1)   # let the writer finish
        try:
            handle_change(path, action)
        except Exception as e:
            logging.error(f"FIM Error on {path}: {e}")

    def on_created(self, event):
        if not event.is_directory:
            self._run(event.src_path, "CREATE")

    def on_modified(self, event):
        if not event.is_directory:
            self._run(event.src_path, "EDIT")

    def on_deleted(self, event):
        if not event.is_directory:
            self._run(event.src_path, "DELETE")

    def on_moved(self, event):
        if event.is_directory:
            return
        same = os.path.dirname(event.src_path) == os.path.dirname(event.dest_path)
        action = "RENAME" if same else "MOVE"
        # old name disappears, new name appears
        self._run(event.src_path, action)
        self._run(event.dest_path, action)


# --- TRUSTED BASELINE ---
def seeded_file():
    return os.path.join(WATCH_BACKUP, "seeded.json")


def load_seeded():
    try:
        with open(seeded_file(), encoding="utf-8") as f:
            return set(json.load(f))
    except FileNotFoundError:
        return set()


def save_seeded(roots):
    os.makedirs(WATCH_BACKUP, exist_ok=True)
    with open(seeded_file(), "w", encoding="utf-8") as f:
        json.dump(sorted(roots), f)


def has_baseline(path):
    return any(inside(path, root) for root in load_seeded())


def raw_files(root):
    """Every file in a file or folder, leaving out items on hold inside it."""
    if os.path.isfile(root):
        yield os.path.abspath(root)
        return
    held = [s for s in SKIPPED if norm(s) != norm(root) and inside(s, root)]
    for folder, _, names in os.walk(root):
        for name in names:
            full = os.path.abspath(os.path.join(folder, name))
            if name.startswith('~$') or any(inside(full, s) for s in held):
                continue
            if any(inside(full, p) for p in (WATCH_BACKUP, ARCHIVE_PATH, REPORT_PATH)):
                continue
            yield full


def baseline_files(root):
    """Original paths of all files that have a trusted copy under this item."""
    mirror = backup_path(root)
    if os.path.isfile(mirror):
        return [os.path.abspath(root)]
    held = [s for s in SKIPPED if norm(s) != norm(root) and inside(s, root)]
    found = []
    for folder, _, names in os.walk(mirror):
        for name in names:
            rel = os.path.relpath(os.path.join(folder, name), mirror)
            original = os.path.abspath(os.path.join(root, rel))
            if not any(inside(original, s) for s in held):
                found.append(original)
    return found


def mismatches(root):
    """Compare current files with the trusted baseline using SHA3-256."""
    paths = {norm(p): p for p in baseline_files(root)}
    for p in raw_files(root):
        paths.setdefault(norm(p), p)
    changed = []
    for path in paths.values():
        current, trusted = file_hash(path), file_hash(backup_path(path))
        if current != trusted:
            changed.append((path, current, trusted))
    return changed


def baseline_hash(root, kind):
    """The hash shown on the dashboard, always taken from the trusted copies."""
    mirror = backup_path(root)
    if kind != 'folder':
        return compute_sha3_256(mirror) if os.path.isfile(mirror) else None
    h = hashlib.sha3_256()
    for path in sorted(baseline_files(root), key=norm):
        name = os.path.relpath(path, root).replace(os.sep, '/')
        h.update(f"{name}\0{compute_sha3_256(backup_path(path))}\n".encode())
    return h.hexdigest()


def fresh_baseline(root):
    """First time only: trust what is there now."""
    current = {norm(p): p for p in raw_files(root)}
    for path in baseline_files(root):
        if norm(path) not in current:
            os.remove(backup_path(path))   # old copy from an earlier registration
    for path in current.values():
        save_backup(path)
    save_seeded(load_seeded() | {norm(root)})


# --- TELEGRAM APPROVE / REJECT ---
def fingerprint(changes):
    """Ties a button to the exact change that was reported."""
    text = "|".join(sorted(f"{norm(p)}:{current}" for p, current, _ in changes))
    return hashlib.sha3_256(text.encode()).hexdigest()[:16]


def approval_buttons(row_id, changes):
    tag = f"{row_id}:{fingerprint(changes)}"
    return {"inline_keyboard": [[{"text": "✅ Approve", "callback_data": f"approve:{tag}"},
                                 {"text": "❌ Reject", "callback_data": f"restore:{tag}"}]]}


def decide(data):
    """Returns (reply text, finished)."""
    action, row_id, tag = data.split(":")
    if action not in ("approve", "restore"):
        return "Unknown action", True
    db = mysql.connector.connect(**DB_CONFIG)
    cursor = db.cursor(buffered=True)
    try:
        cursor.execute("SELECT target_path, monitor_status FROM monitored_files WHERE id = %s", (row_id,))
        row = cursor.fetchone()
        if not row or row[1] != 'INTEGRITY_CHANGED':
            return "This incident is no longer waiting. Check the dashboard.", False
        path = row[0]
        with LOCK:
            changed_again = fingerprint(mismatches(path)) != tag
        if changed_again:
            return "The file changed again after this alert. Review it on the dashboard.", True
        requested = 'APPROVE_REQUESTED' if action == 'approve' else 'RESTORE_REQUESTED'
        cursor.execute("UPDATE monitored_files SET monitor_status = %s, updated_at = NOW() "
                       "WHERE id = %s AND monitor_status = 'INTEGRITY_CHANGED'", (requested, row_id))
        write_log(cursor, path, 'TARGET_' + action.upper(), requested, 'LOW', 'Telegram admin',
                  'Decision made with a Telegram button', None, None)
        db.commit()
        return ("Approved. New baseline will be stored." if action == 'approve'
                else "Rejected. Trusted version will be restored."), True
    finally:
        cursor.close()
        db.close()


def handle_callback(query):
    api = f"https://api.telegram.org/bot{TELE_TOKEN}/"
    chat = query.get("message", {}).get("chat", {}).get("id")
    # Only the configured Admin account may decide
    if str(query.get("from", {}).get("id")) != TELE_CHAT_ID or str(chat) != TELE_CHAT_ID:
        requests.post(api + "answerCallbackQuery",
                      data={'callback_query_id': query["id"], 'text': 'Not allowed'}, timeout=10)
        return
    reply, finished = decide(query.get("data", ""))
    requests.post(api + "answerCallbackQuery",
                  data={'callback_query_id': query["id"], 'text': reply, 'show_alert': True}, timeout=10)
    if finished:
        requests.post(api + "editMessageReplyMarkup",
                      data={'chat_id': chat, 'message_id': query["message"]["message_id"]}, timeout=10)


def listen_telegram():
    offset = 0
    while True:
        try:
            updates = requests.get(f"https://api.telegram.org/bot{TELE_TOKEN}/getUpdates",
                                   params={'offset': offset, 'timeout': 25,
                                           'allowed_updates': json.dumps(["callback_query"])},
                                   timeout=35).json()
            if not updates.get("ok"):
                logging.error(f"Telegram listener: {updates.get('description')}")
                time.sleep(10)
                continue
            for update in updates["result"]:
                offset = update["update_id"] + 1
                if "callback_query" in update:
                    handle_callback(update["callback_query"])
        except Exception as e:
            logging.error(f"Telegram listener error: {type(e).__name__}")
            time.sleep(10)


# --- ADMIN APPROVAL ---
def set_status(cursor, row_id, status, digest):
    cursor.execute("UPDATE monitored_files SET monitor_status = %s, sha3_256 = %s, "
                   "last_checked_at = NOW() WHERE id = %s", (status, digest, row_id))


def raise_incident(cursor, row_id, path, kind, changes):
    """Keep the old baseline and wait for the Admin."""
    SKIPPED.add(path)
    digest = baseline_hash(path, kind)
    set_status(cursor, row_id, 'INTEGRITY_CHANGED', digest)
    events = []   # one severity per changed file
    for file_path, current, trusted in changes:
        category = change_category(current, trusted)
        importance = importance_for(cursor, file_path)
        events.append((file_path, current, trusted, category, importance,
                       severity_of(importance, category, False)))
    worst = max(events, key=lambda e: LEVELS.index(e[5]))
    first, current, trusted, category, importance, severity = worst
    report = report_and_alert(
        tele_card("🚨 INTEGRITY INCIDENT", path,
                  [("📊 Files changed", len(events)), ("⭐ Importance", importance), ("⚠️ Severity", severity)],
                  "Approve keeps the change. Reject brings back the trusted version."),
        approval_buttons(row_id, changes),
        path=first, title="Integrity Incident Report",
        summary=f"{len(events)} file(s) changed while monitoring of {os.path.basename(path)} was paused "
                "or stopped. The trusted baseline has been kept and monitoring of this item is on hold.",
        recommendation="The Admin should review the change, then Approve it as the new baseline "
                       "or Reject it to restore the trusted version.",
        rows=[("Event type", category), ("IP address", local_ip()), ("File name", os.path.basename(first)),
              ("File importance", importance), ("Files changed", len(events))],
        old_hash=trusted, new_hash=current, severity=severity,
        findings=[f"{e[3]}  {os.path.basename(e[0])}  ({e[4]}, {e[5]})" for e in events[:20]])
    for file_path, current, trusted, category, importance, severity in events[:50]:
        write_log(cursor, file_path, 'INTEGRITY_INCIDENT', 'PENDING APPROVAL', severity, 'fim_monitor',
                  log_details(importance, f"{category} | {report}"), trusted, current)


def approve(cursor, row_id, path, kind):
    """Accept the current content as the new baseline."""
    changes = mismatches(path)
    user, ip = requested_by(cursor, path, 'TARGET_APPROVE')
    first, current, trusted = changes[0] if changes else (path, None, None)
    importance = importance_for(cursor, first)
    report = report_and_alert(
        tele_card("✅ CHANGE APPROVED", path, [("👤 Admin", user), ("📊 Files changed", len(changes))],
                  "New SHA3-256 baseline stored."),
        path=first, title="Baseline Approval Report",
        summary=f"{user} approved {len(changes)} changed file(s) in {os.path.basename(path)}. "
                "The current content is now the trusted baseline.",
        recommendation="Keep this report as the record of the approval.",
        rows=[("Approved by", user), ("IP address", ip), ("File name", os.path.basename(first)),
              ("File importance", importance), ("Files changed", len(changes))],
        old_hash=trusted, new_hash=current, severity="LOW",
        findings=[f"{change_category(c[1], c[2])}  {os.path.basename(c[0])}" for c in changes[:20]])
    for file_path, current, trusted in changes:
        saved = backup_path(file_path)
        if trusted != DELETED:
            archive(saved, "PREVIOUS")
        if current != DELETED:
            save_backup(file_path)
        else:
            os.remove(saved)
        write_log(cursor, file_path, 'BASELINE_APPROVED', 'APPROVED', 'LOW', 'fim_monitor',
                  log_details(importance_for(cursor, file_path), report), trusted, current)
    save_seeded(load_seeded() | {norm(path)})
    set_status(cursor, row_id, 'MONITORING', baseline_hash(path, kind))


def restore(cursor, row_id, path, kind, stored):
    """Put the trusted version back, and check it before monitoring resumes."""
    user, ip = requested_by(cursor, path, 'TARGET_RESTORE')

    importance = importance_for(cursor, path)

    def report(title, result, old, new, message, severity):
        failed = severity == "CRITICAL"
        return log_details(importance, report_and_alert(
            tele_card(message, path, [("👤 Admin", user), ("⚠️ Severity", severity)], result),
            path=path, title=title,
            summary=f"{user} requested a restore of {os.path.basename(path)}. Result: {result}.",
            recommendation="Monitoring stays on hold. Check the archive copy before trying again." if failed
                           else "No further action is required.",
            rows=[("Requested by", user), ("IP address", ip), ("File name", os.path.basename(path)),
                  ("File importance", importance)],
            old_hash=old, new_hash=new, severity=severity))

    if stored and baseline_hash(path, kind) != stored:
        set_status(cursor, row_id, 'INTEGRITY_CHANGED', stored)
        write_log(cursor, path, 'RESTORE_FAILED', 'FAILED', 'CRITICAL', 'fim_monitor',
                  report("Restore Failed Report", "FAILED - archived copy does not match baseline",
                         stored, None, "❌ RESTORE FAILED", "CRITICAL"), stored, None)
        return False
    for file_path, current, trusted in mismatches(path):
        if current != DELETED:
            archive(file_path, "EVIDENCE")
        restoring = datetime.now()
        if trusted != DELETED:
            os.makedirs(os.path.dirname(file_path), exist_ok=True)
            shutil.copy2(backup_path(file_path), file_path)
        else:
            os.remove(file_path)
        identity.note_self_write(file_path, restoring)
    if mismatches(path):
        set_status(cursor, row_id, 'INTEGRITY_CHANGED', stored)
        write_log(cursor, path, 'RESTORE_FAILED', 'FAILED', 'CRITICAL', 'fim_monitor',
                  report("Restore Failed Report", "FAILED - verification after restore",
                         stored, None, "❌ RESTORE FAILED", "CRITICAL"), stored, None)
        return False
    set_status(cursor, row_id, 'MONITORING', baseline_hash(path, kind))
    write_log(cursor, path, 'BASELINE_RESTORED', 'RESTORED', 'LOW', 'fim_monitor',
              report("Restore Report", "Trusted version restored and verified", stored,
                     baseline_hash(path, kind), "♻️ FILE RESTORED", "LOW"),
              stored, baseline_hash(path, kind))
    return True


# --- DASHBOARD TARGETS ---
# --- CONTENT CHECK ---
RESCAN_SECONDS = 10   # how often the content of every monitored file is compared
RESCAN_CONFIRM = 3    # extra wait, so the folder watcher handles normal changes first


def rescan_once(reported):
    """One pass over every monitored file. 'reported' holds the changes already handled."""
    with LOCK:
        found = {item for root in [*TARGETS, *WATCH_PATHS] for item in mismatches(root)
                 if is_watched(item[0])}
    reported.intersection_update((path, current) for path, current, _ in found)
    if not found:
        return
    time.sleep(RESCAN_CONFIRM)
    for path, current, trusted in found:
        if (path, current) in reported:
            continue
        # Skip it if the folder watcher has already dealt with this change
        if file_hash(path) != current or file_hash(backup_path(path)) != trusted:
            continue
        reported.add((path, current))
        action = "DELETE" if current == DELETED else "CREATE" if trusted == DELETED else "EDIT"
        handle_change(path, action)


def rescan_forever():
    """The folder watcher only sees a change of file size or time. A change that keeps
    both the same is found here, because the SHA3-256 of the content is compared."""
    reported = set()
    while True:
        time.sleep(RESCAN_SECONDS)
        try:
            rescan_once(reported)
        except Exception as e:
            logging.error(f"Content check error: {e}")


def watch(observer, watches, folder, recursive):
    key = (norm(folder), recursive)
    current = watches.get(key)
    if current is not None:
        if any(e.watch == current and e.is_alive() for e in observer.emitters):
            return
        # The folder was deleted (and maybe made again), so the old watch is dead
        observer.unschedule(watches.pop(key))
    if os.path.isdir(folder):
        watches[key] = observer.schedule(FimHandler(), folder, recursive=recursive)


def process_row(cursor, row, startup):
    """Handle one dashboard item. Returns True if it should be monitored now."""
    row_id, path, kind, state, stored = row
    if state == 'APPROVE_REQUESTED':
        approve(cursor, row_id, path, kind)
        SKIPPED.discard(path)
        return True
    if state == 'RESTORE_REQUESTED':
        if not restore(cursor, row_id, path, kind, stored):
            return False
        SKIPPED.discard(path)
        return True
    if state == 'PATH_NOT_FOUND' and not os.path.exists(path):
        return False

    pending = state == 'PENDING_REGISTRATION'
    if not has_baseline(path):
        if not os.path.exists(path):
            set_status(cursor, row_id, 'PATH_NOT_FOUND', None)
            return False
        fresh_baseline(path)
        set_status(cursor, row_id, 'MONITORING', baseline_hash(path, kind))
    elif pending or startup or path not in TARGETS:
        # Monitoring is resuming: verify against the stored baseline first
        changes = mismatches(path)
        if changes:
            raise_incident(cursor, row_id, path, kind, changes)
            return False
        set_status(cursor, row_id, state if state == 'DRIFT' else 'MONITORING',
                   baseline_hash(path, kind))
        if pending:
            write_log(cursor, path, 'RESUME_VERIFIED', 'VERIFIED', 'LOW', 'fim_monitor',
                      'No changes found. Monitoring resumed.', None, None)
    elif kind == 'folder' and not stored:
        set_status(cursor, row_id, state, baseline_hash(path, kind))
    return True


def check_default_folder(cursor, root, rows):
    """Verify an always-watched folder when monitoring starts."""
    if norm(root) not in load_seeded():
        fresh_baseline(root)
        return
    registered = [r[1] for r in rows]
    for path, current, trusted in mismatches(root):
        if any(inside(path, p) for p in registered):
            continue   # that dashboard item handles it
        # Add it to the list so the Admin can Approve or Restore it
        cursor.execute("INSERT INTO monitored_files (target_path, target_type, monitor_status, "
                       "created_at, updated_at) VALUES (%s, 'file', 'INTEGRITY_CHANGED', NOW(), NOW())",
                       (path,))
        raise_incident(cursor, cursor.lastrowid, path, 'file', [(path, current, trusted)])


def sync_registered_targets(observer, watches, startup=False):
    db = mysql.connector.connect(**DB_CONFIG)
    cursor = db.cursor(buffered=True)
    try:
        cursor.execute("SELECT id, target_path, target_type, monitor_status, sha3_256 FROM monitored_files")
        rows = cursor.fetchall()
        current = {}
        with LOCK:
            on_hold = ('PAUSED', 'STOPPED', 'INTEGRITY_CHANGED', 'APPROVE_REQUESTED', 'RESTORE_REQUESTED')
            SKIPPED.clear()
            SKIPPED.update(r[1] for r in rows if r[3] in on_hold)

            # Only items still on the dashboard keep a baseline; re-adding starts fresh
            registered = {norm(r[1]) for r in rows}
            seeded = load_seeded()
            if seeded - registered:
                save_seeded(seeded & registered)

            for row in rows:
                if row[3] in ('PAUSED', 'STOPPED', 'INTEGRITY_CHANGED'):
                    continue
                try:
                    if process_row(cursor, row, startup):
                        current[row[1]] = row[2]
                except OSError as e:
                    logging.error(f"Cannot check {row[1]}: {e}")
            if startup:
                for root in WATCH_PATHS:
                    check_default_folder(cursor, root, rows)
            TARGETS.clear()
            TARGETS.update(current)
        db.commit()
        # Every pass, so a folder that was deleted and made again is watched again
        for path in current:
            if current[path] == 'folder':
                watch(observer, watches, path, True)
            else:
                watch(observer, watches, os.path.dirname(path), False)
    finally:
        cursor.close()
        db.close()


def protect_logs(last_alert):
    """Seal new audit rows; alert once for each new tampering result."""
    db = mysql.connector.connect(**DB_CONFIG)
    try:
        problems = audit_chain.seal(db)
    finally:
        db.close()
    if problems and problems != last_alert:
        report_and_alert(
            tele_card("🛑 AUDIT LOG TAMPERING", None, [("❗ Finding", p) for p in problems[:5]],
                      f"{len(problems)} problem(s) found. Check the audit log."),
            path="audit_logs", title="Audit Log Tampering Report",
            summary=f"Verification of the audit log hash chain found {len(problems)} problem(s).",
            recommendation="Compare the listed log entries with a trusted database backup and "
                           "review who has access to the database.",
            rows=[("Event type", "LOG TAMPERING"), ("IP address", local_ip())],
            severity="CRITICAL", findings=problems[:20])
    return problems


def audit_health_alert(last):
    """While dual verification is on, say so when Windows auditing stops or returns."""
    db = mysql.connector.connect(**DB_CONFIG)
    try:
        cursor = db.cursor(buffered=True)
        problem = identity.audit_problem(cursor) if identity.enabled(cursor) else ""
        if problem == last:
            return last
        if problem:
            status, severity, title = "AUDIT UNAVAILABLE", "CRITICAL", "⚠️ DUAL VERIFICATION WARNING"
            note = "Changes cannot be verified until this is fixed. They will not be accepted."
        else:
            status, severity, title = "AUDIT RESTORED", "LOW", "✅ WINDOWS AUDITING OK"
            note = "Identity verification is working again, or dual verification was switched off."
        write_log(cursor, "windows_auditing", "AUDIT_HEALTH", status, severity, "fim_monitor",
                  (problem or note)[:255], None, None)
        db.commit()
        send_tele_text(tele_card(title, None, [("❗ Problem", problem)] if problem else [], note))
        return problem
    finally:
        db.close()


def update_heartbeat():
    while True:
        try:
            db = mysql.connector.connect(**DB_CONFIG)
            cur = db.cursor()
            cur.execute("""INSERT INTO system_settings (setting_key, setting_value)
                           VALUES ('agent_last_seen', %s)
                           ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)""",
                        (str(int(time.time())),))
            # Lets the dashboard Start button confirm that the monitor is running
            cur.execute("""UPDATE watchdog_controls
                           SET status = 'RUNNING', last_heartbeat_at = NOW(), last_error = NULL,
                               resume_verify_pending = 0, updated_at = NOW()
                           WHERE service_key = 'global' AND status IN ('STARTING', 'RUNNING')""")
            db.commit()
            cur.close()
            db.close()
        except Exception as e:
            logging.error(f"Heartbeat error: {e}")
        time.sleep(10)


if __name__ == "__main__":
    log_file = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'storage', 'logs', 'monitor.log')
    os.makedirs(os.path.dirname(log_file), exist_ok=True)
    logging.basicConfig(level=logging.INFO, format='%(asctime)s %(message)s',
                        handlers=[logging.StreamHandler(),
                                  logging.FileHandler(log_file, encoding='utf-8')])
    logging.getLogger("mysql.connector").setLevel(logging.WARNING)
    threading.Thread(target=update_heartbeat, daemon=True).start()
    threading.Thread(target=listen_telegram, daemon=True).start()
    observer = Observer()
    watches = {}
    for path in WATCH_PATHS:
        os.makedirs(path, exist_ok=True)
    observer.start()
    verified = False
    last_alert = []
    last_health = ""
    try:
        while True:
            try:
                # The first successful pass verifies everything against the baseline
                sync_registered_targets(observer, watches, startup=not verified)
                if not verified:
                    for path in WATCH_PATHS:
                        watch(observer, watches, path, True)
                    verified = True
                    threading.Thread(target=rescan_forever, daemon=True).start()
                    logging.info("FIM SYSTEM: MONITORING ACTIVE")
            except Exception as e:
                logging.error(f"Target sync loop error: {e}")
            try:
                last_alert = protect_logs(last_alert)
            except Exception as e:
                logging.error(f"Audit chain error: {e}")
            try:
                last_health = audit_health_alert(last_health)
            except Exception as e:
                logging.error(f"Audit health error: {e}")
            time.sleep(5)
    except KeyboardInterrupt:
        observer.stop()
    observer.join()
