<?php $__env->startSection("title", "Medicines"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Medicine Inventory</h4>
    <a href="<?php echo e(route("medicines.create")); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Medicine
    </a>
</div>

<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <input type="text" name="search" value="<?php echo e(request("search")); ?>" class="form-control" placeholder="Search by name or category...">
            </div>
            <div class="col-6 col-md-3">
                <select name="filter" class="form-select">
                    <option value="">All Medicines</option>
                    <option value="low_stock" <?php echo e(request("filter") == "low_stock" ? "selected" : ""); ?>>Low Stock</option>
                    <option value="expired" <?php echo e(request("filter") == "expired" ? "selected" : ""); ?>>Expired</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <button class="btn btn-outline-primary w-100" type="submit"><i class="bi bi-search"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Expiry Date</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($medicine->medicine_name); ?></td>
                    <td><?php echo e($medicine->category ?? "-"); ?></td>
                    <td>Rs. <?php echo e(number_format($medicine->price, 2)); ?></td>
                    <td><?php echo e($medicine->quantity); ?></td>
                    <td><?php echo e($medicine->expiry_date?->format("Y-m-d") ?? "-"); ?></td>
                    <td><?php echo e($medicine->supplier?->supplier_name ?? "-"); ?></td>
                    <td>
                        <?php if($medicine->isExpired()): ?>
                            <span class="badge bg-danger">Expired</span>
                        <?php elseif($medicine->isLowStock()): ?>
                            <span class="badge bg-warning text-dark">Low Stock</span>
                        <?php else: ?>
                            <span class="badge bg-success">OK</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a href="<?php echo e(route("medicines.edit", $medicine)); ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="<?php echo e(route("medicines.destroy", $medicine)); ?>" method="POST" class="d-inline" onsubmit="return confirm(\"Delete this medicine?\");">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field("DELETE"); ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-secondary py-4">No medicines found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        <?php echo e($medicines->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/medicines/index.blade.php ENDPATH**/ ?>