@extends("layouts.app")

@section("title", "User Activity Report")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">User Activity Report</h4>
    <a href="{{ route("reports.index") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>User</th><th>Role</th><th># Sales Processed</th><th>Total Sales Value</th></tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->full_name }}</td>
                    <td><span class="badge bg-primary-subtle text-primary badge-role">{{ $user->role }}</span></td>
                    <td>{{ $user->sales_count }}</td>
                    <td>Rs. {{ number_format($user->sales->sum("total"), 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
