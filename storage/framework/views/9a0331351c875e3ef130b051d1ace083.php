<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FIM Dashboard - Pending Approval</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4">

    <div class="w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-slate-100 p-8 sm:p-10 space-y-6">
        <div class="flex items-center gap-2 text-indigo-600 font-bold text-xs uppercase tracking-widest">
            <span class="w-2 h-4 bg-indigo-600 rounded-sm"></span>
            File Integrity Monitoring
        </div>

        <div class="space-y-2">
            <?php if($user->status === 'rejected'): ?>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold">
                    Account Rejected
                </div>
                <h1 class="text-2xl font-black text-slate-900">Registration Rejected</h1>
                <p class="text-sm text-slate-600">Your account request was declined by an administrator. Please contact support if you believe this is a mistake.</p>
            <?php elseif($user->status === 'suspended'): ?>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold">
                    Account Suspended
                </div>
                <h1 class="text-2xl font-black text-slate-900">Access Suspended</h1>
                <p class="text-sm text-slate-600">Your access to the FIM Dashboard has been suspended by an administrator.</p>
            <?php elseif(!$user->hasVerifiedEmail() || $user->status === 'unverified'): ?>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">
                    Email Verification Required
                </div>
                <h1 class="text-2xl font-black text-slate-900">Verify Your Email</h1>
                <p class="text-sm text-slate-600">Please check your email inbox and click the verification link before administrator approval can begin.</p>
            <?php else: ?>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                    Email Verified Successfully!
                </div>
                <h1 class="text-2xl font-black text-slate-900">Awaiting Admin Approval</h1>
                <p class="text-sm text-slate-600">Your email address has been verified. Your account is now waiting for administrator approval and role assignment.</p>
            <?php endif; ?>
        </div>

        <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 space-y-3 text-sm">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Account Information</h2>
            <div class="flex justify-between">
                <span class="text-slate-500">Email Status</span>
                <span class="font-bold <?php echo e($user->hasVerifiedEmail() ? 'text-emerald-700' : 'text-amber-700'); ?>">
                    <?php echo e($user->hasVerifiedEmail() ? 'Verified' : 'Unverified'); ?>

                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Account Status</span>
                <span id="statusBadge" class="font-bold capitalize text-indigo-700"><?php echo e($user->status); ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Assigned Role</span>
                <span id="roleBadge" class="font-bold text-slate-700"><?php echo e($user->role ? ucfirst($user->role) : 'Not Assigned'); ?></span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <button
                type="button"
                onclick="checkApprovalStatus(true)"
                class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm py-3 rounded-xl transition shadow"
            >
                Refresh Status
            </button>

            <form method="POST" action="<?php echo e(route('logout')); ?>" class="flex-1">
                <?php echo csrf_field(); ?>
                <button
                    type="submit"
                    class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm py-3 rounded-xl transition"
                >
                    Logout
                </button>
            </form>
        </div>

        <p id="autoCheckHint" class="text-center text-xs text-slate-400">
            Your access will be available after administrator approval. Auto-checking every 12 seconds...
        </p>
    </div>

    <script>
        async function checkApprovalStatus(manual = false) {
            const hint = document.getElementById('autoCheckHint');
            if (manual && hint) hint.textContent = 'Checking account status...';

            try {
                const res = await fetch("<?php echo e(route('pending.approval.status')); ?>", {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();

                const badge = document.getElementById('statusBadge');
                if (badge && data.status) badge.textContent = data.status;

                const roleBadge = document.getElementById('roleBadge');
                if (roleBadge) {
                    roleBadge.textContent = data.role
                        ? data.role.charAt(0).toUpperCase() + data.role.slice(1)
                        : 'Not Assigned';
                }

                if (data.approved && data.redirect_url) {
                    window.location.href = data.redirect_url;
                    return;
                }

                if (manual && hint) {
                    hint.textContent = 'Still waiting for administrator approval. Auto-checking every 12 seconds...';
                }
            } catch (e) {
                if (manual && hint) hint.textContent = 'Could not check status right now. Please try again.';
            }
        }

        setInterval(() => checkApprovalStatus(false), 12000);
    </script>
</body>
</html><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/auth/pending-approval.blade.php ENDPATH**/ ?>