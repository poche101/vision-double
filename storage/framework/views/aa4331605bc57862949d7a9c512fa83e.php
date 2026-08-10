<?php $__env->startSection('title', 'Inbox'); ?>
<?php $__env->startSection('content'); ?>

<div class="card" style="height:calc(100vh - 140px)">
    <div class="chat-layout" style="height:100%">
        <div class="chat-list">
            <div style="padding:12px 16px;border-bottom:1px solid var(--border);">
                <input type="text" class="form-control" placeholder="Search messages..." style="font-size:.8rem" onkeyup="filterChatList(this.value)">
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $threads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('inbox.show', $t->church)); ?>" class="chat-item <?php echo e($active && $active->church_id == $t->church_id ? 'active' : ''); ?>" data-name="<?php echo e(strtolower(optional($t->church)->name)); ?>">
                    <div class="chat-avatar"><?php echo e(strtoupper(substr(optional($t->church)->name, 0, 1))); ?></div>
                    <div class="chat-info">
                        <div class="flex-between">
                            <span class="chat-name"><?php echo e(optional($t->church)->name); ?></span>
                            <span class="chat-time"><?php echo e(optional($t->messages->first())->created_at?->format('g:i A')); ?></span>
                        </div>
                        <div class="chat-preview"><?php echo e(optional($t->messages->first())->body); ?></div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div style="padding:16px;color:var(--muted);font-size:.84rem">No conversations yet.</div>
            <?php endif; ?>
        </div>
        <div class="chat-window" id="chat-window">
            <?php if($active): ?>
                <?php echo $__env->make('inbox.partials.thread', ['active' => $active], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php else: ?>
                <div style="display:flex;align-items:center;justify-content:center;height:100%;color:var(--muted)">Select a conversation</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function filterChatList(val) {
    val = val.toLowerCase();
    document.querySelectorAll('.chat-item').forEach(el => {
        el.style.display = el.dataset.name.includes(val) ? '' : 'none';
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\resources\views/inbox/index.blade.php ENDPATH**/ ?>