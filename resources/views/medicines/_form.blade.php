<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Medicine Name</label>
        <input type="text" name="medicine_name" value="{{ old(\"medicine_name\", $medicine->medicine_name ?? \"\") }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Category</label>
        <input type="text" name="category" value="{{ old(\"category\", $medicine->category ?? \"\") }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Price (Rs.)</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old(\"price\", $medicine->price ?? \"\") }}" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Quantity</label>
        <input type="number" min="0" name="quantity" value="{{ old(\"quantity\", $medicine->quantity ?? 0) }}" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Reorder Level</label>
        <input type="number" min="0" name="reorder_level" value="{{ old(\"reorder_level\", $medicine->reorder_level ?? 10) }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Expiry Date</label>
        <input type="date" name="expiry_date" value="{{ old(\"expiry_date\", optional($medicine->expiry_date ?? null)->format(\"Y-m-d\")) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Supplier</label>
        <select name="supplier_id" class="form-select">
            <option value="">-- None --</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" {{ old(\"supplier_id\", $medicine->supplier_id ?? \"\") == $supplier->id ? \"selected\" : \"\" }}>
                    {{ $supplier->supplier_name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<hr class="my-4">
