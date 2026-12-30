<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FIM Account Status</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; color: #1f2937; line-height: 1.6; margin: 0; padding: 24px;">
    <?php
        $state = strtolower((string) ($decision ?? 'approved'));
        $roleLabel = !empty($user?->role) ? ucfirst((string) $user->role) : 'Not Assigned';
    ?>

    <div style="max-width: 560px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px;">
        <h2 style="margin-top: 0; margin-bottom: 12px; color: #4f46e5;">File Integrity Monitoring (FIM)</h2>

        <p style="margin: 0 0 14px;">Hello <strong><?php echo e($user->name ?? 'User'); ?></strong>,</p>

        <?php if($state === 'approved'): ?>
            <p style="margin: 0 0 16px;">
                Your FIM account (<strong><?php echo e($user->email ?? ''); ?></strong>) has been <strong>Approved</strong> by the Administrator.
            </p>

            <table style="width: 100%; border-collapse: collapse; margin: 16px 0 20px; font-size: 14px;">
                <tr>
                    <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; color: #64748b;">Account Status</td>
                    <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #059669;">Approved</td>
                </tr>
                <tr>
                    <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; color: #64748b;">Assigned Role</td>
                    <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #0f172a;"><?php echo e($roleLabel); ?></td>
                </tr>
            </table>

            <p style="margin: 20px 0 0;">
                <a href="<?php echo e(route('login')); ?>" style="display: inline-block; background-color: #4f46e5; color: #ffffff; text-decoration: none; padding: 11px 20px; border-radius: 8px; font-weight: bold; font-size: 14px;">
                    Log In to FIM System
                </a>
            </p>
        <?php elseif($state === 'rejected'): ?>
            <p style="margin: 0 0 16px;">
                Your FIM account registration for <strong><?php echo e($user->email ?? ''); ?></strong> has been <strong>Rejected</strong> by the Administrator.
            </p>
            <p style="margin: 0; font-size: 14px; color: #475569;">
                Please contact your system administrator if you need further assistance.
            </p>
        <?php else: ?>
            <p style="margin: 0 0 16px;">
                Your FIM account status has been updated to: <strong><?php echo e(ucfirst($state)); ?></strong>.
            </p>
        <?php endif; ?>
    </div>
</body>
</html><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/emails/user-account-decision.blade.php ENDPATH**/ ?>