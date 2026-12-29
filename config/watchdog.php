<?php

return [
    'service_key' => env('FIM_WATCHDOG_SERVICE_KEY', 'global'),
    'python_executable' => env('FIM_WATCHDOG_PYTHON', base_path('.venv/Scripts/python.exe')),
    'script_path' => env('FIM_WATCHDOG_SCRIPT', base_path('watchdog_service.py')),
    'log_path' => env('FIM_WATCHDOG_LOG', storage_path('logs/watchdog.log')),
    'state_dir' => env('FIM_WATCHDOG_STATE_DIR', storage_path('app/watchdog')),
    'heartbeat_interval_seconds' => (int) env('FIM_WATCHDOG_HEARTBEAT_INTERVAL_SECONDS', 10),
    'heartbeat_stale_seconds' => (int) env('FIM_WATCHDOG_HEARTBEAT_STALE_SECONDS', 30),
    'startup_timeout_seconds' => (int) env('FIM_WATCHDOG_STARTUP_TIMEOUT_SECONDS', 10),
    'stop_timeout_seconds' => (int) env('FIM_WATCHDOG_STOP_TIMEOUT_SECONDS', 8),
    'hash_algorithm' => 'sha3-256',
    'preserve_baselines_on_stop' => true,
    'verify_on_resume' => true,
    'audit_table' => env('FIM_AUDIT_LOG_TABLE', 'audit_logs'),
    'targets_table' => env('FIM_MONITORED_TARGETS_TABLE', 'monitored_targets'),
];
