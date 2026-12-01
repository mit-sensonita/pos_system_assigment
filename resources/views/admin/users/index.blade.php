@extends('layouts.app')
@section('title', 'Users')
@section('page-title', '👥 Users & Cashiers')
@section('breadcrumb', 'Admin / Users')
@section('topbar-actions')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Add User</a>
@endsection

@section('content')
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Orders</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:32px;height:32px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#1a1a2e;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span style="font-weight:600;">{{ $user->name }}</span>
                        @if($user->id === auth()->id()) <span class="badge badge-warning" style="font-size:10px;">You</span> @endif
                    </div>
                </td>
                <td style="color:var(--muted);">{{ $user->email }}</td>
                <td><span class="badge {{ $user->role === 'admin' ? 'badge-warning' : 'badge-info' }}">{{ ucfirst($user->role) }}</span></td>
                <td>{{ $user->orders_count }}</td>
                <td><span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td style="font-size:12px;color:var(--muted);">{{ $user->created_at->format('M d, Y') }}</td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary btn-sm">✏️ Edit</a>
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Deactivate this user?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">🗑</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:40px;">No users found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $users->links() }}</div>
</div>
@endsection
