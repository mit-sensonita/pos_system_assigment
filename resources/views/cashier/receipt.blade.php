<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $order->order_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0f172a; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; padding: 20px; }
        .receipt { background: #fff; width: 320px; border-radius: 8px; padding: 28px 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.5); font-family: 'Courier Prime', monospace; color: #1a1a1a; }
        .receipt-header { text-align: center; margin-bottom: 16px; }
        .receipt-header .store { font-size: 18px; font-weight: 700; letter-spacing: 2px; margin-top: 8px; }
        .receipt-header .tagline { font-size: 11px; color: #666; margin-top: 2px; }
        .receipt-header .order-num { font-size: 12px; color: #888; margin-top: 4px; }
        .divider { border: none; border-top: 1px dashed #ccc; margin: 14px 0; }
        .item-row { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; }
        .item-name { flex: 1; }
        .item-total { font-weight: 700; }
        .summary-section { margin-top: 10px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 13px; padding: 3px 0; }
        .summary-row.grand { font-weight: 700; font-size: 16px; border-top: 1px dashed #ccc; padding-top: 8px; margin-top: 4px; }
        .summary-row.change { color: #16a34a; font-weight: 700; }
        .receipt-footer { text-align: center; margin-top: 16px; padding-top: 14px; border-top: 1px dashed #ccc; font-size: 11px; color: #888; }
        .actions { display: flex; gap: 10px; margin-top: 20px; }
        .btn { flex: 1; padding: 12px; border-radius: 10px; border: none; cursor: pointer; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 700; text-decoration: none; text-align: center; }
        .btn-new { background: #f59e0b; color: #1a1a2e; }
        .btn-print { background: #1e293b; color: #f1f5f9; border: 1px solid #334155; }
        @media print { body { background: #fff; } .actions { display: none; } }
    </style>
</head>
<body>
    <div>
        <div class="receipt">
            <div class="receipt-header">
                <div style="font-size: 36px;">🏪</div>
                <div class="store">QUICK MART POS</div>
                <div class="tagline">Thank you for your purchase!</div>
                <div class="order-num">Order #{{ $order->order_number }}</div>
                <div class="order-num">{{ $order->created_at->format('M d, Y · h:i A') }}</div>
                <div class="order-num">Cashier: {{ $order->cashier->name ?? 'N/A' }}</div>
            </div>

            <hr class="divider">

            @foreach($order->items as $item)
            <div class="item-row">
                <div class="item-name">{{ $item->product_emoji }} {{ $item->product_name }} ×{{ $item->quantity }}</div>
                <div class="item-total">${{ number_format($item->subtotal, 2) }}</div>
            </div>
            @endforeach

            <hr class="divider">

            <div class="summary-section">
                <div class="summary-row"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                <div class="summary-row"><span>Tax (8%)</span><span>${{ number_format($order->tax, 2) }}</span></div>
                <div class="summary-row grand"><span>TOTAL</span><span>${{ number_format($order->total, 2) }}</span></div>
                <div class="summary-row" style="margin-top:6px;"><span>Payment</span><span>{{ $order->payment_method }}</span></div>
                @if($order->payment_method === 'Cash')
                <div class="summary-row"><span>Cash</span><span>${{ number_format($order->cash_given, 2) }}</span></div>
                <div class="summary-row change"><span>Change</span><span>${{ number_format($order->change_given, 2) }}</span></div>
                @endif
            </div>

            <div class="receipt-footer">
                ★ Come back soon! ★<br>
                Quick Mart · {{ now()->format('Y') }}
            </div>
        </div>

        <div class="actions" style="width:320px;">
            <a href="{{ route('cashier.pos') }}" class="btn btn-new">🛒 New Order</a>
            <button onclick="window.print()" class="btn btn-print">🖨 Print</button>
        </div>
    </div>
</body>
</html>
