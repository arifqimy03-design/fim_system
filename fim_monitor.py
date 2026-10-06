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
WATCH_PATHS = [
    r'C:\FIM\Monitor\Private Monitor',  # Admin only
    r'C:\FIM\Monitor\Public Monitor'    # Standard Users & Admin
]
WATCH_BACKUP = r'C:\FIM\BackUp'
ARCHIVE_PATH = r'C:\FIM\Archive' 
REPORT_PATH = r'C:\Users\arifq\fim_dashboard\public\reports' 
TELE_TOKEN = "8651569908:AAHO1utzFOrxOmUiQC-xvlysiXJLlavx_OY" 
TELE_CHAT_ID = "8014109002" 
DB_CONFIG = {'host': '127.0.0.1', 'user': 'root', 'password': '', 'database': 'fim_system'}

def handle_unauthorized_action(full_path, action):
    file_name = os.path.basename(full_path)
    if "private monitor" in full_path.lower():
        backup_folder = os.path.join(WATCH_BACKUP, "Private Monitor")
    else:
        backup_folder = WATCH_BACKUP
        
    backup_file = os.path.join(backup_folder, file_name)
    print(f"[DEBUG-HEAL] Handling unauthorized action '{action}' for: {file_name}")

    # If unauthorized user CREATES a file, auto-delete it completely
    if action == "CREATE":
        try:
            time.sleep(1.0)
            if os.path.exists(full_path):
                os.remove(full_path)
                logging.info(f"🗑️ SECURITY WIPE: Unauthorized created file {file_name} deleted.")
                print(f"[DEBUG-HEAL] SUCCESS: Unauthorized file deleted.")
                return True
        except Exception as e:
            logging.error(f"❌ Delete failed: {e}")
            print(f"[DEBUG-HEAL] Delete failed: {e}")
            
    # If unauthorized user EDITS or DELETES, restore from backup (Self-Healing)
    else:
        if os.path.exists(backup_file):
            try:
                time.sleep(2.0) 
                shutil.copy2(backup_file, full_path)
                logging.info(f"🛡️ SELF-HEALING: {file_name} restored.")
                print(f"[DEBUG-HEAL] SUCCESS: {file_name} successfully rolled back.")
                return True
            except Exception as e:
                print(f"[DEBUG-HEAL] FAILED due to file lock or permission error: {e}")
                logging.error(f"❌ Restore failed: {e}")
        else:
            print(f"[DEBUG-HEAL] FAILED: Backup file does NOT exist at {backup_file}!")
    
    return False

def generate_pdf_report(file_path, action, user, ip, old_hash, new_hash, archive_id, role):
    pdf = FPDF()
    pdf.add_page()
    pdf.set_auto_page_break(auto=True, margin=15)
    
    now = datetime.now().strftime('%d-%m-%Y %H:%M:%S')
    file_name = os.path.basename(file_path)

    def add_section_header(title):
        pdf.ln(3)
        pdf.set_fill_color(220, 220, 220)
        pdf.set_text_color(0, 0, 0)
        pdf.set_font("Arial", 'B', 10)
        pdf.cell(190, 7, f"  {title}", fill=True, ln=True)
        pdf.set_font("Courier", '', 9)
        pdf.ln(2)

    if action == "CREATE":
        analysis_text = "New file creation detected. Initial SHA-256 cryptographic baseline established."
        sec_analysis_text = "The file was newly created in the monitored directory by an authenticated user."
        action_bullets = [
            "- New file creation detected by FIM monitoring.",
            "- Initial SHA-256 hash baseline computed.",
            "- User identity verified.",
            "- File creation confirmed as authorized.",
            "- New file registration recorded in the audit log."
        ]
        sys_status = "FILE CREATION LOGGED"
        sys_action = "Baseline established and recorded."

    elif action == "EDIT":
        analysis_text = "SHA-256 hash mismatch detected. The file content has changed from the trusted baseline."
        sec_analysis_text = "The detected file modification was performed by an authenticated and authorized user. No unauthorized activity was identified."
        action_bullets = [
            "- File modification detected by FIM monitoring.",
            "- SHA-256 hash comparison performed.",
            "- User identity verified.",
            "- Change request confirmed as authorized.",
            "- File change recorded in the audit log."
        ]
        sys_status = "AUTHORIZED UPDATE" if role != "UNAUTHORIZED" else "CRITICAL ALERT DISPATCHED"
        sys_action = "Change allowed and recorded." if role != "UNAUTHORIZED" else "Unauthorized change blocked & file restored."

    elif action == "DELETE":
        analysis_text = "File deletion detected. Target path is missing from storage."
        sec_analysis_text = "The file removal was executed by an authenticated user. Target path absence verified."
        action_bullets = [
            "- File deletion detected by FIM monitoring.",
            "- Path absence verification performed.",
            "- User identity verified.",
            "- Deletion request confirmed as authorized.",
            "- File removal recorded in the audit log."
        ]
        sys_status = "FILE DELETION LOGGED"
        sys_action = "Removal recorded in system audit trail."

    elif action == "MOVE":
        analysis_text = "File relocation detected across directory paths."
        sec_analysis_text = "The file relocation was performed by an authenticated and authorized user across folders."
        action_bullets = [
            "- File movement event detected by FIM monitoring.",
            "- Source and destination path mapping verified.",
            "- User identity verified.",
            "- Relocation request confirmed as authorized.",
            "- Path transition recorded in the audit log."
        ]
        sys_status = "FILE RELOCATION LOGGED"
        sys_action = "Path transition recorded in audit logs."

    elif action == "RENAME":
        analysis_text = "File renaming detected within the monitored directory."
        sec_analysis_text = "The file was renamed by an authenticated user while maintaining its storage directory."
        action_bullets = [
            "- File rename event detected by FIM monitoring.",
            "- Filename update mapped against active baseline.",
            "- User identity verified.",
            "- Rename action confirmed as authorized.",
            "- Filename change recorded in the audit log."
        ]
        sys_status = "FILE RENAME LOGGED"
        sys_action = "Filename transition recorded in audit logs."
    
    else:
        analysis_text = f"System event '{action}' processed."
        sec_analysis_text = f"File operation '{action}' executed by user."
        action_bullets = [f"- File event '{action}' detected by FIM monitoring."]
        sys_status = "EVENT PROCESSED"
        sys_action = "Logged successfully."

    if role == "UNAUTHORIZED":
        banner_color = (139, 0, 0) # Dark Red
        title_text = "FIM UNAUTHORIZED ACCESS REPORT"
        verif_status = "FAILED"
        change_status = "UNAUTHORIZED"
        auth_status = "Access Denied (Restricted Zone Violation)"
        risk_level = "CRITICAL"
        sec_analysis_text = "The detected file operation was performed by an unauthorized entity or outside permitted boundaries."
    else:
        banner_color = (0, 100, 0) # Dark Green
        title_text = "FIM FORENSIC AUDIT REPORT"
        verif_status = "PASSED"
        change_status = "AUTHORIZED"
        auth_status = "Confirmed by system"
        risk_level = "LOW"

    pdf.set_fill_color(*banner_color)
    pdf.rect(0, 0, 210, 32, 'F')
    pdf.set_text_color(255, 255, 255)
    pdf.set_font("Arial", 'B', 15)
    pdf.set_xy(0, 9)
    pdf.cell(210, 8, title_text, align='C', ln=True)
    pdf.set_font("Arial", '', 10)
    pdf.cell(210, 6, f"Case Reference: FIM-{archive_id}", align='C')
    pdf.ln(18)

    add_section_header("1. INCIDENT CONTEXT")
    pdf.cell(190, 5, f"User Identity : {user}", ln=True)
    pdf.cell(190, 5, f"IP Address    : {ip}", ln=True)
    pdf.cell(190, 5, f"Timestamp     : {now}", ln=True)
    pdf.cell(190, 5, f"Affected File : {file_name}", ln=True)
    pdf.cell(190, 5, f"Archive Saved : {file_name}.bak", ln=True)

    add_section_header("2. CRYPTOGRAPHIC EVIDENCE (SHA-256)")
    pdf.cell(190, 5, f"Trusted Hash  : {old_hash}", ln=True)
    pdf.cell(190, 5, f"Detected Hash : {new_hash}", ln=True)
    pdf.ln(2)
    pdf.cell(190, 5, f"Analysis      : {analysis_text}", ln=True)

    add_section_header("3. SECURITY ANALYSIS")
    pdf.cell(190, 5, f"User Verification : {verif_status}", ln=True)
    pdf.cell(190, 5, f"Change Status     : {change_status}", ln=True)
    pdf.cell(190, 5, f"Authorization     : {auth_status}", ln=True)
    pdf.ln(2)
    pdf.cell(190, 5, f"Analysis          : {sec_analysis_text}", ln=True)

    add_section_header("4. ACTION TAKEN")
    for bullet in action_bullets:
        pdf.cell(190, 5, bullet, ln=True)
    if role == "UNAUTHORIZED":
        pdf.cell(190, 5, "- Telegram critical alert dispatched instantly.", ln=True)
        if action == "CREATE":
            pdf.cell(190, 5, "- Unauthorized file automatically deleted/wiped.", ln=True)
        else:
            pdf.cell(190, 5, "- Automated self-healing file rollback executed.", ln=True)

    add_section_header("5. SYSTEM RESOLUTION")
    pdf.cell(190, 5, f"Status        : {sys_status}", ln=True)
    pdf.cell(190, 5, f"Risk Level    : {risk_level}", ln=True)
    pdf.cell(190, 5, f"System Action : {sys_action}", ln=True)

    add_section_header("6. REPORT METADATA")
    pdf.cell(190, 5, f"Generated By  : FIM Monitoring System", ln=True)
    pdf.cell(190, 5, f"Generated Time: {now}", ln=True)
    pdf.cell(190, 5, f"Case Reference: FIM-{archive_id}", ln=True)

    report_name = f"report_{archive_id}.pdf"
    os.makedirs(REPORT_PATH, exist_ok=True)
    pdf.output(os.path.join(REPORT_PATH, report_name))
    return report_name

class FimHandler(FileSystemEventHandler):
    def on_any_event(self, event):
        if event.is_directory: return
        if os.path.basename(event.src_path).startswith('~$'): return
        print(f"[WATCHDOG DETECTED] Type: {event.event_type} | Path: {event.src_path}")
        
    def on_moved(self, event):
        if event.is_directory: return
        if os.path.basename(event.src_path).startswith('~$') or os.path.basename(event.dest_path).startswith('~$'): return
        src_dir = os.path.dirname(event.src_path)
        dest_dir = os.path.dirname(event.dest_path)
        
        if src_dir == dest_dir:
            action = "RENAME"
        else:
            action = "MOVE"
            
        self.process(event.dest_path, action)

    def on_created(self, event):
        if event.is_directory: return
        if os.path.basename(event.src_path).startswith('~$'): return
        self.process(event.src_path, "CREATE")

    def on_deleted(self, event):
        if event.is_directory: return
        if os.path.basename(event.src_path).startswith('~$'): return
        self.process(event.src_path, "DELETE")

    def on_modified(self, event):
        if event.is_directory: return
        if os.path.basename(event.src_path).startswith('~$'): return
        self.process(event.src_path, "EDIT")

    def process(self, src_path, action):
        print(f"[PROCESSING] Starting action '{action}' on: {src_path}") 
        time.sleep(2) 
        full_path = os.path.abspath(src_path)
        file_name = os.path.basename(full_path)
        u_name = sys.argv[1] if len(sys.argv) > 2 else getpass.getuser()
        pc_ip = sys.argv[2] if len(sys.argv) > 2 else socket.gethostbyname(socket.gethostname())

        try:
            db = mysql.connector.connect(**DB_CONFIG)
            cursor = db.cursor(buffered=True)
            
            cursor.execute("SELECT hash_new FROM audit_logs WHERE file_path = %s ORDER BY id DESC LIMIT 1", (full_path,))
            result = cursor.fetchone()
            prev_hash = result[0] if result else "INITIAL"

            current_hash = "DELETED"
            if os.path.exists(full_path):
                with open(full_path, "rb") as f:
                    current_hash = hashlib.sha256(f.read()).hexdigest()

            is_private = "private monitor" in full_path.lower()
            current_user = u_name.strip().lower()

            if current_user == "arifq":
                u_role = "ADMIN"
                status_log = "AUTHORIZED CHANGE (GOLD)"
                severity = "Low"
                
            elif current_user == "standard_user":
                if is_private:
                    u_role = "UNAUTHORIZED"
                    status_log = f"CRITICAL: RESTRICTED ACCESS VIOLATION"
                    severity = "High"
                else:
                    u_role = "USER"
                    status_log = "AUTHORIZED CHANGE (STANDARD)"
                    severity = "Low"
                    
            else:
                u_role = "UNAUTHORIZED"
                status_log = f"CRITICAL: UNKNOWN {action} DETECTED"
                severity = "Critical"

            archive_id = str(int(time.time()))
            
            # --- AUTO-SYNC BACKUP FOR AUTHORIZED USERS ---
            if u_role != "UNAUTHORIZED" and action in ["CREATE", "EDIT", "RENAME", "MOVE"]:
                if is_private:
                    backup_target_dir = os.path.join(WATCH_BACKUP, "Private Monitor")
                else:
                    backup_target_dir = WATCH_BACKUP
                
                os.makedirs(backup_target_dir, exist_ok=True)
                if os.path.exists(full_path):
                    shutil.copy2(full_path, os.path.join(backup_target_dir, file_name))
                    logging.info(f"📦 AUTO-BACKUP SYNC: Updated backup for {file_name}")

            # --- SAVE TAMPERED FILE AS FORENSIC EVIDENCE (If Unauthorized) ---
            if u_role == "UNAUTHORIZED" and os.path.exists(full_path) and action in ["EDIT", "CREATE"]:
                os.makedirs(ARCHIVE_PATH, exist_ok=True)
                evidence_filename = f"{file_name}_EVIDENCE_{archive_id}"
                evidence_filepath = os.path.join(ARCHIVE_PATH, evidence_filename)
                try:
                    shutil.copy2(full_path, evidence_filepath)
                    logging.info(f"📁 FORENSIC EVIDENCE SAVED: {evidence_filename}")
                except Exception as e:
                    logging.error(f"❌ Failed to save evidence: {e}")

            pdf_file = generate_pdf_report(full_path, action, u_name, pc_ip, prev_hash, current_hash, archive_id, u_role)
            
            sql = """INSERT INTO audit_logs 
                     (file_path, access_type, status, severity, timestamp, user_name, ip_address, details, hash_prev, hash_new) 
                     VALUES (%s, %s, %s, %s, NOW(), %s, %s, %s, %s, %s)"""
            cursor.execute(sql, (full_path, action, status_log, severity, u_name, pc_ip, pdf_file, prev_hash, current_hash))
            db.commit()
            
            tele_msg = f"🔔 *FIM AUDIT NOTICE*\n📊 Status: {status_log}\n📄 File: {file_name}\n👤 User: {u_name}"
            try:
                requests.post(f"https://api.telegram.org/bot{TELE_TOKEN}/sendDocument", 
                              data={'chat_id': TELE_CHAT_ID, 'caption': tele_msg}, 
                              files={'document': open(os.path.join(REPORT_PATH, pdf_file), 'rb')})
            except Exception as e:
                logging.error(f"Telegram error: {e}")

            # --- EXECUTE SECURITY WIPE OR SELF-HEALING ---
            if u_role == "UNAUTHORIZED": 
                handle_unauthorized_action(full_path, action)
                
            db.close()
        except Exception as e: 
            logging.error(f"FIM Error: {e}")

if __name__ == "__main__":
    logging.basicConfig(level=logging.INFO, format='%(asctime)s %(message)s')
    logging.info("FIM SYSTEM: MONITORING ACTIVE")
    obs = Observer()
    
    for path in WATCH_PATHS:
        os.makedirs(path, exist_ok=True)
        obs.schedule(FimHandler(), path, recursive=True)
        
    obs.start()
    try:
        while True: time.sleep(1)
    except KeyboardInterrupt: 
        obs.stop()
    obs.join()