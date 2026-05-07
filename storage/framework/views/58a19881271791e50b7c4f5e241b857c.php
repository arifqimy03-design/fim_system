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
            
            <div class="mb-6 bg-[#f4f4f2] border border-gray-300 rounded shadow-sm">
                <details class="group" <?php echo e(request()->anyFilled(['status', 'user', 'ip']) ? 'open' : ''); ?>>
                    <summary class="list-none cursor-pointer p-3 text-center hover:bg-gray-200">
                        <span class="text-red-600 font-bold text-sm tracking-widest" style="color: #dc2626;">► FILTERS</span>
                    </summary>
                    <div class="p-8 border-t border-gray-300">
                        <form action="<?php echo e(route('dashboard')); ?>" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-12">
                            <div>
                                <h4 class="text-[#84b026] text-lg font-normal mb-4" style="color: #84b026;">What</h4>
                                <select name="status" class="w-full text-sm border-gray-300 rounded text-black">
                                    <option value="">Status (All)</option>
                                    <option value="AUTHORIZED">AUTHORIZED</option>
                                    <option value="UNAUTHORIZED">UNAUTHORIZED</option>
                                </select>
                            </div>
                            <div>
                                <h4 class="text-[#84b026] text-lg font-normal mb-4" style="color: #84b026;">Who</h4>
                                <input type="text" name="user" placeholder="User Name" value="<?php echo e(request('user')); ?>" class="w-full text-sm border-gray-300 rounded text-black">
                            </div>
                            <div>
                                <h4 class="text-[#84b026] text-lg font-normal mb-4" style="color: #84b026;">Source</h4>
                                <input type="text" name="ip" placeholder="IP Address" value="<?php echo e(request('ip')); ?>" class="w-full text-sm border-gray-300 rounded text-black">
                            </div>
                            <div class="col-span-3 flex justify-center mt-6">
                                <button type="submit" class="px-8 py-1 bg-[#84b026] text-white text-sm rounded font-bold" style="background-color: #84b026; color: white;">APPLY</button>
                            </div>
                        </form>
                    </div>
                </details>
            </div>

            <h2 class="text-[#4c51bf] text-xl font-semibold mb-4" style="color: #4c51bf;">Recent Security Events</h2>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left" style="border-collapse: collapse; width: 100%;">
                        <thead style="background-color: #1e293b; color: white; text-transform: uppercase; font-size: 11px;">
                            <tr>
                                <th style="padding: 16px; border-right: 1px solid #334155;">File Path</th>
                                <th style="padding: 16px; border-right: 1px solid #334155;">Access Type</th>
                                <th style="padding: 16px; border-right: 1px solid #334155; text-align: center;">Status</th>
                                <th style="padding: 16px; border-right: 1px solid #334155; text-align: center;">Timestamp</th>
                                <th style="padding: 16px; border-right: 1px solid #334155;">User</th>
                                <th style="padding: 16px; text-align: center;">Details</th>
                            </tr>
                        </thead>
                        
                        <tbody style="background-color: white; color: #111827;">
                            <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 12px 16px; font-family: monospace; color: #4b5563; font-style: italic;">
                                        <?php echo e($log->file_path); ?>

                                    </td>
                                    <td style="padding: 12px 16px; font-weight: 600; color: #374151;">
                                        <?php echo e($log->access_type ?? 'N/A'); ?>

                                    </td>
                                    <td style="padding: 12px 16px; text-align: center; font-weight: bold; color: <?php echo e(str_contains($log->status, 'UNAUTHORIZED') ? '#dc2626' : '#16a34a'); ?>;">
                                        <?php echo e($log->status); ?>

                                    </td>
                                    <td style="padding: 12px 16px; text-align: center; white-space: nowrap; color: #6b7280;">
                                        <?php echo e(\Carbon\Carbon::parse($log->timestamp)->format('d-m-Y H:i:s')); ?>

                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <div style="font-weight: bold; color: #111827;"><?php echo e($log->user_name); ?></div>
                                        <div style="font-size: 10px; color: #9ca3af;">(<?php echo e($log->ip_address); ?>)</div>
                                    </td>
                                    <td style="padding: 12px 16px; text-align: center;">
                                        <?php if($log->details): ?>
                                            <a href="<?php echo e(asset('reports/' . $log->details)); ?>" target="_blank" 
                                               style="display: inline-flex; align-items: center; background-color: #ef4444; color: white; font-size: 10px; font-weight: bold; padding: 6px 12px; border-radius: 4px; text-decoration: none;">
                                                <svg style="width: 14px; height: 14px; margin-right: 4px;" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"></path>
                                                </svg>
                                                VIEW REPORT
                                            </a>
                                        <?php else: ?>
                                            <span style="color: #d1d5db; font-size: 12px; font-style: italic;">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" style="padding: 64px; text-align: center; color: #9ca3af; font-style: italic;">
                                        No security events found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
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