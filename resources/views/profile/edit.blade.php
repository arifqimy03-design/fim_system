<x-app-layout>
    <style>
        .pf-wrap { max-width: 62rem; margin: 0 auto; padding: 1.7rem 1.05rem 2.5rem; color: #0f172a; }
        .pf-wrap * { box-sizing: border-box; }
        .pf-title { font-size: 1.6rem; font-weight: 700; margin: 0 0 1rem; }
        .pf-hero { display: flex; align-items: center; gap: 1rem; background: #1e293b; color: #ffffff; border-radius: 0.75rem; padding: 1.1rem 1.3rem; }
        .pf-avatar { width: 3.2rem; height: 3.2rem; border-radius: 9999px; background: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: 700; flex-shrink: 0; }
        .pf-name { font-size: 1.1rem; font-weight: 700; }
        .pf-mail { font-size: 0.82rem; color: #cbd5e1; word-break: break-all; }
        .pf-role { margin-left: auto; padding: 0.2rem 0.7rem; border-radius: 9999px; background: #eef2ff; color: #3730a3; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; }
        .pf-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; margin-top: 1rem; align-items: start; }
        .pf-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.25rem; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); }
        .pf-card h2 { font-size: 1rem; font-weight: 700; margin: 0; }
        .pf-hint { font-size: 0.8rem; color: #64748b; margin: 0.2rem 0 1rem; }
        .pf-field { margin-bottom: 0.8rem; }
        .pf-field label { display: block; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: #334155; margin-bottom: 0.3rem; }
        .pf-field input { width: 100%; min-height: 2.4rem; border: 1px solid #cbd5e1; border-radius: 0.45rem; padding: 0.45rem 0.75rem; font-size: 0.87rem; background: #ffffff; }
        .pf-error { font-size: 0.75rem; color: #be123c; margin-top: 0.25rem; }
        .pf-ok { font-size: 0.8rem; font-weight: 600; color: #047857; margin-left: 0.6rem; }
        .pf-btn { min-height: 2.35rem; padding: 0.45rem 1.1rem; border-radius: 0.45rem; border: 1px solid #4f46e5; background: #4f46e5; color: #ffffff; font-size: 0.83rem; font-weight: 600; cursor: pointer; }
        .pf-btn:hover { background: #4338ca; }
        .pf-danger { grid-column: 1 / -1; border-color: #fecdd3; }
        .pf-danger summary { cursor: pointer; font-weight: 700; color: #be123c; font-size: 0.95rem; }
        .pf-danger form { max-width: 24rem; margin-top: 0.8rem; }
        .pf-btn-red { background: #be123c; border-color: #be123c; }
        .pf-btn-red:hover { background: #9f1239; }
        @media (max-width: 760px) { .pf-grid { grid-template-columns: 1fr; } }
    </style>

    <div class="pf-wrap">
        <h1 class="pf-title">My Profile</h1>

        <div class="pf-hero">
            <div class="pf-avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div style="min-width: 0;">
                <div class="pf-name">{{ $user->name }}</div>
                <div class="pf-mail">{{ $user->email }}</div>
            </div>
            <span class="pf-role">{{ $user->role ?? 'user' }}</span>
        </div>

        <div class="pf-grid">
            <section class="pf-card">
                <h2>Profile Information</h2>
                <p class="pf-hint">Update your name and email address.</p>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="pf-field">
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        @error('name') <div class="pf-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="pf-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                        @error('email') <div class="pf-error">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="pf-btn">Save Changes</button>
                    @if (session('status') === 'profile-updated')
                        <span class="pf-ok">Saved.</span>
                    @endif
                </form>

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail() && Route::has('verification.send'))
                    <form method="POST" action="{{ route('verification.send') }}" style="margin-top: 0.8rem;">
                        @csrf
                        <span class="pf-hint">Your email is not verified.</span>
                        <button type="submit" class="pf-btn">Resend verification email</button>
                    </form>
                @endif
            </section>

            <section class="pf-card">
                <h2>Change Password</h2>
                <p class="pf-hint">Use a long password that you do not use elsewhere.</p>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="pf-field">
                        <label for="current_password">Current Password</label>
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password">
                        @if ($errors->updatePassword->has('current_password'))
                            <div class="pf-error">{{ $errors->updatePassword->first('current_password') }}</div>
                        @endif
                    </div>

                    <div class="pf-field">
                        <label for="password">New Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password">
                        @if ($errors->updatePassword->has('password'))
                            <div class="pf-error">{{ $errors->updatePassword->first('password') }}</div>
                        @endif
                    </div>

                    <div class="pf-field">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                        @if ($errors->updatePassword->has('password_confirmation'))
                            <div class="pf-error">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                        @endif
                    </div>

                    <button type="submit" class="pf-btn">Update Password</button>
                    @if (session('status') === 'password-updated')
                        <span class="pf-ok">Password updated.</span>
                    @endif
                </form>
            </section>

            <details class="pf-card pf-danger" @if ($errors->userDeletion->isNotEmpty()) open @endif>
                <summary>Delete Account</summary>
                <p class="pf-hint" style="margin-top: 0.6rem;">This permanently deletes your account. Enter your password to confirm.</p>

                <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Delete your account permanently?');">
                    @csrf
                    @method('DELETE')

                    <div class="pf-field">
                        <label for="delete_password">Password</label>
                        <input id="delete_password" name="password" type="password" required autocomplete="current-password">
                        @if ($errors->userDeletion->has('password'))
                            <div class="pf-error">{{ $errors->userDeletion->first('password') }}</div>
                        @endif
                    </div>

                    <button type="submit" class="pf-btn pf-btn-red">Delete My Account</button>
                </form>
            </details>
        </div>
    </div>
</x-app-layout>