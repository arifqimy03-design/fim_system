<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\UserAccountApprovedMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('id', 'asc')->paginate(10);

        return view('admin.users.index', [
            'users' => $users,
            'monitoringLockedActive' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'staff', 'basic'])],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'username' => trim($validated['username']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => strtolower($validated['role']),
            'status' => 'approved',
            'email_verified_at' => now(),
            'approval_token' => null,
        ]);

        $this->recordAudit($user->email, 'ADMIN_CREATED_USER', 'APPROVED', 'MEDIUM', $request, [
            'target_user_id' => $user->id,
            'role' => $user->role,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User created successfully.');
    }

    public function approve(Request $request, User $user): RedirectResponse
    {
        if (!$user->hasVerifiedEmail()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', "Cannot approve {$user->email} until their email address is verified.");
        }

        $user->forceFill([
            'status' => 'approved',
            'approval_token' => null,
        ])->save();

        $this->recordAudit($user->email, 'ACCOUNT_APPROVED', 'APPROVED', 'MEDIUM', $request, [
            'target_user_id' => $user->id,
            'role' => $user->role,
        ]);

        if (class_exists(UserAccountApprovedMail::class)) {
            try {
                Mail::to($user->email)->send(new UserAccountApprovedMail($user));
            } catch (\Throwable $e) {
                // Keep approval saved even if SMTP fails temporarily
            }
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', "User {$user->email} approved successfully.");
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot reject your own active admin account.');
        }

        $user->forceFill([
            'status' => 'rejected',
            'approval_token' => null,
        ])->save();

        $this->recordAudit($user->email, 'ACCOUNT_REJECTED', 'REJECTED', 'MEDIUM', $request, [
            'target_user_id' => $user->id,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "User {$user->email} rejected.");
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot suspend your own active admin account.');
        }

        $user->forceFill([
            'status' => 'suspended',
        ])->save();

        $this->recordAudit($user->email, 'ACCOUNT_SUSPENDED', 'SUSPENDED', 'HIGH', $request, [
            'target_user_id' => $user->id,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "User {$user->email} suspended.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'staff', 'basic'])],
        ]);

        $newRole = strtolower($validated['role']);
        $previousRole = strtolower((string) ($user->role ?? 'staff'));

        if ($request->user()->id === $user->id && $newRole !== 'admin') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot remove your own admin role.');
        }

        $user->forceFill([
            'role' => $newRole,
        ])->save();

        $this->recordAudit($user->email, 'ROLE_UPDATED', strtoupper($newRole), 'HIGH', $request, [
            'target_user_id' => $user->id,
            'previous_role' => $previousRole,
            'new_role' => $newRole,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Role for {$user->email} updated to " . strtoupper($newRole) . '.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot delete your own active admin account.');
        }

        $email = $user->email;
        $userId = $user->id;
        $user->delete();

        $this->recordAudit($email, 'ACCOUNT_DELETED', 'DELETED', 'HIGH', $request, [
            'deleted_user_id' => $userId,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User deleted successfully.');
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
            // Avoid blocking admin action if audit_logs schema varies
        }
    }
}