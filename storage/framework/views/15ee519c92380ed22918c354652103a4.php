<?php $__env->startSection("title", "Suppliers"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Suppliers</h4>
    <a href="<?php echo e(route("suppliers.create")); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Supplier</a>
</div>

<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-9 col-md-4">
                <input type="text" name="search" value="<?php echo e(request("search")); ?>" class="form-control" placeholder="Search supplier...">
            </div>
            <div class="col-3 col-md-2">
                <button class="btn btn-outline-primary w-100" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th><th>Contact</th><th>Email</th><th>Address</th><th># Medicines</th><th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($supplier->supplier_name); ?></td>
                    <td><?php echo e($supplier->contact_number ?? "-"); ?></td>
                    <td><?php echo e($supplier->email ?? "-"); ?></td>
                    <td><?php echo e($supplier->address ?? "-"); ?></td>
                    <td><?php echo e($supplier->medicines_count); ?></td>
                    <td class="text-end">
                        <a href="<?php echo e(route("suppliers.edit", $supplier)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="<?php echo e(route("suppliers.destroy", $supplier)); ?>" method="POST" class="d-inline" onsubmit="return confirm("Delete this supplier?");">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field("DELETE"); ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-secondary py-4">No suppliers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($suppliers->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/suppliers/index.blade.php ENDPATH**/ ?>