@extends("layouts.app")

@section("title", "Sales")

@section("content")
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Sales Transactions</h4>
    <a href="{{ route("sales.create") }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Sale</a>
</div>

<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-8 col-md-3">
                <input type="date" name="date" value="{{ request("date") }}" class="form-control">
            </div>
            <div class="col-4 col-md-2">
                <button class="btn btn-outline-primary w-100" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>Date</th><th>Cashier</th><th>Customer</th><th>Total</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ $sale->sale_date->format("Y-m-d H:i") }}</td>
                    <td>{{ $sale->user->full_name }}</td>
                    <td>{{ $sale->customer_name ?? "Walk-in" }}</td>
                    <td>Rs. {{ number_format($sale->total_amount, 2) }}</td>
                    <td class="text-end">
                        <a href="{{ route("sales.show", $sale) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No sales found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $sales->links() }}</div>
</div>
@endsection
