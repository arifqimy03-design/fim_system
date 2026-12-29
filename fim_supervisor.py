import os
import sys
import time
import socket
import logging
import subprocess
import threading
import requests
import mysql.connector

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
WORKER_SCRIPT = os.path.join(BASE_DIR, "fim_monitor.py")

def env_value(name):
    """Read one value from the .env file, so secrets stay out of GitHub."""
    with open(os.path.join(BASE_DIR, ".env"), encoding="utf-8") as env_file:
        for line in env_file:
            if line.startswith(name + "="):
                return line.split("=", 1)[1].strip().strip('"')
    return ""


TELE_TOKEN = env_value("TELEGRAM_BOT_TOKEN")
TELE_CHAT_ID = env_value("TELEGRAM_CHAT_ID")
DB_CONFIG = {'host': '127.0.0.1', 'user': 'root', 'password': '', 'database': 'fim_system'}

worker_proc = None
worker_lock = threading.Lock()
last_offset = None


def send_tele(text: str):
    try:
        requests.post(
            f"https://api.telegram.org/bot{TELE_TOKEN}/sendMessage",
            data={"chat_id": TELE_CHAT_ID, "text": text},
            timeout=10,
        )
    except Exception as e:
        logging.error(f"Supervisor Telegram error: {e}")


def record_interruption(status: str, details: str):
    try:
        db = mysql.connector.connect(**DB_CONFIG)
        cur = db.cursor()
        ip = socket.gethostbyname(socket.gethostname())
        cur.execute(
            """
            INSERT INTO audit_logs
            (file_path, access_type, status, severity, timestamp, user_name, ip_address, details, process_name)
            VALUES (%s, %s, %s, %s, NOW(), %s, %s, %s, %s)
            """,
            (
                WORKER_SCRIPT,
                "SERVICE_RECOVERY",
                status,
                "High",
                "fim_supervisor",
                ip,
                details[:250],
                "fim_supervisor.py",
            ),
        )
        db.commit()
        cur.close()
        db.close()
    except Exception as e:
        logging.error(f"DB interruption log failed: {e}")


def start_worker(reason: str = "Initial start"):
    global worker_proc
    with worker_lock:
        if worker_proc is not None and worker_proc.poll() is None:
            return
        logging.info(f"🚀 Starting fim_moniotr.py ({reason})...")
        worker_proc = subprocess.Popen([sys.executable, WORKER_SCRIPT], cwd=BASE_DIR)


def restart_worker(reason: str):
    global worker_proc
    with worker_lock:
        if worker_proc is not None and worker_proc.poll() is None:
            worker_proc.terminate()
            try:
                worker_proc.wait(timeout=5)
            except subprocess.TimeoutExpired:
                worker_proc.kill()
        worker_proc = subprocess.Popen([sys.executable, WORKER_SCRIPT], cwd=BASE_DIR)

    record_interruption("AUTO_RESTARTED", f"Service restarted: {reason}")
    send_tele(f"🔄 FIM Monitor Restarted\nReason: {reason}\nDowntime hash reconciliation running automatically.")


def get_heartbeat_age() -> int | None:
    try:
        db = mysql.connector.connect(**DB_CONFIG)
        cur = db.cursor()
        cur.execute("SELECT setting_value FROM system_settings WHERE setting_key = 'agent_last_seen' LIMIT 1")
        row = cur.fetchone()
        cur.close()
        db.close()
        if not row or not row[0]:
            return None
        return int(time.time()) - int(row[0])
    except Exception:
        return None


def telegram_command_loop():
    global last_offset
    while True:
        try:
            params = {"timeout": 15}
            if last_offset is not None:
                params["offset"] = last_offset

            resp = requests.get(
                f"https://api.telegram.org/bot{TELE_TOKEN}/getUpdates",
                params=params,
                timeout=25,
            ).json()

            if resp.get("ok"):
                for upd in resp.get("result", []):
                    last_offset = upd["update_id"] + 1
                    msg = upd.get("message") or {}
                    chat_id = str((msg.get("chat") or {}).get("id", ""))
                    text = (msg.get("text") or "").strip().lower()

                    if chat_id != str(TELE_CHAT_ID):
                        continue

                    if text in ("/status", "status"):
                        alive = worker_proc is not None and worker_proc.poll() is None
                        hb_age = get_heartbeat_age()
                        send_tele(
                            f"📡 FIM Status\nProcess Alive: {alive}\nLast Heartbeat Age: {hb_age}s\nMonitoring Mode: LOCKED ON"
                        )
                    elif text in ("/restart", "/reconcile", "restart", "reconcile"):
                        restart_worker(f"Remote Telegram command: {text}")
                    elif text:
                        send_tele("Allowed commands: /status, /restart, /reconcile")
        except Exception as e:
            logging.error(f"Telegram poll error: {e}")
            time.sleep(5)


if __name__ == "__main__":
    logging.basicConfig(level=logging.INFO, format="%(asctime)s %(message)s")
    start_worker("Supervisor boot")
    threading.Thread(target=telegram_command_loop, daemon=True).start()

    while True:
        time.sleep(8)
        crashed = worker_proc is None or worker_proc.poll() is not None
        hb_age = get_heartbeat_age()
        hung = hb_age is not None and hb_age > 25

        if crashed or hung:
            reason = "Process exited unexpectedly" if crashed else f"Heartbeat stale ({hb_age}s)"
            logging.warning(f"⚠️ Failure detected: {reason}")
            record_interruption("SERVICE_INTERRUPTED", reason)
            send_tele(f"⚠️ FIM Failure Detected\nReason: {reason}\nAttempting automatic restart...")
            restart_worker(reason)
