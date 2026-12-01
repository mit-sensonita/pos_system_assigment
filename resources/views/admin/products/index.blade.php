@extends('layouts.app')
@section('title', 'Products')
@section('page-title', '📦 Products')
@section('breadcrumb', 'Admin / Products')
@section('topbar-actions')
<a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Add Product</a>
@endsection

@section('content')
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <span style="font-size:24px;">{{ $product->emoji }}</span>
                        <div>
                            <div style="font-weight:600;">{{ $product->name }}</div>
                            @if($product->description)
                            <div style="font-size:12px;color:var(--muted);">{{ \Illuminate\Support\Str::limit($product->description, 40) }}</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td><span class="badge badge-info">{{ $product->category }}</span></td>
                <td style="font-weight:600;color:#f59e0b;">${{ number_format($product->price, 2) }}</td>
                <td>
                    <span class="{{ $product->stock <= 5 ? 'badge badge-danger' : ($product->stock <= 15 ? 'badge badge-warning' : '') }}" style="{{ $product->stock > 15 ? 'color:var(--text)' : '' }}">
                        {{ $product->stock }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-secondary btn-sm">✏️ Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Deactivate this product?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">🗑 Remove</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:var(--muted);padding:40px;">
                    No products found. <a href="{{ route('admin.products.create') }}" style="color:var(--accent);">Add one!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        @if($products->lastPage() > 1)
        @if($products->currentPage() > 1)
        <a href="{{ $products->previousPageUrl() }}">« Prev</a>
        @endif
        @for($i = 1; $i <= $products->lastPage(); $i++)
            @if($i == $products->currentPage())
            <span class="active"><span>{{ $i }}</span></span>
            @else
            <a href="{{ $products->url($i) }}">{{ $i }}</a>
            @endif
            @endfor
            @if($products->hasMorePages())
            <a href="{{ $products->nextPageUrl() }}">Next »</a>
            @endif
            @endif
    </div>
</div>
@endsection