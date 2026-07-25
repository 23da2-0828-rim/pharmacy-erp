<?php $__env->startSection("title", "Low-Stock Medicines Report"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Low-Stock Medicines Report</h4>
    <a href="<?php echo e(route("reports.index")); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Medicine</th><th>Quantity</th><th>Reorder Level</th><th>Supplier</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($medicine->medicine_name); ?></td>
                    <td><span class="badge bg-warning text-dark"><?php echo e($medicine->quantity); ?></span></td>
                    <td><?php echo e($medicine->reorder_level); ?></td>
                    <td><?php echo e($medicine->supplier?->supplier_name ?? "-"); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center text-secondary py-4">No low-stock medicines.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/reports/low_stock.blade.php ENDPATH**/ ?>