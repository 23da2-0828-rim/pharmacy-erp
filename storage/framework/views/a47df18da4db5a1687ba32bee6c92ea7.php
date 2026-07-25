<?php $__env->startSection("title", "Dashboard"); ?>

<?php $__env->startSection("content"); ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-secondary small">Total Medicines</div>
                    <div class="fs-4 fw-bold"><?php echo e($stats["totalMedicines"]); ?></div>
                </div>
                <i class="bi bi-capsule fs-3 text-primary"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-secondary small">Low Stock Items</div>
                    <div class="fs-4 fw-bold text-warning"><?php echo e($stats["lowStockCount"]); ?></div>
                </div>
                <i class="bi bi-exclamation-triangle fs-3 text-warning"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-secondary small">Expired Medicines</div>
                    <div class="fs-4 fw-bold text-danger"><?php echo e($stats["expiredCount"]); ?></div>
                </div>
                <i class="bi bi-x-octagon fs-3 text-danger"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-secondary small">Today Sales</div>
                    <div class="fs-4 fw-bold text-success">Rs. <?php echo e(number_format($stats["todaySalesTotal"], 2)); ?></div>
                    <div class="text-secondary small"><?php echo e($stats["todaySalesCount"]); ?> transactions</div>
                </div>
                <i class="bi bi-cash-coin fs-3 text-success"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card stat-card h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-exclamation-triangle text-warning"></i> Low Stock Medicines
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Medicine</th><th>Qty</th><th>Reorder Level</th></tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $lowStockMedicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($medicine->medicine_name); ?></td>
                            <td><span class="badge bg-warning-subtle text-warning"><?php echo e($medicine->quantity); ?></span></td>
                            <td><?php echo e($medicine->reorder_level); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3" class="text-center text-secondary py-3">All stock levels are healthy.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card stat-card h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-clock-history text-danger"></i> Expiring Soon (30 days)
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Medicine</th><th>Expiry Date</th></tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $expiringSoon; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($medicine->medicine_name); ?></td>
                            <td><?php echo e($medicine->expiry_date->format("Y-m-d")); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="2" class="text-center text-secondary py-3">Nothing expiring soon.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card stat-card">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-cart-check text-primary"></i> Recent Sales
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>#</th><th>Date</th><th>Cashier</th><th>Customer</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($sale->id); ?></td>
                            <td><?php echo e($sale->sale_date->format("Y-m-d H:i")); ?></td>
                            <td><?php echo e($sale->user->full_name); ?></td>
                            <td><?php echo e($sale->customer_name ?? "Walk-in"); ?></td>
                            <td>Rs. <?php echo e(number_format($sale->total_amount, 2)); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-secondary py-3">No sales recorded yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/dashboard.blade.php ENDPATH**/ ?>