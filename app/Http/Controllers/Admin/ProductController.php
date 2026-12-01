<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = ['Food', 'Drinks', 'Desserts', 'Snacks', 'Other'];
        $emojis = ['🍔', '🍕', '🌭', '🥪', '🍟', '🥗', '🍱', '🍜', '🥤', '☕', '🍊', '💧', '🍵', '🍦', '🍰', '🍩', '🍪', '🎂', '🥐', '🍗', '🥩', '🍣', '🍛', '🥙'];
        return view('admin.products.create', compact('categories', 'emojis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'category'    => 'required|string|max:50',
            'price'       => 'required|numeric|min:0.01',
            'stock'       => 'required|integer|min:0',
            'emoji'       => 'required|string|max:10',
            'description' => 'nullable|string|max:255',
        ]);

        $data['is_active'] = $request->has('is_active');
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product "' . $data['name'] . '" added successfully!');
    }

    public function edit(Product $product)
    {
        $categories = ['Food', 'Drinks', 'Desserts', 'Snacks', 'Other'];
        $emojis = ['🍔', '🍕', '🌭', '🥪', '🍟', '🥗', '🍱', '🍜', '🥤', '☕', '🍊', '💧', '🍵', '🍦', '🍰', '🍩', '🍪', '🎂', '🥐', '🍗', '🥩', '🍣', '🍛', '🥙'];
        return view('admin.products.edit', compact('product', 'categories', 'emojis'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'category'    => 'required|string|max:50',
            'price'       => 'required|numeric|min:0.01',
            'stock'       => 'required|integer|min:0',
            'emoji'       => 'required|string|max:10',
            'description' => 'nullable|string|max:255',
        ]);

        $data['is_active'] = $request->has('is_active');
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->update(['is_active' => false]);
        return redirect()->route('admin.products.index')->with('success', 'Product deactivated.');
    }
}
