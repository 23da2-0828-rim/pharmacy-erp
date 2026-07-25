@extends("layouts.app")

@section("title", "Add Medicine")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Add Medicine</h4>
    <a href="{{ route(\"medicines.index\") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="{{ route(\"medicines.store\") }}">
            @csrf
            @include("medicines._form")
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Medicine</button>
        </form>
    </div>
</div>
@endsection
