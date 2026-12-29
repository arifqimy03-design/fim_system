import hashlib
import json
import os
import sys
import time
from pathlib import Path
from typing import Any

import mysql.connector
from watchdog.events import FileSystemEventHandler
from watchdog.observers import Observer


def load_dotenv_fallback(env_path: Path) -> None:
    if not env_path.exists():
        return
    for raw_line in env_path.read_text(encoding="utf-8").splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, val = line.split("=", 1)
        key = key.strip()
        val = val.strip().strip('"').strip("'")
        os.environ.setdefault(key, val)


def sha3_256_file(path: str) -> str:
    h = hashlib.sha3_256()
    with open(path, "rb") as f:
        for chunk in iter(lambda: f.read(65536), b""):
            h.update(chunk)
    return h.hexdigest()


def build_folder_manifest(folder_path: str) -> dict[str, str]:
    manifest: dict[str, str] = {}
    root = Path(folder_path)
    if not root.exists() or not root.is_dir():
        return manifest
    for file_path in sorted(root.rglob("*")):
        if file_path.is_file():
            rel = str(file_path.relative_to(root)).replace("\\", "/")
            manifest[rel] = sha3_256_file(str(file_path))
    return manifest


def connect_db():
    return mysql.connector.connect(
        host=os.getenv("DB_HOST", "127.0.0.1"),
        port=int(os.getenv("DB_PORT", "3306")),
        user=os.getenv("DB_USERNAME", "root"),
        password=os.getenv("DB_PASSWORD", ""),
        database=os.getenv("DB_DATABASE", "fim_system"),
        autocommit=False,
    )


def update_control(
    conn,
    service_key: str,
    status: str,
    pid: int,
    heartbeat: bool = True,
    last_error: str | None = None,
    clear_verify: bool = False,
) -> None:
    sql = """
        UPDATE watchdog_controls
        SET status = %s,
            pid = %s,
            last_heartbeat_at = CASE WHEN %s THEN NOW() ELSE last_heartbeat_at END,
            last_error = %s,
            resume_verify_pending = CASE WHEN %s THEN 0 ELSE resume_verify_pending END,
            updated_at = NOW()
        WHERE service_key = %s
    """
    with conn.cursor() as cur:
        cur.execute(
            sql,
            (
                status,
                pid,
                1 if heartbeat else 0,
                last_error,
                1 if clear_verify else 0,
                service_key,
            ),
        )
    conn.commit()


def fetch_control_state(conn, service_key: str) -> dict[str, Any]:
    with conn.cursor(dictionary=True) as cur:
        cur.execute(
            "SELECT status, resume_verify_pending FROM watchdog_controls WHERE service_key = %s LIMIT 1",
            (service_key,),
        )
        row = cur.fetchone()
    return row or {"status": "STOPPED", "resume_verify_pending": 0}


def fetch_targets(conn, targets_table: str) -> list[dict[str, Any]]:
    allowed_tables = {"monitored_files", "monitored_targets"}
    table_name = targets_table if targets_table in allowed_tables else "monitored_files"
    with conn.cursor(dictionary=True) as cur:
        cur.execute(f"SELECT * FROM `{table_name}`")
        return cur.fetchall()


def insert_incident(
    conn,
    audit_table: str,
    target_id: int | None,
    target_path: str,
    incident_type: str,
    details: str,
) -> None:
    allowed_audit_tables = {"audit_logs"}
    table_name = audit_table if audit_table in allowed_audit_tables else "audit_logs"
    severity = "HIGH" if incident_type in ("INTEGRITY_MISMATCH", "DELETED", "FOLDER_MISSING") else "MEDIUM"

    try:
        with conn.cursor() as cur:
            cur.execute(
                f"""
                INSERT INTO `{table_name}` (
                    file_path,
                    access_type,
                    status,
                    severity,
                    timestamp,
                    user_name,
                    ip_address,
                    details,
                    hash_prev,
                    hash_new,
                    process_name
                )
                VALUES (%s, %s, 'OPEN', %s, NOW(), 'watchdog-service', '127.0.0.1', %s, NULL, NULL, 'watchdog_service.py')
                """,
                (target_path, incident_type, severity, f"[target_id={target_id}] {details}"),
            )
        conn.commit()
    except Exception as exc:
        conn.rollback()
        print(f"[WARN] Failed to insert audit incident for {target_path}: {exc}", flush=True)


def run_post_downtime_verification(conn, audit_table: str, targets: list[dict[str, Any]]) -> None:
    for target in targets:
        target_id = target.get("id")
        target_type = str(target.get("target_type") or "file").lower()
        target_path = str(target.get("target_path") or "")
        baseline_hash = target.get("sha3_256") or target.get("baseline_hash")
        manifest_raw = target.get("manifest_json") or target.get("folder_manifest")

        if not target_path:
            continue

        if target_type == "folder":
            baseline_manifest: dict[str, str] = {}
            if isinstance(manifest_raw, str) and manifest_raw.strip():
                try:
                    parsed = json.loads(manifest_raw)
                    if isinstance(parsed, dict):
                        baseline_manifest = {str(k): str(v) for k, v in parsed.items()}
                except json.JSONDecodeError:
                    baseline_manifest = {}

            if not Path(target_path).exists():
                insert_incident(
                    conn,
                    audit_table,
                    target_id,
                    target_path,
                    "FOLDER_MISSING",
                    "Monitored folder missing after downtime.",
                )
                continue

            current_manifest = build_folder_manifest(target_path)
            if baseline_manifest:
                for rel_path, base_hash in baseline_manifest.items():
                    if rel_path not in current_manifest:
                        insert_incident(
                            conn,
                            audit_table,
                            target_id,
                            f"{target_path}/{rel_path}",
                            "DELETED",
                            "File deleted during Watchdog downtime.",
                        )
                    elif current_manifest[rel_path] != base_hash:
                        insert_incident(
                            conn,
                            audit_table,
                            target_id,
                            f"{target_path}/{rel_path}",
                            "INTEGRITY_MISMATCH",
                            "File modified during Watchdog downtime (baseline preserved).",
                        )
                for rel_path in current_manifest:
                    if rel_path not in baseline_manifest:
                        insert_incident(
                            conn,
                            audit_table,
                            target_id,
                            f"{target_path}/{rel_path}",
                            "CREATED",
                            "New file detected during Watchdog downtime.",
                        )
        else:
            if not Path(target_path).exists():
                insert_incident(
                    conn,
                    audit_table,
                    target_id,
                    target_path,
                    "DELETED",
                    "File deleted during Watchdog downtime.",
                )
                continue
            if baseline_hash:
                current_hash = sha3_256_file(target_path)
                if current_hash != baseline_hash:
                    insert_incident(
                        conn,
                        audit_table,
                        target_id,
                        target_path,
                        "INTEGRITY_MISMATCH",
                        f"Post-downtime SHA3-256 mismatch (baseline preserved): {current_hash[:16]}...",
                    )


class WatchdogEventHandler(FileSystemEventHandler):
    def __init__(self, conn, audit_table: str, targets_by_path: dict[str, dict[str, Any]]):
        self.conn = conn
        self.audit_table = audit_table
        self.targets_by_path = targets_by_path

    def _match_target(self, src_path: str) -> dict[str, Any] | None:
        norm_src = os.path.normcase(os.path.abspath(src_path))
        if norm_src in self.targets_by_path:
            return self.targets_by_path[norm_src]
        for t_path, t_row in self.targets_by_path.items():
            if norm_src.startswith(t_path + os.sep):
                return t_row
        return None

    def on_created(self, event):
        if event.is_directory:
            return
        matched = self._match_target(event.src_path)
        if matched:
            insert_incident(
                self.conn,
                self.audit_table,
                matched.get("id"),
                event.src_path,
                "CREATED",
                "File created while Watchdog running.",
            )

    def on_modified(self, event):
        if event.is_directory:
            return
        matched = self._match_target(event.src_path)
        if not matched:
            return
        baseline = matched.get("sha3_256") or matched.get("baseline_hash")
        if matched.get("target_type") == "file" and baseline and os.path.exists(event.src_path):
            current = sha3_256_file(event.src_path)
            if current != baseline:
                insert_incident(
                    self.conn,
                    self.audit_table,
                    matched.get("id"),
                    event.src_path,
                    "INTEGRITY_MISMATCH",
                    f"File modified (baseline preserved): {current[:16]}...",
                )

    def on_deleted(self, event):
        if event.is_directory:
            return
        matched = self._match_target(event.src_path)
        if matched:
            insert_incident(
                self.conn,
                self.audit_table,
                matched.get("id"),
                event.src_path,
                "DELETED",
                "File deleted while Watchdog running.",
            )

    def on_moved(self, event):
        if event.is_directory:
            return
        matched = self._match_target(event.src_path)
        dest_path = getattr(event, "dest_path", "")
        insert_incident(
            self.conn,
            self.audit_table,
            matched.get("id") if matched else None,
            event.src_path,
            "MOVE_RENAME",
            f"Moved/renamed to {dest_path}",
        )


def main() -> int:
    project_root = Path(__file__).resolve().parent
    load_dotenv_fallback(project_root / ".env")

    service_key = os.getenv("FIM_WATCHDOG_SERVICE_KEY", "global")
    targets_table = os.getenv("FIM_MONITORED_TARGETS_TABLE", "monitored_files")
    audit_table = os.getenv("FIM_AUDIT_LOG_TABLE", "audit_logs")
    heartbeat_interval = int(os.getenv("FIM_WATCHDOG_HEARTBEAT_INTERVAL_SECONDS", "10"))

    pid = os.getpid()
    conn = None
    observer = Observer()

    try:
        conn = connect_db()
        ctrl = fetch_control_state(conn, service_key)
        targets = fetch_targets(conn, targets_table)

        targets_by_path: dict[str, dict[str, Any]] = {}
        watched_dirs: set[tuple[str, bool]] = set()

        for t in targets:
            t_path = str(t.get("target_path") or "").strip()
            if not t_path:
                continue
            norm_path = os.path.normcase(os.path.abspath(t_path))
            targets_by_path[norm_path] = t

            p = Path(t_path)
            if p.exists():
                watch_dir = str(p if p.is_dir() else p.parent)
                recursive = p.is_dir()
                watched_dirs.add((os.path.normcase(os.path.abspath(watch_dir)), recursive))

        handler = WatchdogEventHandler(conn, audit_table, targets_by_path)
        for watch_dir, recursive in watched_dirs:
            if os.path.exists(watch_dir):
                observer.schedule(handler, watch_dir, recursive=recursive)

        observer.start()
        update_control(conn, service_key, "RUNNING", pid, heartbeat=True, last_error=None)

        if bool(ctrl.get("resume_verify_pending")):
            run_post_downtime_verification(conn, audit_table, targets)
            update_control(conn, service_key, "RUNNING", pid, heartbeat=True, clear_verify=True)

        last_heartbeat = time.monotonic()
        while True:
            current_ctrl = fetch_control_state(conn, service_key)
            current_status = str(current_ctrl.get("status") or "STOPPED").upper()
            if current_status in ("STOPPING", "STOPPED"):
                break

            now = time.monotonic()
            if now - last_heartbeat >= heartbeat_interval:
                update_control(conn, service_key, "RUNNING", pid, heartbeat=True)
                last_heartbeat = now

            time.sleep(1.0)

        return 0
    except Exception as exc:
        err_msg = str(exc)
        print(f"[ERROR] Watchdog service failed: {err_msg}", file=sys.stderr, flush=True)
        if conn is not None:
            try:
                update_control(conn, service_key, "ERROR", pid, heartbeat=False, last_error=err_msg)
            except Exception:
                pass
        return 1
    finally:
        try:
            observer.stop()
            observer.join(timeout=5)
        except Exception:
            pass
        if conn is not None:
            try:
                conn.close()
            except Exception:
                pass


if __name__ == "__main__":
    raise SystemExit(main())
