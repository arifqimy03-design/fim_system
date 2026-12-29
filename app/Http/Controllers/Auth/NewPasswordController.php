<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(12)
                    ->mixedCase()
                    ->letters()
                    ->numbers()
                    ->symbols(),
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    if (! is_string($value)) {
                        return;
                    }

                    $user = User::where('email', $request->input('email'))->first();

                    if ($user && ! empty($user->password) && Hash::check($value, $user->password)) {
                        $fail('Your new password cannot be the same as your current password.');
                        return;
                    }

                    $email = strtolower((string) $request->input('email'));
                    $emailLocal = str_contains($email, '@') ? explode('@', $email)[0] : $email;
                    $name = strtolower((string) ($user?->name ?? ''));
                    $pwdLower = strtolower($value);

                    if (
                        (strlen($name) >= 3 && str_contains($pwdLower, $name)) ||
                        (strlen($emailLocal) >= 3 && str_contains($pwdLower, $emailLocal)) ||
                        (strlen($email) >= 5 && str_contains($pwdLower, $email))
                    ) {
                        $fail('Password must not contain your name or email.');
                        return;
                    }

                    if ($this->hasObviousSequenceOrRepeat($value)) {
                        $fail('Avoid obvious sequences (1234, abcd, qwerty) or 3+ repeated chars.');
                    }
                },
            ],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            $request->session()->forget('errors');

            return redirect()
                ->route('login')
                ->with('status', __($status));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }

    private function hasObviousSequenceOrRepeat(string $pwd): bool
    {
        if (preg_match('/(.)\1{2,}/u', $pwd)) {
            return true;
        }

        $lower = strtolower($pwd);
        $sequences = [
            '0123456789',
            '9876543210',
            'qwertyuiop',
            'asdfghjkl',
            'zxcvbnm',
        ];

        foreach ($sequences as $seq) {
            $len = strlen($seq);
            for ($i = 0; $i <= $len - 4; $i++) {
                if (str_contains($lower, substr($seq, $i, 4))) {
                    return true;
                }
            }
        }

        return false;
    }
}