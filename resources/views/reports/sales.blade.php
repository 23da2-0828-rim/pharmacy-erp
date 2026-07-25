@extends("layouts.app")

@section("title", ucfirst($mode) . " Sales Report")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ ucfirst($mode) }} Sales Report</h4>
    <a href="{{ route("reports.index") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            @if ($mode === "daily")
                <div class="col-8 col-md-3">
                    <input type="date" name="date" value="{{ $date }}" class="form-control">
                </div>
            @else
                <div class="col-8 col-md-3">
                    <input type="month" name="month" value="{{ $date }}" class="form-control">
                </div>
            @endif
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
                <tr><th>#</th><th>Date</th><th>Cashier</th><th>Customer</th><th>Items</th><th>Total</th></tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ $sale->sale_date->format("Y-m-d H:i") }}</td>
                    <td>{{ $sale->user->full_name }}</td>
                    <td>{{ $sale->customer_name ?? "Walk-in" }}</td>
                    <td>{{ $sale->items->count() }}</td>
                    <td>Rs. {{ number_format($sale->total_amount, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No sales found for this period.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Grand Total</th>
                    <th>Rs. {{ number_format($total, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
