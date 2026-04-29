<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AFIM - Security Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7f6; padding: 20px; color: #333; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .tile { padding: 30px; color: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .bg-inventory { background: #8db543; } 
        .bg-healing { background: #4ebbb1; }   
        .bg-status { background: #f1c40f; }    
        .count { font-size: 3em; font-weight: bold; display: block; }
        
        h2 { border-left: 5px solid #2c3e50; padding-left: 15px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #2c3e50; color: white; text-transform: uppercase; font-size: 0.85em; }
        
        .status-badge { color: #27ae60; font-weight: bold; background: #eafaf1; padding: 4px 10px; border-radius: 20px; }
        .btn-report { 
            background: #e74c3c; 
            color: white; 
            padding: 8px 15px; 
            border-radius: 6px; 
            text-decoration: none; 
            font-weight: bold; 
            font-size: 0.8em;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s ease;
        }
        .btn-report:hover { background: #c0392b; transform: translateY(-1px); }
        code { background: #f8f9fa; padding: 2px 5px; border-radius: 4px; border: 1px solid #ddd; }
    </style>
</head>
<body>

    <h1>AFIM - Automated File Integrity Monitoring</h1>

    <div class="grid">
        <div class="tile bg-inventory">
            <h3>Inventory</h3>
            <span class="count">{{ $totalProtected }}</span>
            <p>Protected Metadata</p>
        </div>
        <div class="tile bg-healing">
            <h3>Self-Healing</h3>
            <span class="count">{{ $healingEvents }}</span>
            <p>Total Restorations</p>
        </div>
        <div class="tile bg-status">
            <h3>System Status</h3>
            <span class="count" style="font-size: 1.5em; margin-top: 20px;">ACTIVE & SECURE</span>
        </div>
    </div>

    <h2>Audit Trail (Record History)</h2>
    <table>
        <thead>
            <tr>
                <th>Timestamp</th>
                <th>File Path</th>
                <th>Event</th>
                <th>Status</th>
                <th>Forensic Evidence</th>
            </tr>
        </thead>
        <tbody>
            @foreach($history as $log)
            <tr>
                <td>{{ $log->timestamp }}</td>
                <td><code>{{ $log->file_path }}</code></td>
                <td><strong>{{ $log->event_type }}</strong></td>
                <td><span class="status-badge">Healed</span></td>
                <td>
                    @if(!empty($log->details) && str_contains($log->details, 'FIM-'))
                        {{-- 
                            Matches ID 16-19 in image_6e131a.png 
                            Constructs: Forensic_FIM-XXXXXXXXXX.pdf
                        --}}
                        <a href="{{ asset('storage/reports/Forensic_' . trim($log->details) . '.pdf') }}" 
                           class="btn-report" 
                           target="_blank">
                            <i class="fas fa-file-pdf"></i> VIEW REPORT
                        </a>
                    @else
                        <span style="color:#999; font-style:italic; font-size: 0.85em;">No Case ID Linked</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>