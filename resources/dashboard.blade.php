<!DOCTYPE html>
<html>
<head>
    <title>AFIM Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .tile { padding: 30px; color: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .bg-inventory { background: #8db543; } /* Green */
        .bg-healing { background: #4ebbb1; }   /* Teal */
        .bg-status { background: #f1c40f; }    /* Yellow */
        .count { font-size: 3em; font-weight: bold; display: block; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 30px; border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #2c3e50; color: white; }
    </style>
</head>
<body>
    <h1>AFIM - Security Monitoring</h1>

    <div class="grid">
        <div class="tile bg-inventory">
            <h3>Inventory</h3>
            <span class="count">{{ $totalProtected }}</span>
            <p>Protected Files</p>
        </div>
        <div class="tile bg-healing">
            <h3>Self-Healing</h3>
            <span class="count">{{ $healingEvents }}</span>
            <p>Total Restorations</p>
        </div>
        <div class="tile bg-status">
            <h3>System Status</h3>
            <span class="count" style="font-size: 1.5em; margin-top: 20px;">ACTIVE</span>
        </div>
    </div>

    <h3>Recent Activity (Audit Logs)</h3>
    <table>
        <thead>
            <tr>
                <th>Time</th>
                <th>File Path</th>
                <th>Event</th>
            </tr>
        </thead>
        <tbody>
            @foreach($history as $log)
            <tr>
                <td>{{ $log->timestamp }}</td>
                <td><code>{{ $log->file_path }}</code></td>
                <td>{{ $log->event_type }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>