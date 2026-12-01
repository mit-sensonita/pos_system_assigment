@extends('layouts.app')
@section('title', 'Orders')
@section('page-title', '🧾 All Orders')
@section('breadcrumb', 'Admin / Orders')

@section('content')
<!-- Filters -->
<div class="card" style="margin-bottom:20px;">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
        <div class="form-group" style="margin:0;">
            <label>Filter by Date</label>
            <input type="date" name="date" value="{{ request('date') }}" style="width:160px;">
        </div>
        <div class="form-group" style="margin:0;">
            <label>Payment Method</label>
            <select name="method" style="width:140px;">
                <option value="">All Methods</option>
                <option value="Cash" {{ request('method')=='Cash' ? 'selected':'' }}>Cash</option>
                <option value="Card" {{ request('method')=='Card' ? 'selected':'' }}>Card</option>
                <option value="QR Pay" {{ request('method')=='QR Pay' ? 'selected':'' }}>QR Pay</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">🔍 Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Clear</a>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Cashier</th>
                <th>Items</th>
                <th>Subtotal</th>
                <th>Tax</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Date/Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td><span style="color:var(--accent);font-weight:600;">{{ $order->order_number }}</span></td>
                <td>{{ $order->cashier->name ?? '—' }}</td>
                <td style="color:var(--muted);">{{ $order->items->count() }} items</td>
                <td>${{ number_format($order->subtotal, 2) }}</td>
                <td style="color:var(--muted);">${{ number_format($order->tax, 2) }}</td>
                <td style="font-weight:700;color:#22c55e;">${{ number_format($order->total, 2) }}</td>
                <td><span class="badge badge-info">{{ $order->payment_method }}</span></td>
                <td style="font-size:12px;color:var(--muted);">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-sm">👁 View</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:40px;">No orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">
    @if($orders->lastPage() > 1)
        @if($orders->currentPage() > 1)
            <a href="{{ $orders->previousPageUrl() }}">« Prev</a>
        @endif
        @for($i = 1; $i <= $orders->lastPage(); $i++)
            @if($i == $orders->currentPage())
                <span class="active"><span>{{ $i }}</span></span>
            @else
                <a href="{{ $orders->url($i) }}">{{ $i }}</a>
            @endif
        @endfor
        @if($orders->hasMorePages())
            <a href="{{ $orders->nextPageUrl() }}">Next »</a>
        @endif
    @endif
</div>
</div>
@endsection
