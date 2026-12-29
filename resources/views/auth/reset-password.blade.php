<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password — {{ config('app.name', 'File Integrity Monitoring') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-100 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
    <div class="w-full sm:max-w-md mt-6 px-6 py-5 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <form method="POST" action="{{ route('password.store') }}" id="resetPasswordForm" autocomplete="off">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email', $request->email)"
                    required
                    autofocus
                    autocomplete="username"
                    oninput="renderResetPasswordFeedback()"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <div class="flex items-center justify-between mb-1">
                    <x-input-label for="password" :value="__('Password')" />
                    <button
                        type="button"
                        onclick="toggleResetPassword()"
                        class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 focus:outline-none"
                    >
                        <span id="toggleResetPasswordLabel">Show Password</span>
                    </button>
                </div>

                <div class="relative">
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full pr-10"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        oninput="renderResetPasswordFeedback()"
                    />
                    <button
                        type="button"
                        onclick="toggleResetPassword()"
                        aria-label="Show or hide password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-700 focus:outline-none"
                    >
                        <svg id="resetEyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="resetEyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>

                @if ($errors->has('password'))
                    <div id="serverPasswordError" class="mt-2 space-y-1 text-sm text-red-600">
                        @foreach ($errors->get('password') as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Password Strength Box -->
                <div id="resetPasswordFeedback" class="mt-3 p-3.5 rounded-xl bg-amber-50/90 border border-amber-200 text-xs space-y-2.5">
                    <div class="flex items-center justify-between font-semibold text-amber-900">
                        <span>Password Strength: <span id="resetPasswordStrengthText" class="text-red-600 font-bold">Weak</span></span>
                    </div>

                    <div class="grid grid-cols-4 gap-2">
                        <div id="reset-seg-1" class="h-1.5 rounded-full bg-red-500 transition-colors"></div>
                        <div id="reset-seg-2" class="h-1.5 rounded-full bg-slate-200 transition-colors"></div>
                        <div id="reset-seg-3" class="h-1.5 rounded-full bg-slate-200 transition-colors"></div>
                        <div id="reset-seg-4" class="h-1.5 rounded-full bg-slate-200 transition-colors"></div>
                    </div>

                    <ul class="space-y-1 text-xs">
                        <li id="reset-rule-length" class="text-red-700">&#10007; At least 12 characters</li>
                        <li id="reset-rule-upper" class="text-red-700">&#10007; At least one uppercase letter (A-Z)</li>
                        <li id="reset-rule-lower" class="text-red-700">&#10007; At least one lowercase letter (a-z)</li>
                        <li id="reset-rule-number" class="text-red-700">&#10007; At least one number (0-9)</li>
                        <li id="reset-rule-symbol" class="text-red-700">&#10007; At least one symbol (!@#$%^&amp;*)</li>
                        <li id="reset-rule-personal" class="text-red-700">&#10007; Does not contain your email</li>
                        <li id="reset-rule-simple" class="text-red-700">&#10007; Avoid obvious sequences (1234, abcd, qwerty) or 3+ repeated chars</li>
                    </ul>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input
                    id="password_confirmation"
                    class="block mt-1 w-full"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    oninput="renderResetPasswordFeedback()"
                />
                <p id="liveConfirmMismatch" class="mt-1.5 text-sm text-rose-500 hidden">
                    Passwords don't match
                </p>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>
                    {{ __('Reset Password') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    <script>
        function toggleResetPassword() {
            const input = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const label = document.getElementById('toggleResetPasswordLabel');
            const openIcon = document.getElementById('resetEyeOpen');
            const closedIcon = document.getElementById('resetEyeClosed');
            if (!input) return;

            const isHidden = input.type === 'password';
            const nextType = isHidden ? 'text' : 'password';

            input.type = nextType;
            if (confirmInput) {
                confirmInput.type = nextType;
            }

            if (label) label.textContent = isHidden ? 'Hide Password' : 'Show Password';
            if (openIcon) openIcon.classList.toggle('hidden', isHidden);
            if (closedIcon) closedIcon.classList.toggle('hidden', !isHidden);
        }

        function hasResetSequenceOrRepeat(pwd) {
            if (!pwd) return false;
            if (/(.)\1{2,}/.test(pwd)) return true;

            const lower = pwd.toLowerCase();
            const sequences = [
                '0123456789',
                '9876543210',
                'qwertyuiop',
                'asdfghjkl',
                'zxcvbnm'
            ];

            for (const seq of sequences) {
                for (let i = 0; i <= seq.length - 4; i++) {
                    if (lower.includes(seq.slice(i, i + 4))) {
                        return true;
                    }
                }
            }
            return false;
        }

        function evaluateResetPassword(value) {
            const emailVal = (document.getElementById('email')?.value || '').trim().toLowerCase();
            const emailLocal = emailVal.includes('@') ? emailVal.split('@')[0] : emailVal;
            const pwdLower = value.toLowerCase();

            const containsEmail =
                (emailLocal.length >= 3 && pwdLower.includes(emailLocal)) ||
                (emailVal.length >= 5 && pwdLower.includes(emailVal));

            const checks = {
                length: value.length >= 12,
                upper: /[A-Z]/.test(value),
                lower: /[a-z]/.test(value),
                number: /[0-9]/.test(value),
                symbol: /[^A-Za-z0-9]/.test(value),
                personal: value.length > 0 && !containsEmail,
                simple: value.length > 0 && !hasResetSequenceOrRepeat(value),
            };

            const passedCount = Object.values(checks).filter(Boolean).length;
            const meetsAllRequirements = passedCount === 7;
            const uniqueChars = new Set(value.split('')).size;
            const isVeryStrong = meetsAllRequirements && value.length >= 16 && uniqueChars >= 10;

            let tier = 'Weak';
            if (!value || passedCount <= 3) {
                tier = 'Weak';
            } else if (!meetsAllRequirements) {
                tier = 'Fair';
            } else if (isVeryStrong) {
                tier = 'Very Strong';
            } else {
                tier = 'Strong';
            }

            return { checks, meetsAllRequirements, tier };
        }

        function updateResetRuleItem(elId, passed, text) {
            const el = document.getElementById(elId);
            if (!el) return;
            el.className = passed ? 'text-emerald-700 font-medium' : 'text-red-700';
            el.innerHTML = (passed ? '&#10003; ' : '&#10007; ') + text;
        }

        function setResetStrengthBar(tier) {
            const segs = [
                document.getElementById('reset-seg-1'),
                document.getElementById('reset-seg-2'),
                document.getElementById('reset-seg-3'),
                document.getElementById('reset-seg-4')
            ];

            const colors = {
                'Weak': ['bg-red-500', 'bg-slate-200', 'bg-slate-200', 'bg-slate-200'],
                'Fair': ['bg-amber-500', 'bg-amber-500', 'bg-slate-200', 'bg-slate-200'],
                'Strong': ['bg-sky-500', 'bg-sky-500', 'bg-sky-500', 'bg-slate-200'],
                'Very Strong': ['bg-emerald-600', 'bg-emerald-600', 'bg-emerald-600', 'bg-emerald-600']
            };

            const palette = colors[tier] || colors['Weak'];
            segs.forEach((seg, idx) => {
                if (!seg) return;
                seg.className = `h-1.5 rounded-full transition-colors ${palette[idx]}`;
            });
        }

        function updateLiveConfirmationNotice() {
            const pwdInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const noticeEl = document.getElementById('liveConfirmMismatch');
            if (!pwdInput || !confirmInput || !noticeEl) return;

            const hasTypedConfirm = confirmInput.value.length > 0;
            const isMismatch = hasTypedConfirm && pwdInput.value !== confirmInput.value;

            noticeEl.classList.toggle('hidden', !isMismatch);
            confirmInput.classList.toggle('border-rose-400', isMismatch);
            confirmInput.classList.toggle('focus:border-rose-500', isMismatch);
            confirmInput.classList.toggle('focus:ring-rose-500', isMismatch);
        }

        function renderResetPasswordFeedback() {
            const input = document.getElementById('password');
            const strengthText = document.getElementById('resetPasswordStrengthText');
            const serverErr = document.getElementById('serverPasswordError');
            if (!input) return;

            if (serverErr && input.value.length > 0) {
                serverErr.classList.add('hidden');
            }

            const { checks, tier } = evaluateResetPassword(input.value);

            updateResetRuleItem('reset-rule-length', checks.length, 'At least 12 characters');
            updateResetRuleItem('reset-rule-upper', checks.upper, 'At least one uppercase letter (A-Z)');
            updateResetRuleItem('reset-rule-lower', checks.lower, 'At least one lowercase letter (a-z)');
            updateResetRuleItem('reset-rule-number', checks.number, 'At least one number (0-9)');
            updateResetRuleItem('reset-rule-symbol', checks.symbol, 'At least one symbol (!@#$%^&*)');
            updateResetRuleItem('reset-rule-personal', checks.personal, 'Does not contain your email');
            updateResetRuleItem('reset-rule-simple', checks.simple, 'Avoid obvious sequences (1234, abcd, qwerty) or 3+ repeated chars');

            setResetStrengthBar(tier);
            updateLiveConfirmationNotice();

            if (strengthText) {
                strengthText.textContent = tier;
                if (tier === 'Weak') {
                    strengthText.className = 'text-red-600 font-bold';
                } else if (tier === 'Fair') {
                    strengthText.className = 'text-amber-700 font-bold';
                } else if (tier === 'Strong') {
                    strengthText.className = 'text-sky-700 font-bold';
                } else {
                    strengthText.className = 'text-emerald-700 font-bold';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            renderResetPasswordFeedback();

            const form = document.getElementById('resetPasswordForm');
            if (form) {
                form.addEventListener('submit', function (e) {
                    const input = document.getElementById('password');
                    const confirmInput = document.getElementById('password_confirmation');
                    if (!input) return;
                    const { meetsAllRequirements } = evaluateResetPassword(input.value);
                    renderResetPasswordFeedback();

                    const isMismatch = confirmInput && confirmInput.value.length > 0 && input.value !== confirmInput.value;
                    if (!meetsAllRequirements || isMismatch) {
                        e.preventDefault();
                        if (isMismatch && confirmInput) {
                            confirmInput.focus();
                        } else {
                            input.focus();
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>