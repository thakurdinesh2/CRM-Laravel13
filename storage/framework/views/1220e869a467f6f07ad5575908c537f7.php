<form method="post" action="<?php echo e(route('placements.move', $placement)); ?>" class="stage-form">
    <?php echo csrf_field(); ?>
    <label>Stage
        <select class="form-select" name="stage">
            <?php $__currentLoopData = Office::stages(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if($placement->stage === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </label>
    <label>Note <input class="form-control" name="note" maxlength="500" placeholder="Note"></label>
    <button class="btn btn-primary btn-sm" type="submit">Save stage</button>
</form>
<?php /**PATH C:\xampp\htdocs\ajitgarh-laravel\resources\views/partials/stage-form.blade.php ENDPATH**/ ?>