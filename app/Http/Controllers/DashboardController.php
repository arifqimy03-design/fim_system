<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Display the operational dashboard with RBAC scoping, KPI cards, filtering, sorting, and pagination.
     */
    public function index(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! $user->isApproved()) {
            abort(403, 'Unauthorized');
        }

        $isAdmin = $user->isAdmin();

        // 1. Scoped active monitored_files (Admin: all active; Staff: assigned BASIC only)
        $targetsQuery = $this->scopedTargetsQuery($user);

        $totalTargets = 0;
        $monitoredFilesCount = 0;
        $monitoredFoldersCount = 0;
        $statusCounts = [
            'Secure' => 0,
            'Modified' => 0,
            'Violated' => 0,
            'Restored' => 0,
        ];

        $assignedTargets = collect();
        if ($targetsQuery !== null) {
            $assignedTargets = $targetsQuery->get();
            $totalTargets = $assignedTargets->count();

            foreach ($assignedTargets as $target) {
                $type = strtolower((string) ($target->target_type ?? 'file'));
                if ($type === 'folder' || $type === 'directory') {
                    $monitoredFoldersCount++;
                } else {
                    $monitoredFilesCount++;
                }

                $currentStatus = $this->normalizeCurrentStatus(
                    (string) ($target->integrity_status ?? $target->monitor_status ?? 'Secure')
                );
                $statusCounts[$currentStatus] = ($statusCounts[$currentStatus] ?? 0) + 1;
            }
        }

        // 2. Scoped audit_logs query (Strict assigned targets + recursive folder prefix for Staff)
        $logsQuery = $this->scopedLogsQuery($user, $assignedTargets);

        if ($request->filled('search')) {
            $term = '%' . trim((string) $request->input('search')) . '%';
            $logsQuery->where(function (Builder $q) use ($term, $isAdmin) {
                $q->where('file_path', 'LIKE', $term);
                if (Schema::hasColumn('audit_logs', 'user_name')) {
                    $q->orWhere('user_name', 'LIKE', $term);
                }
                // Staff cannot search by Windows account, because restricted rows hide it
                if ($isAdmin && Schema::hasColumn('audit_logs', 'windows_account')) {
                    $q->orWhere('windows_account', 'LIKE', $term);
                }
            });
        }

        if ($request->filled('access_type')) {
            $logsQuery->where('access_type', strtoupper((string) $request->input('access_type')));
        }

        if ($request->filled('status_filter')) {
            $filter = strtolower((string) $request->input('status_filter'));
            if ($filter === 'authorized') {
                $logsQuery->where('status', 'LIKE', '%AUTHORIZED%')
                    ->where('status', 'NOT LIKE', '%UNAUTHORIZED%');
            } elseif ($filter === 'violation') {
                $logsQuery->where(function (Builder $q) {
                    $q->where('status', 'LIKE', '%VIOLATION%')
                        ->orWhere('status', 'LIKE', '%UNAUTHORIZED%');
                });
            }
        }

        if ($request->filled('severity') && Schema::hasColumn('audit_logs', 'severity')) {
            $logsQuery->where('severity', strtoupper((string) $request->input('severity')));
        }

        if ($request->filled('user_name') && Schema::hasColumn('audit_logs', 'user_name')) {
            $logsQuery->where('user_name', 'LIKE', '%' . $request->input('user_name') . '%');
        }

        if ($request->filled('date_from') && Schema::hasColumn('audit_logs', 'timestamp')) {
            $logsQuery->whereDate('timestamp', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to') && Schema::hasColumn('audit_logs', 'timestamp')) {
            $logsQuery->whereDate('timestamp', '<=', $request->input('date_to'));
        }

        $sortField = $request->query('sort', 'timestamp');
        $sortOrder = strtolower((string) $request->query('order', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['id', 'file_path', 'access_type', 'status', 'severity', 'timestamp', 'user_name'];
        if ($sortField === 'severity' && Schema::hasColumn('audit_logs', 'severity')) {
            // By level, not by alphabet ($sortOrder is only ever asc or desc)
            $logsQuery->orderByRaw("CASE UPPER(severity) WHEN 'LOW' THEN 1 WHEN 'MEDIUM' THEN 2 "
                . "WHEN 'HIGH' THEN 3 WHEN 'CRITICAL' THEN 4 ELSE 0 END " . $sortOrder)
                ->orderBy('timestamp', 'desc');
        } elseif (in_array($sortField, $allowedSorts, true) && Schema::hasColumn('audit_logs', $sortField)) {
            $logsQuery->orderBy($sortField, $sortOrder);
        } else {
            $logsQuery->orderBy('timestamp', 'desc');
        }

        $allowedPerPage = [10, 20, 50];
        $reqPerPage = (int) $request->input('per_page', 10);
        $perPage = in_array($reqPerPage, $allowedPerPage, true) ? $reqPerPage : 10;

        $history = $logsQuery->paginate($perPage)->withQueryString();

        // The list can shrink (filter or access change): go to the last page instead of an empty one
        if ($history->currentPage() > $history->lastPage()) {
            return redirect()->to($history->url($history->lastPage()));
        }

        // Sanitize forensic fields for Staff on Critical incidents
        $history->getCollection()->transform(function ($row) use ($isAdmin) {
            if (! $isAdmin) {
                $severity = strtoupper((string) ($row->severity ?? ''));
                // Unauthorized changes stay restricted whatever their severity level
                $status = strtoupper((string) ($row->status ?? ''));
                if ($severity === 'CRITICAL' || str_contains($status, 'UNAUTHORIZED')
                    || ($row->access_type ?? '') === 'INTEGRITY_INCIDENT') {
                    $row->ip_address = null;
                    $row->windows_account = null;
                    $row->logon_id = null;
                    $row->actor_process = null;
                    $row->dashboard_role = null;
                    $row->hash_prev = null;
                    $row->hash_new = null;
                    $row->details = 'Limited view: Security violation detected on assigned file. Contact Admin for forensic details.';
                    $row->forensic_limited = true;
                }
            }
            return $row;
        });

        $kpi = [
            'total_targets' => $totalTargets,
            'monitored_files' => $monitoredFilesCount,
            'monitored_folders' => $monitoredFoldersCount,
            'secure_files' => (int) ($statusCounts['Secure'] ?? 0),
            'security_violations' => (int) ($statusCounts['Violated'] ?? 0),
            'restored_files' => (int) ($statusCounts['Restored'] ?? 0),
        ];

        return view('dashboard', [
            'logs' => $history,
            'kpi' => $kpi,
            'isAdmin' => $isAdmin,
            'lastUpdated' => now()->format('d M Y, h:i A'),
        ]);
    }

    /**
     * Display Security Analytics & Audit with RBAC data scoping and consistent date range.
     */
    public function analytics(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! $user->isApproved()) {
            abort(403, 'Unauthorized');
        }

        $isAdmin = $user->isAdmin();
        $range = strtolower((string) $request->query('range', 'all'));
        if (! in_array($range, ['7d', '30d', 'all'], true)) {
            $range = 'all';
        }

        $targetsQuery = $this->scopedTargetsQuery($user);
        $assignedTargets = $targetsQuery !== null ? $targetsQuery->get() : collect();

        $startDate = match ($range) {
            '7d' => Carbon::today()->subDays(6),
            '30d' => Carbon::today()->subDays(29),
            default => null,
        };

        // Only real file events: logins, pause, resume and other admin actions are not counted
        $events = function () use ($user, $assignedTargets): Builder {
            return $this->scopedLogsQuery($user, $assignedTargets)
                ->whereIn('access_type', ['CREATE', 'EDIT', 'DELETE', 'MOVE', 'RENAME', 'INTEGRITY_INCIDENT']);
        };
        $inRange = function (Builder $q) use ($startDate): Builder {
            return $startDate ? $q->where('timestamp', '>=', $startDate) : $q;
        };
        $unauthorized = function (Builder $q): Builder {
            return $q->where(function (Builder $w) {
                $w->where('status', 'LIKE', '%UNAUTHORIZED%')
                    ->orWhere('status', 'LIKE', '%VIOLATION%')
                    ->orWhere('access_type', 'INTEGRITY_INCIDENT');
            });
        };

        $totalEvents = $inRange($events())->count();
        $totalUnauthorized = $unauthorized($inRange($events()))->count();
        $totalAuthorized = $totalEvents - $totalUnauthorized;

        $severity = [];
        foreach (['CRITICAL', 'HIGH', 'MEDIUM', 'LOW'] as $level) {
            $severity[$level] = $inRange($events())->where(DB::raw('UPPER(severity)'), $level)->count();
        }

        $typeLabels = ['CREATE' => 'Create', 'EDIT' => 'Edit', 'DELETE' => 'Delete', 'MOVE' => 'Move',
            'RENAME' => 'Rename', 'INTEGRITY_INCIDENT' => 'Found on resume'];
        $typeAuthorized = [];
        $typeUnauthorized = [];
        foreach (array_keys($typeLabels) as $type) {
            $all = $inRange($events())->where('access_type', $type)->count();
            $bad = $unauthorized($inRange($events())->where('access_type', $type))->count();
            $typeAuthorized[] = $all - $bad;
            $typeUnauthorized[] = $bad;
        }

        $trend = ['labels' => [], 'authorized' => [], 'unauthorized' => []];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $all = $events()->whereDate('timestamp', $day->format('Y-m-d'))->count();
            $bad = $unauthorized($events()->whereDate('timestamp', $day->format('Y-m-d')))->count();
            $trend['labels'][] = $day->format('d M');
            $trend['authorized'][] = $all - $bad;
            $trend['unauthorized'][] = $bad;
        }

        $logCount = function (string $type) use ($user, $assignedTargets, $inRange): int {
            return $inRange($this->scopedLogsQuery($user, $assignedTargets)->where('access_type', $type))->count();
        };
        $response = [
            'Unauthorized changes caught live' => $unauthorized($inRange($events()))
                ->where('access_type', '!=', 'INTEGRITY_INCIDENT')->count(),
            'Restored by Admin' => $logCount('BASELINE_RESTORED'),
            'Approved by Admin' => $logCount('BASELINE_APPROVED'),
            'Restore failed' => $logCount('RESTORE_FAILED'),
        ];

        // Current state of each target (not affected by the date filter)
        $targetState = ['Secure' => 0, 'Needs approval' => 0, 'Not monitored' => 0];
        foreach ($assignedTargets as $target) {
            $status = $this->normalizeCurrentStatus((string) ($target->monitor_status ?? ''));
            $key = $status === 'Secure' ? 'Secure' : ($status === 'Violated' ? 'Needs approval' : 'Not monitored');
            $targetState[$key]++;
        }

        $topFiles = $inRange($events())
            ->select('file_path', DB::raw('count(*) as total'))
            ->groupBy('file_path')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $recentAlerts = $unauthorized($inRange($events()))
            ->select('file_path', 'access_type', 'severity', 'timestamp')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('analytics', [
            'range' => $range,
            'rangeLabel' => ['7d' => 'Last 7 days', '30d' => 'Last 30 days', 'all' => 'All time'][$range],
            'totalEvents' => $totalEvents,
            'totalAuthorized' => $totalAuthorized,
            'totalUnauthorized' => $totalUnauthorized,
            'severity' => $severity,
            'typeLabels' => array_values($typeLabels),
            'typeAuthorized' => $typeAuthorized,
            'typeUnauthorized' => $typeUnauthorized,
            'trend' => $trend,
            'response' => $response,
            'targetState' => $targetState,
            'topFiles' => $topFiles,
            'recentAlerts' => $recentAlerts,
            'printedBy' => $user->name,
            'lastUpdated' => now()->format('d M Y, h:i A'),
        ]);
    }

    /**
     * Query active monitored_files scoped by role.
     * Admin: all active targets.
     * Staff: strictly assigned BASIC targets only (no GOLD / CRITICAL).
     */
    private function scopedTargetsQuery(User $user): ?Builder
    {
        if (! Schema::hasTable('monitored_files')) {
            return null;
        }

        $query = DB::table('monitored_files');

        if (Schema::hasColumn('monitored_files', 'monitor_status')) {
            $query->whereNotIn(DB::raw('UPPER(monitor_status)'), ['INACTIVE', 'DELETED']);
        }

        if ($user->isAdmin()) {
            return $query;
        }

        // Critical items are for Admin only
        if (Schema::hasColumn('monitored_files', 'importance')) {
            $query->whereRaw("UPPER(importance) <> 'CRITICAL'");
        }

        if (Schema::hasColumn('monitored_files', 'classification')) {
            $query->whereNotIn(DB::raw('UPPER(classification)'), ['GOLD', 'CRITICAL']);
        }

        if (! Schema::hasTable('monitored_file_assignments')) {
            return $query->whereRaw('1 = 0');
        }

        $query->whereIn('id', function (Builder $sub) use ($user) {
            $sub->select('monitored_file_id')
                ->from('monitored_file_assignments')
                ->where('user_id', $user->id);
        });

        return $query;
    }

    /**
     * Query audit_logs scoped by role.
     * Admin: all logs.
     * Staff: strictly assigned targets (by monitored_file_id OR file_path exact/folder prefix), excluding GOLD/CRITICAL.
     */
    private function scopedLogsQuery(User $user, $assignedTargets): Builder
    {
        $query = DB::table('audit_logs');

        if ($user->isAdmin()) {
            return $query;
        }

        if (Schema::hasColumn('audit_logs', 'classification')) {
            $query->where(function (Builder $q) {
                $q->whereNull('classification')
                    ->orWhereNotIn(DB::raw('UPPER(classification)'), ['GOLD', 'CRITICAL']);
            });
        }

        if ($assignedTargets->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        // A Critical item registered inside an assigned folder stays hidden
        if (Schema::hasColumn('monitored_files', 'importance')) {
            foreach (DB::table('monitored_files')->whereRaw("UPPER(importance) = 'CRITICAL'")->pluck('target_path') as $hidden) {
                $hidden = rtrim((string) $hidden, "\\/");
                $query->where('file_path', '<>', $hidden)
                    ->where('file_path', 'NOT LIKE', str_replace('\\', '\\\\', $hidden) . '\\\\%');
            }
        }

        $hasMonitoredFileIdCol = Schema::hasColumn('audit_logs', 'monitored_file_id');

        // Staff see history only from the moment access was given
        $since = Schema::hasColumn('monitored_file_assignments', 'assigned_at')
            ? DB::table('monitored_file_assignments')->where('user_id', $user->id)
                ->pluck('assigned_at', 'monitored_file_id')
            : null;

        $query->where(function (Builder $all) use ($assignedTargets, $hasMonitoredFileIdCol, $since) {
            $all->whereRaw('1 = 0');   // nothing unless an assigned item matches

            foreach ($assignedTargets as $target) {
                $path = trim((string) ($target->target_path ?? ''));

                $all->orWhere(function (Builder $one) use ($target, $path, $hasMonitoredFileIdCol, $since) {
                    $one->where(function (Builder $q) use ($target, $path, $hasMonitoredFileIdCol) {
                        $q->whereRaw('1 = 0');
                        if ($hasMonitoredFileIdCol) {
                            $q->orWhere('monitored_file_id', (int) $target->id);
                        }
                        if ($path === '') {
                            return;
                        }

                        $type = strtolower((string) ($target->target_type ?? 'file'));
                        if ($type === 'folder' || $type === 'directory') {
                            $normalized = rtrim($path, "\\/");
                            $q->orWhere('file_path', $normalized)
                                // LIKE reads a single backslash as an escape, so Windows paths are doubled
                                ->orWhere('file_path', 'LIKE', str_replace('\\', '\\\\', $normalized) . '\\\\%')
                                ->orWhere('file_path', 'LIKE', str_replace('\\', '\\\\', $normalized) . '/%');
                        } else {
                            $q->orWhere('file_path', $path);
                        }
                    });

                    if ($since !== null) {
                        $one->where('timestamp', '>=', $since[$target->id] ?? now());
                    }
                });
            }
        });

        return $query;
    }

    private function normalizeCurrentStatus(string $raw): string
    {
        return match (strtoupper(trim($raw))) {
            'MONITORING' => 'Secure',
            'DRIFT', 'INTEGRITY_CHANGED', 'APPROVE_REQUESTED', 'RESTORE_REQUESTED' => 'Violated',
            default => 'Unverified',   // paused, stopped or not yet checked
        };
    }
}