<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finnger - Register</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .bg-cyber-body {
            background-color: #0f172a;
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            margin: 0;
        }

        .bg-cyber-body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://cdn.dailymaverick.co.za/i/BL7rs7ZR5ae94XHGKK9YgQUek-8=/1200x0/smart/filters:strip_exif()/file/dailymaverick/wp-content/uploads/2024/03/img-Federal-cybersecurity-image-iStock-1420039900.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(8px) brightness(0.4);
            opacity: 0.4;
            z-index: -1;
        }

        .field-invalid,
        .field-invalid:focus {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 1px #ef4444 !important;
            background-color: #fef2f2;
        }
    </style>
</head>
<body class="bg-cyber-body p-4">

    <div class="bg-white rounded-[32px] shadow-2xl border border-gray-100 w-full max-w-5xl flex flex-col md:flex-row overflow-hidden">

        <!-- LEFT: Registration Form -->
        <div class="w-full md:w-1/2 p-8 sm:p-12 flex flex-col justify-center">
            <div class="space-y-5">
                <div class="text-indigo-600 font-bold text-xs uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-4 bg-indigo-600 rounded-sm"></span> File Integrity Monitoring
                </div>

                <div>
                    <h1 class="text-3xl font-black text-slate-900">Create Account</h1>
                    <div class="text-xs text-slate-500 mt-1.5 space-y-0.5">
                        <span class="block">1. Verify your email inbox.</span>
                        <span class="block">2. Wait for Administrator approval before sign-in.</span>
                    </div>
                </div>

                <?php if($errors->any()): ?>
                    <div class="bg-red-50 text-red-700 p-3.5 rounded-xl text-xs border border-red-200 space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p class="font-bold"><?php echo e($error); ?></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('register.store')); ?>" class="space-y-4" novalidate>
                    <?php echo csrf_field(); ?>

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Full Name</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="<?php echo e(old('name')); ?>"
                            oninput="renderPasswordFeedback()"
                            required
                            autofocus
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 outline-none transition <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> field-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        >
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="<?php echo e(old('email')); ?>"
                            oninput="renderPasswordFeedback()"
                            required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 outline-none transition <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> field-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                            <button
                                type="button"
                                onclick="toggleRegisterPassword()"
                                class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 focus:outline-none"
                            >
                                <span id="togglePasswordLabel">Show Password</span>
                            </button>
                        </div>

                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                oninput="renderPasswordFeedback()"
                                class="w-full px-4 py-3 pr-11 rounded-xl border border-gray-300 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 outline-none transition <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> field-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            >
                            <button
                                type="button"
                                onclick="toggleRegisterPassword()"
                                aria-label="Show or hide password"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-700 focus:outline-none"
                            >
                                <svg id="eyeIconOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eyeIconClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>

                        <!-- Live 4-Tier Password Strength Box -->
                        <div id="passwordFeedback" class="mt-2.5 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs space-y-2">
                            <div class="flex items-center justify-between font-semibold text-amber-900">
                                <span>Password Strength: <span id="passwordStrengthText" class="text-red-600">Weak</span></span>
                                <span class="text-[11px] font-normal text-amber-800">Use "Show Password" to check typos</span>
                            </div>

                            <!-- 4-Segment Strength Bar -->
                            <div class="grid grid-cols-4 gap-1.5">
                                <div id="seg-1" class="h-1.5 rounded-full bg-red-500 transition-colors"></div>
                                <div id="seg-2" class="h-1.5 rounded-full bg-slate-200 transition-colors"></div>
                                <div id="seg-3" class="h-1.5 rounded-full bg-slate-200 transition-colors"></div>
                                <div id="seg-4" class="h-1.5 rounded-full bg-slate-200 transition-colors"></div>
                            </div>

                            <ul class="space-y-1 text-[11px]">
                                <li id="rule-length" class="text-red-700">&#10007; At least 12 characters</li>
                                <li id="rule-upper" class="text-red-700">&#10007; At least one uppercase letter (A-Z)</li>
                                <li id="rule-lower" class="text-red-700">&#10007; At least one lowercase letter (a-z)</li>
                                <li id="rule-number" class="text-red-700">&#10007; At least one number (0-9)</li>
                                <li id="rule-symbol" class="text-red-700">&#10007; At least one symbol (!@#$%^&amp;*)</li>
                                <li id="rule-personal" class="text-red-700">&#10007; Does not contain your name or email</li>
                                <li id="rule-simple" class="text-red-700">&#10007; Avoid obvious sequences (1234, abcd, qwerty) or 3+ repeated chars</li>
                            </ul>
                        </div>
                    </div>

                    <button
                        type="submit"
                        style="background-color: #4f46e5 !important; color: #ffffff !important;"
                        class="w-full bg-indigo-600 text-white py-3.5 rounded-xl font-bold hover:bg-indigo-700 transition shadow-md mt-2"
                    >
                        Register &amp; Send Verification Email
                    </button>
                </form>

                <div class="text-center pt-1">
                    <p class="text-xs font-semibold text-slate-400">
                        Already have an account?
                        <a href="<?php echo e(route('login')); ?>" class="text-indigo-600 hover:text-indigo-700 font-bold ml-1">Sign In</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- RIGHT: Cybersecurity Graphic -->
        <div class="hidden md:flex md:w-1/2 bg-slate-900 items-center justify-center overflow-hidden">
            <img src="https://theforage.wpengine.com/wp-content/uploads/2022/12/what-is-cybersecurity-1536x947.jpg"
                 alt="Cybersecurity Infrastructure"
                 class="w-full h-full object-cover opacity-90">
        </div>
    </div>

    <script>
        function toggleRegisterPassword() {
            const input = document.getElementById('password');
            const label = document.getElementById('togglePasswordLabel');
            const openIcon = document.getElementById('eyeIconOpen');
            const closedIcon = document.getElementById('eyeIconClosed');
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            if (label) label.textContent = isHidden ? 'Hide Password' : 'Show Password';
            if (openIcon) openIcon.classList.toggle('hidden', isHidden);
            if (closedIcon) closedIcon.classList.toggle('hidden', !isHidden);
        }

        function hasObviousSequenceOrRepeat(pwd) {
            if (!pwd) return false;
            if (/(.)\1{2,}/.test(pwd)) return true;

            const lower = pwd.toLowerCase();
            const sequences = [
                '0123456789',
                '9876543210',
                'abcdefghijklmnopqrstuvwxyz',
                'zyxwvutsrqponmlkjihgfedcba',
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

        function evaluatePassword(value) {
            const nameVal = (document.getElementById('name')?.value || '').trim().toLowerCase();
            const emailVal = (document.getElementById('email')?.value || '').trim().toLowerCase();
            const emailLocal = emailVal.includes('@') ? emailVal.split('@')[0] : emailVal;
            const pwdLower = value.toLowerCase();

            const containsPersonal =
                (nameVal.length >= 3 && pwdLower.includes(nameVal)) ||
                (emailLocal.length >= 3 && pwdLower.includes(emailLocal)) ||
                (emailVal.length >= 5 && pwdLower.includes(emailVal));

            const checks = {
                length: value.length >= 12,
                upper: /[A-Z]/.test(value),
                lower: /[a-z]/.test(value),
                number: /[0-9]/.test(value),
                symbol: /[^A-Za-z0-9]/.test(value),
                personal: value.length > 0 && !containsPersonal,
                simple: value.length > 0 && !hasObviousSequenceOrRepeat(value),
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

            return { checks, passedCount, meetsAllRequirements, tier };
        }

        function updateRuleItem(elId, passed, text) {
            const el = document.getElementById(elId);
            if (!el) return;
            el.className = passed ? 'text-emerald-700 font-medium' : 'text-red-700';
            el.innerHTML = (passed ? '&#10003; ' : '&#10007; ') + text;
        }

        function setStrengthBar(tier) {
            const segs = [
                document.getElementById('seg-1'),
                document.getElementById('seg-2'),
                document.getElementById('seg-3'),
                document.getElementById('seg-4')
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

        function renderPasswordFeedback() {
            const input = document.getElementById('password');
            const feedback = document.getElementById('passwordFeedback');
            const strengthText = document.getElementById('passwordStrengthText');
            if (!input || !feedback) return;

            feedback.classList.remove('hidden');

            const { checks, tier } = evaluatePassword(input.value);

            updateRuleItem('rule-length', checks.length, 'At least 12 characters');
            updateRuleItem('rule-upper', checks.upper, 'At least one uppercase letter (A-Z)');
            updateRuleItem('rule-lower', checks.lower, 'At least one lowercase letter (a-z)');
            updateRuleItem('rule-number', checks.number, 'At least one number (0-9)');
            updateRuleItem('rule-symbol', checks.symbol, 'At least one symbol (!@#$%^&*)');
            updateRuleItem('rule-personal', checks.personal, 'Does not contain your name or email');
            updateRuleItem('rule-simple', checks.simple, 'Avoid obvious sequences (1234, abcd, qwerty) or 3+ repeated chars');

            setStrengthBar(tier);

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
            renderPasswordFeedback();

            const form = document.querySelector('form[action="<?php echo e(route('register.store')); ?>"]');
            if (!form) return;

            const fields = {
                name: document.getElementById('name'),
                email: document.getElementById('email'),
                password: document.getElementById('password')
            };

            function isInvalid(key) {
                const input = fields[key];
                if (key === 'password') return !evaluatePassword(input.value).meetsAllRequirements;
                return input.value.trim() === '' || !input.checkValidity();
            }

            // Red box clears as soon as the field is corrected
            Object.values(fields).forEach(function (input) {
                input.addEventListener('input', function () {
                    Object.keys(fields).forEach(function (key) {
                        if (fields[key].classList.contains('field-invalid') && !isInvalid(key)) {
                            fields[key].classList.remove('field-invalid');
                        }
                    });
                });
            });

            form.addEventListener('submit', function (e) {
                renderPasswordFeedback();

                let firstInvalid = null;
                Object.keys(fields).forEach(function (key) {
                    const invalid = isInvalid(key);
                    fields[key].classList.toggle('field-invalid', invalid);
                    if (invalid && !firstInvalid) firstInvalid = fields[key];
                });

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                }
            });
        });
    </script>
</body>
</html><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/auth/register.blade.php ENDPATH**/ ?>