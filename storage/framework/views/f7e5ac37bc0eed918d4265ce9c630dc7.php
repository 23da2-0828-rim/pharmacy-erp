<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Medicine Name</label>
        <input type="text" name="medicine_name" value="<?php echo e(old('medicine_name', $medicine->medicine_name ?? '')); ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Category</label>
        <input type="text" name="category" value="<?php echo e(old('category', $medicine->category ?? '')); ?>" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Price (Rs.)</label>
        <input type="number" step="0.01" min="0" name="price" value="<?php echo e(old('price', $medicine->price ?? '')); ?>" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Quantity</label>
        <input type="number" min="0" name="quantity" value="<?php echo e(old('quantity', $medicine->quantity ?? 0)); ?>" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Reorder Level</label>
        <input type="number" min="0" name="reorder_level" value="<?php echo e(old('reorder_level', $medicine->reorder_level ?? 10)); ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Expiry Date</label>
        <input type="date" name="expiry_date" value="<?php echo e(old('expiry_date', optional($medicine->expiry_date ?? null)->format('Y-m-d'))); ?>" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Supplier</label>
        <select name="supplier_id" class="form-select">
            <option value="">-- None --</option>
            <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($supplier->id); ?>" <?php echo e(old('supplier_id', $medicine->supplier_id ?? '') == $supplier->id ? 'selected' : ''); ?>>
                    <?php echo e($supplier->supplier_name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
</div>
<hr class="my-4">
<?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/medicines/_form.blade.php ENDPATH**/ ?>