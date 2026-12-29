<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>2FA Verification Code</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.6;">
    <p>Hello,</p>
    <p>Your Two-Factor Authentication (2FA) verification code for <strong>File Integrity Monitoring</strong> is:</p>
    <p style="font-size: 28px; font-weight: bold; letter-spacing: 6px; color: #4f46e5; margin: 16px 0;">
        <?php echo e($code); ?>

    </p>
    <p>This code will expire in <strong><?php echo e($expiresInMinutes); ?> minutes</strong>.</p>
    <p>If you did not try to sign in, please ignore this email or change your password immediately.</p>
</body>
</html><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/emails/two-factor-code.blade.php ENDPATH**/ ?>