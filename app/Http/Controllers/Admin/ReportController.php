<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from  = $request->get('from', now()->startOfMonth()->toDateString());
        $to    = $request->get('to',   now()->toDateString());

        $orders = Order::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', 'completed');

        $summary = [
            'total_revenue' => (clone $orders)->sum('total'),
            'total_orders'  => (clone $orders)->count(),
            'avg_order'     => (clone $orders)->avg('total') ?? 0,
            'total_tax'     => (clone $orders)->sum('tax'),
        ];

        $byDay = (clone $orders)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as revenue'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')->orderBy('date')->get();

        $byMethod = (clone $orders)
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('payment_method')->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->whereBetween(DB::raw('DATE(orders.created_at)'), [$from, $to])
            ->select('product_name', 'product_emoji', DB::raw('SUM(order_items.quantity) as qty'), DB::raw('SUM(order_items.subtotal) as revenue'))            ->groupBy('product_name', 'product_emoji')
            ->orderByDesc('revenue')
            ->limit(10)->get();

        return view('admin.reports.index', compact('summary', 'byDay', 'byMethod', 'topProducts', 'from', 'to'));
    }
}
