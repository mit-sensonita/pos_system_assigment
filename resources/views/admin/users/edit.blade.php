@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', '✏️ Edit User')
@section('breadcrumb', 'Admin / Users / Edit')

@section('content')
<div class="card" style="max-width:500px;">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="form-group">
            <label>Role *</label>
            <select name="role" required>
                <option value="cashier" {{ old('role', $user->role)=='cashier' ? 'selected':'' }}>Cashier</option>
                <option value="admin" {{ old('role', $user->role)=='admin' ? 'selected':'' }}>Admin</option>
            </select>
        </div>
        <div class="form-group">
            <label>New Password <span style="color:var(--muted);font-weight:400;">(leave blank to keep current)</span></label>
            <input type="password" name="password" placeholder="New password...">
        </div>
        <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" placeholder="Repeat new password...">
        </div>
        <div class="form-group" style="display:flex;align-items:center;gap:8px;">
            <input type="checkbox" name="is_active" id="is_active" style="width:auto;" {{ old('is_active', $user->is_active) ? 'checked':'' }}>
            <label for="is_active" style="margin:0;color:var(--text);">Active Account</label>
        </div>
        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">💾 Update User</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
