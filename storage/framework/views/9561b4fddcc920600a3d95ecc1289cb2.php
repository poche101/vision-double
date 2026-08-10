<?php $isSuperAdmin = auth()->user()->isSuperAdmin(); ?>
<div class="chat-header">
    <div class="chat-avatar"><?php echo e(strtoupper(substr(optional($active->church)->name, 0, 1))); ?></div>
    <div>
        <div style="font-weight:700"><?php echo e(optional($active->church)->name); ?></div>
        <div style="font-size:.72rem;color:var(--muted)"><?php echo e($isSuperAdmin ? 'Super Admin → Church' : 'Church → Super Admin'); ?></div>
    </div>
</div>
<div class="chat-messages">
    <?php $__empty_1 = true; $__currentLoopData = $active->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="msg <?php echo e($msg->sender === ($isSuperAdmin ? 'superadmin' : 'church') ? 'sent' : 'recv'); ?>">
            <div class="msg-bubble"><?php echo e($msg->body); ?></div>
            <div class="msg-time"><?php echo e($msg->created_at->format('g:i A · M j')); ?></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div style="color:var(--muted);font-size:.84rem;text-align:center;margin-top:20px">No messages yet. Start the conversation below.</div>
    <?php endif; ?>
</div>
<form class="chat-input-area" method="POST" action="<?php echo e(route('inbox.send', $active->church)); ?>">
    <?php echo csrf_field(); ?>
    <input class="chat-input" name="body" type="text" placeholder="Type a message..." required autocomplete="off">
    <button type="submit" class="chat-send-btn">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
    </button>
</form>
<?php /**PATH C:\Users\kings\vision-double\resources\views/inbox/partials/thread.blade.php ENDPATH**/ ?>