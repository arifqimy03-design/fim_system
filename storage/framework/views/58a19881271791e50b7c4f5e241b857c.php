<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-[#4c51bf] text-xl font-semibold mb-4">Recent Security Events</h2>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left" style="border-collapse: collapse; width: 100%;">
                        <thead style="background-color: #1e293b; color: white; text-transform: uppercase; font-size: 11px;">
                            <tr>
                                <th style="padding: 16px;"><a href="<?php echo e(route('dashboard', ['sort' => 'file_path', 'order' => request('order') == 'asc' ? 'desc' : 'asc'])); ?>">FILE PATH</a></th>
                                <th style="padding: 16px;"><a href="<?php echo e(route('dashboard', ['sort' => 'access_type', 'order' => request('order') == 'asc' ? 'desc' : 'asc'])); ?>">ACCESS TYPE</a></th>
                                <th style="padding: 16px;"><a href="<?php echo e(route('dashboard', ['sort' => 'status', 'order' => request('order') == 'asc' ? 'desc' : 'asc'])); ?>">STATUS</a></th>
                                <th style="padding: 16px;"><a href="<?php echo e(route('dashboard', ['sort' => 'timestamp', 'order' => request('order') == 'asc' ? 'desc' : 'asc'])); ?>">TIMESTAMP</a></th>
                                <th style="padding: 16px;">USER</th>
                                <th style="padding: 16px;">DETAILS</th>
                            </tr>
                        </thead>
                        <tbody style="background-color: white;">
                            <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 12px 16px; font-family: monospace;"><?php echo e($log->file_path); ?></td>
                                    <td style="padding: 12px 16px; font-weight: bold;"><?php echo e($log->access_type); ?></td>
                                    <td style="padding: 12px 16px; font-weight: bold;">
                                        <?php
                                            // Check if it's the critical Private Monitor folder
                                            $isPrivate = str_contains(strtolower($log->file_path), 'private monitor');
                                            $isAdmin = ($log->user_name === 'arifq');
                                        ?>

                                        <?php if($isAdmin && $isPrivate): ?>
                                            <span style="color: #d4af37;">AUTHORIZED CHANGE (GOLD)</span>
                                        <?php elseif($isAdmin && !$isPrivate): ?>
                                            <span style="color: #16a34a;">AUTHORIZED</span>
                                        <?php elseif(str_contains($log->status, 'CRITICAL') || str_contains($log->status, 'UNAUTHORIZED')): ?>
                                            <span style="color: #dc2626;"><?php echo e($log->status); ?></span>
                                        <?php else: ?>
                                            <span style="color: #16a34a;"><?php echo e($log->status); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 12px 16px;"><?php echo e(\Carbon\Carbon::parse($log->timestamp)->format('d-m-Y H:i:s')); ?></td>
                                    <td style="padding: 12px 16px;">
                                        <div style="font-weight: bold;"><?php echo e($log->user_name); ?></div>
                                        <div style="font-size: 10px; color: #9ca3af;">(<?php echo e($log->ip_address); ?>)</div>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <?php if($log->details): ?>
                                            <a href="<?php echo e(asset('reports/' . $log->details)); ?>" target="_blank" class="bg-red-600 text-white px-3 py-1 rounded text-xs font-bold">VIEW REPORT</a>
                                        <?php else: ?>
                                            <span class="text-gray-300">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="6" class="p-8 text-center text-gray-500">No security events found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time 24/7 Monitoring Auto-Refresh
        setTimeout(function(){
            window.location.reload();
        }, 15000);
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/dashboard.blade.php ENDPATH**/ ?>