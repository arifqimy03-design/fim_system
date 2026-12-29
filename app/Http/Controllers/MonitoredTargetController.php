<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WatchdogControl;
use App\Services\WatchdogProcessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MonitoredTargetController extends Controller
{
    public function index(): View
    {
        $targets = DB::table('monitored_files')
            ->orderByDesc('id')
            ->paginate(10);

        $watchdogState = Schema::hasTable('watchdog_controls')
            ? WatchdogControl::globalState()
            : null;

        // Staff who can be given access, and who already has access to each item
        $staffList = DB::table('users')
            ->whereIn('role', ['staff', 'basic'])
            ->where('status', 'approved')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $assignmentsReady = Schema::hasTable('monitored_file_assignments');
        $assignments = $assignmentsReady
            ? DB::table('monitored_file_assignments')->get()
                ->groupBy('monitored_file_id')
                ->map(fn ($rows) => $rows->pluck('user_id')->map(fn ($id) => (int) $id)->all())
                ->all()
            : [];

        return view('fim.targets', [
            'staffList' => $staffList,
            'assignments' => $assignments,
            'targets' => $targets,
            'watchdogState' => $watchdogState,
        ]);
    }

    public function pickFile(): JsonResponse
    {
        $psCommand =
            'Add-Type -AssemblyName System.Windows.Forms; ' .
            '$owner = New-Object System.Windows.Forms.Form; ' .
            '$owner.TopMost = $true; ' .
            '$owner.StartPosition = [System.Windows.Forms.FormStartPosition]::CenterScreen; ' .
            '$owner.Size = New-Object System.Drawing.Size(1, 1); ' .
            '$owner.ShowInTaskbar = $false; ' .
            '$owner.Show(); ' .
            '$owner.BringToFront(); ' .
            '$owner.Activate(); ' .
            '$dialog = New-Object System.Windows.Forms.OpenFileDialog; ' .
            '$dialog.Title = "Select an existing file to monitor"; ' .
            '$dialog.CheckFileExists = $true; ' .
            '$dialog.CheckPathExists = $true; ' .
            'if ($dialog.ShowDialog($owner) -eq [System.Windows.Forms.DialogResult]::OK) { ' .
            '    Write-Output $dialog.FileName ' .
            '} ' .
            '$dialog.Dispose(); ' .
            '$owner.Close(); ' .
            '$owner.Dispose()';

        $encoded = base64_encode(mb_convert_encoding($psCommand, 'UTF-16LE', 'UTF-8'));
        $output = shell_exec("powershell -STA -NoProfile -NonInteractive -EncodedCommand {$encoded}");

        return response()->json([
            'type' => 'file',
            'path' => trim((string) $output),
        ]);
    }

    public function pickFolder(): JsonResponse
    {
        $psCommand =
            'Add-Type -AssemblyName System.Windows.Forms; ' .
            '$owner = New-Object System.Windows.Forms.Form; ' .
            '$owner.TopMost = $true; ' .
            '$owner.StartPosition = [System.Windows.Forms.FormStartPosition]::CenterScreen; ' .
            '$owner.Size = New-Object System.Drawing.Size(1, 1); ' .
            '$owner.ShowInTaskbar = $false; ' .
            '$owner.Show(); ' .
            '$owner.BringToFront(); ' .
            '$owner.Activate(); ' .
            '$dialog = New-Object System.Windows.Forms.FolderBrowserDialog; ' .
            '$dialog.Description = "Select an existing folder to monitor"; ' .
            '$dialog.RootFolder = [System.Environment+SpecialFolder]::Desktop; ' .
            '$dialog.ShowNewFolderButton = $false; ' .
            'if ($dialog.ShowDialog($owner) -eq [System.Windows.Forms.DialogResult]::OK) { ' .
            '    Write-Output $dialog.SelectedPath ' .
            '} ' .
            '$dialog.Dispose(); ' .
            '$owner.Close(); ' .
            '$owner.Dispose()';

        $encoded = base64_encode(mb_convert_encoding($psCommand, 'UTF-16LE', 'UTF-8'));
        $output = shell_exec("powershell -STA -NoProfile -NonInteractive -EncodedCommand {$encoded}");

        return response()->json([
            'type' => 'folder',
            'path' => trim((string) $output),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target_path' => ['required', 'string', 'max:1000'],
            'target_type' => ['required', 'in:file,folder'],
            'importance' => ['required', 'in:ORDINARY,MODERATE,IMPORTANT,CRITICAL'],
        ]);

        $cleanPath = trim($validated['target_path']);

        DB::table('monitored_files')->updateOrInsert(
            ['target_path' => $cleanPath],
            [
                'target_type' => $validated['target_type'],
                'importance' => $validated['importance'],
                'monitor_status' => 'PENDING_REGISTRATION',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        DB::table('audit_logs')->insert([
            'file_path' => $cleanPath,
            'access_type' => 'REGISTER_' . strtoupper($validated['target_type']),
            'status' => 'REGISTERED',
            'severity' => 'LOW',
            'timestamp' => now(),
            'user_name' => $request->user()->name ?? 'admin',
            'ip_address' => $request->ip(),
            'details' => 'Importance: ' . $validated['importance'] . ' | Queued for Python SHA3-256 baseline and Watchdog monitoring',
            'hash_prev' => null,
            'hash_new' => null,
            'process_name' => 'laravel-web',
        ]);

        return redirect()
            ->route('fim.targets.index')
            ->with('status', 'Original target queued for Python SHA3-256 baseline & Watchdog monitoring.');
    }

    public function control(Request $request, int $target, WatchdogProcessService $watchdog): RedirectResponse
    {
        /** @var User|null $admin */
        $admin = $request->user();
        if (! $admin instanceof User) {
            abort(403, 'Unauthorized.');
        }

        $row = DB::table('monitored_files')->where('id', $target)->first();
        if (! $row) {
            return redirect()
                ->route('fim.targets.index')
                ->with('error', 'Monitoring target not found.');
        }

        if (strtolower((string) $request->input('action', '')) === 'assign') {
            return $this->assignStaff($request, $row);
        }

        // These buttons change this item only. The top panel controls the whole Watchdog.
        $action = strtolower((string) $request->input('action', ''));
        $current = strtoupper((string) $row->monitor_status);

        // Each action is only allowed from the right state, so an incident cannot be skipped.
        $allowed = match ($action) {
            'pause', 'stop' => in_array($current, ['MONITORING', 'DRIFT', 'PAUSED', 'PENDING_REGISTRATION'], true),
            'start', 'resume' => in_array($current, ['PAUSED', 'STOPPED', 'PENDING_REGISTRATION', 'PATH_NOT_FOUND'], true),
            'approve', 'restore' => $current === 'INTEGRITY_CHANGED',
            default => false,
        };
        if (! $allowed) {
            return redirect()
                ->route('fim.targets.index')
                ->with('error', 'This action is not allowed for the current status.');
        }
        if (in_array($action, ['approve', 'restore'], true) && ! $watchdog->isRunning()) {
            return redirect()
                ->route('fim.targets.index')
                ->with('error', 'Start Monitoring first, then Approve or Restore.');
        }

        $newStatus = match ($action) {
            'start', 'resume' => 'PENDING_REGISTRATION',
            'pause' => 'PAUSED',
            'stop' => 'STOPPED',
            'approve' => 'APPROVE_REQUESTED',
            'restore' => 'RESTORE_REQUESTED',
        };

        DB::table('monitored_files')->where('id', $target)->update([
            'monitor_status' => $newStatus,
            'updated_at' => now(),
        ]);

        $message = match ($action) {
            'pause' => 'Monitoring paused for this item.',
            'stop' => 'Monitoring stopped for this item.',
            'approve' => 'Approval sent. The new baseline will be stored in a few seconds.',
            'restore' => 'Restore sent. The trusted version will be restored and verified.',
            default => 'The file will be verified against its baseline, then monitoring resumes.',
        };

        if ($newStatus === 'PENDING_REGISTRATION' && ! $watchdog->isRunning()) {
            $result = $watchdog->start($admin, (string) ($request->ip() ?? '127.0.0.1'));
            if (! ($result['ok'] ?? false)) {
                return redirect()
                    ->route('fim.targets.index')
                    ->with('error', (string) ($result['message'] ?? 'Watchdog could not start.'));
            }
        }

        $this->audit($request, (string) $row->target_path, 'TARGET_' . strtoupper($action), $newStatus, $message);

        return redirect()
            ->route('fim.targets.index')
            ->with('status', $message);
    }

    /**
     * Start / Pause / Stop for the ticked items. Each item follows the same rules as its own button.
     * Items waiting for Approve or Restore are never touched.
     */
    public function bulk(Request $request, WatchdogProcessService $watchdog): RedirectResponse
    {
        /** @var User|null $admin */
        $admin = $request->user();
        if (! $admin instanceof User) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'action' => ['required', 'in:start,pause,stop'],
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);
        $action = $validated['action'];
        $back = redirect()->route('fim.targets.index');

        [$from, $newStatus, $word] = match ($action) {
            'start' => [['PAUSED', 'STOPPED', 'PATH_NOT_FOUND'], 'PENDING_REGISTRATION', 'started'],
            'pause' => [['MONITORING', 'DRIFT', 'PENDING_REGISTRATION'], 'PAUSED', 'paused'],
            'stop' => [['MONITORING', 'DRIFT', 'PAUSED', 'PENDING_REGISTRATION'], 'STOPPED', 'stopped'],
        };

        // A pending item only needs a Start when the Watchdog is not running
        if ($action === 'start' && ! $watchdog->isRunning()) {
            $from[] = 'PENDING_REGISTRATION';
        }

        $rows = DB::table('monitored_files')->whereIn('id', $validated['ids'])->whereIn('monitor_status', $from)->get();
        if ($rows->isEmpty()) {
            return $back->with('error', 'None of the selected items can be ' . $word . ' right now.');
        }

        DB::table('monitored_files')
            ->whereIn('id', $rows->pluck('id'))
            ->whereIn('monitor_status', $from)
            ->update(['monitor_status' => $newStatus, 'updated_at' => now()]);

        foreach ($rows as $row) {
            $this->audit($request, (string) $row->target_path, 'TARGET_' . strtoupper($action), $newStatus, 'Selected items: ' . $action . '.');
        }

        if ($action === 'start' && ! $watchdog->isRunning()) {
            $result = $watchdog->start($admin, (string) ($request->ip() ?? '127.0.0.1'));
            if (! ($result['ok'] ?? false)) {
                return $back->with('error', (string) ($result['message'] ?? 'Watchdog could not start.'));
            }
        }

        return $back->with('status', $rows->count() . ' item(s) ' . $word . '.');
    }

    public function destroy(Request $request, int $target): RedirectResponse
    {
        $row = DB::table('monitored_files')->where('id', $target)->first();
        if (! $row) {
            return redirect()
                ->route('fim.targets.index')
                ->with('error', 'Monitoring target not found.');
        }

        if (in_array($row->monitor_status, ['INTEGRITY_CHANGED', 'APPROVE_REQUESTED', 'RESTORE_REQUESTED'], true)) {
            return redirect()
                ->route('fim.targets.index')
                ->with('error', 'Approve or Restore this item before removing it.');
        }

        // Removes the database record only. The file on disk is not deleted.
        DB::table('monitored_files')->where('id', $target)->delete();
        if (Schema::hasTable('monitored_file_assignments')) {
            DB::table('monitored_file_assignments')->where('monitored_file_id', $target)->delete();
        }

        $this->audit($request, (string) $row->target_path, 'TARGET_REMOVE', 'REMOVED', 'Monitoring target removed.');

        return redirect()
            ->route('fim.targets.index')
            ->with('status', 'Monitoring target removed.');
    }

    /**
     * Choose which Staff accounts may change this file or folder.
     */
    private function assignStaff(Request $request, object $row): RedirectResponse
    {
        $back = redirect()->route('fim.targets.index');

        if (! Schema::hasTable('monitored_file_assignments')) {
            return $back->with('error', 'Table monitored_file_assignments does not exist yet.');
        }

        $validated = $request->validate([
            'staff_ids' => ['nullable', 'array'],
            'staff_ids.*' => ['integer'],
        ]);

        // Only approved Staff accounts are accepted, whatever the form sends
        $staff = DB::table('users')
            ->whereIn('id', $validated['staff_ids'] ?? [])
            ->whereIn('role', ['staff', 'basic'])
            ->where('status', 'approved')
            ->get(['id', 'name']);

        if ($staff->isNotEmpty() && strtoupper((string) ($row->importance ?? '')) === 'CRITICAL') {
            return $back->with('error', 'Critical items are for Admin only and cannot be given to Staff.');
        }

        DB::transaction(function () use ($row, $staff) {
            $keep = $staff->pluck('id')->map(fn ($id) => (int) $id)->all();
            $current = DB::table('monitored_file_assignments')->where('monitored_file_id', $row->id)
                ->pluck('user_id')->map(fn ($id) => (int) $id)->all();

            // Staff who keep their access are left alone, so their start time does not move
            DB::table('monitored_file_assignments')->where('monitored_file_id', $row->id)
                ->whereNotIn('user_id', $keep)->delete();

            foreach (array_diff($keep, $current) as $userId) {
                $values = ['monitored_file_id' => $row->id, 'user_id' => $userId];
                if (Schema::hasColumn('monitored_file_assignments', 'assigned_at')) {
                    $values['assigned_at'] = now();   // history is visible from this moment
                }
                DB::table('monitored_file_assignments')->insert($values);
            }
        });

        $details = $staff->isEmpty()
            ? 'Staff access removed.'
            : 'Staff access: ' . $staff->pluck('name')->implode(', ');
        $this->audit($request, (string) $row->target_path, 'TARGET_ASSIGN', 'ASSIGNED', $details);

        return $back->with('status', $details);
    }

    private function audit(Request $request, string $path, string $type, string $status, string $details): void
    {
        DB::table('audit_logs')->insert([
            'file_path' => $path,
            'access_type' => $type,
            'status' => $status,
            'severity' => 'LOW',
            'timestamp' => now(),
            'user_name' => $request->user()->name ?? 'admin',
            'ip_address' => $request->ip(),
            'details' => $details,
            'hash_prev' => null,
            'hash_new' => null,
            'process_name' => 'laravel-web',
        ]);
    }
}