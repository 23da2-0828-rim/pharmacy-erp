<?php $__env->startSection("title", "Reports"); ?>

<?php $__env->startSection("content"); ?>
<h4 class="mb-3">Reports</h4>
<div class="row g-3">
    <div class="col-sm-6 col-lg-4">
        <a href="<?php echo e(route("reports.sales.daily")); ?>" class="text-decoration-none">
            <div class="card stat-card p-3 h-100">
                <i class="bi bi-calendar-day fs-2 text-primary"></i>
                <div class="fw-semibold mt-2">Daily Sales Report</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="<?php echo e(route("reports.sales.monthly")); ?>" class="text-decoration-none">
            <div class="card stat-card p-3 h-100">
                <i class="bi bi-calendar-month fs-2 text-primary"></i>
                <div class="fw-semibold mt-2">Monthly Sales Report</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="<?php echo e(route("reports.stock")); ?>" class="text-decoration-none">
            <div class="card stat-card p-3 h-100">
                <i class="bi bi-box-seam fs-2 text-primary"></i>
                <div class="fw-semibold mt-2">Medicine Stock Report</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="<?php echo e(route("reports.low_stock")); ?>" class="text-decoration-none">
            <div class="card stat-card p-3 h-100">
                <i class="bi bi-exclamation-triangle fs-2 text-warning"></i>
                <div class="fw-semibold mt-2">Low-Stock Medicines Report</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="<?php echo e(route("reports.expired")); ?>" class="text-decoration-none">
            <div class="card stat-card p-3 h-100">
                <i class="bi bi-x-octagon fs-2 text-danger"></i>
                <div class="fw-semibold mt-2">Expired Medicines Report</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="<?php echo e(route("reports.suppliers")); ?>" class="text-decoration-none">
            <div class="card stat-card p-3 h-100">
                <i class="bi bi-truck fs-2 text-primary"></i>
                <div class="fw-semibold mt-2">Supplier Report</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="<?php echo e(route("reports.user_activity")); ?>" class="text-decoration-none">
            <div class="card stat-card p-3 h-100">
                <i class="bi bi-people fs-2 text-primary"></i>
                <div class="fw-semibold mt-2">User Activity Report</div>
            </div>
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/reports/index.blade.php ENDPATH**/ ?>