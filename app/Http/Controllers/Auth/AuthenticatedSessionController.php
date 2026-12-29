<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\TwoFactorCodeMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public const OTP_TTL_MINUTES = 5;
    public const RESEND_COOLDOWN_SECONDS = 60;

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): JsonResponse|RedirectResponse
    {
        $request->authenticate();

        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'message' => 'Unable to verify account credentials.',
            ], 401);
        }

        $code = (string) random_int(100000, 999999);
        $now = now()->timestamp;
        $expiresAt = now()->addMinutes(self::OTP_TTL_MINUTES)->timestamp;
        $resendAvailableAt = now()->addSeconds(self::RESEND_COOLDOWN_SECONDS)->timestamp;

        // Logout immediately so no full authenticated session exists before OTP verification
        Auth::guard('web')->logout();
        $request->session()->regenerate();

        $request->session()->put('2fa', [
            'user_id' => $user->id,
            'otp_hash' => Hash::make($code),
            'expires_at' => $expiresAt,
            'resend_available_at' => $resendAvailableAt,
            'attempts' => 0,
            'issued_at' => $now,
            'remember' => $request->boolean('remember'),
        ]);

        // The pop-up asks for the email itself (2fa.resend), so it can open without waiting for Gmail
        if ($request->expectsJson() || $request->ajax()) {
            $twoFactor = $request->session()->get('2fa');
            $twoFactor['resend_available_at'] = $now;
            $request->session()->put('2fa', $twoFactor);

            return response()->json([
                'two_factor_required' => true,
                'send_code' => true,
                'csrf_token' => csrf_token(),
                'masked_email' => $this->maskEmail((string) $user->email),
                'expires_in_seconds' => max(0, $expiresAt - now()->timestamp),
                'resend_cooldown_seconds' => self::RESEND_COOLDOWN_SECONDS,
            ]);
        }

        Mail::to($user->email)->send(new TwoFactorCodeMail($code, self::OTP_TTL_MINUTES));

        return redirect()
            ->route('login')
            ->with('status', 'A 6-digit verification code has been sent to your email.');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function maskEmail(string $email): string
    {
        if (! str_contains($email, '@')) {
            return $email;
        }

        [$local, $domain] = explode('@', $email, 2);
        $visibleLocal = mb_substr($local, 0, min(4, mb_strlen($local)));

        return $visibleLocal . '*@' . $domain;
    }
}