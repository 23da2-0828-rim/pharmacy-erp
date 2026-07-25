<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" value="<?php echo e(old("full_name", $user->full_name ?? "")); ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Username</label>
        <input type="text" name="username" value="<?php echo e(old("username", $user->username ?? "")); ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?php echo e(old("email", $user->email ?? "")); ?>" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact Number</label>
        <input type="text" name="contact_number" value="<?php echo e(old("contact_number", $user->contact_number ?? "")); ?>" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
            <?php $__currentLoopData = ["admin","manager","cashier","storekeeper"]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($role); ?>" <?php echo e(old("role", $user->role ?? "") == $role ? "selected" : ""); ?>><?php echo e(ucfirst($role)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <?php if(isset($user)): ?>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?php echo e(old("is_active", $user->is_active) ? "checked" : ""); ?>>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>
    <?php endif; ?>
    <div class="col-md-6">
        <label class="form-label">Password <?php echo e(isset($user) ? "(leave blank to keep current)" : ""); ?></label>
        <input type="password" name="password" class="form-control" <?php echo e(isset($user) ? "" : "required"); ?>>
    </div>
    <div class="col-md-6">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" <?php echo e(isset($user) ? "" : "required"); ?>>
    </div>
</div>
<hr class="my-4">
<?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/users/_form.blade.php ENDPATH**/ ?>