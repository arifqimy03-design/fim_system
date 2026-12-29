"""Tamper test for the audit log hash chain. Run from the fim_dashboard folder.

It removes the UPDATE protection for a short time (like an attacker with full
database access), changes one log row, checks the chain, then puts the row and
the protection back.
"""
import sys
import time

import mysql.connector

import audit_chain

SAVED = "tamper_trigger_backup.sql"   # copy of the protection, kept just in case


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

triggers = [r for r in run("SHOW TRIGGERS LIKE 'audit_logs'") if r[1] == "UPDATE"]
if not triggers:
    sys.exit("Stop: no UPDATE protection found on audit_logs. Nothing was changed.")
saved = [(t[0], run(f"SHOW CREATE TRIGGER `{t[0]}`")[0][2]) for t in triggers]
with open(SAVED, "w", encoding="utf-8") as f:
    f.write("".join(sql + ";\n\n" for _, sql in saved))

log_id = run("SELECT log_id FROM audit_chain ORDER BY seq DESC LIMIT 1")[0][0]
cur.execute("SELECT * FROM audit_logs WHERE id=%s", (log_id,))
names = [d[0] for d in cur.description]
original = dict(zip(names, cur.fetchone()))
db.commit()
fake = "HIGH" if original["severity"] != "HIGH" else "LOW"
detected = []

try:
    for name, _ in saved:
        run(f"DROP TRIGGER `{name}`")
    run("UPDATE audit_logs SET severity=%s WHERE id=%s", (fake, log_id))
    print(f"\nChanged log id {log_id}: severity {original['severity']} -> {fake}")
    detected = show("2. After tampering")
    print("\nWaiting 30 seconds so the monitor can send the Telegram alert...")
    time.sleep(30)
finally:
    # put every column back exactly, then put the protection back
    columns = [c for c in names if c != "id"]
    run("UPDATE audit_logs SET " + ", ".join(f"`{c}`=%s" for c in columns) + " WHERE id=%s",
        [original[c] for c in columns] + [log_id])
    existing = {r[0] for r in run("SHOW TRIGGERS LIKE 'audit_logs'")}
    for name, sql in saved:
        if name not in existing:
            run(sql)
    print("\nRow restored and protection put back.")

after = show("3. After restore")
try:
    run("UPDATE audit_logs SET severity=%s WHERE id=%s", (fake, log_id))
    blocked = False
except mysql.connector.Error as e:
    blocked = True
    print(f"\n[4. Protection] {e.msg}")
ok = bool(detected) and not after and blocked
print("\nTAMPER TEST:", "PASS" if ok else "CHECK THE OUTPUT ABOVE")
