<?php $__env->startSection("title", "Supplier Report"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Supplier Report</h4>
    <a href="<?php echo e(route("reports.index")); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Supplier</th><th>Contact</th><th>Email</th><th>Address</th><th># Medicines Supplied</th></tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($supplier->supplier_name); ?></td>
                    <td><?php echo e($supplier->contact_number ?? "-"); ?></td>
                    <td><?php echo e($supplier->email ?? "-"); ?></td>
                    <td><?php echo e($supplier->address ?? "-"); ?></td>
                    <td><?php echo e($supplier->medicines_count); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/reports/suppliers.blade.php ENDPATH**/ ?>