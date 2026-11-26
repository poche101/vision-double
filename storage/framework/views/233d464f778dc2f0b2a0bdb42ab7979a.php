<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — Discipleship Management System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="login-page">
    <div class="login-left">
        <div style="text-align:center;max-width:420px">
            <div style="font-size:3.5rem;margin-bottom:20px">
                <img src="/images/lz5.png" alt="logo" style="width:125px;">
            </div>
            <h1 style="font-size:2.6rem;font-weight:900;line-height:1.1;margin-bottom:16px;color:white">Discipleship Management System</h1>
            <p style="font-size:1.05rem;opacity:.8;line-height:1.7;margin-bottom:36px;color:white">The AI-powered church growth and assimilation platform — helping churches retain first-timers through a structured six-week discipleship journey.</p>
        </div>
    </div>
    <div class="login-right">
        <div class="login-form-wrap">
            <div style="font-size:1.6rem;margin-bottom:10px">
                 <img src="/images/lz5.png" alt="logo" style="width:95px;">
            </div>
            <h2>Sign In</h2>
            <p>Access Your Discipleship Management System account</p>

            <form method="POST" action="<?php echo e(route('login.attempt')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-control" id="email" name="email" type="email" value="<?php echo e(old('email', 'admin@visiondouble.org')); ?>" required autofocus>
                </div>

                <?php if (isset($component)) { $__componentOriginalb37ff04c7d1d761340845e7d275eabcc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb37ff04c7d1d761340845e7d275eabcc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.password-input','data' => ['name' => 'password','id' => 'password','label' => 'Password','value' => 'VD@SuperAdmin2025!','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('password-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'password','id' => 'password','label' => 'Password','value' => 'VD@SuperAdmin2025!','required' => true]); ?>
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

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
                <?php endif; ?>

                <button type="submit" class="btn btn-primary w-full" style="padding:12px;font-size:.95rem;margin-bottom:16px;justify-content:center">Sign In</button>
            </form>

            
        </div>
    </div>
</div>
<script>
function togglePasswordVisibility(fieldId, btn) {
    const input = document.getElementById(fieldId);
    if (!input) return;
    const revealed = input.type === 'text';
    input.type = revealed ? 'password' : 'text';
    btn.classList.toggle('revealed', !revealed);
    btn.setAttribute('aria-label', revealed ? 'Show password' : 'Hide password');
}
</script>
</body>
</html>
<?php /**PATH C:\Users\kings\vision-double\resources\views/auth/login.blade.php ENDPATH**/ ?>