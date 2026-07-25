@extends("layouts.app")

@section("title", "Add Supplier")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Add Supplier</h4>
    <a href="{{ route("suppliers.index") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="{{ route("suppliers.store") }}">
            @csrf
            @include("suppliers._form")
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Supplier</button>
        </form>
    </div>
</div>
@endsection
