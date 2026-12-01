<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'today_sales'    => Order::whereDate('created_at', $today)->where('status', 'completed')->sum('total'),
            'today_orders'   => Order::whereDate('created_at', $today)->where('status', 'completed')->count(),
            'total_products' => Product::where('is_active', true)->count(),
            'total_cashiers' => User::where('role', 'cashier')->where('is_active', true)->count(),
            'month_sales'    => Order::whereMonth('created_at', now()->month)->where('status', 'completed')->sum('total'),
            'low_stock'      => Product::where('stock', '<=', 5)->where('is_active', true)->count(),
        ];

        // Sales for last 7 days
        $salesChart = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as total'),
            DB::raw('COUNT(*) as count')
        )
            ->where('status', 'completed')
            ->whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top products
        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->select('product_name', 'product_emoji', DB::raw('SUM(order_items.quantity) as total_qty'), DB::raw('SUM(order_items.subtotal) as total_revenue'))->groupBy('product_name', 'product_emoji')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $recentOrders = Order::with('cashier')->where('status', 'completed')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'salesChart', 'topProducts', 'recentOrders'));
    }
}
