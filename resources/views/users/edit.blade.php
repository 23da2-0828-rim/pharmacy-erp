@extends("layouts.app")

@section("title", "Edit User")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Edit User</h4>
    <a href="{{ route("users.index") }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="{{ route("users.update", $user) }}">
            @csrf
            @method("PUT")
            @include("users._form")
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update User</button>
        </form>
    </div>
</div>
@endsection
