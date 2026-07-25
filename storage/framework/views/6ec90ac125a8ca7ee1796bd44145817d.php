<?php $__env->startSection("title", "Medicine Stock Report"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Medicine Stock Report</h4>
    <a href="<?php echo e(route("reports.index")); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Medicine</th><th>Category</th><th>Quantity</th><th>Reorder Level</th><th>Expiry</th><th>Supplier</th></tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($medicine->medicine_name); ?></td>
                    <td><?php echo e($medicine->category ?? "-"); ?></td>
                    <td><?php echo e($medicine->quantity); ?></td>
                    <td><?php echo e($medicine->reorder_level); ?></td>
                    <td><?php echo e($medicine->expiry_date?->format("Y-m-d") ?? "-"); ?></td>
                    <td><?php echo e($medicine->supplier?->supplier_name ?? "-"); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/reports/stock.blade.php ENDPATH**/ ?>