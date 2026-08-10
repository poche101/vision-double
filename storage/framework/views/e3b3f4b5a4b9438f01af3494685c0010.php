<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <div class="flex-between mb-4">
        <div>
            <h2 style="font-size:1.3rem;font-weight:800;color:var(--primary)"><?php echo e($church->name); ?></h2>
            <p class="text-muted text-sm"><?php echo e(optional($church->group)->name); ?></p>
        </div>
        <a class="btn btn-primary btn-sm" href="<?php echo e(route('first-timers.create')); ?>"><?php echo App\Support\Icons::render('plus'); ?> Register First Timer</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card blue"><div class="stat-label">Total First Timers</div><div class="stat-value"><?php echo e($church->first_timers_count); ?></div></div>
        <div class="stat-card green"><div class="stat-label">Retained</div><div class="stat-value"><?php echo e($church->retained_count); ?></div></div>
        <div class="stat-card gold">
            <div class="stat-label">Retention Rate</div>
            <div class="stat-value"><?php echo e($church->completion_rate); ?>%</div>
            <div class="stat-sub <?php echo e($church->completion_rate >= 70 ? 'stat-trend up' : 'stat-trend down'); ?>"><?php echo e($church->completion_rate >= 70 ? '✓ On Target' : '⚠ Below Target'); ?></div>
        </div>
        <div class="stat-card purple"><div class="stat-label">Current Week</div><div class="stat-value">Week <?php echo e($church->current_week); ?></div></div>
        <div class="stat-card teal"><div class="stat-label">Foundation Enrolled</div><div class="stat-value"><?php echo e(round($church->first_timers_count * .78)); ?></div></div>
        <div class="stat-card red"><div class="stat-label">Need Follow-Up</div><div class="stat-value"><?php echo e($needFollowUp); ?></div><div class="stat-sub">Missed last service</div></div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header">
        <span class="card-title">📅 6-Week Journey Overview</span>
        <a class="btn btn-sm btn-outline" href="<?php echo e(route('six-week.index')); ?>">Monitor Tracking</a>
    </div>
    <div class="card-body">
        <div class="week-steps">
            <?php for($w = 1; $w <= 6; $w++): ?>
                <div class="week-step">
                    <div class="step-circle <?php echo e($w < $church->current_week ? 'done' : ($w == $church->current_week ? 'active' : 'pending')); ?>"><?php echo e($w < $church->current_week ? '✓' : $w); ?></div>
                    <div class="step-label <?php echo e($w < $church->current_week ? 'done' : ($w == $church->current_week ? 'active' : '')); ?>">Week <?php echo e($w); ?></div>
                </div>
            <?php endfor; ?>
        </div>
        <p class="text-sm text-muted">Currently on Week <?php echo e($church->current_week); ?>. <?php echo e(6 - $church->current_week); ?> weeks remaining.</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">👥 My First Timers</span>
        <a class="btn btn-sm btn-outline" href="<?php echo e(route('first-timers.index')); ?>">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Phone</th><th>Week</th><th>Score</th><th>Cell</th><th>Status</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $myFirstTimers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($f->name); ?></strong></td>
                    <td><?php echo e($f->phone); ?></td>
                    <td>Week <?php echo e($f->week); ?></td>
                    <td><div class="retention-score <?php echo e($f->score >= 70 ? 'high' : ($f->score >= 50 ? 'mid' : 'low')); ?>" style="width:36px;height:36px;font-size:.8rem"><?php echo e($f->score); ?></div></td>
                    <td><?php echo e($f->cell ?: ''); ?><?php if (! ($f->cell)): ?><span class="badge badge-warning">Unassigned</span><?php endif; ?></td>
                    <td><span class="badge <?php echo e($f->week >= 6 ? 'badge-success' : ($f->score < 50 ? 'badge-danger' : 'badge-warning')); ?>"><?php echo e($f->statusBadge()); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-muted text-center">No first timers registered yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/dashboard/church.blade.php ENDPATH**/ ?>