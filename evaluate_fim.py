"""Measure detection rate, detection time, false alerts, CPU and memory of the FIM monitor.

    python evaluate_fim.py prepare   (make the test files, BEFORE adding the folder in the dashboard)
    python evaluate_fim.py run       (after the folder is added and monitoring)
"""
import csv
import os
import platform
import shutil
import statistics
import sys
import threading
import time
from datetime import datetime

import mysql.connector
import psutil

DB_CONFIG = {'host': '127.0.0.1', 'user': 'root', 'password': '', 'database': 'fim_system'}
FOLDER = r"C:\FIM\EvalTest"
RESULTS = os.path.join(os.path.dirname(os.path.abspath(__file__)), "evaluation_results")
TRIALS = 10          # per type of change
TIMEOUT = 60         # seconds before a change counts as missed
PAUSE = 8            # lets the monitor finish its report and Telegram before the next change
EVENTS = ("CREATE", "EDIT", "DELETE", "MOVE", "RENAME", "INTEGRITY_INCIDENT")
CHANGES = ("CREATE", "EDIT", "DELETE", "RENAME")
BENIGN = ("READ", "TOUCH", "SAME_CONTENT")


def path_of(name, number):
    return os.path.join(FOLDER, f"{name.lower()}_{number:02d}.txt")


def write(path, text):
    with open(path, "w", encoding="utf-8") as handle:
        handle.write(text)


def prepare():
    os.makedirs(FOLDER, exist_ok=True)
    for kind in ("EDIT", "DELETE", "RENAME") + BENIGN:
        for i in range(1, TRIALS + 1):
            write(path_of(kind, i), f"trusted content {kind} {i}\n")
    print(f"Test files are ready in {FOLDER}")
    print("Now: Admin > Monitored Targets > add this FOLDER (importance: Moderate), press Start,")
    print("wait 1 minute, then run:  python evaluate_fim.py run")


def query(sql, params=()):
    db = mysql.connector.connect(**DB_CONFIG)
    try:
        cursor = db.cursor()
        cursor.execute(sql, params)
        return cursor.fetchall()
    finally:
        db.close()


def last_log_id():
    return query("SELECT COALESCE(MAX(id), 0) FROM audit_logs")[0][0]


def first_event(paths, after_id):
    marks = ", ".join(["%s"] * len(paths))
    types = ", ".join(["%s"] * len(EVENTS))
    rows = query(f"SELECT access_type, status FROM audit_logs WHERE id > %s AND file_path IN ({marks}) "
                 f"AND access_type IN ({types}) ORDER BY id LIMIT 1", (after_id, *paths, *EVENTS))
    return rows[0] if rows else None


def monitor_processes():
    found = []
    for proc in psutil.process_iter(["cmdline"]):
        if any("fim_monitor.py" in part for part in (proc.info["cmdline"] or [])):
            found.append(proc)
    return found


class Sampler(threading.Thread):
    """CPU and memory of fim_monitor.py, one sample per second."""

    def __init__(self, processes):
        super().__init__(daemon=True)
        self.processes, self.cpu, self.memory = processes, [], []
        self.stopping = threading.Event()

    def run(self):
        for proc in self.processes:
            proc.cpu_percent(None)
        while not self.stopping.wait(1):
            try:
                cpu = sum(p.cpu_percent(None) for p in self.processes) / psutil.cpu_count()
                memory = sum(p.memory_info().rss for p in self.processes) / (1024 * 1024)
            except psutil.Error:
                continue
            self.cpu.append(cpu)
            self.memory.append(memory)

    def finish(self):
        self.stopping.set()
        self.join()
        if not self.cpu:
            return "not measured"
        return (f"CPU average {statistics.mean(self.cpu):.2f}% (max {max(self.cpu):.2f}%), "
                f"memory average {statistics.mean(self.memory):.1f} MB (max {max(self.memory):.1f} MB)")


def change(kind, i):
    """Make one change and return the paths the monitor may record it under."""
    path = path_of(kind, i)
    if kind == "CREATE":
        write(path, f"new file {time.time()}\n")
    elif kind == "EDIT":
        with open(path, "a", encoding="utf-8") as handle:
            handle.write(f"changed {time.time()}\n")
    elif kind == "DELETE":
        os.remove(path)
    else:
        new = path_of("renamed", i)
        os.rename(path, new)
        return [path, new]
    return [path]


def run():
    needed = [path_of(k, i) for k in ("EDIT", "DELETE", "RENAME") + BENIGN for i in range(1, TRIALS + 1)]
    if not all(os.path.isfile(p) for p in needed):
        sys.exit("Some test files are missing. Remove the folder from Monitored Targets, run 'prepare' again.")
    if any(os.path.exists(path_of("create", i)) for i in range(1, TRIALS + 1)):
        sys.exit("Old 'create' files still exist. Remove the target, delete C:\\FIM\\EvalTest, run 'prepare'.")
    row = query("SELECT monitor_status FROM monitored_files WHERE target_path = %s", (FOLDER,))
    if not row or str(row[0][0]).upper() not in ("MONITORING", "DRIFT"):
        sys.exit(f"{FOLDER} is not being monitored. Add it in the dashboard and press Start.")
    processes = monitor_processes()
    if not processes:
        sys.exit("fim_monitor.py is not running.")

    print("Measuring idle CPU and memory for 60 seconds, do not touch anything...")
    sampler = Sampler(processes)
    sampler.start()
    time.sleep(60)
    idle = sampler.finish()

    results = []
    sampler = Sampler(processes)
    sampler.start()
    for kind in CHANGES:
        for i in range(1, TRIALS + 1):
            before = last_log_id()
            start = time.perf_counter()
            paths = change(kind, i)
            event = None
            while event is None and time.perf_counter() - start < TIMEOUT:
                time.sleep(0.2)
                event = first_event(paths, before)
            seconds = round(time.perf_counter() - start, 2) if event else ""
            results.append([kind, i, "DETECTED" if event else "MISSED", seconds,
                            event[0] if event else "", event[1] if event else ""])
            print(f"{kind:13} {i:2}  {results[-1][2]:9} {seconds}")
            time.sleep(PAUSE)
    active = sampler.finish()

    print("Testing false alerts (actions that do not change the content)...")
    before = last_log_id()
    for i in range(1, TRIALS + 1):
        with open(path_of("READ", i), encoding="utf-8") as handle:
            handle.read()
        os.utime(path_of("TOUCH", i))
        with open(path_of("SAME_CONTENT", i), "rb") as handle:
            data = handle.read()
        with open(path_of("SAME_CONTENT", i), "wb") as handle:
            handle.write(data)
        time.sleep(3)
    time.sleep(45)
    for kind in BENIGN:
        for i in range(1, TRIALS + 1):
            event = first_event([path_of(kind, i)], before)
            results.append([kind, i, "FALSE ALERT" if event else "NO ALERT", "",
                            event[0] if event else "", event[1] if event else ""])

    report(results, idle, active)


def report(results, idle, active):
    lines = [f"FIM evaluation, {datetime.now():%d-%m-%Y %H:%M}", "",
             "DETECTION", f"{'Change':10}{'Detected':>10}{'Average s':>11}{'Min s':>8}{'Max s':>8}"]
    total, hits, times = 0, 0, []
    for kind in CHANGES:
        rows = [r for r in results if r[0] == kind]
        found = [r[3] for r in rows if r[2] == "DETECTED"]
        total, hits, times = total + len(rows), hits + len(found), times + found
        figures = (f"{statistics.mean(found):11.2f}{min(found):8.2f}{max(found):8.2f}" if found
                   else f"{'-':>11}{'-':>8}{'-':>8}")
        lines.append(f"{kind:10}{f'{len(found)}/{len(rows)}':>10}{figures}")
    lines.append(f"Detection rate: {hits}/{total} = {hits / total * 100:.1f}%")
    if times:
        lines.append(f"Average detection time: {statistics.mean(times):.2f} s (change to audit log record)")

    harmless = [r for r in results if r[0] in BENIGN]
    false = [r for r in harmless if r[2] == "FALSE ALERT"]
    lines += ["", "FALSE ALERTS"]
    for kind in BENIGN:
        rows = [r for r in harmless if r[0] == kind]
        lines.append(f"{kind:14}{sum(r[2] == 'FALSE ALERT' for r in rows)}/{len(rows)}")
    lines.append(f"False-alert rate: {len(false)}/{len(harmless)} = {len(false) / len(harmless) * 100:.1f}%")

    disk = shutil.disk_usage(os.path.dirname(os.path.abspath(__file__)))
    lines += ["", "RESOURCE USE (fim_monitor.py only, share of the whole CPU)",
              f"Idle:       {idle}", f"Under test: {active}",
              "", "TEST MACHINE",
              f"OS: {platform.system()} {platform.release()} ({platform.version()})",
              f"Processor: {platform.processor()}, {psutil.cpu_count()} logical cores",
              f"RAM: {psutil.virtual_memory().total / 1024 ** 3:.1f} GB, free disk: {disk.free / 1024 ** 3:.0f} GB",
              f"Python: {platform.python_version()}"]

    os.makedirs(RESULTS, exist_ok=True)
    stamp = datetime.now().strftime("%Y%m%d_%H%M")
    with open(os.path.join(RESULTS, f"trials_{stamp}.csv"), "w", newline="", encoding="utf-8") as handle:
        writer = csv.writer(handle)
        writer.writerow(["test", "trial", "result", "seconds", "access_type", "status"])
        writer.writerows(results)
    with open(os.path.join(RESULTS, f"summary_{stamp}.txt"), "w", encoding="utf-8") as handle:
        handle.write("\n".join(lines) + "\n")
    print("\n" + "\n".join(lines))
    print(f"\nSaved in {RESULTS}")


if __name__ == "__main__":
    step = sys.argv[1] if len(sys.argv) > 1 else ""
    if step == "prepare":
        prepare()
    elif step == "run":
        run()
    else:
        print(__doc__)
