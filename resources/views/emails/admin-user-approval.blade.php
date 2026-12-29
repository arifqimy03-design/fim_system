<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5;">
    <h2>FIM System</h2>
    <h3>New Request</h3>
    <p>A new user has requested access to the File Integrity Monitoring System.</p>

    <ul>
        <li><strong>Name:</strong> {{ $newUser->name }}</li>
        <li><strong>Username:</strong> {{ $newUser->username }}</li>
        <li><strong>Email:</strong> {{ $newUser->email }}</li>
        <li><strong>Role:</strong> {{ ucfirst($newUser->role ?? 'Staff') }}</li>
    </ul>

    <p style="margin-top: 20px;">
        <a href="{{ $approveUrl }}" style="display:inline-block;padding:10px 18px;background:#16a34a;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;margin-right:10px;">
            Approve Account
        </a>
        <a href="{{ $rejectUrl }}" style="display:inline-block;padding:10px 18px;background:#dc2626;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;">
            Reject Account
        </a>
    </p>
</body>
</html>