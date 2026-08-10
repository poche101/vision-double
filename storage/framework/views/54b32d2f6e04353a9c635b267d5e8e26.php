<?php $__env->startSection('title', 'Follow-Up Officers'); ?>
<?php $__env->startSection('content'); ?>

<div class="flex-between mb-5" style="flex-wrap:wrap;gap:12px">
    <p class="text-muted text-sm"><?php echo e($officers->count()); ?> follow-up officer(s). Each officer gets their own login to track visitations for assigned first timers.</p>
    <button class="btn btn-primary" onclick="openModal('modal-add-officer')"><?php echo App\Support\Icons::render('plus'); ?> Add Officer</button>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🤝 Follow-Up Officers</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Phone</th><?php if(auth()->user()->isSuperAdmin()): ?><th>Church</th><?php endif; ?><th>Login Email</th><th>Assigned First Timers</th><th>Pending Contact</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $officers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($o->name); ?></strong></td>
                    <td><?php echo e($o->phone ?: '—'); ?></td>
                    <?php if(auth()->user()->isSuperAdmin()): ?><td><?php echo e(optional($o->church)->name); ?></td><?php endif; ?>
                    <td><?php echo e(optional($o->user)->email ?: '—'); ?></td>
                    <td><span class="badge badge-blue"><?php echo e($o->firstTimers->count()); ?></span></td>
                    <td><span class="badge <?php echo e($o->firstTimers->where('visit_done', false)->count() > 0 ? 'badge-warning' : 'badge-success'); ?>"><?php echo e($o->firstTimers->where('visit_done', false)->count()); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-muted">No follow-up officers added yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="modal-add-officer">
    <div class="modal">
        <form method="POST" action="<?php echo e(route('officers.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <span class="modal-title">🤝 Add Follow-Up Officer</span>
                <button type="button" class="modal-close" onclick="closeModal('modal-add-officer')">✕</button>
            </div>
            <div class="modal-body">
                <p class="text-sm text-muted mb-4">This creates a login account so the officer can sign in and track their own assigned first timers.</p>

                <?php if(auth()->user()->isSuperAdmin()): ?>
                    <div class="form-group"><label class="form-label">Church</label>
                        <select class="form-control form-select" name="church_id" required>
                            <?php $__currentLoopData = $churches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="church_id" value="<?php echo e(auth()->user()->church_id); ?>">
                <?php endif; ?>

                <div class="form-group"><label class="form-label">Full Name</label><input class="form-control" name="name" placeholder="e.g. Bro. Chidi Okonkwo" required></div>
                <div class="form-group"><label class="form-label">Phone</label><input class="form-control" name="phone" placeholder="08XXXXXXXXX"></div>
                <div class="form-group"><label class="form-label">Login Email</label><input class="form-control" type="email" name="email" placeholder="officer@visiondouble.app" required></div>
                <?php if (isset($component)) { $__componentOriginalb37ff04c7d1d761340845e7d275eabcc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb37ff04c7d1d761340845e7d275eabcc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.password-input','data' => ['name' => 'password','id' => 'new-officer-password','label' => 'Login Password','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('password-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password','id' => 'new-officer-password','label' => 'Login Password','required' => true]); ?>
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
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-officer')">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Officer Login</button>
            </div>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/officers/index.blade.php ENDPATH**/ ?>