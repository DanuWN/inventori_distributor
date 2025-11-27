@extends('layouts.app')

@section('title', 'Tambah Produk - Inventory Management')

@section('content')
<div class="page-header">
    <h1>Tambah Produk Baru</h1>
</div>

<form method="POST" action="{{ route('products.store') }}" style="max-width: 600px;">
    @csrf

    <div class="form-group">
        <label for="name">Nama Produk</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        @error('name')
            <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>
        @error('description')
            <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required>
            <option value="">Pilih Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="quantity">Jumlah Stok</label>
        <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 0) }}" min="0" required>
        @error('quantity')
            <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="price">Harga (Rp)</label>
        <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="0.01" required>
        @error('price')
            <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label>Supplier</label>
        <div style="border: 1px solid #cbd5e0; border-radius: 4px; padding: 1rem; max-height: 200px; overflow-y: auto;">
            @foreach($suppliers as $supplier)
                <div style="margin-bottom: 1rem;">
                    <label style="display: flex; align-items: center; margin-bottom: 0; cursor: pointer;">
                        <input type="checkbox" name="suppliers[]" value="{{ $supplier->id }}" style="width: auto; margin-right: 0.5rem;">
                        <span>{{ $supplier->name }}</span>
                    </label>
                    <input type="number" name="supplier_cost_{{ $supplier->id }}" placeholder="Harga per unit (Rp)" min="0" step="0.01" style="width: 100%; margin-top: 0.5rem; padding: 0.5rem;">
                </div>
            @endforeach
        </div>
    </div>

    <div style="display: flex; gap: 1rem;">
        <button type="submit" class="btn btn-success">Simpan Produk</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
