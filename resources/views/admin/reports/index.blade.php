@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', '📈 Sales Reports')
@section('breadcrumb', 'Admin / Reports')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<!-- Date Filter -->
<div class="card" style="margin-bottom:20px;">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
        <div class="form-group" style="margin:0;">
            <label>From</label>
            <input type="date" name="from" value="{{ $from }}" style="width:160px;">
        </div>
        <div class="form-group" style="margin:0;">
            <label>To</label>
            <input type="date" name="to" value="{{ $to }}" style="width:160px;">
        </div>
        <button type="submit" class="btn btn-primary">📊 Generate Report</button>
    </form>
</div>

<!-- Summary -->
<div class="stats-grid" style="margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-label">Total Revenue</div>
        <div class="stat-value" style="color:#22c55e;">${{ number_format($summary['total_revenue'], 2) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🧾</div>
        <div class="stat-label">Total Orders</div>
        <div class="stat-value" style="color:#3b82f6;">{{ $summary['total_orders'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-label">Avg Order Value</div>
        <div class="stat-value" style="color:#f59e0b;">${{ number_format($summary['avg_order'], 2) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏛️</div>
        <div class="stat-label">Total Tax Collected</div>
        <div class="stat-value">${{ number_format($summary['total_tax'], 2) }}</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:24px;">
    <!-- Revenue Chart -->
    <div class="card">
        <div class="card-title">Revenue by Day</div>
        <canvas id="revenueChart" height="80"></canvas>
    </div>

    <!-- Payment Methods -->
    <div class="card">
        <div class="card-title">Payment Methods</div>
        <canvas id="methodChart" height="160"></canvas>
        <div style="margin-top:16px;">
            @foreach($byMethod as $m)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
                <span>{{ $m->payment_method }}</span>
                <span><strong>{{ $m->count }}</strong> orders · <span style="color:#f59e0b;">${{ number_format($m->total, 2) }}</span></span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="card">
    <div class="card-title">🏆 Top Products by Revenue</div>
    <table>
        <thead>
            <tr><th>#</th><th>Product</th><th>Qty Sold</th><th>Revenue</th></tr>
        </thead>
        <tbody>
            @forelse($topProducts as $i => $p)
            <tr>
                <td style="color:var(--muted);">{{ $i+1 }}</td>
                <td><span style="font-size:20px;margin-right:8px;">{{ $p->product_emoji }}</span><strong>{{ $p->product_name }}</strong></td>
                <td>{{ $p->qty }}</td>
                <td style="color:#22c55e;font-weight:700;">${{ number_format($p->revenue, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:24px;">No data for this period.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
const byDay = @json($byDay);
const labels = byDay.map(d => d.date);
const revenues = byDay.map(d => parseFloat(d.revenue));

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Revenue',
            data: revenues,
            borderColor: '#f59e0b',
            backgroundColor: 'rgba(245,158,11,0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#f59e0b',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: '#94a3b8' }, grid: { color: '#334155' } },
            y: { ticks: { color: '#94a3b8', callback: v => '$'+v }, grid: { color: '#334155' } }
        }
    }
});

const methods = @json($byMethod);
new Chart(document.getElementById('methodChart'), {
    type: 'doughnut',
    data: {
        labels: methods.map(m => m.payment_method),
        datasets: [{
            data: methods.map(m => m.count),
            backgroundColor: ['#f59e0b', '#3b82f6', '#22c55e'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 16 } } }
    }
});
</script>
@endpush
