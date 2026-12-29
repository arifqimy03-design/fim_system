<?php $dv = app(\App\Services\AuditHealth::class)->status(); ?>

<div class="fim-targets-card" style="border-left: 4px solid <?php echo e($dv['on'] && $dv['healthy'] ? '#16a34a' : ($dv['on'] ? '#dc2626' : '#94a3b8')); ?>;">
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.85rem;">
        <div>
            <div style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
                <span class="fim-targets-kpi-label" style="color:#0f172a;">Dual Identity Verification</span>
                <span style="display:inline-block; padding:0.12rem 0.65rem; border-radius:999px; font-size:0.72rem; font-weight:700; border:1px solid <?php echo e($dv['on'] ? '#a7f3d0; background:#ecfdf5; color:#047857;' : '#e2e8f0; background:#f1f5f9; color:#475569;'); ?>">
                    <?php echo e($dv['on'] ? 'ON' : 'OFF (legacy mode)'); ?>

                </span>
                <span style="display:inline-block; padding:0.12rem 0.65rem; border-radius:999px; font-size:0.72rem; font-weight:700; border:1px solid <?php echo e($dv['healthy'] ? '#a7f3d0; background:#ecfdf5; color:#047857;' : '#fecdd3; background:#fff1f2; color:#be123c;'); ?>">
                    Audit Health: <?php echo e($dv['healthy'] ? 'Healthy' : 'Not healthy'); ?>

                </span>
            </div>
            <div class="text-xs text-slate-600 mt-1.5">
                <?php if(!$dv['healthy']): ?>
                    <span style="color:#be123c; font-weight:600;"><?php echo e($dv['problem']); ?></span>
                <?php elseif($dv['on']): ?>
                    Windows account and dashboard login must match before a change is accepted.
                <?php else: ?>
                    Changes are judged by the last dashboard login only.
                <?php endif; ?>
            </div>
            <?php if(session('dv_error')): ?>
                <div style="color:#be123c; font-size:0.75rem; font-weight:600; margin-top:0.35rem;"><?php echo e(session('dv_error')); ?></div>
            <?php endif; ?>
        </div>

        <form method="POST" action="<?php echo e(route('admin.dual.update')); ?>"
              onsubmit="return confirm('<?php echo e($dv['on'] ? 'Switch OFF dual verification? The system will use legacy mode.' : 'Switch ON dual verification?'); ?>');">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="mode" value="<?php echo e($dv['on'] ? 'off' : 'on'); ?>">
            <button type="submit" class="fim-action-btn <?php echo e($dv['on'] ? 'fim-btn-stop' : 'fim-btn-start'); ?>" style="padding:0.5rem 0.95rem; font-size:0.8rem;">
                <?php echo e($dv['on'] ? 'Switch Off' : 'Switch On'); ?>

            </button>
        </form>
    </div>
</div><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/fim/partials/dual-verification.blade.php ENDPATH**/ ?>