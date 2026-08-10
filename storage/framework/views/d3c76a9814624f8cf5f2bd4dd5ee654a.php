<?php $__env->startSection('title', 'Log Visit'); ?>
<?php $__env->startSection('content'); ?>

<a href="<?php echo e(route('follow-up.index')); ?>" class="text-sm text-muted" style="display:inline-block;margin-bottom:16px">← Back to my first timers</a>

<div class="grid-2" style="gap:20px;align-items:start">
    <div class="card">
        <div class="card-header"><span class="card-title">👤 <?php echo e($firstTimer->name); ?></span></div>
        <div class="card-body">
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">Phone</div>
                <div style="font-weight:700"><?php echo e($firstTimer->phone); ?></div>
            </div>
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">Church</div>
                <div style="font-weight:700"><?php echo e(optional($firstTimer->church)->name); ?></div>
            </div>
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">6-Week Progress</div>
                <div class="week-progress">
                    <?php for($w=1;$w<=6;$w++): ?>
                        <div class="week-dot <?php echo e($w < $firstTimer->week ? 'done' : ($w == $firstTimer->week ? 'current' : 'pending')); ?>"><?php echo e($w); ?></div>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">Retention Score</div>
                <div class="retention-score <?php echo e($firstTimer->score >= 70 ? 'high' : ($firstTimer->score >= 50 ? 'mid' : 'low')); ?>" style="width:52px;height:52px"><?php echo e($firstTimer->score); ?></div>
            </div>
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">24-Hour Contact</div>
                <?php echo $firstTimer->visit_done ? '<span class="badge badge-success">Completed</span>' : '<span class="badge badge-danger">Pending</span>'; ?>

            </div>
            <?php if($firstTimer->prayer_request): ?>
                <div class="mb-4">
                    <div class="text-sm text-muted mb-1">Prayer Request</div>
                    <div style="font-size:.84rem;background:#f8fafc;padding:10px;border-radius:8px"><?php echo e($firstTimer->prayer_request); ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">📞 Log a Follow-Up Visit</span></div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('follow-up.visit', $firstTimer)); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label class="form-label">Contact Method</label>
                    <select class="form-control form-select" name="method" required>
                        <?php $__currentLoopData = \App\Models\FollowUpVisit::METHODS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($val); ?>"><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Date</label><input class="form-control" type="date" name="visited_at" value="<?php echo e(now()->toDateString()); ?>" required></div>
                <div class="form-check"><input type="checkbox" id="reached" name="reached" value="1" checked><label for="reached">Successfully reached them</label></div>
                <div class="form-group mt-4"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="4" placeholder="How did the conversation go? Any prayer points or concerns?"></textarea></div>
                <button type="submit" class="btn btn-primary"><?php echo App\Support\Icons::render('save'); ?> Save Visit Log</button>
            </form>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header"><span class="card-title">🕓 Visit History</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Method</th><th>Reached</th><th>Notes</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $visits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($v->visited_at->format('M j, Y')); ?></td>
                    <td><?php echo e(\App\Models\FollowUpVisit::METHODS[$v->method] ?? $v->method); ?></td>
                    <td><?php echo $v->reached ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-danger">No</span>'; ?></td>
                    <td class="text-sm"><?php echo e($v->notes ?: '—'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center text-muted">No visits logged yet for this first timer.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/follow-up/show.blade.php ENDPATH**/ ?>