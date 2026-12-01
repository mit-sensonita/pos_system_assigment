@extends('layouts.app')
@section('title', 'Add User')
@section('page-title', '➕ Add New User')
@section('breadcrumb', 'Admin / Users / Create')

@section('content')
<div class="card" style="max-width:500px;">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. John Doe" required>
            @error('name')<span style="color:#f87171;font-size:12px;">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="user@example.com" required>
            @error('email')<span style="color:#f87171;font-size:12px;">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label>Role *</label>
            <select name="role" required>
                <option value="cashier" {{ old('role')=='cashier' ? 'selected':'' }}>Cashier</option>
                <option value="admin" {{ old('role')=='admin' ? 'selected':'' }}>Admin</option>
            </select>
        </div>
        <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" placeholder="Minimum 6 characters" required>
            @error('password')<span style="color:#f87171;font-size:12px;">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label>Confirm Password *</label>
            <input type="password" name="password_confirmation" placeholder="Repeat password" required>
        </div>
        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">💾 Create User</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
