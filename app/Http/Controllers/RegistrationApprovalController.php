<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegistrationApprovalController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    $pwd = (string) $value;
                    $lower = strtolower($pwd);

                    $name = strtolower(trim((string) $request->input('name', '')));
                    $email = strtolower(trim((string) $request->input('email', '')));
                    $emailLocal = str_contains($email, '@') ? explode('@', $email)[0] : $email;

                    if (($name !== '' && strlen($name) >= 3 && str_contains($lower, $name))
                        || ($emailLocal !== '' && strlen($emailLocal) >= 3 && str_contains($lower, $emailLocal))
                        || ($email !== '' && str_contains($lower, $email))) {
                        $fail('The password must not contain your name or email address.');
                    }

                    if (preg_match('/(.)\1{2,}/', $pwd)) {
                        $fail('The password must not contain 3 or more repeated characters in a row.');
                    }

                    $sequences = [
                        '0123456789', '9876543210',
                        'abcdefghijklmnopqrstuvwxyz', 'zyxwvutsrqponmlkjihgfedcba',
                        'qwertyuiop', 'asdfghjkl', 'zxcvbnm',
                    ];
                    foreach ($sequences as $seq) {
                        for ($i = 0; $i <= strlen($seq) - 4; $i++) {
                            if (str_contains($lower, substr($seq, $i, 4))) {
                                $fail('The password must not contain obvious sequences like 1234, abcd, or qwerty.');
                                return;
                            }
                        }
                    }
                },
            ],
        ]);

        // Backend strictly controls initial status and role (no self-assigned role)
        $attributes = [
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => null,
            'status' => 'unverified',
            'email_verified_at' => null,
        ];

        if (Schema::hasColumn('users', 'approval_token')) {
            $attributes['approval_token'] = Str::random(64);
        }

        $user = User::create($attributes);

        $this->recordAudit($user->email, 'USER_REGISTERED', 'UNVERIFIED', 'LOW', $request, [
            'user_id' => $user->id,
            'status' => $user->status,
            'role' => $user->role,
        ]);

        // Step 1: Send email verification link
        $user->sendEmailVerificationNotification();

        return redirect()
            ->route('login')
            ->with('status', 'Registration submitted. Please check your email inbox and click the verification link.');
    }

    public function verifyEmail(Request $request, int $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403, 'Invalid email verification link.');
        }

        if (!$request->hasValidSignature()) {
            abort(403, 'Verification link is invalid or has expired.');
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));

            // Move from unverified -> pending (waiting for Admin role assignment & approval)
            if (strtolower((string) $user->status) === 'unverified') {
                $user->forceFill(['status' => 'pending'])->save();
            }

            $this->recordAudit($user->email, 'EMAIL_VERIFIED', 'PENDING', 'LOW', $request, [
                'user_id' => $user->id,
                'verified_at' => optional($user->email_verified_at)->toDateTimeString(),
                'status' => $user->status,
            ]);
        }

        // Step 2 & 3: Log user into session and send to restricted Pending Approval screen
        Auth::login($user);

        return redirect()->route('pending.approval');
    }

    public function pendingApproval(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        $isApproved = strtolower((string) $user->status) === 'approved'
            && in_array(strtolower((string) $user->role), ['admin', 'staff'], true);

        if ($isApproved) {
            return redirect()->route('dashboard');
        }

        return view('auth.pending-approval', ['user' => $user]);
    }

    public function approvalStatus(Request $request): JsonResponse
    {
        $user = $request->user()->fresh();

        $isApproved = strtolower((string) $user->status) === 'approved'
            && in_array(strtolower((string) $user->role), ['admin', 'staff'], true);

        return response()->json([
            'email_verified' => $user->hasVerifiedEmail(),
            'status' => $user->status,
            'role' => $user->role,
            'approved' => $isApproved,
            'redirect_url' => $isApproved ? route('dashboard') : null,
        ]);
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
                'user_name' => $request->user()->name ?? 'guest/system',
                'ip_address' => $request->ip(),
                'details' => json_encode($meta),
                'hash_prev' => null,
                'hash_new' => null,
                'process_name' => 'laravel-iam',
            ]);
        } catch (\Throwable $e) {
            // Avoid blocking auth flow if audit_logs schema differs
        }
    }
}