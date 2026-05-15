import mysql.connector
import hashlib
import os
import shutil
import time
import getpass
import requests
import socket
import logging
import sys
from datetime import datetime
from watchdog.observers.polling import PollingObserver as Observer
from watchdog.events import FileSystemEventHandler
from fpdf import FPDF 

# --- CONFIGURATION ---
WATCH_PATH = r'C:\FIM\Monitor'   
WATCH_BACKUP = r'C:\FIM\BackUp'
ARCHIVE_PATH = r'C:\FIM\Archive' 
REPORT_PATH = r'C:\Users\arifq\fim_dashboard\public\reports' 
TELE_TOKEN = "8651569908:AAHO1utzFOrxOmUiQC-xvlysiXJLlavx_OY" 
TELE_CHAT_ID = "8014109002" 
DB_CONFIG = {'host': '127.0.0.1', 'user': 'root', 'password': '', 'database': 'fim_system'}

# --- SELF-HEALING FUNCTION ---
def restore_original_file(full_path):
    file_name = os.path.basename(full_path)
    # Mapping path ke backup folder yang betul
    if "private monitor" in full_path.lower():
        backup_folder = os.path.join(WATCH_BACKUP, "Private Monitor")
    else:
        backup_folder = WATCH_BACKUP

    backup_file = os.path.join(backup_folder, file_name)

    if os.path.exists(backup_file):
        try:
            time.sleep(1.5) 
            shutil.copy2(backup_file, full_path)
            logging.info(f"🛡️ SELF-HEALING: {file_name} telah dikembalikan ke asal.")
            return True
        except Exception as e:
            logging.error(f"❌ Gagal restore: {e}")
    return False

# --- PDF GENERATOR ---
def generate_pdf_report(file_path, action, user, ip, old_hash, new_hash, archive_id, archive_file, role):
    pdf = FPDF()
    pdf.add_page()
    now = datetime.now().strftime('%d-%m-%Y %H:%M:%S')
    header_color = (150, 0, 0) if role == "UNAUTHORIZED" else (0, 100, 0)
    pdf.set_fill_color(*header_color)
    pdf.rect(0, 0, 210, 35, 'F')
    pdf.set_text_color(255, 255, 255)
    pdf.set_font("Arial", 'B', 16)
    pdf.ln(5)
    pdf.cell(190, 10, "FIM FORENSIC AUDIT REPORT", ln=True, align='C')
    pdf.set_text_color(0, 0, 0)
    pdf.ln(15)
    pdf.set_font("Courier", '', 9)
    pdf.cell(190, 5, f"User Identity : {user} ({ip})", ln=True)
    pdf.cell(190, 5, f"Timestamp     : {now}", ln=True)
    pdf.cell(190, 5, f"Affected File : {os.path.basename(file_path)}", ln=True)
    pdf.cell(190, 5, f"Action Type   : {action}", ln=True)
    pdf.cell(190, 5, f"Access Role   : {role}", ln=True)
    pdf.ln(5)
    pdf.multi_cell(190, 5, f"New Hash (SHA-3): {new_hash}")
    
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
        
        # Detection identiti guna sys.argv dari .bat kau
        if len(sys.argv) > 2:
            u_name = sys.argv[1]
            pc_ip = sys.argv[2]
        else:
            u_name = getpass.getuser()
            pc_ip = socket.gethostbyname(socket.gethostname())

        clean_name = u_name.strip().lower()

        try:
            db = mysql.connector.connect(**DB_CONFIG)
            cursor = db.cursor(buffered=True)
            is_private = "private monitor" in full_path.lower()

            # Tentukan Role & Status
            if clean_name == "arifq": #tukar 
                u_role = "ADMIN"
                status_log = "AUTHORIZED CHANGE (GOLD)" if is_private else "AUTHORIZED CHANGE"
                severity = "Low"
                tele_emoji = "✅"
            else:
                u_role = "UNAUTHORIZED"
                status_log = f"CRITICAL: UNKNOWN {action} DETECTED"
                severity = "Critical"
                tele_emoji = "💀"

            # Ambil Hash Terkini
            current_hash = "DELETED" if action == "DELETE" else "N/A"
            if os.path.exists(full_path):
                with open(full_path, "rb") as f:
                    current_hash = hashlib.sha3_256(f.read()).hexdigest()

            # --- FORCED LOGGING: TIADA LAGI FILTER HASH ---
            archive_id = str(int(time.time()))
            archive_name = f"{file_name}_ARC-{archive_id}.bak"
            
            # Simpan backup attacker/admin punya version sebagai bukti
            if os.path.exists(full_path):
                shutil.copy2(full_path, os.path.join(ARCHIVE_PATH, archive_name))
            
            # Generate PDF & Simpan Database
            pdf_file = generate_pdf_report(full_path, action, u_name, pc_ip, "N/A", current_hash, archive_id, archive_name, u_role)
            
            sql = """INSERT INTO audit_logs 
                     (file_path, access_type, status, severity, timestamp, user_name, ip_address, details) 
                     VALUES (%s, %s, %s, %s, NOW(), %s, %s, %s)"""
            cursor.execute(sql, (full_path, action, status_log, severity, u_name, pc_ip, pdf_file))
            db.commit()
            
            # Hantar Noti Telegram
            tele_msg = f"{tele_emoji} {status_log}\n\n📄 File: {file_name}\n👤 User: {u_name}\n🆔 ID: FIM-{archive_id}"
            requests.post(f"https://api.telegram.org/bot{TELE_TOKEN}/sendDocument", 
                          data={'chat_id': TELE_CHAT_ID, 'caption': tele_msg}, 
                          files={'document': open(os.path.join(REPORT_PATH, pdf_file), 'rb')})

            # --- AUTO-RESTORATION (Hanya untuk Attacker) ---
            if u_role == "UNAUTHORIZED":
                restore_original_file(full_path)

            db.close()
        except Exception as e: 
            logging.error(f"FIM Error: {e}")

if __name__ == "__main__":
    logging.basicConfig(level=logging.INFO)
    logging.info("AFIM SYSTEM: FORCED LOGGING MODE ACTIVE")
    obs = Observer()
    obs.schedule(FimHandler(), WATCH_PATH, recursive=True)
    obs.start()
    try:
        while True: time.sleep(1)
    except: 
        obs.stop()
    obs.join()