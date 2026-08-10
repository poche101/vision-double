<?php $__env->startSection('title', 'My First Timers'); ?>
<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <div class="flex-between mb-4">
        <div>
            <h2 style="font-size:1.3rem;font-weight:800;color:var(--primary)">Welcome back, <?php echo e($officer->name); ?></h2>
            <p class="text-muted text-sm"><?php echo e(optional($officer->church)->name); ?> · Follow-Up Officer</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card blue"><div class="stat-label">Assigned First Timers</div><div class="stat-value"><?php echo e($stats['total']); ?></div></div>
        <div class="stat-card red"><div class="stat-label">Pending Contact</div><div class="stat-value"><?php echo e($stats['pending']); ?></div><div class="stat-sub">Needs a visit or call</div></div>
        <div class="stat-card gold"><div class="stat-label">At Risk (Score &lt; 50)</div><div class="stat-value"><?php echo e($stats['atRisk']); ?></div></div>
        <div class="stat-card green"><div class="stat-label">Completed Journey</div><div class="stat-value"><?php echo e($stats['completed']); ?></div><div class="stat-sub">Reached Week 6</div></div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header"><span class="card-title">👥 My Assigned First Timers</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Phone</th><th>Week</th><th>Score</th><th>24h Contact</th><th>Cell</th><th>Action</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $firstTimers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($f->name); ?></strong></td>
                    <td><?php echo e($f->phone); ?></td>
                    <td>
                        <div class="week-progress">
                            <?php for($w=1;$w<=6;$w++): ?>
                                <div class="week-dot <?php echo e($w < $f->week ? 'done' : ($w == $f->week ? 'current' : 'pending')); ?>"><?php echo e($w); ?></div>
                            <?php endfor; ?>
                        </div>
                    </td>
                    <td><div class="retention-score <?php echo e($f->score >= 70 ? 'high' : ($f->score >= 50 ? 'mid' : 'low')); ?>" style="width:34px;height:34px;font-size:.75rem"><?php echo e($f->score); ?></div></td>
                    <td><?php echo $f->visit_done ? '<span class="badge badge-success">Done</span>' : '<span class="badge badge-danger">Pending</span>'; ?></td>
                    <td><?php echo e($f->cell ?: '—'); ?></td>
                    <td><a class="btn btn-sm btn-primary" href="<?php echo e(route('follow-up.show', $f)); ?>"><?php echo App\Support\Icons::render('phone'); ?> Log Visit</a></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted">No first timers assigned to you yet. Your church admin can assign first timers to you from the Register or Follow-Up Officers page.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🕓 Recent Visit Logs</span></div>
    <div class="card-body" style="padding:0">
        <?php $__empty_1 = true; $__currentLoopData = $recentVisits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
                <div>
                    <div style="font-size:.84rem;font-weight:700"><?php echo e(optional($v->firstTimer)->name); ?></div>
                    <div style="font-size:.72rem;color:var(--muted)"><?php echo e(\App\Models\FollowUpVisit::METHODS[$v->method] ?? $v->method); ?> · <?php echo e($v->visited_at->format('M j, Y')); ?> · <?php echo e($v->reached ? 'Reached' : 'Not reached'); ?></div>
                </div>
                <a class="btn btn-sm btn-outline" href="<?php echo e(route('follow-up.show', $v->firstTimer)); ?>">View</a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding:16px;color:var(--muted);font-size:.84rem">No visits logged yet.</div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/follow-up/index.blade.php ENDPATH**/ ?>