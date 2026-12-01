@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', '📊 Dashboard')
@section('breadcrumb', 'Admin / Dashboard')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .grid-3 { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
    .top-product { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--border); }
    .top-product:last-child { border: none; }
    .product-rank { width: 24px; height: 24px; border-radius: 50%; background: var(--accent); color: #1a1a2e; font-size: 11px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
</style>
@endpush

@section('content')
<!-- Stat Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-label">Today's Sales</div>
        <div class="stat-value" style="color: #22c55e;">${{ number_format($stats['today_sales'], 2) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🧾</div>
        <div class="stat-label">Today's Orders</div>
        <div class="stat-value" style="color: #3b82f6;">{{ $stats['today_orders'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-label">Active Products</div>
        <div class="stat-value">{{ $stats['total_products'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-label">Cashiers</div>
        <div class="stat-value">{{ $stats['total_cashiers'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-label">Monthly Sales</div>
        <div class="stat-value" style="color: #f59e0b;">${{ number_format($stats['month_sales'], 2) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⚠️</div>
        <div class="stat-label">Low Stock Items</div>
        <div class="stat-value" style="color: {{ $stats['low_stock'] > 0 ? '#ef4444' : '#22c55e' }};">{{ $stats['low_stock'] }}</div>
    </div>
</div>

<!-- Chart + Top Products -->
<div class="grid-3" style="margin-bottom: 24px;">
    <div class="card">
        <div class="card-title">📈 Sales Last 7 Days</div>
        <canvas id="salesChart" height="80"></canvas>
    </div>
    <div class="card">
        <div class="card-title">🏆 Top Products</div>
        @forelse($topProducts as $i => $product)
            <div class="top-product">
                <div class="product-rank">{{ $i + 1 }}</div>
                <span style="font-size: 20px;">{{ $product->product_emoji }}</span>
                <div style="flex: 1;">
                    <div style="font-size: 13px; font-weight: 600;">{{ $product->product_name }}</div>
                    <div style="font-size: 12px; color: var(--muted);">{{ $product->total_qty }} sold</div>
                </div>
                <div style="font-size: 13px; color: #f59e0b; font-weight: 600;">${{ number_format($product->total_revenue, 0) }}</div>
            </div>
        @empty
            <p style="color: var(--muted); font-size: 14px;">No sales yet.</p>
        @endforelse
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <div class="card-title" style="margin:0;">🕒 Recent Orders</div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Cashier</th>
                <th>Items</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $order)
            <tr>
                <td><span style="color: var(--accent); font-weight: 600;">{{ $order->order_number }}</span></td>
                <td>{{ $order->cashier->name ?? 'N/A' }}</td>
                <td>{{ $order->items->count() }} items</td>
                <td style="font-weight: 600; color: #22c55e;">${{ number_format($order->total, 2) }}</td>
                <td><span class="badge badge-info">{{ $order->payment_method }}</span></td>
                <td style="color: var(--muted); font-size: 12px;">{{ $order->created_at->format('h:i A') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">No orders yet today.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
const chartData = @json($salesChart);
const labels = [];
const data = [];
// Fill last 7 days
for(let i = 6; i >= 0; i--) {
    const d = new Date();
    d.setDate(d.getDate() - i);
    const dateStr = d.toISOString().split('T')[0];
    labels.push(d.toLocaleDateString('en', {weekday:'short', month:'short', day:'numeric'}));
    const found = chartData.find(r => r.date === dateStr);
    data.push(found ? parseFloat(found.total) : 0);
}

new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Revenue ($)',
            data,
            backgroundColor: 'rgba(245,158,11,0.6)',
            borderColor: '#f59e0b',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: '#94a3b8', font: { size: 11 } }, grid: { color: '#1e293b' } },
            y: { ticks: { color: '#94a3b8', callback: v => '$'+v }, grid: { color: '#334155' } }
        }
    }
});
</script>
@endpush
