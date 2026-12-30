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
    <style>
        .fim-targets-wrap { max-width: 82rem; margin: 0 auto; padding: 1.7rem 1.05rem 2.5rem; display: flex; flex-direction: column; gap: 1.25rem; font-size: 0.9rem; line-height: 1.45; color: #0f172a; zoom: 0.95; }
        .fim-targets-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.85rem; }
        .fim-targets-h1 { font-size: clamp(1.5rem, 2vw, 1.75rem); font-weight: 700; line-height: 1.2; color: #4c51bf; margin: 0; }
        .fim-targets-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.85rem; }
        .fim-targets-card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 0.65rem; padding: 1.05rem 1.15rem; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        .fim-targets-kpi-label { font-size: 0.78rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: #475569; }
        .fim-targets-kpi-val { font-size: 1.75rem; font-weight: 700; color: #111827; line-height: 1.2; }
        .fim-targets-kpi-foot { font-size: 0.8rem; color: #475569; margin-top: 0.3rem; }
        .fim-targets-label { display: block; font-size: 0.78rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: #334155; margin-bottom: 0.3rem; }
        .fim-targets-input { min-height: 2.35rem; border: 1px solid #cbd5e1; border-radius: 0.45rem; padding: 0.5rem 0.75rem; font-size: 0.85rem; color: #0f172a; background: #ffffff; box-sizing: border-box; }
        .fim-targets-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; line-height: 1.45; text-align: left; }
        .fim-targets-table thead { background-color: #1e293b; color: #ffffff; font-size: 0.74rem; letter-spacing: 0.05em; text-transform: uppercase; }
        .fim-targets-table th, .fim-targets-table td { padding: 0.75rem 0.95rem; border-bottom: 1px solid #f3f4f6; vertical-align: top; }

        .fim-action-btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.32rem 0.65rem; font-size: 0.72rem; font-weight: 600; border-radius: 0.4rem; border: 1px solid transparent; cursor: pointer; white-space: nowrap; transition: background-color 0.15s ease; }
        .fim-btn-neutral { background: #f8fafc; color: #1e293b; border-color: #cbd5e1; }
        .fim-btn-neutral:hover { background: #e2e8f0; }
        .fim-btn-start { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
        .fim-btn-start:hover { background: #d1fae5; }
        .fim-btn-pause { background: #fffbeb; color: #b45309; border-color: #fde68a; }
        .fim-btn-pause:hover { background: #fef3c7; }
        .fim-btn-stop { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .fim-btn-stop:hover { background: #fee2e2; }
        /* Choose several items at once */
        .fim-bulk-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.6rem; margin: 0; padding: 0.6rem 0.95rem; border-bottom: 1px solid #e5e7eb; font-size: 0.78rem; font-weight: 600; color: #475569; }
        .fim-bulk-actions { display: flex; gap: 0.4rem; }
        .fim-bulk-actions button:disabled { opacity: 0.4; cursor: not-allowed; }
        .fim-pick-row { display: flex; align-items: center; gap: 0.75rem; }
        .fim-pick { width: 1rem; height: 1rem; flex-shrink: 0; border-radius: 0.25rem; cursor: pointer; }

        /* Modals */
        .fim-modal-backdrop { position: fixed; inset: 0; z-index: 50; display: none; align-items: center; justify-content: center; background: rgba(15, 23, 42, 0.55); padding: 1.25rem; overflow-y: auto; }
        .fim-modal-backdrop.is-open { display: flex; }
        .fim-modal-panel { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.9rem; width: 100%; max-width: 52rem; max-height: 90vh; overflow-y: auto; box-shadow: 0 24px 48px rgba(15, 23, 42, 0.22); }
        .fim-modal-header { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 1.1rem 1.35rem; border-bottom: 1px solid #e2e8f0; background: #f8fafc; position: sticky; top: 0; z-index: 10; }
        .fim-modal-body { padding: 1.25rem 1.35rem; display: flex; flex-direction: column; gap: 1.15rem; }
        .fim-modal-section-title { font-size: 0.74rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #475569; margin-bottom: 0.5rem; }
        .fim-modal-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.75rem; }
        .fim-modal-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.75rem; }
        .fim-modal-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.6rem; padding: 0.75rem 0.9rem; }
        .fim-modal-meta-label { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
        .fim-modal-meta-val { font-size: 0.85rem; font-weight: 600; color: #0f172a; margin-top: 0.25rem; word-break: break-word; }
        .fim-modal-history-table { width: 100%; border-collapse: collapse; font-size: 0.8rem; text-align: left; }
        .fim-modal-history-table thead { background: #f1f5f9; color: #475569; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .fim-modal-history-table th, .fim-modal-history-table td { padding: 0.6rem 0.8rem; border-bottom: 1px solid #e2e8f0; }
        .fim-modal-history-table tbody tr:last-child td { border-bottom: none; }
        .fim-modal-note { font-size: 0.78rem; color: #78350f; background: #fffbeb; border: 1px solid #fde68a; border-radius: 0.55rem; padding: 0.7rem 0.9rem; }
        .fim-modal-footer { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.95rem 1.35rem; border-top: 1px solid #e2e8f0; background: #f8fafc; }

        @media (max-width: 640px) {
            .fim-targets-grid, .fim-modal-grid-2, .fim-modal-grid-3 { grid-template-columns: 1fr; }
        }
        /* Add form: one tidy row */
        .fim-add-form { display: grid; grid-template-columns: 9rem 11rem minmax(0, 1fr) 13rem; gap: 0.9rem; align-items: start; }
        .fim-add-form > div > select, .fim-add-form input[type="text"] { width: 100%; min-height: 2.5rem; }
        .fim-add-form input[type="text"] { min-width: 0; flex: 1; }
        .fim-add-submit { padding-top: 1.2rem; }
        @media (max-width: 900px) { .fim-add-form { grid-template-columns: 1fr; } .fim-add-submit { padding-top: 0; } }
        /* Target list */
        .fim-targets-table td { vertical-align: middle; }
        .fim-item-name { font-size: 0.9rem; font-weight: 700; color: #0f172a; }
        .fim-item-path { font-size: 0.74rem; color: #64748b; word-break: break-all; margin-top: 0.1rem; }
        .fim-item-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 0.4rem; margin-top: 0.45rem; font-size: 0.7rem; color: #94a3b8; }
        .fim-chip { display: inline-block; padding: 0.05rem 0.55rem; border-radius: 9999px; font-weight: 700; text-transform: uppercase; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .fim-targets-table td > .flex.items-center > span + span { display: none; }  /* status pill says enough */
        .fim-targets-table .whitespace-nowrap { white-space: nowrap; }
        .fim-targets-table .bg-emerald-100 { background: #d1fae5; border-color: #6ee7b7; color: #065f46; }
        .fim-targets-table .bg-amber-100 { background: #fef3c7; border-color: #fcd34d; color: #78350f; }
        .fim-targets-table .bg-red-100 { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }
        .fim-targets-table .bg-rose-100 { background: #ffe4e6; border-color: #fda4af; color: #881337; }
        .fim-targets-table .bg-zinc-200 { background: #e4e4e7; border-color: #a1a1aa; color: #18181b; }
        /* Details popup */
        #target-detail-modal .fim-modal-panel { width: min(600px, 94vw); max-width: 600px; max-height: 90vh; overflow-x: hidden; overflow-y: auto; box-sizing: border-box; }
        #target-detail-modal * { box-sizing: border-box; }
        .fim-d-head { display: flex; justify-content: space-between; gap: 1rem; padding: 1.2rem 1.4rem 1rem; border-bottom: 1px solid #e2e8f0; }
        .fim-d-name { margin: 0; font-size: 1.15rem; font-weight: 700; color: #0f172a; word-break: break-all; }
        .fim-d-path { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 0.74rem; color: #64748b; word-break: break-all; margin-top: 0.2rem; }
        .fim-d-chips { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.7rem; font-size: 0.72rem; }
        .fim-d-x { background: none; border: none; color: #94a3b8; font-size: 1.1rem; cursor: pointer; align-self: flex-start; }
        .fim-d-body { padding: 0.4rem 1.4rem 1.1rem; }
        .fim-d-row { display: grid; grid-template-columns: 9rem minmax(0, 1fr); gap: 0.8rem; padding: 0.7rem 0; border-bottom: 1px solid #f1f5f9; font-size: 0.85rem; }
        .fim-d-label { color: #64748b; }
        .fim-d-value { color: #0f172a; font-weight: 600; }
        .fim-d-hash { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 0.76rem; font-weight: 400; word-break: break-all; }
        .fim-d-note { margin: 0.9rem 0 0; font-size: 0.75rem; color: #64748b; }
        .fim-d-foot { display: flex; justify-content: space-between; align-items: center; padding: 0.9rem 1.4rem; border-top: 1px solid #e2e8f0; background: #f8fafc; }
        .fim-d-foot form { margin: 0; }
        .fim-d-btn { padding: 0.5rem 1rem; border-radius: 0.45rem; font-size: 0.8rem; font-weight: 600; cursor: pointer; }
        .fim-d-remove { background: #ffffff; color: #be123c; border: 1px solid #fda4af; }
        .fim-d-close { background: #1e293b; color: #ffffff; border: 1px solid #1e293b; }
    </style>

    <div class="bg-gray-100 min-h-screen">
        <div class="fim-targets-wrap">

            <div class="fim-targets-head">
                <h2 class="fim-targets-h1">File &amp; Folder Monitoring Targets</h2>
            </div>

            <?php
                $wd = $watchdogState ?? [
                    'status' => 'STOPPED',
                    'pid' => null,
                    'last_heartbeat_at' => null,
                    'started_at' => null,
                    'last_error' => null,
                    'resume_verify_pending' => false,
                ];
                $wdStatus = strtoupper((string) ($wd['status'] ?? 'STOPPED'));
                $wdBadge = match ($wdStatus) {
                    'RUNNING' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                    'STARTING', 'STOPPING' => 'bg-amber-100 text-amber-900 border-amber-300',
                    'ERROR' => 'bg-rose-100 text-rose-900 border-rose-300',
                    default => 'bg-slate-200 text-slate-800 border-slate-300',
                };
                $isAdminUser = auth()->user()?->can('manage-fim-monitoring') ?? false;

                $itemsCollection = collect(method_exists($targets, 'items') ? $targets->items() : $targets);
                $totalCount = method_exists($targets, 'total') ? $targets->total() : $itemsCollection->count();
                $activeCollection = $itemsCollection->filter(function ($t) {
                    $st = strtoupper((string) ($t->monitor_status ?? ''));
                    return in_array($st, ['MONITORING', 'PAUSED', 'INTEGRITY_CHANGED', 'DRIFT', 'MODIFIED', 'DELETED'], true);
                });
                $activeCount = $itemsCollection->where('monitor_status', 'MONITORING')->count();
                $incidentCount = $itemsCollection->filter(function ($t) {
                    $st = strtoupper((string) ($t->monitor_status ?? ''));
                    return in_array($st, ['INTEGRITY_CHANGED', 'DRIFT', 'MODIFIED', 'DELETED'], true);
                })->count();
                $verifiedActiveCount = $itemsCollection->filter(function ($t) {
                    $st = strtoupper((string) ($t->monitor_status ?? ''));
                    return $st === 'MONITORING' && !empty($t->sha3_256);
                })->count();
                $integrityBase = $activeCollection->count() > 0 ? $activeCollection->count() : $activeCount;
                $integrityRate = $integrityBase > 0 ? round(($verifiedActiveCount / $integrityBase) * 100) : 0;

                $hasControlRoute = \Illuminate\Support\Facades\Route::has('fim.targets.control');
                $hasDestroyRoute = \Illuminate\Support\Facades\Route::has('fim.targets.destroy');
                $hasWdStartRoute = \Illuminate\Support\Facades\Route::has('admin.watchdog.start');
                $hasWdStopRoute = \Illuminate\Support\Facades\Route::has('admin.watchdog.stop');
            ?>

            
            <div class="fim-targets-card" style="border-left: 4px solid #4f46e5;">
                <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.85rem;">
                    <div>
                        <div style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
                            <span class="fim-targets-kpi-label" style="color:#0f172a;">Global Watchdog Control</span>
                            <span id="wd-status-badge" class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?php echo e($wdBadge); ?>"><?php echo e($wdStatus); ?></span>
                            <?php if(!empty($wd['resume_verify_pending'])): ?>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    Post-Downtime Scan Pending
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="text-xs text-slate-600 mt-1.5" style="display:flex; flex-wrap:wrap; gap:1rem;">
                            <span>PID: <strong id="wd-pid"><?php echo e($wd['pid'] ?? '—'); ?></strong></span>
                            <span>Started: <strong id="wd-started"><?php echo e($wd['started_at'] ?? '—'); ?></strong></span>
                            <span>Heartbeat: <strong id="wd-heartbeat"><?php echo e($wd['last_heartbeat_at'] ?? '—'); ?></strong></span>
                        </div>
                        <?php if($wdStatus === 'ERROR' && !empty($wd['last_error'])): ?>
                            <div class="text-xs text-rose-700 font-medium mt-1.5">Error: <?php echo e($wd['last_error']); ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if($isAdminUser): ?>
                        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                            <?php if(in_array($wdStatus, ['STOPPED', 'ERROR'], true) && $hasWdStartRoute): ?>
                                <form method="POST" action="<?php echo e(route('admin.watchdog.start')); ?>" onsubmit="this.querySelector('button').disabled = true;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="fim-action-btn fim-btn-start" style="padding:0.5rem 0.95rem; font-size:0.8rem;">
                                        Start Monitoring
                                    </button>
                                </form>
                            <?php elseif($wdStatus === 'RUNNING' && $hasWdStopRoute): ?>
                                <button
                                    type="button"
                                    onclick="openStopWatchdogModal()"
                                    class="fim-action-btn fim-btn-stop"
                                    style="padding:0.5rem 0.95rem; font-size:0.8rem;"
                                >
                                    Stop Monitoring
                                </button>
                            <?php else: ?>
                                <button type="button" disabled class="fim-action-btn fim-btn-neutral opacity-60 cursor-not-allowed" style="padding:0.5rem 0.95rem; font-size:0.8rem;">
                                    <?php echo e($wdStatus === 'STARTING' ? 'Starting...' : 'Stopping...'); ?>

                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <?php if($isAdminUser && \Illuminate\Support\Facades\Route::has('admin.dual.update')): ?>
                <?php echo $__env->make('fim.partials.dual-verification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>

            <div class="fim-targets-grid">
                <div class="fim-targets-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.65rem;">
                        <span style="display: inline-flex; color: #16a34a;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                        </span>
                        <span class="fim-targets-kpi-label">REGISTERED</span>
                    </div>
                    <div class="fim-targets-kpi-val"><?php echo e($totalCount); ?></div>
                    <div class="fim-targets-kpi-foot">Files &amp; folders</div>
                </div>

                <div class="fim-targets-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.65rem;">
                        <span style="display: inline-flex; color: #16a34a;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 14l3-4 3 3 4-6" />
                            </svg>
                        </span>
                        <span class="fim-targets-kpi-label">ACTIVE</span>
                    </div>
                    <div class="fim-targets-kpi-val"><?php echo e($activeCount); ?></div>
                    <div class="fim-targets-kpi-foot">Active monitoring</div>
                </div>

                <div class="fim-targets-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.65rem;">
                        <span style="display: inline-flex; color: #ef4444;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6l7-3zM12 8v4m0 4h.01" />
                            </svg>
                        </span>
                        <span class="fim-targets-kpi-label">INCIDENTS</span>
                    </div>
                    <div class="fim-targets-kpi-val"><?php echo e($incidentCount); ?></div>
                    <div class="fim-targets-kpi-foot">Detected changes</div>
                </div>

                <div class="fim-targets-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.65rem;">
                        <span style="display: inline-flex; color: #16a34a;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6l7-3zM9.5 12l1.7 1.7 3.3-3.4" />
                            </svg>
                        </span>
                        <span class="fim-targets-kpi-label">INTEGRITY</span>
                    </div>
                    <div class="fim-targets-kpi-val"><?php echo e($integrityRate); ?>%</div>
                    <div class="fim-targets-kpi-foot">Verified active targets (<?php echo e($verifiedActiveCount); ?>/<?php echo e($integrityBase); ?>)</div>
                </div>
            </div>

            <?php if(session('status')): ?>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm font-medium">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm font-medium">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="bg-white shadow-xl sm:rounded-lg border border-gray-200 p-5">
                <h3 class="text-base font-semibold text-gray-800 mb-3">Add File or Folder to Monitor</h3>

                <form id="target-register-form" method="POST" action="<?php echo e(route('fim.targets.store')); ?>" class="fim-add-form">
                    <?php echo csrf_field(); ?>

                    <div class="md:col-span-2">
                        <label for="target_type" class="fim-targets-label">Type</label>
                        <select id="target_type" name="target_type" class="w-full fim-targets-input shadow-sm">
                            <option value="file" <?php echo e(old('target_type', 'file') === 'file' ? 'selected' : ''); ?>>File</option>
                            <option value="folder" <?php echo e(old('target_type') === 'folder' ? 'selected' : ''); ?>>Folder</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="importance" class="fim-targets-label">Importance</label>
                        <select id="importance" name="importance" required class="w-full fim-targets-input shadow-sm">
                            <option value="" disabled <?php echo e(old('importance') ? '' : 'selected'); ?>>Select</option>
                            <?php $__currentLoopData = ['ORDINARY' => 'Ordinary', 'MODERATE' => 'Moderate', 'IMPORTANT' => 'Important', 'CRITICAL' => 'Critical']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php echo e(old('importance') === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="md:col-span-5">
                        <label for="target_path" class="fim-targets-label">Original Path on Disk</label>
                        <div class="flex gap-2">
                            <input
                                id="target_path"
                                name="target_path"
                                type="text"
                                required
                                value="<?php echo e(old('target_path')); ?>"
                                placeholder="e.g. C:\FIM\Monitor\Private Monitor\config.json"
                                class="flex-1 fim-targets-input shadow-sm font-mono"
                            >
                            <button
                                type="button"
                                id="browse-path-btn"
                                style="background-color: #1e293b !important; color: #ffffff !important; opacity: 1 !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; min-width: 96px; min-height: 2.35rem;"
                                class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-3.5 py-2 rounded-md shadow transition whitespace-nowrap"
                            >
                                Browse
                            </button>
                        </div>
                        <p id="browse-status" class="text-xs text-gray-500 mt-1.5">
                            Switch Type to <strong>Folder</strong> or <strong>File</strong>, then click <strong>Browse</strong>.
                        </p>
                        <p id="client-path-feedback" class="text-xs font-medium mt-1 hidden"></p>
                    </div>

                    <div class="fim-add-submit">
                        <button
                            type="submit"
                            id="submit-target-btn"
                            style="background-color: #4f46e5 !important; color: #ffffff !important; opacity: 1 !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; width: 100%; min-height: 2.35rem;"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-3.5 py-2 rounded-md shadow transition"
                        >
                            Register &amp; Start Watch
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-gray-200">
                <?php
                    $canBulk = $isAdminUser && \Illuminate\Support\Facades\Route::has('fim.targets.bulk');
                ?>
                <?php if($canBulk): ?>
                    
                    <form id="fim-bulk-form" method="POST" action="<?php echo e(route('fim.targets.bulk')); ?>" class="fim-bulk-bar">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" id="fim-bulk-action">
                        <span id="fim-bulk-count">Tick items to control them together</span>
                        <div class="fim-bulk-actions">
                            <button type="button" data-bulk="start" class="fim-action-btn fim-btn-start" disabled>Start</button>
                            <button type="button" data-bulk="pause" class="fim-action-btn fim-btn-pause" disabled>Pause</button>
                            <button type="button" data-bulk="stop" class="fim-action-btn fim-btn-stop" disabled>Stop</button>
                        </div>
                    </form>
                <?php endif; ?>
                <div class="overflow-x-auto">
                    <table class="fim-targets-table">
                        <thead>
                            <tr>
                                <th>
                                    <span class="fim-pick-row">
                                        <?php if($canBulk): ?>
                                            <input type="checkbox" id="fim-pick-all" class="fim-pick" aria-label="Select all items">
                                        <?php endif; ?>
                                        <span>FILE / FOLDER</span>
                                    </span>
                                </th>
                                <th>SHA3-256</th>
                                <th>STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody style="background-color: white;">
                            <?php $__empty_1 = true; $__currentLoopData = $targets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $rawStatus = strtoupper((string) ($item->monitor_status ?? 'PENDING_REGISTRATION'));
                                    $targetTypeLower = strtolower((string) ($item->target_type ?? 'file'));
                                    $targetName = basename((string) $item->target_path) ?: (string) $item->target_path;
                                    $baselineHash = $item->sha3_256 ?? null;
                                    $currentHash = $item->current_sha3_256 ?? $item->sha3_256 ?? null;
                                    $verifyState = strtoupper((string) ($item->verification_status ?? ''));

                                    if (in_array($verifyState, ['VERIFICATION_FAILED', 'ERROR', 'FAILED'], true) || in_array($rawStatus, ['ERROR', 'FAILED', 'REGISTRATION_FAILED'], true)) {
                                        $hashStateLabel = 'Verification Failed';
                                        $hashBadgeClass = 'text-rose-700 bg-rose-50 border-rose-200';
                                    } elseif (in_array($rawStatus, ['INTEGRITY_CHANGED', 'DRIFT', 'MODIFIED'], true) || ($baselineHash && $currentHash && $baselineHash !== $currentHash)) {
                                        $hashStateLabel = 'Integrity Mismatch';
                                        $hashBadgeClass = 'text-red-700 bg-red-50 border-red-200';
                                    } elseif ($baselineHash && $rawStatus === 'MONITORING') {
                                        $hashStateLabel = 'Verification Successful';
                                        $hashBadgeClass = 'text-emerald-700 bg-emerald-50 border-emerald-200';
                                    } elseif ($baselineHash) {
                                        $hashStateLabel = 'Baseline Generated';
                                        $hashBadgeClass = 'text-indigo-700 bg-indigo-50 border-indigo-200';
                                    } elseif (in_array($rawStatus, ['MONITORING', 'GENERATING_BASELINE'], true)) {
                                        $hashStateLabel = 'Generating Baseline';
                                        $hashBadgeClass = 'text-amber-800 bg-amber-50 border-amber-200';
                                    } else {
                                        $hashStateLabel = 'Pending...';
                                        $hashBadgeClass = 'text-slate-600 bg-slate-50 border-slate-200';
                                    }

                                    $eventHistory = collect($item->event_history ?? [
                                        [
                                            'date' => !empty($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') : 'Recorded',
                                            'event' => 'REGISTERED',
                                            'detail' => 'Target registered for ' . $targetTypeLower . ' monitoring',
                                        ],
                                    ])->values()->all();

                                    $verificationHistory = collect($item->verification_history ?? [
                                        [
                                            'date' => !empty($item->updated_at) ? \Carbon\Carbon::parse($item->updated_at)->format('d M Y, H:i:s') : 'Pending',
                                            'state' => $hashStateLabel,
                                            'digest' => $baselineHash ? \Illuminate\Support\Str::limit($baselineHash, 24) : 'Not generated',
                                        ],
                                    ])->values()->all();

                                    $modalPayload = [
                                        'id' => $item->id ?? null,
                                        'staff_access' => ! $isAdminUser ? null : (strtoupper((string) ($item->importance ?? 'MODERATE')) === 'CRITICAL'
                                            ? 'Admin only (Critical)'
                                            : (collect($staffList ?? [])->whereIn('id', $assignments[$item->id] ?? [])->pluck('name')->implode(', ') ?: 'No Staff assigned')),
                                        'importance' => strtoupper((string) ($item->importance ?? 'MODERATE')),
                                        'name' => $targetName,
                                        'path' => $item->target_path,
                                        'type' => ucfirst($targetTypeLower),
                                        'status' => $rawStatus,
                                        'status_label' => match ($rawStatus) {
                                            'MONITORING' => 'MONITORING',
                                            'PAUSED' => 'PAUSED',
                                            'INTEGRITY_CHANGED', 'DRIFT', 'MODIFIED' => 'INTEGRITY CHANGED',
                                            'ERROR', 'FAILED', 'REGISTRATION_FAILED' => 'REGISTRATION FAILED',
                                            'STOPPED' => 'STOPPED',
                                            default => 'PENDING REGISTRATION',
                                        },
                                        'baseline_hash' => $baselineHash ?? 'Not generated yet',
                                        'current_hash' => $currentHash ?? 'Not available',
                                        'hash_state' => $hashStateLabel,
                                        'created_at' => !empty($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('d F Y, H:i:s') : 'Not available',
                                        'updated_at' => !empty($item->updated_at) ? \Carbon\Carbon::parse($item->updated_at)->format('d F Y, H:i:s') : 'Not available',
                                        'delete_url' => !empty($item->id) && $hasDestroyRoute ? route('fim.targets.destroy', $item->id) : null,
                                        'event_history' => $eventHistory,
                                        'verification_history' => $verificationHistory,
                                    ];

                                    $controlUrl = !empty($item->id) && $hasControlRoute ? route('fim.targets.control', $item->id) : null;
                                ?>
                                <tr style="border-bottom: 1px solid #f3f4f6;" class="hover:bg-gray-50" data-target-path="<?php echo e(strtolower($item->target_path)); ?>" data-row-status="<?php echo e($rawStatus); ?>">
                                    <td>
                                        <div class="fim-pick-row">
                                        <?php if($canBulk): ?>
                                            <input type="checkbox" name="ids[]" value="<?php echo e($item->id); ?>" form="fim-bulk-form" class="fim-pick fim-pick-item" data-name="<?php echo e($targetName); ?>" data-status="<?php echo e(strtoupper((string) ($item->monitor_status ?? ''))); ?>" aria-label="Select <?php echo e($targetName); ?>" autocomplete="off">
                                        <?php endif; ?>
                                        <div>
                                        <div class="fim-item-name"><?php echo e($targetName); ?></div>
                                        <div class="font-mono fim-item-path"><?php echo e($item->target_path); ?></div>
                                        <?php
                                                $importance = strtoupper((string) ($item->importance ?? 'MODERATE'));
                                                $importanceStyle = [
                                                    'ORDINARY' => 'background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;',
                                                    'MODERATE' => 'background:#fefce8;color:#a16207;border:1px solid #fde047;',
                                                    'IMPORTANT' => 'background:#fff7ed;color:#c2410c;border:1px solid #fdba74;',
                                                    'CRITICAL' => 'background:#dc2626;color:#ffffff;border:1px solid #dc2626;',
                                                ][$importance] ?? '';
                                            ?>
                                        <div class="fim-item-meta">
                                            <span class="fim-chip"><?php echo e($item->target_type ?? 'target'); ?></span>
                                            <span class="fim-chip" style="<?php echo e($importanceStyle); ?>"><?php echo e($importance); ?></span>
                                            <?php if(!empty($item->updated_at)): ?>
                                                <span>Checked <?php echo e(\Carbon\Carbon::parse($item->updated_at)->format('d M, h:i A')); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if($isAdminUser): ?>
                                            <?php
                                                $assignedIds = $assignments[$item->id] ?? [];
                                                $assignedNames = collect($staffList ?? [])->whereIn('id', $assignedIds)->pluck('name')->implode(', ');
                                            ?>
                                            <div class="fim-item-meta">
                                                <span>Staff access: <?php echo e($importance === 'CRITICAL' ? 'Admin only (Critical)' : ($assignedNames ?: 'None')); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 rounded border text-xs font-semibold <?php echo e($hashBadgeClass); ?>">
                                            <?php echo e($hashStateLabel); ?>

                                        </span>
                                        <?php if($baselineHash): ?>
                                            <div class="font-mono text-[11px] text-gray-500 mt-1">
                                                <?php echo e(\Illuminate\Support\Str::limit($baselineHash, 18)); ?>

                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($rawStatus === 'MONITORING'): ?>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="px-2 py-0.5 rounded-full text-xs font-bold whitespace-nowrap bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                    MONITORING
                                                </span>
                                                <span class="text-xs text-gray-600">Active monitoring.</span>
                                            </div>
                                        <?php elseif($rawStatus === 'PAUSED'): ?>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="px-2 py-0.5 rounded-full text-xs font-bold whitespace-nowrap bg-amber-100 text-amber-900 border border-amber-300">
                                                    PAUSED
                                                </span>
                                                <span class="text-xs text-amber-800">Watchdog paused.</span>
                                            </div>
                                        <?php elseif(in_array($rawStatus, ['INTEGRITY_CHANGED', 'DRIFT', 'MODIFIED', 'DELETED'], true)): ?>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="px-2 py-0.5 rounded-full text-xs font-bold whitespace-nowrap bg-red-100 text-red-800 border border-red-300">
                                                    INTEGRITY CHANGED
                                                </span>
                                                <span class="text-xs text-red-700">Change detected.</span>
                                            </div>
                                        <?php elseif(in_array($rawStatus, ['ERROR', 'FAILED', 'REGISTRATION_FAILED'], true)): ?>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="px-2 py-0.5 rounded-full text-xs font-bold whitespace-nowrap bg-rose-100 text-rose-900 border border-rose-300">
                                                    REGISTRATION FAILED
                                                </span>
                                                <span class="text-xs text-rose-800">Registration failed.</span>
                                            </div>
                                        <?php elseif($rawStatus === 'STOPPED'): ?>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="px-2 py-0.5 rounded-full text-xs font-bold whitespace-nowrap bg-zinc-200 text-zinc-900 border border-zinc-400">
                                                    STOPPED
                                                </span>
                                                <span class="text-xs text-zinc-700">Monitoring stopped.</span>
                                            </div>
                                        <?php else: ?>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="px-2 py-0.5 rounded-full text-xs font-bold whitespace-nowrap bg-amber-100 text-amber-900 border border-amber-300">
                                                    <?php echo e(str_ends_with($rawStatus, '_REQUESTED') ? 'PROCESSING' : 'PENDING REGISTRATION'); ?>

                                                </span>
                                                <span class="text-xs text-amber-800">Baseline pending.</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <button
                                                type="button"
                                                onclick='openTargetModal(<?php echo json_encode($modalPayload, 15, 512) ?>)'
                                                class="fim-action-btn fim-btn-neutral"
                                            >
                                                View
                                            </button>

                                            <?php if($isAdminUser && $controlUrl && $importance !== 'CRITICAL'): ?>
                                                <button
                                                    type="button"
                                                    class="fim-action-btn fim-btn-neutral"
                                                    data-url="<?php echo e($controlUrl); ?>"
                                                    data-name="<?php echo e($targetName); ?>"
                                                    data-staff='<?php echo json_encode($assignments[$item->id] ?? [], 15, 512) ?>'
                                                    onclick="openStaffModal(this)"
                                                >
                                                    Staff Access
                                                </button>
                                            <?php endif; ?>

                                            <?php if($isAdminUser && $controlUrl): ?>
                                                <?php if(in_array($rawStatus, ['APPROVE_REQUESTED', 'RESTORE_REQUESTED'], true) || ($rawStatus === 'PENDING_REGISTRATION' && in_array(strtoupper((string) ($wdStatus ?? '')), ['RUNNING', 'STARTING'], true))): ?>
                                                    <span data-busy class="text-xs font-semibold text-gray-500">Checking, please wait...</span>
                                                <?php elseif(in_array($rawStatus, ['STOPPED', 'PENDING_REGISTRATION', 'REGISTRATION_FAILED', 'FAILED', 'ERROR'], true)): ?>
                                                    <form method="POST" action="<?php echo e($controlUrl); ?>" class="inline">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="action" value="start">
                                                        <button type="submit" class="fim-action-btn fim-btn-start">Start Monitoring</button>
                                                    </form>
                                                <?php elseif($rawStatus === 'INTEGRITY_CHANGED'): ?>
                                                    <form method="POST" action="<?php echo e($controlUrl); ?>" class="inline" onsubmit="return confirm('Accept the changed version as the new trusted baseline?');">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="action" value="approve">
                                                        <button type="submit" class="fim-action-btn fim-btn-start">Approve</button>
                                                    </form>
                                                    <form method="POST" action="<?php echo e($controlUrl); ?>" class="inline" onsubmit="return confirm('Replace the changed version with the trusted copy?');">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="action" value="restore">
                                                        <button type="submit" class="fim-action-btn fim-btn-pause">Restore</button>
                                                    </form>
                                                <?php elseif($rawStatus === 'MONITORING' || in_array($rawStatus, ['DRIFT', 'MODIFIED'], true)): ?>
                                                    <form method="POST" action="<?php echo e($controlUrl); ?>" class="inline" onsubmit="return confirm('Pause monitoring for this item?');">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="action" value="pause">
                                                        <button type="submit" class="fim-action-btn fim-btn-pause">Pause Monitoring</button>
                                                    </form>
                                                    <form method="POST" action="<?php echo e($controlUrl); ?>" class="inline" onsubmit="return confirm('Stop monitoring for this item?');">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="action" value="stop">
                                                        <button type="submit" class="fim-action-btn fim-btn-stop">Stop Monitoring</button>
                                                    </form>
                                                <?php elseif($rawStatus === 'PAUSED'): ?>
                                                    <form method="POST" action="<?php echo e($controlUrl); ?>" class="inline">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="action" value="resume">
                                                        <button type="submit" class="fim-action-btn fim-btn-start">Resume Monitoring</button>
                                                    </form>
                                                    <form method="POST" action="<?php echo e($controlUrl); ?>" class="inline" onsubmit="return confirm('Stop monitoring for this item?');">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="action" value="stop">
                                                        <button type="submit" class="fim-action-btn fim-btn-stop">Stop Monitoring</button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-gray-500">No files or folders registered yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if(method_exists($targets, 'links')): ?>
                    <div class="px-5 py-2.5 border-t border-gray-200 bg-gray-50">
                        <?php echo e($targets->links()); ?>

                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    
    <?php if($isAdminUser && $hasWdStopRoute): ?>
        <div id="stop-watchdog-modal" class="fim-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="stop-wd-title">
            <div class="fim-modal-panel" style="max-width:30rem;">
                <div class="fim-modal-header">
                    <h3 id="stop-wd-title" style="margin:0; font-size:1rem; font-weight:700; color:#0f172a;">Confirm Stop Monitoring</h3>
                    <button type="button" onclick="closeStopWatchdogModal()" style="background:none; border:none; font-size:1.25rem; cursor:pointer;" aria-label="Close modal">✕</button>
                </div>
                <div class="fim-modal-body">
                    <div class="fim-modal-note">
                        Stopping the global Watchdog suspends real-time monitoring. All registered targets and <strong>SHA3-256 baselines are preserved</strong> and will be verified against current files when restarted.
                    </div>
                </div>
                <div class="fim-modal-footer">
                    <button type="button" onclick="closeStopWatchdogModal()" class="fim-action-btn fim-btn-neutral" style="padding:0.45rem 0.9rem;">Cancel</button>
                    <form method="POST" action="<?php echo e(route('admin.watchdog.stop')); ?>" onsubmit="this.querySelector('button').disabled = true;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="fim-action-btn fim-btn-stop" style="padding:0.45rem 0.9rem;">Confirm Stop</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Staff Access Modal -->
    <?php if($isAdminUser): ?>
        <div id="staff-modal" class="fim-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="staff-title">
            <form id="staff-form" method="POST" action="" class="fim-modal-panel" style="max-width:28rem;">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <input type="hidden" name="action" value="assign">
                <div class="fim-modal-header">
                    <h3 id="staff-title" style="margin:0; font-size:1rem; font-weight:700; color:#0f172a;">Staff Access</h3>
                    <button type="button" onclick="closeStaffModal()" style="background:none; border:none; font-size:1.25rem; cursor:pointer;" aria-label="Close">✕</button>
                </div>
                <div class="fim-modal-body">
                    <div>Who may change <strong id="staff-target"></strong>?</div>
                    <?php $__empty_1 = true; $__currentLoopData = $staffList ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <label style="display:flex; align-items:center; gap:0.6rem;">
                            <input type="checkbox" name="staff_ids[]" value="<?php echo e($person->id); ?>">
                            <span><strong><?php echo e($person->name); ?></strong> <span style="color:#64748b; font-size:0.78rem;"><?php echo e($person->email); ?></span></span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div style="color:#64748b;">No approved Staff account yet. Add one in User Management.</div>
                    <?php endif; ?>
                    <div class="fim-modal-note">Staff who are not ticked are treated as unauthorized if this item changes while they are logged in.</div>
                </div>
                <div class="fim-modal-footer">
                    <button type="button" onclick="closeStaffModal()" class="fim-action-btn fim-btn-neutral" style="padding:0.45rem 0.9rem;">Cancel</button>
                    <button type="submit" class="fim-action-btn fim-btn-start" style="padding:0.45rem 0.9rem;">Save Access</button>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <!-- Target Monitoring Details Modal -->
    <div id="target-detail-modal" class="fim-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="fim-modal-panel">
            <div class="fim-d-head">
                <div style="min-width: 0;">
                    <h3 id="modal-title" class="fim-d-name"></h3>
                    <div id="modal-path" class="fim-d-path"></div>
                    <div class="fim-d-chips">
                        <span id="modal-status-pill" class="fim-chip"></span>
                        <span id="modal-importance" class="fim-chip"></span>
                        <span id="modal-type" class="fim-chip"></span>
                    </div>
                </div>
                <button type="button" class="fim-d-x" onclick="closeTargetModal()" aria-label="Close">✕</button>
            </div>

            <div class="fim-d-body">
                <div class="fim-d-row"><div class="fim-d-label">Importance</div><div id="modal-importance-text" class="fim-d-value"></div></div>
                <?php if($isAdminUser): ?>
                    <div class="fim-d-row"><div class="fim-d-label">Staff access</div><div id="modal-staff" class="fim-d-value"></div></div>
                <?php endif; ?>
                <div class="fim-d-row"><div class="fim-d-label">Verification</div><div id="modal-verify" class="fim-d-value"></div></div>
                <div class="fim-d-row"><div class="fim-d-label">Baseline SHA3-256</div><div id="modal-baseline-hash" class="fim-d-value fim-d-hash"></div></div>
                <div class="fim-d-row"><div class="fim-d-label">Registered</div><div id="modal-created" class="fim-d-value"></div></div>
                <div class="fim-d-row"><div class="fim-d-label">Last checked</div><div id="modal-updated" class="fim-d-value"></div></div>
                <p class="fim-d-note">Removing a target stops monitoring only. The file or folder on disk is not deleted.</p>
            </div>

            <div class="fim-d-foot">
                <?php if($isAdminUser): ?>
                    <form id="modal-remove-form" method="POST" action="" onsubmit="return confirm('Remove this monitoring target from FIM? The actual file or folder on disk will NOT be deleted.');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" id="modal-remove-btn" class="fim-d-btn fim-d-remove">Remove Target</button>
                    </form>
                <?php else: ?>
                    <div></div>
                <?php endif; ?>
                <button type="button" onclick="closeTargetModal()" class="fim-d-btn fim-d-close">Close</button>
            </div>
        </div>
    </div>

    <script>
        function openStopWatchdogModal() {
            const modal = document.getElementById('stop-watchdog-modal');
            if (modal) modal.classList.add('is-open');
        }

        function closeStopWatchdogModal() {
            const modal = document.getElementById('stop-watchdog-modal');
            if (modal) modal.classList.remove('is-open');
        }

        function openStaffModal(button) {
            const assigned = JSON.parse(button.dataset.staff || '[]').map(Number);
            document.getElementById('staff-form').action = button.dataset.url;
            document.getElementById('staff-target').textContent = button.dataset.name;
            document.querySelectorAll('#staff-form input[type=checkbox]').forEach((box) => {
                box.checked = assigned.includes(Number(box.value));
            });
            document.getElementById('staff-modal').classList.add('is-open');
        }

        function closeStaffModal() {
            const modal = document.getElementById('staff-modal');
            if (modal) modal.classList.remove('is-open');
        }

        function openTargetModal(data) {
            const set = (id, value) => { document.getElementById(id).textContent = value || '-'; };
            const tones = {
                green: 'background:#d1fae5;color:#065f46;border-color:#6ee7b7;',
                yellow: 'background:#fefce8;color:#a16207;border-color:#fde047;',
                orange: 'background:#fff7ed;color:#c2410c;border-color:#fdba74;',
                red: 'background:#dc2626;color:#ffffff;border-color:#dc2626;',
                grey: 'background:#f1f5f9;color:#475569;border-color:#e2e8f0;',
            };
            const statusTone = { MONITORING: 'green', PAUSED: 'yellow', 'INTEGRITY CHANGED': 'red' };
            const importanceTone = { ORDINARY: 'green', MODERATE: 'yellow', IMPORTANT: 'orange', CRITICAL: 'red' };
            const importance = data.importance || 'MODERATE';

            set('modal-title', data.name);
            set('modal-path', data.path);
            set('modal-type', data.type);
            set('modal-status-pill', data.status_label || data.status);
            set('modal-importance', importance);
            set('modal-importance-text', importance.charAt(0) + importance.slice(1).toLowerCase());
            set('modal-verify', data.hash_state);
            if (document.getElementById('modal-staff')) set('modal-staff', data.staff_access);
            set('modal-baseline-hash', data.baseline_hash);
            set('modal-created', data.created_at);
            set('modal-updated', data.updated_at);
            document.getElementById('modal-status-pill').style.cssText = tones[statusTone[data.status_label] || 'grey'];
            document.getElementById('modal-importance').style.cssText = tones[importanceTone[importance] || 'grey'];

            const removeForm = document.getElementById('modal-remove-form');
            const removeBtn = document.getElementById('modal-remove-btn');
            if (removeForm && removeBtn) {
                if (data.delete_url) {
                    removeForm.action = data.delete_url;
                    removeBtn.disabled = false;
                    removeBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                } else {
                    removeForm.action = '#';
                    removeBtn.disabled = true;
                    removeBtn.classList.add('opacity-50', 'cursor-not-allowed');
                }
            }

            document.getElementById('target-detail-modal').classList.add('is-open');
        }

        function closeTargetModal() {
            document.getElementById('target-detail-modal').classList.remove('is-open');
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Refresh by itself until the monitor has finished checking
            if (document.querySelector('[data-busy]')) {
                setTimeout(() => window.location.reload(), 4000);
            }

            const detailModal = document.getElementById('target-detail-modal');
            if (detailModal) {
                detailModal.addEventListener('click', function (e) {
                    if (e.target === detailModal) closeTargetModal();
                });
            }

            const stopModal = document.getElementById('stop-watchdog-modal');
            if (stopModal) {
                stopModal.addEventListener('click', function (e) {
                    if (e.target === stopModal) closeStopWatchdogModal();
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeTargetModal();
                    closeStopWatchdogModal();
                    closeStaffModal();
                }
            });

            const registerForm = document.getElementById('target-register-form');
            const submitBtn = document.getElementById('submit-target-btn');
            const browseBtn = document.getElementById('browse-path-btn');
            const typeSelect = document.getElementById('target_type');
            const pathInput = document.getElementById('target_path');
            const statusEl = document.getElementById('browse-status');
            const feedbackEl = document.getElementById('client-path-feedback');

            const existingPaths = Array.from(document.querySelectorAll('tr[data-target-path]'))
                .map((tr) => (tr.getAttribute('data-target-path') || '').trim().toLowerCase());

            function checkDuplicateClient() {
                if (!feedbackEl || !pathInput) return false;
                const val = (pathInput.value || '').trim().toLowerCase();
                if (val && existingPaths.includes(val)) {
                    feedbackEl.textContent = 'Warning: This target path is already registered in the list below.';
                    feedbackEl.className = 'text-xs font-semibold text-amber-700 mt-1';
                    feedbackEl.classList.remove('hidden');
                    return true;
                }
                feedbackEl.classList.add('hidden');
                return false;
            }

            if (pathInput) {
                pathInput.addEventListener('input', checkDuplicateClient);
            }

            if (registerForm && submitBtn) {
                registerForm.addEventListener('submit', function (e) {
                    if (checkDuplicateClient()) {
                        const ok = confirm('Target path is already registered. Continue anyway?');
                        if (!ok) {
                            e.preventDefault();
                            return;
                        }
                    }
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Registering & Queueing...';
                });
            }

            if (!browseBtn || !typeSelect || !pathInput) return;

            function updateHint() {
                const selectedType = (typeSelect.value || 'file').toLowerCase();
                if (statusEl) {
                    statusEl.textContent = selectedType === 'folder'
                        ? 'Type is Folder: clicking Browse opens the Windows folder selector.'
                        : 'Type is File: clicking Browse opens the Windows file selector.';
                }
            }

            typeSelect.addEventListener('change', updateHint);
            updateHint();

            browseBtn.addEventListener('click', async function () {
                const selectedType = (typeSelect.value || 'file').toLowerCase();
                browseBtn.disabled = true;
                browseBtn.textContent = 'Opening...';
                if (statusEl) {
                    statusEl.textContent = `Opening Windows ${selectedType} picker...`;
                }

                try {
                    const endpoint = selectedType === 'folder'
                        ? `<?php echo e(route('fim.targets.pick-folder')); ?>?_=${Date.now()}`
                        : `<?php echo e(route('fim.targets.pick-file')); ?>?_=${Date.now()}`;

                    const response = await fetch(endpoint, {
                        cache: 'no-store',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}`);
                    }

                    const data = await response.json();
                    if (data.path) {
                        pathInput.value = data.path;
                        pathInput.focus();
                        checkDuplicateClient();
                        if (statusEl) {
                            statusEl.textContent = `Selected (${data.type || selectedType}): ${data.path}`;
                        }
                    } else if (statusEl) {
                        statusEl.textContent = 'Selection cancelled.';
                    }
                } catch (e) {
                    if (statusEl) {
                        statusEl.textContent = 'Picker could not open. You can still type or paste the path manually.';
                    }
                } finally {
                    browseBtn.disabled = false;
                    browseBtn.textContent = 'Browse';
                }
            });

            // Show decisions made elsewhere (for example the Telegram buttons) without a manual refresh
            const rowStatuses = (root) => Array.from(root.querySelectorAll('tr[data-row-status]'))
                .map((tr) => tr.getAttribute('data-target-path') + '=' + tr.getAttribute('data-row-status'))
                .join('|');
            const userIsBusy = () => !!document.querySelector('.is-open, .fim-pick:checked')
                || !!(pathInput && pathInput.value.trim());

            setInterval(async function () {
                if (document.hidden || userIsBusy()) return;
                try {
                    const res = await fetch(window.location.href, {
                        cache: 'no-store',
                        headers: { 'Accept': 'text/html' }
                    });
                    if (!res.ok || res.redirected) return;
                    const latest = new DOMParser().parseFromString(await res.text(), 'text/html');
                    if (rowStatuses(latest) !== rowStatuses(document) && !userIsBusy()) location.reload();
                } catch (_) {}
            }, 5000);

            <?php if($hasWdStartRoute || $hasWdStopRoute): ?>
                const statusUrl = '<?php echo e(route('admin.watchdog.status')); ?>';
                setInterval(async function () {
                    try {
                        const res = await fetch(statusUrl, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        const pidEl = document.getElementById('wd-pid');
                        const startedEl = document.getElementById('wd-started');
                        const hbEl = document.getElementById('wd-heartbeat');
                        const badgeEl = document.getElementById('wd-status-badge');

                        if (pidEl) pidEl.textContent = data.pid ?? '—';
                        if (startedEl) startedEl.textContent = data.started_at ? data.started_at.replace('T', ' ').slice(0, 19) : '—';
                        if (hbEl) hbEl.textContent = data.last_heartbeat_at ? data.last_heartbeat_at.replace('T', ' ').slice(0, 19) : '—';
                        if (badgeEl && data.status) badgeEl.textContent = String(data.status).toUpperCase();
                        // Reload so the Start/Stop button matches the new status
                        if (data.status && String(data.status).toUpperCase() !== <?php echo json_encode($wdStatus, 15, 512) ?>) location.reload();
                    } catch (_) {}
                }, 8000);
            <?php endif; ?>
        });
    </script>
    <?php if($canBulk ?? false): ?>
        
        <div id="fim-bulk-modal" class="fim-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="fim-bulk-title">
            <div class="fim-modal-panel" style="max-width:26rem;">
                <div class="fim-modal-body" style="gap:0.8rem;">
                    <div id="fim-bulk-title" style="font-size:1rem; font-weight:700; color:#0f172a;"></div>
                    <div id="fim-bulk-body" style="display:flex; flex-direction:column; gap:0.8rem; font-size:0.85rem; color:#475569;"></div>
                    <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                        <button type="button" id="fim-bulk-cancel" class="fim-action-btn fim-btn-neutral">Cancel</button>
                        <button type="button" id="fim-bulk-confirm" class="fim-action-btn"></button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const form = document.getElementById('fim-bulk-form');
                const all = document.getElementById('fim-pick-all');
                const items = Array.from(document.querySelectorAll('.fim-pick-item'));
                const count = document.getElementById('fim-bulk-count');
                const buttons = Array.from(form.querySelectorAll('button[data-bulk]'));
                const modal = document.getElementById('fim-bulk-modal');
                const title = document.getElementById('fim-bulk-title');
                const body = document.getElementById('fim-bulk-body');
                const cancel = document.getElementById('fim-bulk-cancel');
                const confirmButton = document.getElementById('fim-bulk-confirm');
                const watchdogRunning = <?php echo e(in_array(strtoupper((string) ($wdStatus ?? '')), ['RUNNING', 'STARTING'], true) ? 'true' : 'false'); ?>;

                // Same rules as MonitoredTargetController::bulk
                const rules = {
                    start: { from: ['PAUSED', 'STOPPED', 'PATH_NOT_FOUND'].concat(watchdogRunning ? [] : ['PENDING_REGISTRATION']), verb: 'Start', done: 'started', css: 'fim-btn-start' },
                    pause: { from: ['MONITORING', 'DRIFT', 'PENDING_REGISTRATION'], verb: 'Pause', done: 'paused', css: 'fim-btn-pause' },
                    stop: { from: ['MONITORING', 'DRIFT', 'PAUSED', 'PENDING_REGISTRATION'], verb: 'Stop', done: 'stopped', css: 'fim-btn-stop' },
                };

                const reason = (status) => {
                    if (['INTEGRITY_CHANGED', 'APPROVE_REQUESTED', 'RESTORE_REQUESTED'].includes(status)) return 'needs Approve or Restore';
                    if (status === 'MONITORING' || status === 'DRIFT') return 'already being monitored';
                    if (status === 'PENDING_REGISTRATION') return 'already starting';
                    if (status === 'PAUSED') return 'already paused';
                    if (status === 'STOPPED') return 'already stopped';
                    return 'cannot be changed now';
                };

                const picked = () => items.filter((box) => box.checked);

                const line = (text, strong) => {
                    const element = document.createElement('div');
                    element.textContent = text;
                    if (strong) element.style.fontWeight = '700';
                    return element;
                };

                const group = (heading, boxes) => {
                    const element = document.createElement('div');
                    element.appendChild(line(heading + ' (' + boxes.length + ')', true));
                    element.appendChild(line(boxes.map((box) => box.dataset.name).join(', ')));
                    return element;
                };

                const close = () => modal.classList.remove('is-open');

                const open = (action) => {
                    const rule = rules[action];
                    const ready = picked().filter((box) => rule.from.includes(box.dataset.status));
                    const skipped = {};
                    picked().filter((box) => !rule.from.includes(box.dataset.status)).forEach((box) => {
                        const why = reason(box.dataset.status);
                        (skipped[why] = skipped[why] || []).push(box);
                    });
                    const reasons = Object.keys(skipped);

                    body.textContent = '';
                    if (ready.length) {
                        title.textContent = rule.verb + ' monitoring';
                        body.appendChild(group('Will be ' + rule.done, ready));
                        reasons.forEach((why) => body.appendChild(group('Skipped, ' + why, skipped[why])));
                    } else {
                        title.textContent = reasons.length === 1 ? reasons[0].charAt(0).toUpperCase() + reasons[0].slice(1) : 'Nothing to ' + action;
                        reasons.forEach((why) => body.appendChild(group(why.charAt(0).toUpperCase() + why.slice(1), skipped[why])));
                        body.appendChild(line('Nothing to ' + action + '.'));
                    }

                    cancel.style.display = ready.length ? '' : 'none';
                    confirmButton.className = 'fim-action-btn ' + (ready.length ? rule.css : 'fim-btn-neutral');
                    confirmButton.textContent = ready.length ? rule.verb + ' ' + ready.length + ' item(s)' : 'OK';
                    confirmButton.onclick = () => {
                        if (!ready.length) return close();
                        confirmButton.disabled = true;
                        document.getElementById('fim-bulk-action').value = action;
                        form.submit();
                    };
                    confirmButton.disabled = false;
                    modal.classList.add('is-open');
                    confirmButton.focus();
                };

                const update = () => {
                    const n = picked().length;
                    count.textContent = n ? n + ' selected' : 'Tick items to control them together';
                    buttons.forEach((button) => { button.disabled = n === 0; });
                    all.checked = n > 0 && n === items.length;
                    all.indeterminate = n > 0 && n < items.length;
                };

                all.addEventListener('change', () => {
                    items.forEach((box) => { box.checked = all.checked; });
                    update();
                });
                items.forEach((box) => box.addEventListener('change', update));
                buttons.forEach((button) => button.addEventListener('click', () => open(button.dataset.bulk)));
                cancel.addEventListener('click', close);
                modal.addEventListener('click', (event) => { if (event.target === modal) close(); });
                document.addEventListener('keydown', (event) => { if (event.key === 'Escape') close(); });
                update();
            })();
        </script>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/fim/targets.blade.php ENDPATH**/ ?>