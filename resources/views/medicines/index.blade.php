@extends("layouts.app")

@section("title", "Medicines")

@section("content")
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Medicine Inventory</h4>
    <a href="{{ route(\"medicines.create\") }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Medicine
    </a>
</div>

<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <input type="text" name="search" value="{{ request(\"search\") }}" class="form-control" placeholder="Search by name or category...">
            </div>
            <div class="col-6 col-md-3">
                <select name="filter" class="form-select">
                    <option value="">All Medicines</option>
                    <option value="low_stock" {{ request(\"filter\") == \"low_stock\" ? \"selected\" : \"\" }}>Low Stock</option>
                    <option value="expired" {{ request(\"filter\") == \"expired\" ? \"selected\" : \"\" }}>Expired</option>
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
                @forelse ($medicines as $medicine)
                <tr>
                    <td>{{ $medicine->medicine_name }}</td>
                    <td>{{ $medicine->category ?? "-" }}</td>
                    <td>Rs. {{ number_format($medicine->price, 2) }}</td>
                    <td>{{ $medicine->quantity }}</td>
                    <td>{{ $medicine->expiry_date?->format("Y-m-d") ?? "-" }}</td>
                    <td>{{ $medicine->supplier?->supplier_name ?? "-" }}</td>
                    <td>
                        @if ($medicine->isExpired())
                            <span class="badge bg-danger">Expired</span>
                        @elseif ($medicine->isLowStock())
                            <span class="badge bg-warning text-dark">Low Stock</span>
                        @else
                            <span class="badge bg-success">OK</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route(\"medicines.edit\", $medicine) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route(\"medicines.destroy\", $medicine) }}" method="POST" class="d-inline" onsubmit="return confirm(\"Delete this medicine?\");">
                            @csrf
                            @method("DELETE")
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">No medicines found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $medicines->links() }}
    </div>
</div>
@endsection
