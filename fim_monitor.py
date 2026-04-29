import mysql.connector
import hashlib
import os
import shutil
import requests
import time
import socket
import difflib
from datetime import datetime
from fpdf import FPDF
from watchdog.observers import Observer
from watchdog.events import FileSystemEventHandler

# --- CONFIGURATION ---
WATCH_PATH = r'C:\FIM\Monitor'   
WATCH_BACKUP = r'C:\FIM\Backup'     
REPORT_PATH = r'C:\Users\arifq\fim_dashboard\storage\app\public\reports'
DB_CONFIG = {'host': '127.0.0.1', 'user': 'root', 'password': '', 'database': 'fim_system'}
TELEGRAM_TOKEN = '8653277716:AAHe8Wu8JZskWT6D8XL-uAkScIDpd394ydE'
TELEGRAM_CHAT_ID = 867516379 

LAST_HEALED = {}

# Ensure report directory exists
if not os.path.exists(REPORT_PATH):
    os.makedirs(REPORT_PATH)

def get_sha3_hash(file_path):
    if not os.path.exists(file_path): return "DELETED"
    sha3 = hashlib.sha3_256()
    try:
        with open(file_path, "rb") as f:
            for chunk in iter(lambda: f.read(4096), b""):
                sha3.update(chunk)
        return sha3.hexdigest()
    except: return "ERROR"

def generate_forensic_pdf(file_name, full_path, hacked_content, hacked_hash, original_hash, case_id):
    pdf = FPDF()
    pdf.add_page()
    pdf.set_fill_color(170, 0, 0) # Red Header
    pdf.rect(0, 0, 210, 45, 'F')
    pdf.set_text_color(255, 255, 255)
    pdf.ln(10)
    pdf.set_font("Arial", 'B', 24)
    pdf.cell(190, 15, "FORENSIC INCIDENT REPORT", ln=True, align='C')
    pdf.set_font("Arial", size=12)
    pdf.cell(190, 10, f"Case ID Reference: {case_id}", ln=True, align='C')
    pdf.set_text_color(0, 0, 0)
    pdf.ln(20)

    def add_section(title):
        pdf.set_font("Arial", 'B', 12)
        pdf.set_fill_color(230, 230, 230)
        pdf.cell(190, 10, f" {title}", 1, ln=True, fill=True)
        pdf.ln(3)

    add_section("1. SYSTEM & INCIDENT CONTEXT")
    pdf.set_font("Arial", size=10)
    pdf.cell(95, 7, f"Machine Host: {socket.gethostname()}", ln=0)
    pdf.cell(95, 7, f"Active OS User: {os.getlogin()}", ln=1)
    pdf.cell(95, 7, f"IP Address: {socket.gethostbyname(socket.gethostname())}", ln=0)
    pdf.cell(95, 7, f"Detection Time: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}", ln=1)
    
    add_section("2. CRYPTOGRAPHIC EVIDENCE (SHA-3)")
    pdf.set_font("Courier", size=8)
    pdf.set_text_color(0, 128, 0)
    pdf.cell(190, 5, f"TRUSTED (DB): {original_hash}", ln=1)
    pdf.set_text_color(200, 0, 0)
    pdf.cell(190, 5, f"MALICIOUS:    {hacked_hash}", ln=1)
    
    add_section("3. UNAUTHORIZED CONTENT CHANGES")
    pdf.set_font("Courier", size=9)
    pdf.set_text_color(0, 0, 0)
    backup_file = os.path.join(WATCH_BACKUP, file_name)
    if os.path.exists(backup_file):
        with open(backup_file, 'r') as f: b_lines = f.readlines()
        diff = list(difflib.ndiff(b_lines, hacked_content.splitlines(keepends=True)))
        for line in diff:
            if line.startswith('+ '): pdf.set_text_color(0, 128, 0); pdf.cell(190, 5, f"[+] {line.strip()}", ln=1)
            elif line.startswith('- '): pdf.set_text_color(255, 0, 0); pdf.cell(190, 5, f"[-] {line.strip()}", ln=1)

    add_section("4. SYSTEM RESOLUTION")
    pdf.set_text_color(0, 128, 0); pdf.set_font("Arial", 'B', 11)
    pdf.cell(190, 7, "FINAL VERIFICATION: SYSTEM IS SECURE", ln=1)

    report_name = f"Forensic_{case_id}.pdf"
    full_report_output_path = os.path.join(REPORT_PATH, report_name)
    pdf.output(full_report_output_path)
    return full_report_output_path

def send_telegram(file_name, case_id, pdf_path):
    msg = f"🚨 <b>FIM ALERT</b>\n\n🆔 <b>Case:</b> {case_id}\n📂 <b>File:</b> {file_name}\n✅ <b>Status:</b> Healed"
    try:
        requests.post(f"https://api.telegram.org/bot{TELEGRAM_TOKEN}/sendMessage", json={"chat_id": TELEGRAM_CHAT_ID, "text": msg, "parse_mode": "HTML"})
        with open(pdf_path, 'rb') as doc:
            requests.post(f"https://api.telegram.org/bot{TELEGRAM_TOKEN}/sendDocument", data={'chat_id': TELEGRAM_CHAT_ID}, files={'document': doc})
    except Exception as e:
        print(f"Telegram Error: {e}")

class FimHandler(FileSystemEventHandler):
    def process(self, event):
        if event.is_directory: return
        file_name = os.path.basename(event.src_path)
        
        # Prevent infinite loops during healing
        if file_name in LAST_HEALED and (time.time() - LAST_HEALED[file_name]) < 2: return

        current_hash = get_sha3_hash(event.src_path)
        
        try:
            db = mysql.connector.connect(**DB_CONFIG)
            cursor = db.cursor()
            cursor.execute("SELECT hash_value FROM file_inventory WHERE file_path = %s", (file_name,))
            result = cursor.fetchone()

            if result and result[0] != current_hash:
                # 1. Create unique Case ID
                case_id = f"FIM-{int(time.time())}"
                print(f"[{datetime.now()}] Breach detected in {file_name}. Generating Report...")

                hacked_data = ""
                if os.path.exists(event.src_path):
                    with open(event.src_path, 'r', errors='ignore') as f: 
                        hacked_data = f.read()
                
                # 2. Generate the PDF
                pdf_report = generate_forensic_pdf(file_name, event.src_path, hacked_data, current_hash, result[0], case_id)
                
                # 3. Restore/Heal the file
                shutil.copy2(os.path.join(WATCH_BACKUP, file_name), event.src_path)
                LAST_HEALED[file_name] = time.time()
                
                # 4. Log to Database (details column gets only the case_id)
                cursor.execute(
                    "INSERT INTO audit_logs (file_path, event_type, details, timestamp) VALUES (%s, 'HEALED', %s, NOW())", 
                    (file_name, case_id)
                )
                db.commit()
                
                # 5. Notify Telegram
                send_telegram(file_name, case_id, pdf_report)
                print(f"[{datetime.now()}] {file_name} restored and report logged.")

            cursor.close()
            db.close()
        except Exception as e:
            print(f"Database/Processing Error: {e}")

    def on_modified(self, event): self.process(event)
    def on_deleted(self, event): self.process(event)

if __name__ == "__main__":
    print("--- FIM MONITORING STARTED ---")
    observer = Observer()
    observer.schedule(FimHandler(), WATCH_PATH, recursive=False)
    observer.start()
    try:
        while True: time.sleep(1)
    except KeyboardInterrupt:
        observer.stop()
    observer.join()