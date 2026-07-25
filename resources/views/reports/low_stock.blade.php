@extends("layouts.app")

@section("title", "Low-Stock Medicines Report")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Low-Stock Medicines Report</h4>
    <a href="{{ route("reports.index") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Medicine</th><th>Quantity</th><th>Reorder Level</th><th>Supplier</th></tr>
            </thead>
            <tbody>
                @forelse ($medicines as $medicine)
                <tr>
                    <td>{{ $medicine->medicine_name }}</td>
                    <td><span class="badge bg-warning text-dark">{{ $medicine->quantity }}</span></td>
                    <td>{{ $medicine->reorder_level }}</td>
                    <td>{{ $medicine->supplier?->supplier_name ?? "-" }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">No low-stock medicines.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
