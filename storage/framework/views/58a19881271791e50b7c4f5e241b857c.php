<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FIM Security Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; padding: 20px; }
        .header { display: flex; align-items: center; justify-content: space-between; background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; color: white; font-weight: bold; transition: 0.3s; text-decoration: none; display: inline-block; }
        .btn-primary { background: #007bff; }
        .btn-danger { background: #dc3545; font-size: 11px; padding: 5px 10px; }
        
        .badge { padding: 4px 8px; border-radius: 4px; color: white; font-size: 11px; }
        .bg-success { background-color: #28a745; }
        .bg-danger { background-color: #dc3545; }

        .container { background: white; padding: 20px; margin-top: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        code { background: #eee; padding: 2px 4px; border-radius: 4px; font-family: 'Courier New', Courier, monospace; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <span style="font-size: 20px; font-weight: bold; color: #444;">FIM Security Dashboard</span>
        </div>

        <div>
            <button class="btn btn-primary" onclick="location.reload()">
                <i class="fas fa-sync"></i> Refresh
            </button>
        </div>
    </div>

    <div class="container">
        <table id="logsTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>File</th>
                    <th>Access Type</th>
                    <th>Status</th>
                    <th>Date and Time</th>
                    <th>User</th>
                    <th>Source (IP)</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong><?php echo e($log->file_path); ?></strong></td>
                    
                    <!-- Fixed Column: Access Type -->
                    <td>
                        <span style="text-transform: capitalize; font-weight: 500; color: #555;">
                            <?php echo e($log->access_type ?? 'Modify'); ?>

                        </span>
                    </td>

                    <td>
                        <span class="badge <?php echo e($log->status == 'GRANTED' ? 'bg-success' : 'bg-danger'); ?>">
                            <?php echo e($log->status); ?>

                        </span>
                    </td>

                    <!-- Note: Ensure your controller passes 'timestamp' or 'date_time' correctly -->
                    <td><?php echo e($log->timestamp ?? $log->date_time); ?></td>

                    <td><?php echo e($log->user_name ?? $log->user_context ?? 'System'); ?></td>

                    <td><code><?php echo e($log->ip_address ?? '127.0.0.1'); ?></code></td>

                    <td>
                        <?php if(Str::endsWith($log->details ?? $log->report, '.pdf')): ?>
                            <a href="<?php echo e(asset('reports/' . ($log->details ?? $log->report))); ?>" target="_blank" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Open PDF
                            </a>
                        <?php else: ?>
                            <?php echo e($log->details ?? $log->report); ?>

                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#logsTable').DataTable({ 
                order: [[3, 'desc']],
                pageLength: 10,
                responsive: true
            });

            // Refresh every 30 seconds to keep data current
            setInterval(() => { 
                window.location.reload(); 
            }, 30000); 
        });
    </script>
</body>
</html><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/dashboard.blade.php ENDPATH**/ ?>