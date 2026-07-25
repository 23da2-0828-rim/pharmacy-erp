<?php $__env->startSection("title", "Add Medicine"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Add Medicine</h4>
    <a href="<?php echo e(route('medicines.index')); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('medicines.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make("medicines._form", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Medicine</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/medicines/create.blade.php ENDPATH**/ ?>