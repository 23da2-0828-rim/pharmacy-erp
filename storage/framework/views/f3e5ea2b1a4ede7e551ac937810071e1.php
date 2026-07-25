<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Supplier Name</label>
        <input type="text" name="supplier_name" value="<?php echo e(old("supplier_name", $supplier->supplier_name ?? "")); ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact Number</label>
        <input type="text" name="contact_number" value="<?php echo e(old("contact_number", $supplier->contact_number ?? "")); ?>" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?php echo e(old("email", $supplier->email ?? "")); ?>" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Address</label>
        <input type="text" name="address" value="<?php echo e(old("address", $supplier->address ?? "")); ?>" class="form-control">
    </div>
</div>
<hr class="my-4">
<?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/suppliers/_form.blade.php ENDPATH**/ ?>