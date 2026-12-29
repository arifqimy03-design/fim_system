<?php

namespace App\Http\Controllers;

use App\Mail\UserAccountDecisionMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\Process\Process;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        // Only show email-verified accounts in User Management
        $baseQuery = User::whereNotNull('email_verified_at')
            ->where('status', '!=', 'unverified');

        // 4 Metric Cards (verified accounts only)
        $metrics = [
            'total' => (clone $baseQuery)->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'suspended' => (clone $baseQuery)->where('status', 'suspended')->count(),
        ];

        $query = clone $baseQuery;

        // Search by name or email
        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by account status
        $statusFilter = strtolower((string) $request->input('status', 'all'));
        if (in_array($statusFilter, ['pending', 'approved', 'rejected', 'suspended'], true)) {
            $query->where('status', $statusFilter);
        }

        // Filter by role
        $roleFilter = strtolower((string) $request->input('role', 'all'));
        if ($roleFilter === 'not_assigned') {
            $query->whereNull('role');
        } elseif (in_array($roleFilter, ['admin', 'staff'], true)) {
            $query->where('role', $roleFilter);
        }

        // Sort
        $sort = (string) $request->input('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->orderByRaw("FIELD(status, 'pending', 'approved', 'suspended', 'rejected')")
                      ->orderByDesc('created_at');
                break;
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'metrics' => $metrics,
            'filters' => [
                'search' => $search,
                'status' => $statusFilter,
                'role' => $roleFilter,
                'sort' => $sort,
            ],
        ]);
    }

    public function suggest(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $q = trim((string) $request->input('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $matches = User::whereNotNull('email_verified_at')
            ->where('status', '!=', 'unverified')
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
            })
            ->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["{$q}%"])
            ->orderBy('name')
            ->limit(6)
            ->get(['id', 'name', 'email', 'role', 'status']);

        return response()->json($matches);
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAdmin($request);

        // Windows account mapping: Admin only. Handled before the "own account" block
        // below, so that the Admin can also map his or her own Windows account.
        if ($request->input('action') === 'set_windows_account') {
            return $this->setWindowsAccount($request, $user);
        }

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot modify your own active admin account here.');
        }

        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject,suspend,change_role,reactivate'],
            'role' => ['nullable', 'in:admin,staff'],
        ]);

        $action = $validated['action'];

        if ($action === 'approve') {
            if (!$user->hasVerifiedEmail()) {
                return back()->withErrors(['role' => 'Cannot approve a user before their email is verified.']);
            }
            if (empty($validated['role'])) {
                return back()->withErrors(['role' => 'Please select a role (Staff or Admin) before approving.']);
            }

            $user->forceFill([
                'role' => $validated['role'],
                'status' => 'approved',
            ])->save();

            $this->recordAudit($user->email, 'ACCOUNT_APPROVED', 'APPROVED', 'MEDIUM', $request, [
                'target_user_id' => $user->id,
                'assigned_role' => $user->role,
            ]);

            Mail::to($user->email)->send(new UserAccountDecisionMail($user, 'approved'));

            return back()->with('status', "Account for {$user->email} approved as " . ucfirst($user->role) . '.');
        }

        if ($action === 'change_role') {
            if (empty($validated['role'])) {
                return back()->withErrors(['role' => 'Please select a role (Staff or Admin).']);
            }

            $oldRole = $user->role;
            $user->forceFill(['role' => $validated['role']])->save();

            $this->recordAudit($user->email, 'ROLE_CHANGED', strtoupper((string) $user->status), 'MEDIUM', $request, [
                'target_user_id' => $user->id,
                'old_role' => $oldRole,
                'new_role' => $user->role,
            ]);

            return back()->with('status', "Role for {$user->email} updated to " . ucfirst($user->role) . '.');
        }

        if ($action === 'reactivate') {
            $role = in_array(strtolower((string) $user->role), ['admin', 'staff'], true)
                ? strtolower((string) $user->role)
                : ($validated['role'] ?? 'staff');

            $user->forceFill([
                'status' => 'approved',
                'role' => $role,
            ])->save();

            $this->recordAudit($user->email, 'ACCOUNT_REACTIVATED', 'APPROVED', 'MEDIUM', $request, [
                'target_user_id' => $user->id,
                'role' => $user->role,
            ]);

            return back()->with('status', "Account for {$user->email} has been reactivated.");
        }

        if ($action === 'reject') {
            $user->forceFill([
                'status' => 'rejected',
                'role' => null,
                'remember_token' => null,
            ])->save();

            $this->revokeUserSessions($user->id);

            $this->recordAudit($user->email, 'ACCOUNT_REJECTED', 'REJECTED', 'MEDIUM', $request, [
                'target_user_id' => $user->id,
            ]);

            Mail::to($user->email)->send(new UserAccountDecisionMail($user, 'rejected'));

            return back()->with('status', "Account for {$user->email} has been rejected.");
        }

        // Suspend
        $user->forceFill([
            'status' => 'suspended',
            'remember_token' => null,
        ])->save();

        $this->revokeUserSessions($user->id);

        $this->recordAudit($user->email, 'ACCOUNT_SUSPENDED', 'SUSPENDED', 'HIGH', $request, [
            'target_user_id' => $user->id,
        ]);

        return back()->with('status', "Account for {$user->email} has been suspended.");
    }

    private function setWindowsAccount(Request $request, User $user): RedirectResponse
    {
        $input = trim((string) $request->input('windows_account', ''));
        $old = $user->windows_account;
        $account = null;
        $warning = '';

        if ($input !== '') {
            // Accept "qimy" or "THIS-PC\qimy"
            if (str_contains($input, '\\')) {
                [$machine, $input] = explode('\\', $input, 2);
                if ($machine !== '.' && strcasecmp($machine, (string) gethostname()) !== 0) {
                    throw ValidationException::withMessages([
                        'windows_account' => 'Only local accounts on this computer are supported.',
                    ]);
                }
            }

            if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9._ -]{0,19}$/', $input)) {
                throw ValidationException::withMessages([
                    'windows_account' => 'Invalid Windows account name.',
                ]);
            }

            $account = strtolower($input);
            $details = $this->lookupWindowsAccount($account);

            if ($details === null) {
                throw ValidationException::withMessages([
                    'windows_account' => "Windows account \"{$account}\" was not found on this computer.",
                ]);
            }

            $taken = User::where('windows_account', $account)->where('id', '!=', $user->id)->first();
            if ($taken) {
                throw ValidationException::withMessages([
                    'windows_account' => "Windows account \"{$account}\" is already mapped to {$taken->email}.",
                ]);
            }

            if (strtolower((string) $user->role) === 'staff' && str_contains($details, '*Administrators')) {
                $warning = ' Warning: this Windows account is a local Administrator. Staff should use a Standard User account.';
            }
        }

        $user->forceFill(['windows_account' => $account])->save();

        $this->recordAudit($user->email, 'WINDOWS_ACCOUNT_CHANGED', strtoupper((string) $user->status), 'MEDIUM', $request, [
            'target_user_id' => $user->id,
            'old_windows_account' => $old,
            'new_windows_account' => $account,
        ]);

        $message = $account === null
            ? "Windows account mapping for {$user->email} has been removed."
            : "Windows account \"{$account}\" mapped to {$user->email}.{$warning}";

        return back()->with('status', $message);
    }

    /**
     * Read-only check that a local Windows account exists. No administrator rights needed.
     * Returns the "net user" output, or null when the account does not exist.
     */
    private function lookupWindowsAccount(string $account): ?string
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            throw ValidationException::withMessages([
                'windows_account' => 'Windows accounts can only be checked on Windows.',
            ]);
        }

        $net = (getenv('SystemRoot') ?: 'C:\\Windows') . '\\System32\\net.exe';

        // Arguments are passed as an array, so no shell command is built from user input.
        $process = new Process([$net, 'user', $account]);
        $process->setTimeout(10);
        $process->run();

        return $process->isSuccessful() ? $process->getOutput() : null;
    }

    private function authorizeAdmin(Request $request): void
    {
        $user = $request->user();
        if (!$user || strtolower((string) $user->role) !== 'admin' || strtolower((string) $user->status) !== 'approved') {
            abort(403, 'Unauthorized. Admin access required.');
        }
    }

    private function revokeUserSessions(int $userId): void
    {
        try {
            DB::table('sessions')->where('user_id', $userId)->delete();
        } catch (\Throwable $e) {
            // Ignore if SESSION_DRIVER is not database
        }
    }

    private function recordAudit(
        string $target,
        string $accessType,
        string $status,
        string $severity,
        Request $request,
        array $meta = []
    ): void {
        try {
            DB::table('audit_logs')->insert([
                'file_path' => $target,
                'access_type' => $accessType,
                'status' => $status,
                'severity' => $severity,
                'timestamp' => now(),
                'user_name' => $request->user()->name ?? 'admin',
                'ip_address' => $request->ip(),
                'details' => json_encode($meta),
                'hash_prev' => null,
                'hash_new' => null,
                'process_name' => 'laravel-iam',
            ]);
        } catch (\Throwable $e) {
            // Avoid blocking admin action if audit_logs schema differs
        }
    }
}