@extends('layouts.app')
@section('title', 'Order Detail')
@section('page-title', '🧾 Order Detail')
@section('breadcrumb', 'Admin / Orders / ' . $order->order_number)
@section('topbar-actions')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">← Back</a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;">
    <div class="card">
        <div class="card-title">Order Items</div>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Unit Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <span style="font-size:20px;margin-right:8px;">{{ $item->product_emoji }}</span>
                        <span style="font-weight:600;">{{ $item->product_name }}</span>
                    </td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>× {{ $item->quantity }}</td>
                    <td style="font-weight:600;color:var(--accent);">${{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-title">Order Info</div>
            <div style="font-size:14px;line-height:2;">
                <div><span style="color:var(--muted);">Order #:</span> <strong style="color:var(--accent);">{{ $order->order_number }}</strong></div>
                <div><span style="color:var(--muted);">Cashier:</span> {{ $order->cashier->name ?? '—' }}</div>
                <div><span style="color:var(--muted);">Date:</span> {{ $order->created_at->format('M d, Y') }}</div>
                <div><span style="color:var(--muted);">Time:</span> {{ $order->created_at->format('h:i A') }}</div>
                <div><span style="color:var(--muted);">Status:</span> <span class="badge badge-success">{{ $order->status }}</span></div>
            </div>
        </div>
        <div class="card">
            <div class="card-title">Payment Summary</div>
            <div style="font-size:14px;line-height:2.2;">
                <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Tax (8%)</span><span>${{ number_format($order->tax, 2) }}</span></div>
                <div style="display:flex;justify-content:space-between;border-top:1px solid var(--border);padding-top:8px;font-weight:700;font-size:16px;"><span>Total</span><span style="color:#22c55e;">${{ number_format($order->total, 2) }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Method</span><span class="badge badge-info">{{ $order->payment_method }}</span></div>
                @if($order->payment_method === 'Cash')
                <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Cash Given</span><span>${{ number_format($order->cash_given, 2) }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Change</span><span style="color:#22c55e;">${{ number_format($order->change_given, 2) }}</span></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
