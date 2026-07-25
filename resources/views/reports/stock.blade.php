@extends("layouts.app")

@section("title", "Medicine Stock Report")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Medicine Stock Report</h4>
    <a href="{{ route("reports.index") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Medicine</th><th>Category</th><th>Quantity</th><th>Reorder Level</th><th>Expiry</th><th>Supplier</th></tr>
            </thead>
            <tbody>
                @foreach ($medicines as $medicine)
                <tr>
                    <td>{{ $medicine->medicine_name }}</td>
                    <td>{{ $medicine->category ?? "-" }}</td>
                    <td>{{ $medicine->quantity }}</td>
                    <td>{{ $medicine->reorder_level }}</td>
                    <td>{{ $medicine->expiry_date?->format("Y-m-d") ?? "-" }}</td>
                    <td>{{ $medicine->supplier?->supplier_name ?? "-" }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
