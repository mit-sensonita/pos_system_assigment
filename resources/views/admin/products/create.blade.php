@extends('layouts.app')
@section('title', 'Add Product')
@section('page-title', '➕ Add New Product')
@section('breadcrumb', 'Admin / Products / Create')

@section('content')
<div class="card" style="max-width:600px;">
    <form method="POST" action="{{ route('admin.products.store') }}">
        @csrf
        @if($errors->any())
        <div style="background:rgba(239,68,68,0.1);border:1px solid #ef4444;border-radius:8px;padding:12px;margin-bottom:16px;">
            @foreach($errors->all() as $error)
            <div style="color:#f87171;font-size:13px;">❌ {{ $error }}</div>
            @endforeach
        </div>
        @endif
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="form-group" style="grid-column:span 2;">
                <label>Product Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Chicken Burger" required>
                @error('name')<span style="color:#f87171;font-size:12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Category *</label>
                <select name="category" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Price ($) *</label>
                <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0.01" placeholder="0.00" required>
                @error('price')<span style="color:#f87171;font-size:12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Stock Quantity *</label>
                <input type="number" name="stock" value="{{ old('stock', 100) }}" min="0" required>
            </div>
            <div class="form-group">
                <label>Emoji *</label>
                <select name="emoji">
                    @foreach($emojis as $e)
                    <option value="{{ $e }}" {{ old('emoji') == $e ? 'selected' : '' }}>{{ $e }} {{ $e }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="grid-column:span 2;">
                <label>Description (optional)</label>
                <textarea name="description" rows="2" placeholder="Short description...">{{ old('description') }}</textarea>
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" name="is_active" id="is_active" style="width:auto;" {{ old('is_active', true) ? 'checked' : '' }}>
                <label for="is_active" style="margin:0;color:var(--text);">Active (visible in POS)</label>
            </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:8px;">
            <button type="submit" class="btn btn-primary">💾 Save Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection