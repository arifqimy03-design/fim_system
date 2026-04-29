import mysql.connector
import hashlib
import zipfile
import os
import shutil
import requests
from datetime import datetime
import time

# --- CONFIGURATION ---
# Ensure these folders exist on your PC
WATCH_PATH = r'C:\AFIM\Monitor'   
BACKUP_PATH = r'C:\AFIM\Backup'     
DB_CONFIG = {
    'host': '127.0.0.1',
    'user': 'root',
    'password': '',
    'database': 'fim_system'
}

# --- TELEGRAM SETTINGS ---
TELEGRAM_TOKEN = '8653277716:AAHe8Wu8JZskWT6D8XL-uAkScIDpd394ydE'
TELEGRAM_CHAT_ID = '867516379'

def send_telegram_alert(activity, file_path, risk, status):
    """Sends a formatted security notification to your Telegram bot."""
    date_str = datetime.now().strftime("%Y-%m-%d")
    time_str = datetime.now().strftime("%H:%M:%S")
    
    message = (
        f"🚨 *AFIM SECURITY ALERT*\n\n"
        f"🆔 *Activity:* {activity}\n"
        f"📅 *Date:* {date_str}\n"
        f"⏰ *Time:* {time_str}\n"
        f"📂 *File:* {file_path}\n"
        f"⚠️ *Risk Level:* {risk}\n"
        f"✅ *Status:* {status}\n\n"
        f"🔗 [Open Dashboard](http://127.0.0.1:8000)"
    )
    
    url = f"https://api.telegram.org/bot{TELEGRAM_TOKEN}/sendMessage"
    try:
        requests.post(url, json={"chat_id": TELEGRAM_CHAT_ID, "text": message, "parse_mode": "Markdown"})
    except Exception as e:
        print(f"Telegram Notification Error: {e}")

def get_sha3_hash(file_path):
    """Generates SHA-3 256 hash for file integrity verification."""
    sha3 = hashlib.sha3_256()
    with open(file_path, "rb") as f:
        for chunk in iter(lambda: f.read(4096), b""):
            sha3.update(chunk)
    return sha3.hexdigest()

def monitor_and_heal():
    print(f"[{datetime.now()}] AFIM Guard is scanning...")
    try:
        db = mysql.connector.connect(**DB_CONFIG)
        cursor = db.cursor()

        # Iterate through the monitored folder
        for file_name in os.listdir(WATCH_PATH):
            full_path = os.path.join(WATCH_PATH, file_name)
            backup_file = os.path.join(BACKUP_PATH, file_name)

            if os.path.isdir(full_path): continue

            # 1. Calculate Current Hash
            current_hash = get_sha3_hash(full_path)

            # 2. Compare against Database Inventory
            cursor.execute("SELECT hash_value FROM file_inventory WHERE file_path = %s", (file_name,))
            result = cursor.fetchone()

            if result is None:
                # ACTION: New File found (Moderate Risk)
                print(f"New file detected: {file_name}")
                cursor.execute("INSERT INTO file_inventory (file_path, hash_value, last_checked) VALUES (%s, %s, %s)", 
                               (file_name, current_hash, datetime.now()))
                send_telegram_alert("New File Detected", file_name, "MODERATE", "Added to Inventory")
                
            elif result[0] != current_hash:
                # ACTION: Tampering detected (High Risk)
                print(f"CRITICAL: {file_name} has been modified! Initializing Self-Healing...")
                
                # 3. SELF-HEALING: Overwrite tampered file with clean backup
                if os.path.exists(backup_file):
                    shutil.copy2(backup_file, full_path)
                    status_msg = "RESTORED (Back to Normal)"
                    event_label = "HEALED"
                else:
                    status_msg = "FAILED (No Backup Copy Found)"
                    event_label = "TAMPER_ALERT"

                # 4. Update Laravel Audit Logs & Send Alert
                cursor.execute(
                    "INSERT INTO audit_logs (file_path, event_type, details, timestamp) VALUES (%s, %s, %s, %s)",
                    (file_name, event_label, status_msg, datetime.now())
                )
                send_telegram_alert("Unauthorized File Change", file_name, "HIGH", status_msg)

        db.commit()
        cursor.close()
        db.close()
        print(f"[{datetime.now()}] Scan successful. Dashboard synced.")

    except Exception as e:
        print(f"Monitor Loop Error: {e}")

if __name__ == "__main__":
    # Monitor runs every 30 seconds for real-time protection
    print("--- AFIM SYSTEM ONLINE ---")
    while True:
        monitor_and_heal()
        time.sleep(30)