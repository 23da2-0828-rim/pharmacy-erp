<?php $__env->startSection("title", "Sales"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Sales Transactions</h4>
    <a href="<?php echo e(route("sales.create")); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Sale</a>
</div>

<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-8 col-md-3">
                <input type="date" name="date" value="<?php echo e(request("date")); ?>" class="form-control">
            </div>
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
                <tr><th>#</th><th>Date</th><th>Cashier</th><th>Customer</th><th>Total</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($sale->id); ?></td>
                    <td><?php echo e($sale->sale_date->format("Y-m-d H:i")); ?></td>
                    <td><?php echo e($sale->user->full_name); ?></td>
                    <td><?php echo e($sale->customer_name ?? "Walk-in"); ?></td>
                    <td>Rs. <?php echo e(number_format($sale->total_amount, 2)); ?></td>
                    <td class="text-end">
                        <a href="<?php echo e(route("sales.show", $sale)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> View</a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-secondary py-4">No sales found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($sales->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/sales/index.blade.php ENDPATH**/ ?>