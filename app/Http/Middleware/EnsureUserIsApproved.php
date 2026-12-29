<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasVerifiedEmail()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Please verify your email address using the link sent to your inbox before accessing the FIM dashboard.']);
        }

        $status = strtolower((string) ($user->status ?? 'pending'));

        if ($status !== 'approved') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = match ($status) {
                'rejected' => 'Your FIM account registration was rejected by the administrator.',
                'suspended' => 'Your FIM account has been suspended. Please contact an administrator.',
                default => 'Your email is verified, but your FIM account is still pending Administrator approval.',
            };

            return redirect()->route('login')->withErrors(['email' => $message]);
        }

        return $next($request);
    }
}