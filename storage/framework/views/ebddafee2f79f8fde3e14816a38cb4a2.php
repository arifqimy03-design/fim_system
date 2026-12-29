<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Sign In — <?php echo e(config('app.name', 'File Integrity Monitoring')); ?></title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #060b19;
            background-image:
                linear-gradient(135deg, rgba(6, 11, 25, 0.78), rgba(15, 23, 42, 0.82)),
                url("<?php echo e(asset('images/network-background-small.jpg')); ?>");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
        }
        .split-shell {
            width: 100%;
            max-width: 1060px;
            min-height: 580px;
            background-color: #ffffff;
            border-radius: 28px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.08fr;
            box-shadow: 0 28px 65px rgba(2, 6, 23, 0.55);
        }
        @media (max-width: 860px) {
            .split-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: auto;
            }
            .visual-panel {
                display: none;
            }
        }
        .form-panel {
            padding: 46px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #ffffff;
        }
        @media (max-width: 520px) {
            .form-panel {
                padding: 32px 24px;
            }
        }
        .brand-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }
        .brand-bar {
            width: 6px;
            height: 20px;
            border-radius: 4px;
            background-color: #4f46e5;
        }
        .brand-text {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #3730a3;
        }
        .login-heading {
            margin: 0 0 22px;
            font-size: 38px;
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #090d16;
        }
        .alert-box {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 12px;
            padding: 13px 15px;
            margin-bottom: 16px;
            font-size: 13px;
            line-height: 1.45;
        }
        .alert-title {
            font-weight: 700;
            margin-bottom: 3px;
        }
        .alert-sub {
            font-size: 12px;
            color: #b91c1c;
        }
        .status-box {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
        }
        .input-group {
            position: relative;
            margin-bottom: 14px;
        }
        .form-input {
            width: 100%;
            padding: 14px 44px 14px 16px;
            font-size: 15px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .form-input::placeholder {
            color: #94a3b8;
        }
        .form-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }
        .form-input.is-error {
            border-color: #f87171;
        }
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 4px;
            color: #94a3b8;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .toggle-password:hover {
            color: #475569;
        }
        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 12px 0 22px;
            font-size: 13px;
        }
        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }
        .remember-checkbox {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            accent-color: #4f46e5;
            cursor: pointer;
        }
        .forgot-link {
            color: #4338ca;
            font-weight: 600;
            text-decoration: none;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .submit-btn {
            width: 100%;
            padding: 15px 20px;
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            background-color: #4338ca;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .submit-btn:hover {
            background-color: #3730a3;
        }
        .signup-footer {
            margin-top: 22px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }
        .signup-link {
            color: #4338ca;
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
        }
        .signup-link:hover {
            text-decoration: underline;
        }
        .visual-panel {
            position: relative;
            background: radial-gradient(circle at 65% 35%, #0ea5e9 0%, #0f172a 55%, #060b19 100%);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .visual-panel img.hero-bg {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .visual-fallback {
            position: relative;
            z-index: 2;
            text-align: center;
            color: #e0f2fe;
            padding: 32px;
        }

        /* OTP Modal Overlay & Card */
        .otp-backdrop {
            position: fixed;
            inset: 0;
            z-index: 999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(6, 11, 25, 0.72);
            backdrop-filter: blur(4px);
        }
        .otp-backdrop.is-open {
            display: flex;
        }
        .otp-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 22px;
            padding: 28px 26px;
            box-shadow: 0 24px 60px rgba(2, 6, 23, 0.45);
            color: #0f172a;
        }
        .otp-icon-wrap {
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            border-radius: 9999px;
            background: #eef2ff;
            color: #4338ca;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .otp-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            text-align: center;
            color: #090d16;
        }
        .otp-subtitle {
            margin: 6px 0 0;
            font-size: 13px;
            text-align: center;
            color: #64748b;
        }
        .otp-email {
            margin: 4px 0 0;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            color: #1e293b;
        }
        .otp-msg-error {
            margin-top: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12px;
            text-align: center;
            display: none;
        }
        .otp-msg-status {
            margin-top: 12px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12px;
            text-align: center;
            display: none;
        }
        .otp-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 8px;
            margin-top: 18px;
        }
        .otp-box {
            width: 100%;
            height: 48px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            text-align: center;
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .otp-box:focus {
            border-color: #4338ca;
            box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.14);
        }
        .otp-meta {
            margin-top: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: #64748b;
        }
        .otp-resend-btn {
            background: none;
            border: none;
            padding: 0;
            font-size: 12px;
            font-weight: 700;
            color: #4338ca;
            cursor: pointer;
        }
        .otp-resend-btn:disabled {
            color: #94a3b8;
            cursor: not-allowed;
        }
        .otp-verify-btn {
            margin-top: 18px;
            width: 100%;
            padding: 13px 16px;
            border: none;
            border-radius: 12px;
            background: #4338ca;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .otp-verify-btn:hover:not(:disabled) {
            background: #3730a3;
        }
        .otp-verify-btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }
        .otp-cancel-btn {
            margin-top: 10px;
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #ffffff;
            color: #334155;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .otp-cancel-btn:hover:not(:disabled) {
            background: #f8fafc;
        }
    </style>
    <link rel="preload" as="image" href="<?php echo e(asset('images/sec.file.png')); ?>">
</head>
<body>
    <div class="split-shell">
        <div class="form-panel">
            <div class="brand-row">
                <span class="brand-bar"></span>
                <span class="brand-text">File Integrity Monitoring</span>
            </div>

            <h1 class="login-heading">Hello,<br>Welcome Back</h1>

            <?php if(session('status')): ?>
                <div class="status-box">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('account_notice')): ?>
                <div class="alert-box">
                    <div class="alert-title"><?php echo e(session('account_notice')); ?></div>
                    <div class="alert-sub">Access to the File Integrity Monitoring system is currently restricted for this account.</div>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert-box">
                    <div class="alert-title"><?php echo e($errors->first()); ?></div>
                    <div class="alert-sub">Please verify your sign-in credentials or reset your password if needed.</div>
                </div>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <div class="input-group">
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="<?php echo e(old('email', request()->cookie('remember_email'))); ?>"
                        placeholder="Enter your email"
                        required
                        autofocus
                        autocomplete="username"
                        class="form-input <?php echo e($errors->any() || session('account_notice') ? 'is-error' : ''); ?>"
                    >
                </div>

                <div class="input-group">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                        class="form-input <?php echo e($errors->any() ? 'is-error' : ''); ?>"
                    >
                    <button type="button" class="toggle-password" onclick="toggleLoginPassword()" aria-label="Toggle password visibility">
                        <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <div class="options-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" class="remember-checkbox" <?php if(request()->cookie('remember_email')): echo 'checked'; endif; ?>>
                        <span>Remember me</span>
                    </label>

                    <?php if(Route::has('password.request')): ?>
                        <a href="<?php echo e(route('password.request')); ?>" class="forgot-link">Forgot Password?</a>
                    <?php endif; ?>
                </div>

                <button id="loginSubmitBtn" type="submit" class="submit-btn">Sign In</button>
            </form>

            <?php if(Route::has('register')): ?>
                <div class="signup-footer">
                    Don't have an account?
                    <a href="<?php echo e(route('register')); ?>" class="signup-link">Sign Up</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="visual-panel">
            <img
                id="loginHeroImg"
                src="<?php echo e(asset('images/sec.file.png')); ?>"
                alt="File Integrity Monitoring Security Illustration"
                class="hero-bg"
                onload="this.nextElementSibling.style.display='none';"
                onerror="handleHeroImageError(this);"
            >
            <div class="visual-fallback" style="display:none;">
                <svg width="96" height="96" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 14px; display: block;">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="M9 12l2 2 4-4"></path>
                </svg>
                <div style="font-size: 18px; font-weight: 700; letter-spacing: 0.02em;">Integrity &amp; Hash Verification</div>
                <div style="font-size: 13px; color: #bae6fd; margin-top: 6px;">Continuous monitoring for critical system files</div>
            </div>
        </div>
    </div>

    <!-- OTP Verification Modal -->
    <div id="otpModalBackdrop" class="otp-backdrop" role="dialog" aria-modal="true" aria-labelledby="otpModalTitle">
        <div class="otp-card">
            <div class="otp-icon-wrap">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
            </div>

            <h2 id="otpModalTitle" class="otp-title">Verify Your Identity</h2>
            <p class="otp-subtitle">We've sent a 6-digit verification code to</p>
            <p id="otpMaskedEmail" class="otp-email"></p>

            <div id="otpStatusMsg" class="otp-msg-status"></div>
            <div id="otpErrorMsg" class="otp-msg-error"></div>

            <form id="otpVerifyForm">
                <div class="otp-grid" id="otpDigitBoxes">
                    <?php for($i = 0; $i < 6; $i++): ?>
                        <input
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="1"
                            aria-label="OTP Digit <?php echo e($i + 1); ?>"
                            class="otp-box"
                        >
                    <?php endfor; ?>
                </div>

                <div class="otp-meta">
                    <span>Expires in: <strong id="otpExpiryText">05:00</strong></span>
                    <button type="button" id="otpResendBtn" class="otp-resend-btn" disabled>
                        Resend in <span id="otpCooldownText">00:60</span>
                    </button>
                </div>

                <button type="submit" id="otpVerifyBtn" class="otp-verify-btn">Verify OTP</button>
                <button type="button" id="otpCancelBtn" class="otp-cancel-btn">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function toggleLoginPassword() {
            const input = document.getElementById('password');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        function handleHeroImageError(img) {
            const candidates = [];
            const step = Number(img.dataset.fallbackStep || 0);
            if (step < candidates.length) {
                img.dataset.fallbackStep = String(step + 1);
                img.src = candidates[step];
            } else {
                img.style.display = 'none';
                img.nextElementSibling.style.display = '';
            }
        }

        (() => {
            let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const loginForm = document.getElementById('loginForm');
            const loginSubmitBtn = document.getElementById('loginSubmitBtn');
            const otpBackdrop = document.getElementById('otpModalBackdrop');
            const otpVerifyForm = document.getElementById('otpVerifyForm');
            const otpBoxes = Array.from(document.querySelectorAll('.otp-box'));
            const otpMaskedEmail = document.getElementById('otpMaskedEmail');
            const otpStatusMsg = document.getElementById('otpStatusMsg');
            const otpErrorMsg = document.getElementById('otpErrorMsg');
            const otpExpiryText = document.getElementById('otpExpiryText');
            const otpResendBtn = document.getElementById('otpResendBtn');
            const otpVerifyBtn = document.getElementById('otpVerifyBtn');
            const otpCancelBtn = document.getElementById('otpCancelBtn');

            let remainingExpiry = 0;
            let remainingCooldown = 0;
            let timerId = null;

            function syncCsrfToken(newToken) {
                if (!newToken) return;
                csrfToken = newToken;
                const meta = document.querySelector('meta[name="csrf-token"]');
                if (meta) meta.setAttribute('content', newToken);
                const formInput = loginForm?.querySelector('input[name="_token"]');
                if (formInput) formInput.value = newToken;
            }

            function formatClock(sec) {
                const safe = Math.max(0, Math.floor(sec));
                const mm = String(Math.floor(safe / 60)).padStart(2, '0');
                const ss = String(safe % 60).padStart(2, '0');
                return `${mm}:${ss}`;
            }

            function hideMessages() {
                otpStatusMsg.style.display = 'none';
                otpErrorMsg.style.display = 'none';
            }

            function showOtpStatus(text) {
                otpErrorMsg.style.display = 'none';
                otpStatusMsg.textContent = text;
                otpStatusMsg.style.display = 'block';
            }

            function showOtpError(text) {
                otpStatusMsg.style.display = 'none';
                otpErrorMsg.textContent = text;
                otpErrorMsg.style.display = 'block';
            }

            function resetOtpInputs() {
                otpBoxes.forEach((box) => {
                    box.value = '';
                });
            }

            function runTimers(expSec, coolSec) {
                remainingExpiry = Number(expSec) || 0;
                remainingCooldown = Number(coolSec) || 0;

                if (timerId) {
                    clearInterval(timerId);
                }

                const tick = () => {
                    otpExpiryText.textContent = formatClock(remainingExpiry);

                    if (remainingCooldown > 0) {
                        otpResendBtn.disabled = true;
                        otpResendBtn.innerHTML = `Resend in <span id="otpCooldownText">${formatClock(remainingCooldown)}</span>`;
                    } else {
                        otpResendBtn.disabled = false;
                        otpResendBtn.textContent = 'Resend OTP';
                    }

                    if (remainingExpiry <= 0) {
                        clearInterval(timerId);
                        showOtpError('OTP expired after 5 minutes. Click Cancel and sign in again.');
                    }

                    if (remainingExpiry > 0) remainingExpiry--;
                    if (remainingCooldown > 0) remainingCooldown--;
                };

                tick();
                timerId = setInterval(tick, 1000);
            }

            function openOtpModal(payload) {
                if (payload.csrf_token) {
                    syncCsrfToken(payload.csrf_token);
                }
                hideMessages();
                resetOtpInputs();
                otpMaskedEmail.textContent = payload.masked_email || '';
                if (payload.message) {
                    showOtpStatus(payload.message);
                }
                otpBackdrop.classList.add('is-open');
                runTimers(payload.expires_in_seconds ?? 300, payload.resend_cooldown_seconds ?? 60);
                setTimeout(() => otpBoxes[0]?.focus(), 50);
                if (payload.send_code) {
                    sendOtp(true);
                }
            }

            function closeOtpModal() {
                if (timerId) {
                    clearInterval(timerId);
                }
                resetOtpInputs();
                hideMessages();
                otpBackdrop.classList.remove('is-open');
            }

            loginForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                hideMessages();

                if (loginSubmitBtn) loginSubmitBtn.disabled = true;

                try {
                    const response = await fetch(loginForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: new FormData(loginForm),
                    });

                    const data = await response.json();

                    if (response.ok && data.two_factor_required) {
                        openOtpModal(data);
                        return;
                    }

                    // Old page or expired session: reload for a fresh token
                    if (response.status === 419) {
                        window.location.reload();
                        return;
                    }

                    loginForm.submit();
                } catch (_) {
                    window.location.reload();
                } finally {
                    if (loginSubmitBtn) loginSubmitBtn.disabled = false;
                }
            });

            otpBoxes.forEach((box, idx) => {
                box.addEventListener('input', () => {
                    box.value = box.value.replace(/\D/g, '').slice(0, 1);
                    if (box.value && idx < otpBoxes.length - 1) {
                        otpBoxes[idx + 1].focus();
                    }
                });

                box.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !box.value && idx > 0) {
                        otpBoxes[idx - 1].focus();
                    }
                });

                box.addEventListener('paste', (e) => {
                    e.preventDefault();
                    const raw = (e.clipboardData?.getData('text') || '').replace(/\D/g, '').slice(0, 6);
                    if (!raw) return;
                    raw.split('').forEach((ch, i) => {
                        if (otpBoxes[i]) otpBoxes[i].value = ch;
                    });
                    const targetIdx = Math.min(raw.length, otpBoxes.length - 1);
                    otpBoxes[targetIdx]?.focus();
                });
            });

            otpVerifyForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                hideMessages();

                const code = otpBoxes.map((b) => b.value).join('');
                if (code.length !== 6) {
                    showOtpError('Please enter all 6 digits of the OTP code.');
                    return;
                }

                otpVerifyBtn.disabled = true;
                try {
                    const response = await fetch("<?php echo e(route('2fa.verify')); ?>", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ code }),
                    });

                    let data = {};
                    try {
                        data = await response.json();
                    } catch (_) {}

                    if (data.csrf_token) {
                        syncCsrfToken(data.csrf_token);
                    }

                    if (response.ok && data.verified) {
                        window.location.href = data.redirect_url || "<?php echo e(route('dashboard')); ?>";
                        return;
                    }

                    if (response.status === 419 && !data.message) {
                        showOtpError('Session expired or CSRF token mismatched. Please refresh or sign in again.');
                        return;
                    }

                    showOtpError(data.message || 'Invalid OTP code.');
                    resetOtpInputs();
                    otpBoxes[0]?.focus();

                    if (data.reset_to_login) {
                        setTimeout(() => {
                            closeOtpModal();
                            window.location.reload();
                        }, 1300);
                    }
                } catch (_) {
                    showOtpError('Network error while verifying OTP.');
                } finally {
                    otpVerifyBtn.disabled = false;
                }
            });

            otpResendBtn?.addEventListener('click', () => {
                if (!otpResendBtn.disabled) sendOtp(false);
            });

            async function sendOtp(firstTime) {
                hideMessages();
                otpResendBtn.disabled = true;
                if (firstTime) showOtpStatus('Sending the code to your email...');

                try {
                    const response = await fetch("<?php echo e(route('2fa.resend')); ?>", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                    });

                    let data = {};
                    try {
                        data = await response.json();
                    } catch (_) {}

                    if (data.csrf_token) {
                        syncCsrfToken(data.csrf_token);
                    }

                    if (response.ok && data.resent) {
                        resetOtpInputs();
                        showOtpStatus(firstTime ? 'A 6-digit code has been sent to your email.' : (data.message || 'A new OTP code has been sent.'));
                        runTimers(data.expires_in_seconds ?? 300, data.resend_cooldown_seconds ?? 60);
                        otpBoxes[0]?.focus();
                        return;
                    }

                    if (response.status === 419 && !data.message) {
                        showOtpError('Session expired or CSRF token mismatched. Please refresh or sign in again.');
                        return;
                    }

                    showOtpError(data.message || 'Unable to resend OTP.');
                    if (data.reset_to_login) {
                        setTimeout(() => {
                            closeOtpModal();
                            window.location.reload();
                        }, 1300);
                    } else if (data.resend_cooldown_seconds) {
                        remainingCooldown = Number(data.resend_cooldown_seconds);
                        runTimers(remainingExpiry, remainingCooldown);
                    }
                } catch (_) {
                    showOtpError('Network error while resending OTP.');
                }
            }

            otpCancelBtn?.addEventListener('click', async () => {
                otpCancelBtn.disabled = true;
                try {
                    const response = await fetch("<?php echo e(route('2fa.cancel')); ?>", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                    });

                    let data = {};
                    try {
                        data = await response.json();
                    } catch (_) {}

                    if (data.csrf_token) {
                        syncCsrfToken(data.csrf_token);
                    }
                } finally {
                    otpCancelBtn.disabled = false;
                    closeOtpModal();
                    document.getElementById('password')?.focus();
                }
            });
        })();
    </script>
</body>
</html><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/auth/login.blade.php ENDPATH**/ ?>