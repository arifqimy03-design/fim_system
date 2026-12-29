<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Refresh user from database to ensure latest status
        $user->refresh();

        $status = strtolower((string) $user->status);
        $role = strtolower((string) $user->role);

        // Layer 1: Suspended or Rejected -> force logout immediately
        if (in_array($status, ['suspended', 'rejected'], true)) {
            $notice = $status === 'suspended'
                ? 'Your account has been suspended by an administrator. Please contact your system administrator.'
                : 'Your account registration has been rejected. Please contact your system administrator.';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $notice,
                    'status' => $status,
                    'redirect_url' => route('login'),
                ], 403);
            }

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('account_notice', $notice);
        }

        // Layer 2: Must verify email first
        if (!$user->hasVerifiedEmail() || $status === 'unverified') {
            return redirect()->route('pending.approval');
        }

        // Layer 3: Must be approved by Admin with a valid role
        if ($status !== 'approved' || !in_array($role, ['admin', 'staff'], true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Account pending administrator approval.',
                    'status' => $status,
                ], 403);
            }

            return redirect()->route('pending.approval');
        }

        return $next($request);
    }
}