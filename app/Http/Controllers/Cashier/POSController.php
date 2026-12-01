<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::active()->orderBy('category')->orderBy('name')->get();
        $categories = $products->pluck('category')->unique()->values();
        return view('cashier.pos', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.id'     => 'required|exists:products,id',
            'items.*.qty'    => 'required|integer|min:1',
            'payment_method' => 'required|in:Cash,Card,QR Pay',
            'cash_given'     => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['id']);
                $lineTotal = $product->price * $item['qty'];
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'product_id'    => $product->id,
                    'product_name'  => $product->name,
                    'product_emoji' => $product->emoji,
                    'quantity'      => $item['qty'],
                    'unit_price'    => $product->price,
                    'subtotal'      => $lineTotal,
                ];

                // Decrement stock
                $product->decrement('stock', $item['qty']);
            }

            $tax   = $subtotal * 0.08;
            $total = $subtotal + $tax;

            $order = Order::create([
                'order_number'   => Order::generateOrderNumber(),
                'cashier_id'     => auth()->id(),
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'total'          => $total,
                'payment_method' => $request->payment_method,
                'cash_given'     => $request->payment_method === 'Cash' ? $request->cash_given : null,
                'change_given'   => $request->payment_method === 'Cash' ? ($request->cash_given - $total) : null,
                'status'         => 'completed',
            ]);

            foreach ($itemsData as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            DB::commit();
            return response()->json(['success' => true, 'order_id' => $order->id, 'order_number' => $order->order_number]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function receipt(Order $order)
    {
        $order->load(['items', 'cashier']);
        return view('cashier.receipt', compact('order'));
    }
}
