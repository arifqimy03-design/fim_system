import mysql.connector
import hashlib
import os
import shutil
import time
import getpass
import requests
import socket
import logging
import sys  # Required for Batch File detection
from datetime import datetime
from watchdog.observers.polling import PollingObserver as Observer
from watchdog.events import FileSystemEventHandler
from fpdf import FPDF 

# --- CONFIGURATION ---
WATCH_PATH = r'C:\FIM\Monitor'   
WATCH_BACKUP = r'C:\FIM\Backup'
ARCHIVE_PATH = r'C:\FIM\Archive' 
REPORT_PATH = r'C:\Users\arifq\fim_dashboard\public\reports' 
TELE_TOKEN = "8651569908:AAHO1utzFOrxOmUiQC-xvlysiXJLlavx_OY" 
TELE_CHAT_ID = "8014109002" 
DB_CONFIG = {'host': '127.0.0.1', 'user': 'root', 'password': '', 'database': 'fim_system'}

# --- PDF GENERATOR (STAYING SAME) ---
def generate_pdf_report(file_path, status, user, ip, old_hash, new_hash, archive_id, archive_file, role):
    pdf = FPDF()
    pdf.add_page()
    now = datetime.now().strftime('%d-%m-%Y %H:%M:%S')
    header_color = (150, 0, 0) if role == "UNAUTHORIZED" else (0, 100, 0)
    pdf.set_fill_color(*header_color)
    pdf.rect(0, 0, 210, 35, 'F')
    pdf.set_text_color(255, 255, 255)
    pdf.set_font("Arial", 'B', 16)
    pdf.ln(5)
    title = "FIM UNAUTHORIZED ACCESS REPORT" if role == "UNAUTHORIZED" else "FIM FORENSIC AUDIT REPORT"
    pdf.cell(190, 10, title, ln=True, align='C')
    pdf.set_font("Arial", '', 10)
    pdf.cell(190, 6, f"Case Reference: FIM-{archive_id}", ln=True, align='C')
    pdf.set_text_color(0, 0, 0)
    pdf.ln(15)

    pdf.set_font("Arial", 'B', 11)
    pdf.set_fill_color(230, 230, 230)
    pdf.cell(190, 7, " 1. INCIDENT CONTEXT", ln=True, fill=True)
    pdf.ln(2)
    pdf.set_font("Courier", '', 9)
    pdf.cell(190, 5, f"User Identity : {user} ({ip})", ln=True)
    pdf.cell(190, 5, f"Timestamp     : {now}", ln=True)
    pdf.cell(190, 5, f"Affected File : {os.path.basename(file_path)}", ln=True)
    pdf.cell(190, 5, f"Archive Saved : {archive_file}", ln=True)
    pdf.ln(4)

    pdf.set_font("Arial", 'B', 11)
    pdf.cell(190, 7, " 2. CRYPTOGRAPHIC EVIDENCE (SHA-3)", ln=True, fill=True)
    pdf.ln(2)
    pdf.set_font("Courier", '', 8)
    pdf.multi_cell(190, 5, f"Trusted Hash  : {old_hash}")
    pdf.multi_cell(190, 5, f"Detected Hash : {new_hash}")
    pdf.set_font("Courier", '', 9)
    pdf.cell(190, 5, f"Action Type   : {status.upper()}", ln=True)
    pdf.ln(4)

    pdf.set_font("Arial", 'B', 11)
    pdf.cell(190, 7, " 4. SYSTEM RESOLUTION", ln=True, fill=True)
    pdf.ln(2)
    pdf.set_font("Courier", '', 9)
    pdf.cell(190, 5, f"Status         : {role} ACCESS", ln=True)
    pdf.cell(190, 5, f"Risk Level    : {'HIGH' if role == 'UNAUTHORIZED' else 'LOW'}", ln=True)

    report_name = f"report_{archive_id}.pdf"
    pdf.output(os.path.join(REPORT_PATH, report_name))
    return report_name

# --- MONITORING HANDLER ---
class FimHandler(FileSystemEventHandler):
    def on_any_event(self, event):
        if event.is_directory: return
        mapping = {'modified': 'EDIT', 'created': 'CREATE', 'deleted': 'DELETE', 'moved': 'MOVE'}
        action = mapping.get(event.event_type, event.event_type.upper())
        path = event.dest_path if event.event_type == 'moved' else event.src_path
        self.process(path, action)

    def process(self, src_path, action):
        time.sleep(2)
        full_path = os.path.abspath(src_path)
        file_name = os.path.basename(full_path)
        
        # --- 1. IDENTITY DETECTION (PRIORITIZE BATCH ARGUMENTS) ---
        if len(sys.argv) > 2:
            u_name = sys.argv[1]
            pc_ip = sys.argv[2]
        else:
            u_name = getpass.getuser()
            pc_ip = socket.gethostbyname(socket.gethostname())

        # Clean strings to avoid matching errors
        clean_name = u_name.strip().lower()

        try:
            db = mysql.connector.connect(**DB_CONFIG)
            cursor = db.cursor(buffered=True)
            
            # --- 2. PATH-BASED ACCESS CONTROL LOGIC ---
            is_private_folder = "private monitor" in full_path.lower() #

            if clean_name == "arifq": #
                u_role = "ADMIN"
                status_log = "AUTHORIZED CHANGE (GOLD)"
                severity = "Low"
                tele_emoji = "✅"
            elif clean_name == "staff_user": #
                if is_private_folder: #
                    u_role = "UNAUTHORIZED"
                    status_log = f"UNAUTHORIZED {action} ATTEMPT"
                    severity = "High"
                    tele_emoji = "🚨"
                else:
                    u_role = "STAFF"
                    status_log = "AUTHORIZED CHANGE (STAFF)"
                    severity = "Low"
                    tele_emoji = "✅"
            else:
                u_role = "UNAUTHORIZED"
                status_log = f"CRITICAL: UNKNOWN {action} DETECTED"
                severity = "Critical"
                tele_emoji = "💀"

            # --- 3. CRYPTOGRAPHIC EVIDENCE ---
            current_hash = "DELETED" if action == "DELETE" else "N/A"
            if os.path.exists(full_path):
                with open(full_path, "rb") as f:
                    current_hash = hashlib.sha3_256(f.read()).hexdigest()

            cursor.execute("SELECT sha3_hash FROM file_inventory WHERE file_path = %s", (file_name,))
            inv = cursor.fetchone()
            old_h = inv[0] if inv else "NONE"

            # --- 4. INCIDENT LOGGING & TELEGRAM ---
            if (inv and inv[0] != current_hash) or (not inv and action == "CREATE") or (action == "DELETE"):
                archive_id = str(int(time.time()))
                archive_name = f"{file_name}_ARC-{archive_id}.bak"
                
                if os.path.exists(full_path):
                    shutil.copy2(full_path, os.path.join(ARCHIVE_PATH, archive_name))
                
                pdf = generate_pdf_report(full_path, action, u_name, pc_ip, old_h, current_hash, archive_id, archive_name, u_role)
                
                if pdf:
                    sql = """INSERT INTO audit_logs 
                             (file_path, access_type, status, severity, timestamp, user_name, ip_address, details) 
                             VALUES (%s, %s, %s, %s, NOW(), %s, %s, %s)"""
                    cursor.execute(sql, (full_path, action, status_log, severity, u_name, pc_ip, pdf))
                    db.commit()
                    
                    if u_role == "UNAUTHORIZED":
                        tele_msg = (
                            f"{tele_emoji} {status_log}\n\n"
                            f"📄 File: {file_name}\n"
                            f"👤 PC User: {u_name}\n"
                            f"🖥️ IP: {pc_ip}\n"
                            f"🆔 ID: FIM-{archive_id}"
                        )
                    else:
                        tele_msg = (
                            f"{tele_emoji} {status_log}\n\n"
                            f"🆔 Report ID: FIM-{archive_id}\n"
                            f"📄 File: {file_name}\n"
                            f"👤 User: {u_name} ({u_role})\n"
                            f"🖥️ IP: {pc_ip}\n"
                            f"⌚ Timestamp: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}"
                        )

                    requests.post(f"https://api.telegram.org/bot{TELE_TOKEN}/sendDocument", 
                                  data={'chat_id': TELE_CHAT_ID, 'caption': tele_msg}, 
                                  files={'document': open(os.path.join(REPORT_PATH, pdf), 'rb')})
            db.close()
        except Exception as e: logging.error(f"FIM Error: {e}")

if __name__ == "__main__":
    logging.basicConfig(level=logging.INFO)
    logging.info("FIM ACTIVE")
    obs = Observer()
    # Recursive=True is needed to see the Private Monitor folder!
    obs.schedule(FimHandler(), WATCH_PATH, recursive=True)
    obs.start()
    try:
        while True: time.sleep(1)
    except: obs.stop()
    obs.join()