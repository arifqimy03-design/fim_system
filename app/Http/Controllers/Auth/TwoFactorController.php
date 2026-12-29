<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\TwoFactorCodeMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class TwoFactorController extends Controller
{
    public const MAX_ATTEMPTS = 5;
    public const OTP_TTL_MINUTES = 5;
    public const RESEND_COOLDOWN_SECONDS = 60;

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $twoFactor = $request->session()->get('2fa');

        if (! is_array($twoFactor) || empty($twoFactor['user_id']) || empty($twoFactor['otp_hash']) || empty($twoFactor['expires_at'])) {
            $request->session()->forget('2fa');

            return response()->json([
                'message' => 'Your verification session has expired. Please sign in again.',
                'reset_to_login' => true,
            ], 419);
        }

        $now = now()->timestamp;

        if ($now > (int) $twoFactor['expires_at']) {
            $request->session()->forget('2fa');

            return response()->json([
                'message' => 'The OTP code has expired. Please sign in again to request a new code.',
                'reset_to_login' => true,
            ], 422);
        }

        $attempts = (int) ($twoFactor['attempts'] ?? 0);

        if ($attempts >= self::MAX_ATTEMPTS) {
            $request->session()->forget('2fa');

            return response()->json([
                'message' => 'Maximum OTP attempts (5) reached. Please sign in again.',
                'reset_to_login' => true,
            ], 429);
        }

        if (! Hash::check($validated['code'], (string) $twoFactor['otp_hash'])) {
            $attempts++;

            if ($attempts >= self::MAX_ATTEMPTS) {
                $request->session()->forget('2fa');

                return response()->json([
                    'message' => 'Invalid OTP code. Maximum attempts (5) reached. Please sign in again.',
                    'reset_to_login' => true,
                ], 429);
            }

            $twoFactor['attempts'] = $attempts;
            $request->session()->put('2fa', $twoFactor);

            $remaining = self::MAX_ATTEMPTS - $attempts;

            return response()->json([
                'message' => "Invalid OTP code. {$remaining} attempt(s) remaining.",
                'remaining_attempts' => $remaining,
            ], 422);
        }

        $user = User::find((int) $twoFactor['user_id']);

        // Single-use: immediately clear 2FA session state once verified
        $request->session()->forget('2fa');

        if (! $user) {
            return response()->json([
                'message' => 'Account not found. Please sign in again.',
                'reset_to_login' => true,
            ], 404);
        }

        $remember = (bool) ($twoFactor['remember'] ?? false);
        // Never keep a "stay logged in" cookie: every new visit must pass password + OTP again
        Auth::login($user);

        // "Remember me" also fills in the email next time. The password is never stored here.
        if ($remember) {
            Cookie::queue('remember_email', $user->email, 60 * 24 * 30);
        } else {
            Cookie::queue(Cookie::forget('remember_email'));
        }

        $request->session()->regenerate();

        return response()->json([
            'verified' => true,
            'redirect_url' => redirect()->intended(route('dashboard', absolute: false))->getTargetUrl(),
        ]);
    }

    public function resend(Request $request): JsonResponse
    {
        $twoFactor = $request->session()->get('2fa');

        if (! is_array($twoFactor) || empty($twoFactor['user_id'])) {
            $request->session()->forget('2fa');

            return response()->json([
                'message' => 'Your verification session has expired. Please sign in again.',
                'reset_to_login' => true,
            ], 419);
        }

        $now = now()->timestamp;
        $resendAvailableAt = (int) ($twoFactor['resend_available_at'] ?? 0);

        if ($now < $resendAvailableAt) {
            $waitSeconds = $resendAvailableAt - $now;

            return response()->json([
                'message' => "Please wait {$waitSeconds} seconds before resending OTP.",
                'resend_cooldown_seconds' => $waitSeconds,
            ], 429);
        }

        $user = User::find((int) $twoFactor['user_id']);

        if (! $user) {
            $request->session()->forget('2fa');

            return response()->json([
                'message' => 'Account not found. Please sign in again.',
                'reset_to_login' => true,
            ], 404);
        }

        // Generate fresh OTP & overwrite old otp_hash so previous OTP is invalidated
        $newCode = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(self::OTP_TTL_MINUTES)->timestamp;
        $newResendAvailableAt = now()->addSeconds(self::RESEND_COOLDOWN_SECONDS)->timestamp;

        $request->session()->put('2fa', [
            'user_id' => $user->id,
            'otp_hash' => Hash::make($newCode),
            'expires_at' => $expiresAt,
            'resend_available_at' => $newResendAvailableAt,
            'attempts' => 0,
            'issued_at' => $now,
            'remember' => (bool) ($twoFactor['remember'] ?? false),
        ]);

        Mail::to($user->email)->send(new TwoFactorCodeMail($newCode, self::OTP_TTL_MINUTES));

        return response()->json([
            'resent' => true,
            'csrf_token' => csrf_token(),
            'message' => 'A new 6-digit OTP has been sent. Previous codes are now invalid.',
            'expires_in_seconds' => max(0, $expiresAt - now()->timestamp),
            'resend_cooldown_seconds' => self::RESEND_COOLDOWN_SECONDS,
        ]);
    }

    public function cancel(Request $request): JsonResponse
    {
        $request->session()->forget('2fa');
        Auth::guard('web')->logout();
        $request->session()->regenerateToken();

        return response()->json([
            'cancelled' => true,
            'csrf_token' => csrf_token(),
            'message' => '2FA verification cancelled. Please sign in again.',
        ]);
    }
}