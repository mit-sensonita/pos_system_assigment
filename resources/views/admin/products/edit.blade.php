@extends('layouts.app')
@section('title', 'Edit Product')
@section('page-title', '✏️ Edit Product')
@section('breadcrumb', 'Admin / Products / Edit')

@section('content')
<div class="card" style="max-width:600px;">
    <form method="POST" action="{{ route('admin.products.update', $product) }}">
        @csrf @method('PUT')
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="form-group" style="grid-column:span 2;">
                <label>Product Name *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="form-group">
                <label>Category *</label>
                <select name="category" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $product->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Price ($) *</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0.01" required>
            </div>
            <div class="form-group">
                <label>Stock Quantity *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
            </div>
            <div class="form-group">
                <label>Emoji *</label>
                <select name="emoji">
                    @foreach($emojis as $e)
                        <option value="{{ $e }}" {{ old('emoji', $product->emoji) == $e ? 'selected' : '' }}>{{ $e }} {{ $e }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="grid-column:span 2;">
                <label>Description</label>
                <textarea name="description" rows="2">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" name="is_active" id="is_active" style="width:auto;" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                <label for="is_active" style="margin:0;color:var(--text);">Active</label>
            </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:8px;">
            <button type="submit" class="btn btn-primary">💾 Update Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
