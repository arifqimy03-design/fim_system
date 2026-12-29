<?php

namespace App\Services;

use App\Models\User;
use App\Models\WatchdogControl;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class WatchdogProcessService
{
    public function status(): array
    {
        $control = WatchdogControl::globalState();
        $health = $this->checkHeartbeat($control);

        if ($control->status === 'RUNNING' && $health['is_stale']) {
            $identityValid = $this->validateProcessIdentity($control);
            if (! $identityValid) {
                $control->update([
                    'status' => 'ERROR',
                    'pid' => null,
                    'process_identity' => null,
                    'last_error' => 'Watchdog heartbeat timed out and process identity is no longer active.',
                    'changed_at' => now(),
                ]);
                $this->clearPidAndLockFiles();
                $control->refresh();
            }
        }

        return [
            'status' => $control->status,
            'pid' => $control->pid,
            'changed_by' => $control->changed_by,
            'changed_at' => optional($control->changed_at)->toIso8601String(),
            'started_at' => optional($control->started_at)->toIso8601String(),
            'last_heartbeat_at' => optional($control->last_heartbeat_at)->toIso8601String(),
            'last_error' => $control->last_error,
            'resume_verify_pending' => (bool) $control->resume_verify_pending,
            'process_identity' => $control->process_identity,
            'is_running' => $this->isRunning(),
            'heartbeat_stale' => $health['is_stale'],
        ];
    }

    public function isRunning(): bool
    {
        $control = WatchdogControl::globalState();
        if (! in_array($control->status, ['RUNNING', 'STARTING'], true) || empty($control->pid)) {
            return false;
        }

        return $this->validateProcessIdentity($control);
    }

    public function validateProcessIdentity(WatchdogControl $control): bool
    {
        if (empty($control->pid) || empty($control->process_identity)) {
            return false;
        }

        $pid = (int) $control->pid;
        if ($pid <= 0) {
            return false;
        }

        if (PHP_OS_FAMILY !== 'Windows') {
            return file_exists("/proc/{$pid}");
        }

        $output = [];
        $exitCode = 1;
        @exec("tasklist /FI \"PID eq {$pid}\" /FO CSV /NH", $output, $exitCode);

        if ($exitCode !== 0 || empty($output)) {
            return false;
        }

        $joined = strtolower(implode(' ', $output));
        if (str_contains($joined, 'no tasks are running') || ! str_contains($joined, "\"{$pid}\"")) {
            return false;
        }

        return str_contains($joined, 'python');
    }

    public function checkHeartbeat(?WatchdogControl $control = null): array
    {
        $control ??= WatchdogControl::globalState();
        $threshold = (int) config('watchdog.heartbeat_stale_seconds', 30);

        if (empty($control->last_heartbeat_at)) {
            return ['is_stale' => $control->status === 'RUNNING', 'age_seconds' => null];
        }

        $age = now()->diffInSeconds($control->last_heartbeat_at, false);
        $ageAbs = abs($age);

        return [
            'is_stale' => $ageAbs > $threshold,
            'age_seconds' => $ageAbs,
        ];
    }

    public function start(User $admin, string $ipAddress): array
    {
        $lockHandle = $this->acquireFileLock();
        if (! $lockHandle) {
            return [
                'ok' => false,
                'status' => 'ERROR',
                'message' => 'Another Watchdog control operation is currently in progress.',
            ];
        }

        try {
            $previousStatus = 'STOPPED';

            $control = DB::transaction(function () use ($admin, &$previousStatus) {
                $control = WatchdogControl::where('service_key', 'global')->lockForUpdate()->first();
                if (! $control) {
                    $control = WatchdogControl::create(['service_key' => 'global', 'status' => 'STOPPED']);
                    $control = WatchdogControl::where('id', $control->id)->lockForUpdate()->first();
                }

                $previousStatus = $control->status;

                if ($control->status === 'STOPPING') {
                    throw new RuntimeException('Watchdog is currently stopping. Please wait before starting.');
                }

                if ($control->status === 'RUNNING' && $this->validateProcessIdentity($control)) {
                    throw new RuntimeException('Watchdog is already RUNNING (PID ' . $control->pid . ').');
                }

                $this->cleanupStaleFilesIfDead($control);

                $control->update([
                    'status' => 'STARTING',
                    'changed_by' => $admin->id,
                    'changed_at' => now(),
                    'last_error' => null,
                    'resume_verify_pending' => true,
                ]);

                return $control->fresh();
            });

            $pythonExe = (string) config('watchdog.python_executable');
            $scriptPath = (string) config('watchdog.script_path');
            $logPath = (string) config('watchdog.log_path');

            if (! is_file($pythonExe) || ! is_file($scriptPath)) {
                $errorMsg = 'Python executable or Watchdog script path not found.';
                $this->markError($control, $admin, $previousStatus, $errorMsg, $ipAddress);
                return ['ok' => false, 'status' => 'ERROR', 'message' => $errorMsg];
            }

            File::ensureDirectoryExists(dirname($logPath));
            $pid = $this->spawnDetachedWindows($pythonExe, $scriptPath, $logPath);

            if (! $pid) {
                $errorMsg = 'Failed to launch detached Python Watchdog process.';
                $this->markError($control, $admin, $previousStatus, $errorMsg, $ipAddress);
                return ['ok' => false, 'status' => 'ERROR', 'message' => $errorMsg];
            }

            $identity = $pythonExe . ' ' . $scriptPath;
            $this->writePidFile($pid, $identity);

            $confirmed = $this->waitForStartupConfirmation($control->id, (int) config('watchdog.startup_timeout_seconds', 10));

            $control->refresh();
            if (! $confirmed && $control->status !== 'RUNNING') {
                $errorMsg = $control->last_error ?: 'Watchdog did not confirm initialisation within timeout.';
                $this->markError($control, $admin, 'STARTING', $errorMsg, $ipAddress, $pid);
                return ['ok' => false, 'status' => 'ERROR', 'message' => $errorMsg];
            }

            $control->update([
                'status' => 'RUNNING',
                'pid' => $pid,
                'process_identity' => $identity,
                'started_at' => $control->started_at ?? now(),
                'changed_by' => $admin->id,
                'changed_at' => now(),
                'last_error' => null,
            ]);

            $this->recordAudit($admin->id, 'START', 'SUCCESS', $previousStatus, 'RUNNING', "Watchdog started (PID {$pid}).", $ipAddress);

            return [
                'ok' => true,
                'status' => 'RUNNING',
                'pid' => $pid,
                'message' => "Global Watchdog started (PID {$pid}).",
            ];
        } catch (RuntimeException $e) {
            return ['ok' => false, 'status' => WatchdogControl::globalState()->status, 'message' => $e->getMessage()];
        } finally {
            $this->releaseFileLock($lockHandle);
        }
    }

    public function stop(User $admin, string $ipAddress): array
    {
        $lockHandle = $this->acquireFileLock();
        if (! $lockHandle) {
            return [
                'ok' => false,
                'status' => 'ERROR',
                'message' => 'Another Watchdog control operation is currently in progress.',
            ];
        }

        try {
            $previousStatus = 'RUNNING';
            $pid = null;

            $control = DB::transaction(function () use ($admin, &$previousStatus, &$pid) {
                $control = WatchdogControl::where('service_key', 'global')->lockForUpdate()->firstOrCreate(['service_key' => 'global']);
                $previousStatus = $control->status;
                $pid = $control->pid;

                if ($control->status === 'STARTING') {
                    throw new RuntimeException('Watchdog is currently STARTING. Wait until initialisation completes before stopping.');
                }

                $control->update([
                    'status' => 'STOPPING',
                    'changed_by' => $admin->id,
                    'changed_at' => now(),
                ]);

                return $control->fresh();
            });

            if (! empty($pid)) {
                if (! $this->validateProcessIdentity($control)) {
                    $this->clearPidAndLockFiles();
                } else {
                    $terminated = $this->terminateWindowsProcessTree((int) $pid);
                    if (! $terminated) {
                        $errorMsg = "Failed to terminate Watchdog PID {$pid}.";
                        $this->markError($control, $admin, 'STOPPING', $errorMsg, $ipAddress, (int) $pid);
                        return ['ok' => false, 'status' => 'ERROR', 'message' => $errorMsg];
                    }
                    $this->clearPidAndLockFiles();
                }
            } else {
                $this->clearPidAndLockFiles();
            }

            $control->update([
                'status' => 'STOPPED',
                'pid' => null,
                'process_identity' => null,
                'changed_by' => $admin->id,
                'changed_at' => now(),
                'resume_verify_pending' => true,
            ]);

            $this->recordAudit($admin->id, 'STOP', 'SUCCESS', $previousStatus, 'STOPPED', 'Global Watchdog stopped; SHA3-256 baselines preserved.', $ipAddress);

            return [
                'ok' => true,
                'status' => 'STOPPED',
                'message' => 'Global Watchdog stopped. Existing targets and SHA3-256 baselines remain intact.',
            ];
        } catch (RuntimeException $e) {
            return ['ok' => false, 'status' => WatchdogControl::globalState()->status, 'message' => $e->getMessage()];
        } finally {
            $this->releaseFileLock($lockHandle);
        }
    }

    private function spawnDetachedWindows(string $pythonExe, string $scriptPath, string $logPath): ?int
    {
        $stateDir = (string) config('watchdog.state_dir');
        File::ensureDirectoryExists($stateDir);
        $pidOutFile = $stateDir . DIRECTORY_SEPARATOR . 'spawned.pid';
        @unlink($pidOutFile);

        // No -RedirectStandardOutput / -RedirectStandardError here. On Windows they make
        // the monitor inherit the web server's port, which freezes every page.
        // fim_monitor.py writes its own log file instead.
        $psScript = sprintf(
            '$ErrorActionPreference = \'Stop\'; ' .
            '$proc = Start-Process -FilePath %s -ArgumentList @(%s) -WorkingDirectory %s ' .
            '-WindowStyle Hidden -PassThru; ' .
            'if ($null -eq $proc) { exit 1 }; ' .
            'Set-Content -Path %s -Value $proc.Id -NoNewline; ' .
            'exit 0',
            $this->psQuote($pythonExe),
            $this->psQuote($scriptPath),
            $this->psQuote(base_path()),
            $this->psQuote($pidOutFile)
        );

        $cmd = 'powershell -NoProfile -NonInteractive -ExecutionPolicy Bypass -Command ' . escapeshellarg($psScript);
        $output = [];
        $exitCode = 1;
        @exec($cmd, $output, $exitCode);

        if ($exitCode !== 0 || ! is_file($pidOutFile)) {
            Log::warning('Watchdog Start-Process launch failed', [
                'exit_code' => $exitCode,
                'output' => $output,
                'python' => $pythonExe,
                'script' => $scriptPath,
            ]);
            return null;
        }

        $pid = (int) trim((string) @file_get_contents($pidOutFile));
        return $pid > 0 ? $pid : null;
    }

    private function terminateWindowsProcessTree(int $pid): bool
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            @exec("kill -TERM {$pid}", $out, $code);
            return $code === 0;
        }

        $output = [];
        $exitCode = 1;
        @exec("taskkill /PID {$pid} /T /F", $output, $exitCode);

        $timeout = max(1.0, min(15.0, (float) config('watchdog.stop_timeout_seconds', 8)));
        $deadline = microtime(true) + $timeout;
        while (microtime(true) < $deadline) {
            $checkOut = [];
            $checkCode = 1;
            @exec("tasklist /FI \"PID eq {$pid}\" /NH", $checkOut, $checkCode);
            $joined = strtolower(implode(' ', $checkOut));
            if ($joined === '' || str_contains($joined, 'no tasks are running') || ! str_contains($joined, (string) $pid)) {
                return true;
            }
            usleep(250000);
        }

        return $exitCode === 0;
    }

    private function waitForStartupConfirmation(int $controlId, int $timeoutSeconds): bool
    {
        $deadline = microtime(true) + $timeoutSeconds;
        while (microtime(true) < $deadline) {
            $row = WatchdogControl::find($controlId);
            if (! $row) {
                return false;
            }
            if ($row->status === 'ERROR') {
                return false;
            }
            if ($row->status === 'RUNNING' && $row->last_heartbeat_at !== null) {
                return true;
            }
            usleep(300000);
        }

        return false;
    }

    private function markError(WatchdogControl $control, User $admin, string $prevStatus, string $error, string $ipAddress, ?int $pid = null): void
    {
        $control->update([
            'status' => 'ERROR',
            'pid' => $pid,
            'last_error' => $error,
            'changed_by' => $admin->id,
            'changed_at' => now(),
        ]);

        $this->recordAudit($admin->id, 'ERROR', 'FAILED', $prevStatus, 'ERROR', $error, $ipAddress);
    }

    private function recordAudit(int $userId, string $action, string $status, string $prevStatus, string $newStatus, string $details, string $ipAddress): void
    {
        try {
            $table = (string) config('watchdog.audit_log_table', env('FIM_AUDIT_LOG_TABLE', 'audit_logs'));
            if ($table === '' || ! Schema::hasTable($table)) {
                return;
            }

            $columns = Schema::getColumnListing($table);
            $has = static fn (string $col): bool => in_array($col, $columns, true);

            $userName = (string) (DB::table('users')->where('id', $userId)->value('name') ?? 'admin');
            $now = now();

            $prevHash = null;
            if ($has('hash_new')) {
                $prevHash = DB::table($table)->orderByDesc('id')->value('hash_new');
            } elseif ($has('hash')) {
                $prevHash = DB::table($table)->orderByDesc('id')->value('hash');
            }
            $prevHash = $prevHash ?: 'INITIAL';

            $payloadJson = json_encode([
                'file_path' => 'GLOBAL_WATCHDOG',
                'access_type' => 'WATCHDOG_' . strtoupper($action),
                'status' => $status,
                'severity' => strtoupper($status) === 'FAILED' ? 'MEDIUM' : 'LOW',
                'timestamp' => $now->toIso8601String(),
                'user_name' => $userName,
                'ip_address' => $ipAddress,
                'details' => "{$details} ({$prevStatus} -> {$newStatus})",
                'hash_prev' => $prevHash,
                'process_name' => 'laravel-web',
            ]);
            $chainHash = hash('sha3-256', (string) $payloadJson);

            $row = [];
            if ($has('monitored_file_id')) {
                $row['monitored_file_id'] = null;
            }
            if ($has('file_path')) {
                $row['file_path'] = 'GLOBAL_WATCHDOG';
            }
            if ($has('access_type')) {
                $row['access_type'] = 'WATCHDOG_' . strtoupper($action);
            }
            if ($has('action')) {
                $row['action'] = strtoupper($action);
            }
            if ($has('status')) {
                $row['status'] = $status;
            }
            if ($has('severity')) {
                $row['severity'] = strtoupper($status) === 'FAILED' ? 'MEDIUM' : 'LOW';
            }
            if ($has('classification')) {
                $row['classification'] = null;
            }
            if ($has('timestamp')) {
                $row['timestamp'] = $now;
            }
            if ($has('user_name')) {
                $row['user_name'] = $userName;
            }
            if ($has('user_id')) {
                $row['user_id'] = $userId;
            }
            if ($has('previous_status')) {
                $row['previous_status'] = $prevStatus;
            }
            if ($has('new_status')) {
                $row['new_status'] = $newStatus;
            }
            if ($has('ip_address')) {
                $row['ip_address'] = $ipAddress;
            }
            if ($has('details')) {
                $row['details'] = "{$details} ({$prevStatus} -> {$newStatus})";
            }
            if ($has('hash_prev')) {
                $row['hash_prev'] = $prevHash;
            }
            if ($has('hash_new')) {
                $row['hash_new'] = $chainHash;
            }
            if ($has('hash')) {
                $row['hash'] = $chainHash;
            }
            if ($has('process_name')) {
                $row['process_name'] = 'laravel-web';
            }
            if ($has('created_at')) {
                $row['created_at'] = $now;
            }
            if ($has('updated_at')) {
                $row['updated_at'] = $now;
            }

            if ($row !== []) {
                DB::table($table)->insert($row);
            }
        } catch (\Throwable $e) {
            Log::warning('Watchdog audit log insert skipped/failed: ' . $e->getMessage());
        }
    }

    private function acquireFileLock()
    {
        $dir = (string) config('watchdog.state_dir');
        File::ensureDirectoryExists($dir);
        $lockPath = $dir . DIRECTORY_SEPARATOR . 'control.lock';
        $handle = @fopen($lockPath, 'c+');
        if (! $handle) {
            return null;
        }
        if (! @flock($handle, LOCK_EX | LOCK_NB)) {
            @fclose($handle);
            return null;
        }
        return $handle;
    }

    private function releaseFileLock($handle): void
    {
        if (is_resource($handle)) {
            @flock($handle, LOCK_UN);
            @fclose($handle);
        }
    }

    private function writePidFile(int $pid, string $identity): void
    {
        $dir = (string) config('watchdog.state_dir');
        File::ensureDirectoryExists($dir);
        @file_put_contents($dir . DIRECTORY_SEPARATOR . 'watchdog.pid', json_encode([
            'pid' => $pid,
            'identity' => $identity,
            'written_at' => now()->toIso8601String(),
        ]));
    }

    private function cleanupStaleFilesIfDead(WatchdogControl $control): void
    {
        if (! $this->validateProcessIdentity($control)) {
            $this->clearPidAndLockFiles();
        }
    }

    private function clearPidAndLockFiles(): void
    {
        $dir = (string) config('watchdog.state_dir');
        @unlink($dir . DIRECTORY_SEPARATOR . 'watchdog.pid');
        @unlink($dir . DIRECTORY_SEPARATOR . 'spawned.pid');
    }

    private function psQuote(string $value): string
    {
        return "'" . str_replace("'", "''", $value) . "'";
    }
}