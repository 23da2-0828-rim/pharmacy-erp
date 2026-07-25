<?php $__env->startSection("title", ucfirst($mode) . " Sales Report"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><?php echo e(ucfirst($mode)); ?> Sales Report</h4>
    <a href="<?php echo e(route("reports.index")); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <?php if($mode === "daily"): ?>
                <div class="col-8 col-md-3">
                    <input type="date" name="date" value="<?php echo e($date); ?>" class="form-control">
                </div>
            <?php else: ?>
                <div class="col-8 col-md-3">
                    <input type="month" name="month" value="<?php echo e($date); ?>" class="form-control">
                </div>
            <?php endif; ?>
            <div class="col-4 col-md-2">
                <button class="btn btn-outline-primary w-100" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>Date</th><th>Cashier</th><th>Customer</th><th>Items</th><th>Total</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($sale->id); ?></td>
                    <td><?php echo e($sale->sale_date->format("Y-m-d H:i")); ?></td>
                    <td><?php echo e($sale->user->full_name); ?></td>
                    <td><?php echo e($sale->customer_name ?? "Walk-in"); ?></td>
                    <td><?php echo e($sale->items->count()); ?></td>
                    <td>Rs. <?php echo e(number_format($sale->total_amount, 2)); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-secondary py-4">No sales found for this period.</td></tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Grand Total</th>
                    <th>Rs. <?php echo e(number_format($total, 2)); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/reports/sales.blade.php ENDPATH**/ ?>