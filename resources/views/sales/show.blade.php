@extends("layouts.app")

@section("title", "Sale #" . $sale->id)

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Sale Invoice #{{ $sale->id }}</h4>
    <a href="{{ route("sales.index") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card stat-card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4"><strong>Date:</strong> {{ $sale->sale_date->format("Y-m-d H:i") }}</div>
            <div class="col-md-4"><strong>Cashier:</strong> {{ $sale->user->full_name }}</div>
            <div class="col-md-4"><strong>Customer:</strong> {{ $sale->customer_name ?? "Walk-in" }}</div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr><th>Medicine</th><th>Unit Price</th><th>Quantity</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach ($sale->items as $item)
                    <tr>
                        <td>{{ $item->medicine->medicine_name }}</td>
                        <td>Rs. {{ number_format($item->unit_price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rs. {{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Grand Total</th>
                        <th>Rs. {{ number_format($sale->total_amount, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
