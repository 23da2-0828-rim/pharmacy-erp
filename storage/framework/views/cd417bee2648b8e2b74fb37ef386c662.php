<?php $__env->startSection("title", "Add Supplier"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Add Supplier</h4>
    <a href="<?php echo e(route("suppliers.index")); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="<?php echo e(route("suppliers.store")); ?>">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make("suppliers._form", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Supplier</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/suppliers/create.blade.php ENDPATH**/ ?>