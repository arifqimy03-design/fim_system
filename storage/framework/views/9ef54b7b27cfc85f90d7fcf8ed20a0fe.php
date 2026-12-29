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
    <?php $__env->startPush('head'); ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style>
            .an-wrap { max-width: 82rem; margin: 0 auto; padding: 1.5rem 1.05rem 2.5rem; color: #0f172a; font-size: 0.87rem; }
            .an-wrap * { box-sizing: border-box; }
            .an-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 0.8rem; margin-bottom: 1rem; }
            .an-head h1 { margin: 0; font-size: 1.6rem; font-weight: 700; }
            .an-sub { color: #64748b; font-size: 0.8rem; }
            .an-actions { display: flex; flex-wrap: wrap; gap: 0.4rem; }
            .an-btn { padding: 0.45rem 0.85rem; border-radius: 0.45rem; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; font-size: 0.8rem; font-weight: 600; text-decoration: none; cursor: pointer; }
            .an-btn.is-active { background: #4f46e5; border-color: #4f46e5; color: #ffffff; }
            .an-btn-dark { background: #0f172a; border-color: #0f172a; color: #ffffff; }
            .an-grid { display: grid; gap: 0.85rem; margin-bottom: 0.85rem; }
            .an-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
            .an-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .an-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .an-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.6rem; padding: 0.95rem 1.05rem; min-width: 0; break-inside: avoid; }
            .an-card h2 { margin: 0 0 0.6rem; font-size: 0.92rem; font-weight: 700; }
            .an-label { font-size: 0.7rem; font-weight: 600; letter-spacing: 0.04em; text-transform: uppercase; color: #64748b; }
            .an-num { font-size: 1.7rem; font-weight: 700; line-height: 1.2; }
            .an-sev { border-top: 4px solid; }
            .an-chart { position: relative; height: 15rem; }
            .an-row { display: flex; justify-content: space-between; gap: 0.8rem; padding: 0.45rem 0; border-bottom: 1px solid #f1f5f9; }
            .an-row:last-child { border-bottom: 0; }
            .an-table { width: 100%; border-collapse: collapse; font-size: 0.78rem; }
            .an-table th { text-align: left; color: #64748b; font-size: 0.68rem; text-transform: uppercase; padding: 0.3rem 0.4rem; border-bottom: 1px solid #cbd5e1; }
            .an-table td { padding: 0.4rem; border-bottom: 1px solid #f1f5f9; word-break: break-all; vertical-align: top; }
            .an-pill { display: inline-block; padding: 0 0.45rem; border-radius: 9999px; font-size: 0.68rem; font-weight: 700; }
            .an-print { display: none; }
            @media (max-width: 900px) { .an-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } .an-3, .an-2 { grid-template-columns: 1fr; } }
            @page { size: A4; margin: 12mm; }
            @media print {
                nav, .no-print { display: none !important; }
                body, .an-page { background: #ffffff !important; }
                * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .an-wrap { padding: 0; font-size: 11px; max-width: none; }
                .an-print { display: flex; justify-content: space-between; border-bottom: 3px solid #0f234b; padding-bottom: 6px; margin-bottom: 10px; font-weight: 700; color: #0f234b; }
                .an-print span:last-child { color: #961e1e; }
                .an-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
                .an-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
                .an-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
                .an-grid { gap: 8px; margin-bottom: 8px; }
                .an-card { padding: 8px 10px; }
                .an-num { font-size: 18px; }
                .an-chart { height: 170px; }
                .an-chart canvas { max-width: 100% !important; max-height: 170px !important; }
            }
        </style>
    <?php $__env->stopPush(); ?>

    <?php
        $colors = ['CRITICAL' => '#dc2626', 'HIGH' => '#ea580c', 'MEDIUM' => '#ca8a04', 'LOW' => '#059669'];
    ?>

    <div class="an-page bg-slate-50 min-h-screen">
        <div class="an-wrap">
            <div class="an-print"><span>FILE INTEGRITY MONITORING SYSTEM</span><span>CONFIDENTIAL</span></div>

            <div class="an-head">
                <div>
                    <h1>Security Analytics &amp; Audit</h1>
                    <div class="an-sub"><?php echo e($rangeLabel); ?> &middot; <?php echo e($lastUpdated); ?> &middot; Prepared by <?php echo e($printedBy); ?></div>
                </div>
                <div class="an-actions no-print">
                    <?php $__currentLoopData = ['7d' => 'Last 7 Days', '30d' => 'Last 30 Days', 'all' => 'All Time']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('analytics', ['range' => $key])); ?>" class="an-btn <?php echo e($range === $key ? 'is-active' : ''); ?>"><?php echo e($text); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" class="an-btn an-btn-dark" onclick="window.print()">Print / Save PDF</button>
                </div>
            </div>

            <div class="an-grid an-3">
                <div class="an-card"><div class="an-label">File change events</div><div class="an-num"><?php echo e($totalEvents); ?></div></div>
                <div class="an-card"><div class="an-label">Authorized</div><div class="an-num" style="color:#059669"><?php echo e($totalAuthorized); ?></div></div>
                <div class="an-card"><div class="an-label">Unauthorized</div><div class="an-num" style="color:#dc2626"><?php echo e($totalUnauthorized); ?></div></div>
            </div>

            <div class="an-grid an-4">
                <?php $__currentLoopData = $severity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="an-card an-sev" style="border-top-color: <?php echo e($colors[$level]); ?>">
                        <div class="an-label"><?php echo e($level); ?> severity</div>
                        <div class="an-num"><?php echo e($count); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="an-grid an-2">
                <div class="an-card"><h2>Events by type</h2><div class="an-chart"><canvas id="typeChart"></canvas></div></div>
                <div class="an-card"><h2>Daily events (last 7 days)</h2><div class="an-chart"><canvas id="trendChart"></canvas></div></div>
            </div>

            <div class="an-grid an-2">
                <div class="an-card">
                    <h2>Targets right now</h2>
                    <?php $__currentLoopData = $targetState; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="an-row"><span><?php echo e($label); ?></span><strong><?php echo e($count); ?></strong></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="an-card">
                    <h2>Incident response</h2>
                    <?php $__currentLoopData = $response; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="an-row"><span><?php echo e($label); ?></span><strong><?php echo e($count); ?></strong></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="an-grid an-2">
                <div class="an-card">
                    <h2>Most changed files</h2>
                    <table class="an-table">
                        <thead><tr><th>File</th><th>Events</th></tr></thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $topFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr><td><?php echo e($file->file_path); ?></td><td><strong><?php echo e($file->total); ?></strong></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="2">No events in this period.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="an-card">
                    <h2>Latest unauthorized events</h2>
                    <table class="an-table">
                        <thead><tr><th>File</th><th>Type</th><th>Severity</th><th>Time</th></tr></thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $recentAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $level = strtoupper((string) $alert->severity); ?>
                                <tr>
                                    <td title="<?php echo e($alert->file_path); ?>"><?php echo e(basename(str_replace('\\', '/', (string) $alert->file_path))); ?></td>
                                    <td><?php echo e($alert->access_type === 'INTEGRITY_INCIDENT' ? 'ON RESUME' : $alert->access_type); ?></td>
                                    <td><span class="an-pill" style="color:#ffffff;background:<?php echo e($colors[$level] ?? '#64748b'); ?>"><?php echo e($level); ?></span></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($alert->timestamp)->format('d M H:i')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4">No unauthorized events in this period.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            const green = '#10b981', red = '#ef4444';
            const charts = [];
            function stacked(id, labels, ok, bad) {
                charts.push(new Chart(document.getElementById(id), {
                    type: 'bar',
                    data: { labels, datasets: [
                        { label: 'Authorized', data: ok, backgroundColor: green },
                        { label: 'Unauthorized', data: bad, backgroundColor: red },
                    ] },
                    options: {
                        responsive: true, maintainAspectRatio: false, animation: false,
                        plugins: { legend: { labels: { boxWidth: 12 } } },
                        scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } },
                    },
                }));
            }
            stacked('typeChart', <?php echo e(\Illuminate\Support\Js::from($typeLabels)); ?>, <?php echo e(\Illuminate\Support\Js::from($typeAuthorized)); ?>, <?php echo e(\Illuminate\Support\Js::from($typeUnauthorized)); ?>);
            stacked('trendChart', <?php echo e(\Illuminate\Support\Js::from($trend['labels'])); ?>, <?php echo e(\Illuminate\Support\Js::from($trend['authorized'])); ?>, <?php echo e(\Illuminate\Support\Js::from($trend['unauthorized'])); ?>);
            window.addEventListener('beforeprint', () => charts.forEach((c) => c.resize(330, 170)));
            window.addEventListener('afterprint', () => charts.forEach((c) => c.resize()));
        </script>
    <?php $__env->stopPush(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/analytics.blade.php ENDPATH**/ ?>