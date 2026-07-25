<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" value="{{ old("full_name", $user->full_name ?? "") }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Username</label>
        <input type="text" name="username" value="{{ old("username", $user->username ?? "") }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old("email", $user->email ?? "") }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact Number</label>
        <input type="text" name="contact_number" value="{{ old("contact_number", $user->contact_number ?? "") }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
            @foreach (["admin","manager","cashier","storekeeper"] as $role)
                <option value="{{ $role }}" {{ old("role", $user->role ?? "") == $role ? "selected" : "" }}>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
    </div>
    @isset($user)
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old("is_active", $user->is_active) ? "checked" : "" }}>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>
    @endisset
    <div class="col-md-6">
        <label class="form-label">Password {{ isset($user) ? "(leave blank to keep current)" : "" }}</label>
        <input type="password" name="password" class="form-control" {{ isset($user) ? "" : "required" }}>
    </div>
    <div class="col-md-6">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" {{ isset($user) ? "" : "required" }}>
    </div>
</div>
<hr class="my-4">
