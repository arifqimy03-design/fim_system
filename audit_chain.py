"""Tamper-evident hash chain for audit_logs (HMAC-SHA3-256).

    python audit_chain.py verify    check the logs (read only)
    python audit_chain.py seal      add new log rows to the chain
"""
import hashlib
import hmac
import json
import os
import secrets
import sys

KEY_FILE = r'C:\FIM\chain.key'    # secret, kept outside the database
HEAD_FILE = r'C:\FIM\chain.head'  # remembers the end of the chain
DB_CONFIG = {'host': '127.0.0.1', 'user': 'root', 'password': '', 'database': 'fim_system'}
GENESIS = "0" * 64


def rows_of(cur, sql):
    cur.execute(sql)
    names = [d[0] for d in cur.description]
    return [dict(zip(names, r)) for r in cur.fetchall()]


def mac(key, data):
    text = json.dumps(data, sort_keys=True, default=str)
    return hmac.new(key, text.encode(), hashlib.sha3_256).hexdigest()


def entry_hash(key, seq, prev, columns, row):
    values = {c: None if row.get(c) is None else str(row.get(c)) for c in columns}
    return mac(key, {"seq": seq, "prev": prev, "row": values})


def load(conn):
    cur = conn.cursor()
    cur.execute("""CREATE TABLE IF NOT EXISTS audit_chain (
                   seq BIGINT PRIMARY KEY, log_id BIGINT NOT NULL UNIQUE,
                   columns_used TEXT NOT NULL, prev_hash CHAR(64) NOT NULL,
                   row_hash CHAR(64) NOT NULL)""")
    chain = rows_of(cur, "SELECT * FROM audit_chain ORDER BY seq")
    logs = {r["id"]: r for r in rows_of(cur, "SELECT * FROM audit_logs ORDER BY id")}
    return cur, chain, logs


def get_key(chain):
    if os.path.exists(KEY_FILE):
        with open(KEY_FILE, "rb") as f:
            return f.read()
    if chain or os.path.exists(HEAD_FILE):
        raise RuntimeError("Chain key file is missing")
    key = secrets.token_bytes(32)
    os.makedirs(os.path.dirname(KEY_FILE) or ".", exist_ok=True)
    with open(KEY_FILE, "wb") as f:
        f.write(key)
    return key


def check(key, chain, logs):
    """Return a list of problems. An empty list means the chain is intact."""
    problems, prev = [], GENESIS
    for number, e in enumerate(chain, 1):
        if e["seq"] != number or e["prev_hash"] != prev:
            problems.append(f"Chain broken at entry {number} (log id {e['log_id']})")
        row = logs.get(e["log_id"])
        if row is None:
            problems.append(f"Log id {e['log_id']} was DELETED")
        elif entry_hash(key, e["seq"], e["prev_hash"], json.loads(e["columns_used"]), row) != e["row_hash"]:
            problems.append(f"Log id {e['log_id']} was MODIFIED")
        prev = e["row_hash"]

    if os.path.exists(HEAD_FILE):
        with open(HEAD_FILE) as f:
            head = json.load(f)
        body = {"count": head["count"], "hash": head["hash"]}
        if head["mac"] != mac(key, body):
            problems.append("Chain head file was altered")
        elif len(chain) < head["count"] or (head["count"] and chain[head["count"] - 1]["row_hash"] != head["hash"]):
            problems.append("Newest chain entries were removed or replaced")
    elif chain:
        problems.append("Chain head file is missing")
    return problems


def seal(conn):
    """Chain any new rows. Returns problems; seals nothing if there are any."""
    cur, chain, logs = load(conn)
    try:
        key = get_key(chain)
        problems = check(key, chain, logs)
        if problems:
            return problems
        done = {e["log_id"] for e in chain}
        count, prev = len(chain), chain[-1]["row_hash"] if chain else GENESIS
        for log_id, row in logs.items():
            if log_id in done:
                continue
            count += 1
            columns = sorted(row)
            digest = entry_hash(key, count, prev, columns, row)
            cur.execute("INSERT INTO audit_chain (seq, log_id, columns_used, prev_hash, row_hash) "
                        "VALUES (%s, %s, %s, %s, %s)",
                        (count, log_id, json.dumps(columns), prev, digest))
            prev = digest
        conn.commit()
        body = {"count": count, "hash": prev}
        with open(HEAD_FILE, "w") as f:
            json.dump({**body, "mac": mac(key, body)}, f)
        return []
    finally:
        cur.close()


def verify(conn):
    cur, chain, logs = load(conn)
    cur.close()
    problems = check(get_key(chain), chain, logs)
    waiting = len(set(logs) - {e["log_id"] for e in chain})
    return problems, len(chain), waiting


if __name__ == "__main__":
    import mysql.connector
    command = sys.argv[1] if len(sys.argv) > 1 else "verify"
    db = mysql.connector.connect(**DB_CONFIG)
    if command == "seal":
        found = seal(db)
        print("\n".join(found) or "Sealed.")
    else:
        found, total, waiting = verify(db)
        print(f"Checked {total} sealed entries, {waiting} not sealed yet.")
        print("\n".join(found) or "PASS: no tampering found.")
    db.close()
    sys.exit(1 if found else 0)