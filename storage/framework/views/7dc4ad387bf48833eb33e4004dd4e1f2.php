
<?php $__env->startSection('content'); ?>
<div class="auth-card">
    <h1><?php echo e(\App\Models\Setting::agencyName()); ?></h1>
    <p class="lead-in">Office sign in for staff in <?php echo e(\App\Models\Setting::value('city', 'Mohali')); ?>.</p>
    <?php if(session('status')): ?>
        <div class="alert alert-<?php echo e(session('status_type', 'success')); ?>"><?php echo e(session('status')); ?></div>
    <?php endif; ?>
    <form method="post" action="<?php echo e(route('login.store')); ?>" class="stack">
        <?php echo csrf_field(); ?>
        <label>Email <input class="form-control" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus></label>
        <label>Password <input class="form-control" type="password" name="password" required></label>
        <button class="btn btn-primary" type="submit">Sign in</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ajitgarh-laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>