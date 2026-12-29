"""Deletion test for the audit log hash chain. Run from the fim_dashboard folder.

It removes the DELETE protection for a short time (like an attacker with full
database access), deletes the newest sealed log row, checks the chain, then puts
the row and the protection back.
"""
import sys
import time

import mysql.connector

import audit_chain

SAVED = "delete_test_backup.sql"   # copy of the protection, kept just in case


def show(label):
    found, total, waiting = audit_chain.verify(db)
    db.commit()
    print(f"\n[{label}] Checked {total} sealed entries, {waiting} not sealed yet.")
    print("\n".join(found) or "PASS: no tampering found.")
    return found


def run(sql, args=()):
    cur.execute(sql, args)
    rows = cur.fetchall() if cur.with_rows else []
    db.commit()
    return rows


db = mysql.connector.connect(**audit_chain.DB_CONFIG)
cur = db.cursor(buffered=True)

if show("1. Before"):
    sys.exit("Stop: the chain already has a problem. Nothing was changed.")

if run("SELECT TABLE_NAME FROM information_schema.KEY_COLUMN_USAGE "
       "WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME='audit_logs'"):
    sys.exit("Stop: another table is linked to audit_logs. Nothing was changed.")

triggers = run("SHOW TRIGGERS LIKE 'audit_logs'")
if not any(t[1] == "DELETE" for t in triggers):
    print("\nNote: no DELETE protection found on audit_logs.")
# INSERT triggers are paused too, so the row goes back exactly as it was
saved = [(t[0], run(f"SHOW CREATE TRIGGER `{t[0]}`")[0][2])
         for t in triggers if t[1] in ("DELETE", "INSERT")]

log_id = run("SELECT log_id FROM audit_chain ORDER BY seq DESC LIMIT 1")[0][0]
cur.execute("SELECT * FROM audit_logs WHERE id=%s", (log_id,))
names = [d[0] for d in cur.description]
original = dict(zip(names, cur.fetchone()))
db.commit()
with open(SAVED, "w", encoding="utf-8") as f:
    f.write("".join(sql + ";\n\n" for _, sql in saved))
    f.write("-- deleted row: " + repr(original) + "\n")
detected = []

try:
    for name, _ in saved:
        run(f"DROP TRIGGER `{name}`")
    run("DELETE FROM audit_logs WHERE id=%s", (log_id,))
    print(f"\nDeleted log id {log_id}")
    detected = show("2. After deleting")
    print("\nWaiting 30 seconds so the monitor can send the Telegram alert...")
    time.sleep(30)
finally:
    if not run("SELECT id FROM audit_logs WHERE id=%s", (log_id,)):
        run("INSERT INTO audit_logs (" + ", ".join(f"`{c}`" for c in names) + ") VALUES ("
            + ", ".join(["%s"] * len(names)) + ")", [original[c] for c in names])
    existing = {r[0] for r in run("SHOW TRIGGERS LIKE 'audit_logs'")}
    for name, sql in saved:
        if name not in existing:
            run(sql)
    print("\nRow restored and protection put back.")

after = show("3. After restore")
ok = bool(detected) and not after
print("\nDELETE TEST:", "PASS" if ok else "CHECK THE OUTPUT ABOVE")
