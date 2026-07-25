@extends("layouts.app")

@section("title", "Edit Medicine")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Edit Medicine</h4>
    <a href="{{ route(\"medicines.index\") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="{{ route(\"medicines.update\", $medicine) }}">
            @csrf
            @method("PUT")
            @include("medicines._form")
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update Medicine</button>
        </form>
    </div>
</div>
@endsection
