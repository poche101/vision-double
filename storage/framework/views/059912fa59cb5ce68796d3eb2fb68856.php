<?php $__env->startSection('title', 'Churches'); ?>
<?php $__env->startSection('content'); ?>

<div class="flex-between mb-5" style="flex-wrap:wrap;gap:12px">
    <p class="text-muted text-sm"><?php echo e($churches->count()); ?> churches across <?php echo e($groups->count()); ?> groups</p>
    <button class="btn btn-primary" onclick="openModal('modal-add-church')"><?php echo App\Support\Icons::render('plus'); ?> Add Church</button>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🏛️ Churches (<?php echo e($churches->count()); ?>)</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Church</th><th>Group</th><th>First Timers</th><th>Retained</th><th>Week Progress</th><th>Completion Rate</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $churches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong><?php echo e($c->name); ?></strong></td>
                    <td><?php echo e(optional($c->group)->name); ?></td>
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
                            <div class="progress-bar-wrap" style="width:70px"><div class="progress-bar <?php echo e($c->completion_rate >= 70 ? 'green' : ''); ?>" style="width:<?php echo e($c->completion_rate); ?>%"></div></div>
                            <strong><?php echo e($c->completion_rate); ?>%</strong>
                        </div>
                    </td>
                    <td><span class="badge <?php echo e($c->completion_rate >= 70 ? 'badge-success' : ($c->completion_rate >= 60 ? 'badge-warning' : 'badge-danger')); ?>"><?php echo e($c->completion_rate >= 70 ? '✓ Success' : ($c->completion_rate >= 60 ? 'Watch' : 'At Risk')); ?></span></td>
                    <td>
                        <div class="flex gap-1">
                            <a class="btn btn-sm btn-outline" href="<?php echo e(route('inbox.show', $c)); ?>">Message</a>
                            <a class="btn btn-sm btn-primary" href="<?php echo e(route('analytics.index')); ?>">View</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="modal-add-church">
    <div class="modal">
        <form method="POST" action="<?php echo e(route('churches.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <span class="modal-title">Add New Church</span>
                <button type="button" class="modal-close" onclick="closeModal('modal-add-church')">✕</button>
            </div>
            <div class="modal-body">
                <div class="form-group"><label class="form-label">Church Name</label><input class="form-control" name="name" placeholder="e.g. Ajah Church" required></div>
                <div class="form-group">
                    <label class="form-label">Group</label>
                    <select class="form-control form-select" name="group_id" required>
                        <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($g->id); ?>"><?php echo e($g->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Admin Email</label><input class="form-control" type="email" name="admin_email" placeholder="admin@church.org" required></div>
                <?php if (isset($component)) { $__componentOriginalb37ff04c7d1d761340845e7d275eabcc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb37ff04c7d1d761340845e7d275eabcc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.password-input','data' => ['name' => 'admin_password','id' => 'new-church-password','label' => 'Admin Password','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('password-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'admin_password','id' => 'new-church-password','label' => 'Admin Password','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb37ff04c7d1d761340845e7d275eabcc)): ?>
<?php $attributes = $__attributesOriginalb37ff04c7d1d761340845e7d275eabcc; ?>
<?php unset($__attributesOriginalb37ff04c7d1d761340845e7d275eabcc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb37ff04c7d1d761340845e7d275eabcc)): ?>
<?php $component = $__componentOriginalb37ff04c7d1d761340845e7d275eabcc; ?>
<?php unset($__componentOriginalb37ff04c7d1d761340845e7d275eabcc); ?>
<?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-church')">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Church</button>
            </div>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\resources\views/churches/index.blade.php ENDPATH**/ ?>