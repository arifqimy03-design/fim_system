<!DOCTYPE html>
<html>
<head>
    <title>AFIM Dashboard</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .tile { padding: 30px; color: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .bg-green { background: #8db543; }
        .bg-teal { background: #4ebbb1; }
        .bg-yellow { background: #f1c40f; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 30px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>AFIM - Automated File Integrity Monitoring</h1>
    
    <div class="grid">
        <div class="tile bg-green">
            <h2>Inventory</h2>
            <p style="font-size: 2em;"><?php echo e($totalProtected); ?></p>
            <p>Protected Metadata</p>
        </div>
        <div class="tile bg-teal">
            <h2>Self-Healing</h2>
            <p style="font-size: 2em;"><?php echo e($healingEvents); ?></p>
            <p>Total Restorations</p>
        </div>
        <div class="tile bg-yellow">
            <h2>System Status</h2>
            <p style="font-size: 1.2em; margin-top: 20px;">ACTIVE & SECURE</p>
        </div>
    </div>

    <h3>Audit Trail (Record History)</h3>
    <table>
        <thead>
            <tr>
                <th>Timestamp</th>
                <th>File Path</th>
                <th>Event</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($log->timestamp); ?></td>
                <td><?php echo e($log->file_path); ?></td>
                <td><?php echo e($log->event_type); ?></td>
                <td><b style="color: green;">Healed</b></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/dashboard.blade.php ENDPATH**/ ?>