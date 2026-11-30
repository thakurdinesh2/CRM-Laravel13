<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo e($title ?? 'Office'); ?> · <?php echo e(\App\Models\Setting::agencyName()); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
</head>
<body>
<a class="skip" href="#content">Skip to content</a>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <p class="brand-name"><?php echo e(\App\Models\Setting::agencyName()); ?></p>
            <?php if(\App\Models\Setting::value('city') !== ''): ?>
                <p class="brand-meta"><?php echo e(\App\Models\Setting::value('city')); ?></p>
            <?php endif; ?>
            <?php if(\App\Models\Setting::value('phone') !== ''): ?>
                <p class="brand-meta"><?php echo e(\App\Models\Setting::value('phone')); ?></p>
            <?php endif; ?>
            <?php if(\App\Models\Setting::licenceLabel() !== ''): ?>
                <p class="brand-meta"><?php echo e(\App\Models\Setting::licenceLabel()); ?></p>
            <?php endif; ?>
        </div>
        <nav aria-label="Office">
            <ul class="nav-list">
                <li><a href="<?php echo e(route('dashboard')); ?>" <?php if(request()->routeIs('dashboard')): ?> class="active" aria-current="page" <?php endif; ?>>Dashboard</a></li>
                <li><a href="<?php echo e(route('candidates.index')); ?>" <?php if(request()->routeIs('candidates.*')): ?> class="active" aria-current="page" <?php endif; ?>>Candidates</a></li>
                <li><a href="<?php echo e(route('employers.index')); ?>" <?php if(request()->routeIs('employers.*')): ?> class="active" aria-current="page" <?php endif; ?>>Employers</a></li>
                <li><a href="<?php echo e(route('demands.index')); ?>" <?php if(request()->routeIs('demands.*')): ?> class="active" aria-current="page" <?php endif; ?>>Demands</a></li>
                <li><a href="<?php echo e(route('placements.index')); ?>" <?php if(request()->routeIs('placements.*')): ?> class="active" aria-current="page" <?php endif; ?>>Placements</a></li>
                <li><a href="<?php echo e(route('followups.index')); ?>" <?php if(request()->routeIs('followups.*')): ?> class="active" aria-current="page" <?php endif; ?>>Follow-ups</a></li>
                <li><a href="<?php echo e(route('receipts.index')); ?>" <?php if(request()->routeIs('receipts.*')): ?> class="active" aria-current="page" <?php endif; ?>>Receipts</a></li>
                <?php if(auth()->user()?->isOwner()): ?>
                    <li><a href="<?php echo e(route('staff.index')); ?>" <?php if(request()->routeIs('staff.*')): ?> class="active" aria-current="page" <?php endif; ?>>Staff</a></li>
                <?php endif; ?>
                <li><a href="<?php echo e(route('settings.edit')); ?>" <?php if(request()->routeIs('settings.*')): ?> class="active" aria-current="page" <?php endif; ?>>Settings</a></li>
            </ul>
        </nav>
        <div class="sidebar-user">
            <strong><?php echo e(auth()->user()->name); ?></strong>
            <span><?php echo e(auth()->user()->isOwner() ? 'Owner' : 'Recruiter'); ?></span>
            <form method="post" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="linkish" type="submit">Sign out</button>
            </form>
        </div>
    </aside>
    <main id="content" class="main"><div class="wrap">
        <?php if(session('status')): ?>
            <div class="alert alert-<?php echo e(session('status_type', 'success')); ?>" role="status"><?php echo e(session('status')); ?></div>
        <?php endif; ?>
        <?php if(session('form_errors')): ?>
            <div class="alert alert-danger" role="alert"><ul class="mb-0">
                <?php $__currentLoopData = session('form_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div></main>
</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ajitgarh-laravel\resources\views/layouts/office.blade.php ENDPATH**/ ?>