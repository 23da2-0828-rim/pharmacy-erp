@extends("layouts.app")

@section("title", "Supplier Report")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Supplier Report</h4>
    <a href="{{ route("reports.index") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Supplier</th><th>Contact</th><th>Email</th><th>Address</th><th># Medicines Supplied</th></tr>
            </thead>
            <tbody>
                @foreach ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->supplier_name }}</td>
                    <td>{{ $supplier->contact_number ?? "-" }}</td>
                    <td>{{ $supplier->email ?? "-" }}</td>
                    <td>{{ $supplier->address ?? "-" }}</td>
                    <td>{{ $supplier->medicines_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
