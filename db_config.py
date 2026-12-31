"""Database settings for the Python scripts.

The password is read from .env (DB_PASSWORD), the same place the dashboard
uses, so it is never written in the code or pushed to GitHub.
"""
import os


def _env_value(name):
    env_path = os.path.join(os.path.dirname(os.path.abspath(__file__)), ".env")
    with open(env_path, encoding="utf-8") as env_file:
        for line in env_file:
            if line.startswith(name + "="):
                return line.split("=", 1)[1].strip().strip('"')
    return ""


DB_CONFIG = {'host': '127.0.0.1', 'user': 'root',
             'password': _env_value("DB_PASSWORD"), 'database': 'fim_system'}
