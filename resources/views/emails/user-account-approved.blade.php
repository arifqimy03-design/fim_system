<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FIM System - Account Approved</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; color: #1f2937; line-height: 1.6; margin: 0; padding: 24px;">
    @php
        $account = $approvedUser ?? $user ?? null;
        $targetUrl = $loginUrl ?? route('login');
        $roleLabel = !empty($account?->role) ? ucfirst((string) $account->role) : 'Staff';
    @endphp

    <div style="max-width: 560px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px;">
        <h2 style="margin-top: 0; margin-bottom: 12px; color: #4f46e5;">FIM System</h2>

        <p style="margin: 0 0 14px;">Hello <strong>{{ $account->name ?? 'User' }}</strong>,</p>

        <p style="margin: 0 0 16px;">
            Your account (<strong>{{ $account->email ?? '' }}</strong>) has been approved by the Administrator. You can now sign in to the File Integrity Monitoring System.
        </p>

        <table style="width: 100%; border-collapse: collapse; margin: 16px 0 20px; font-size: 14px;">
            <tr>
                <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; color: #64748b;">Account Status</td>
                <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #059669;">Approved</td>
            </tr>
            <tr>
                <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; color: #64748b;">Assigned Role</td>
                <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #0f172a;">{{ $roleLabel }}</td>
            </tr>
        </table>

        <p style="margin: 20px 0 0;">
            <a href="{{ $targetUrl }}" style="display: inline-block; background-color: #4f46e5; color: #ffffff; text-decoration: none; padding: 11px 20px; border-radius: 8px; font-weight: bold; font-size: 14px;">
                Log In to FIM System
            </a>
        </p>
    </div>
</body>
</html>