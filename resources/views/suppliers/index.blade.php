@extends("layouts.app")

@section("title", "Suppliers")

@section("content")
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Suppliers</h4>
    <a href="{{ route("suppliers.create") }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Supplier</a>
</div>

<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-9 col-md-4">
                <input type="text" name="search" value="{{ request("search") }}" class="form-control" placeholder="Search supplier...">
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
                @forelse ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->supplier_name }}</td>
                    <td>{{ $supplier->contact_number ?? "-" }}</td>
                    <td>{{ $supplier->email ?? "-" }}</td>
                    <td>{{ $supplier->address ?? "-" }}</td>
                    <td>{{ $supplier->medicines_count }}</td>
                    <td class="text-end">
                        <a href="{{ route("suppliers.edit", $supplier) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route("suppliers.destroy", $supplier) }}" method="POST" class="d-inline" onsubmit="return confirm("Delete this supplier?");">
                            @csrf
                            @method("DELETE")
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No suppliers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $suppliers->links() }}</div>
</div>
@endsection
