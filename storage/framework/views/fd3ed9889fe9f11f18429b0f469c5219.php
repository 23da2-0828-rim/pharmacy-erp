<?php $__env->startSection("title", "New Sale"); ?>

<?php $__env->startSection("content"); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">New Sale</h4>
    <a href="<?php echo e(route("sales.index")); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?php echo e(route("sales.store")); ?>" id="sale-form">
    <?php echo csrf_field(); ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card stat-card">
                <div class="card-header bg-white fw-semibold">Items</div>
                <div class="card-body">
                    <div id="items-wrapper">
                        <div class="row g-2 mb-2 item-row">
                            <div class="col-7">
                                <select name="items[0][medicine_id]" class="form-select medicine-select" required>
                                    <option value="">-- Select Medicine --</option>
                                    <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($medicine->id); ?>" data-price="<?php echo e($medicine->price); ?>" data-stock="<?php echo e($medicine->quantity); ?>">
                                            <?php echo e($medicine->medicine_name); ?> (Rs. <?php echo e(number_format($medicine->price, 2)); ?>, stock: <?php echo e($medicine->quantity); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-3">
                                <input type="number" name="items[0][quantity]" min="1" value="1" class="form-control qty-input" required>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-outline-danger w-100 remove-row" title="Remove"><i class="bi bi-x-lg"></i></button>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="add-row" class="btn btn-sm btn-outline-primary mt-2"><i class="bi bi-plus-lg"></i> Add Item</button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card stat-card">
                <div class="card-header bg-white fw-semibold">Summary</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Customer Name (optional)</label>
                        <input type="text" name="customer_name" class="form-control" placeholder="Walk-in customer">
                    </div>
                    <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-3">
                        <span>Total</span>
                        <span id="grand-total">Rs. 0.00</span>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3"><i class="bi bi-check-lg"></i> Complete Sale</button>
                </div>
            </div>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection("scripts"); ?>
<script>
let rowIndex = 1;

function computeTotal() {
    let total = 0;
    document.querySelectorAll(".item-row").forEach(row => {
        const select = row.querySelector(".medicine-select");
        const qty = parseFloat(row.querySelector(".qty-input").value) || 0;
        const option = select.options[select.selectedIndex];
        const price = option ? parseFloat(option.dataset.price || 0) : 0;
        total += price * qty;
    });
    document.getElementById("grand-total").innerText = "Rs. " + total.toFixed(2);
}

function bindRow(row) {
    row.querySelector(".medicine-select").addEventListener("change", computeTotal);
    row.querySelector(".qty-input").addEventListener("input", computeTotal);
    row.querySelector(".remove-row").addEventListener("click", function () {
        if (document.querySelectorAll(".item-row").length > 1) {
            row.remove();
            computeTotal();
        }
    });
}

document.querySelectorAll(".item-row").forEach(bindRow);

document.getElementById("add-row").addEventListener("click", function () {
    const wrapper = document.getElementById("items-wrapper");
    const first = document.querySelector(".item-row");
    const newRow = first.cloneNode(true);

    newRow.querySelectorAll("select, input").forEach(field => {
        const name = field.getAttribute("name").replace(/\[\d+\]/, "[" + rowIndex + "]");
        field.setAttribute("name", name);
        if (field.tagName === "SELECT") field.selectedIndex = 0;
        if (field.classList.contains("qty-input")) field.value = 1;
    });

    wrapper.appendChild(newRow);
    bindRow(newRow);
    rowIndex++;
    computeTotal();
});

computeTotal();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MSI PC\Documents\Project Order\Rimas\pharmacy-erp-laravel\pharmacy-erp\resources\views/sales/create.blade.php ENDPATH**/ ?>