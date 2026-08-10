<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <div class="flex-between mb-4">
        <div>
            <h2 style="font-size:1.3rem;font-weight:800;color:var(--primary)">Welcome back, <?php echo e(auth()->user()->name); ?></h2>
            <p class="text-muted text-sm">Week ending <?php echo e(now()->format('l, F j')); ?></p>
        </div>
        <div class="flex gap-2">
            <a class="btn btn-outline btn-sm" href="<?php echo e(route('reports.index')); ?>"><?php echo App\Support\Icons::render('download'); ?> Export Report</a>
            <a class="btn btn-primary btn-sm" href="<?php echo e(route('churches.index')); ?>"><?php echo App\Support\Icons::render('eye'); ?> View All Churches</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-label">Total First Timers</div>
            <div class="stat-value"><?php echo e($totalFt); ?></div>
        </div>
        <div class="stat-card green">
            <div class="stat-label">Retained (Week 6)</div>
            <div class="stat-value"><?php echo e($totalRetained); ?></div>
        </div>
        <div class="stat-card gold">
            <div class="stat-label">Global Retention Rate</div>
            <div class="stat-value"><?php echo e($avgRetention); ?>%</div>
            <div class="stat-sub">Target: 70%</div>
            <div class="stat-trend <?php echo e($avgRetention >= 70 ? 'up' : 'down'); ?>"><?php echo e($avgRetention >= 70 ? '✓ On Target' : '↓ Below Target'); ?></div>
        </div>
        <div class="stat-card purple">
            <div class="stat-label">Churches Above 70%</div>
            <div class="stat-value"><?php echo e($above70); ?> / <?php echo e($churches->count()); ?></div>
            <div class="stat-sub">Meeting success definition</div>
        </div>
        <div class="stat-card teal">
            <div class="stat-label">Foundation Enrolled</div>
            <div class="stat-value"><?php echo e(\App\Models\FirstTimer::where('foundation_enrolled', true)->count()); ?></div>
        </div>
        <div class="stat-card red">
            <div class="stat-label">Total Churches</div>
            <div class="stat-value"><?php echo e($churches->count()); ?></div>
            <div class="stat-sub">Across all groups</div>
        </div>
    </div>
</div>

<div class="grid-2 mb-6" style="gap:20px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">📊 Weekly Retention Progress (All Churches)</span>
            <span class="badge badge-blue">Live</span>
        </div>
        <div class="card-body">
            <div style="display:flex;gap:6px;align-items:flex-end;height:180px;padding:0 8px">
                <?php $__currentLoopData = $churches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px">
                        <div style="font-size:.65rem;font-weight:700;color:var(--primary)"><?php echo e($c->completion_rate); ?>%</div>
                        <div style="width:100%;border-radius:6px 6px 0 0;height:<?php echo e(round($c->completion_rate * 1.5)); ?>px;background:<?php echo e($c->completion_rate >= 70 ? 'linear-gradient(180deg,#22c55e,#16a34a)' : ($c->completion_rate >= 60 ? 'linear-gradient(180deg,#f5c060,#e8a020)' : 'linear-gradient(180deg,#ef4444,#dc2626)')); ?>;position:relative;overflow:hidden">
                            <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(255,255,255,.3),transparent)"></div>
                        </div>
                        <div style="font-size:.58rem;color:var(--muted);text-align:center;line-height:1.2"><?php echo e(str_replace(' Church', '', $c->name)); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="flex gap-3 mt-4" style="justify-content:center;flex-wrap:wrap">
                <span style="font-size:.72rem;display:flex;align-items:center;gap:4px"><span style="width:10px;height:10px;border-radius:2px;background:#16a34a;display:inline-block"></span> ≥70% (Success)</span>
                <span style="font-size:.72rem;display:flex;align-items:center;gap:4px"><span style="width:10px;height:10px;border-radius:2px;background:#e8a020;display:inline-block"></span> 60–69%</span>
                <span style="font-size:.72rem;display:flex;align-items:center;gap:4px"><span style="width:10px;height:10px;border-radius:2px;background:#dc2626;display:inline-block"></span> &lt;60%</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">🔔 Recent Alerts</span></div>
        <div class="card-body" style="padding:0">
            <?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px">
                    <span style="font-size:1rem"><?php echo e($a['type'] === 'warning' ? '⚠️' : ($a['type'] === 'danger' ? '🔴' : ($a['type'] === 'success' ? '✅' : 'ℹ️'))); ?></span>
                    <span style="font-size:.82rem"><?php echo e($a['text']); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header">
        <span class="card-title">🏛️ Church Performance Overview</span>
        <a class="btn btn-outline btn-sm" href="<?php echo e(route('churches.index')); ?>">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Church</th><th>First Timers</th><th>Retained</th><th>Current Week</th><th>Retention Rate</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $churches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong><?php echo e($c->name); ?></strong><br><span class="text-muted text-sm"><?php echo e(optional($c->group)->name); ?></span></td>
                    <td><?php echo e($c->first_timers_count); ?></td>
                    <td><?php echo e($c->retained_count); ?></td>
                    <td>
                        <div class="week-progress">
                            <?php for($w = 1; $w <= 6; $w++): ?>
                                <div class="week-dot <?php echo e($w < $c->current_week ? 'done' : ($w == $c->current_week ? 'current' : 'pending')); ?>"><?php echo e($w); ?></div>
                            <?php endfor; ?>
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div class="progress-bar-wrap" style="flex:1;width:80px">
                                <div class="progress-bar <?php echo e($c->completion_rate >= 70 ? 'green' : 'gold'); ?>" style="width:<?php echo e($c->completion_rate); ?>%"></div>
                            </div>
                            <strong style="font-size:.82rem"><?php echo e($c->completion_rate); ?>%</strong>
                        </div>
                    </td>
                    <td>
                        <span class="badge <?php echo e($c->completion_rate >= 70 ? 'badge-success' : ($c->completion_rate >= 60 ? 'badge-warning' : 'badge-danger')); ?>">
                            <?php echo e($c->completion_rate >= 70 ? '✓ On Track' : ($c->completion_rate >= 60 ? '⚠ Watch' : '✗ At Risk')); ?>

                        </span>
                    </td>
                    <td><a class="btn btn-sm btn-outline" href="<?php echo e(route('inbox.show', $c)); ?>">Message</a></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">📨 Recent Messages</span>
        <a class="btn btn-sm btn-primary" href="<?php echo e(route('inbox.index')); ?>">Open Inbox</a>
    </div>
    <div class="card-body" style="padding:0">
        <?php $__empty_1 = true; $__currentLoopData = $threads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('inbox.show', $t->church)); ?>" style="display:block;color:inherit;text-decoration:none;padding:12px 16px;border-bottom:1px solid var(--border)">
                <div class="flex-between">
                    <strong style="font-size:.84rem"><?php echo e(optional($t->church)->name); ?></strong>
                    <span class="text-sm text-muted"><?php echo e(optional($t->messages->first())->created_at?->diffForHumans()); ?></span>
                </div>
                <p style="font-size:.78rem;color:var(--muted);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?php echo e(optional($t->messages->first())->body); ?></p>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding:16px;color:var(--muted);font-size:.84rem">No messages yet.</div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/dashboard/superadmin.blade.php ENDPATH**/ ?>