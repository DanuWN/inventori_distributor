@extends('layouts.app')

@section('title', 'Dashboard - Inventory Management')

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
</div>

<div class="dashboard-grid">
    <div class="stat-card">
        <h3>Total Kategori</h3>
        <div class="number">{{ \App\Models\Category::count() }}</div>
        <a href="{{ route('categories.index') }}" class="btn" style="margin-top: 1rem;">Lihat Kategori</a>
    </div>

    <div class="stat-card">
        <h3>Total Produk</h3>
        <div class="number">{{ \App\Models\Product::count() }}</div>
        <a href="{{ route('products.index') }}" class="btn" style="margin-top: 1rem;">Lihat Produk</a>
    </div>

    <div class="stat-card">
        <h3>Total Supplier</h3>
        <div class="number">{{ \App\Models\Supplier::count() }}</div>
        <a href="{{ route('suppliers.index') }}" class="btn" style="margin-top: 1rem;">Lihat Supplier</a>
    </div>

    <div class="stat-card">
        <h3>Total Stok</h3>
        <div class="number">{{ \App\Models\Product::sum('quantity') }}</div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 2rem;">
    <div class="card">
        <h3>🆕 Produk Terbaru</h3>
        @php
            $latestProducts = \App\Models\Product::latest()->limit(5)->get();
        @endphp
        @if($latestProducts->count() > 0)
            <ul style="list-style: none; padding: 0;">
                @foreach($latestProducts as $product)
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #edf2f7;">
                        <strong>{{ $product->name }}</strong>
                        <br>
                        <small style="color: #718096;">Kategori: {{ $product->category->name }} | Stok: {{ $product->quantity }}</small>
                    </li>
                @endforeach
            </ul>
        @else
            <p style="color: #718096;">Belum ada produk</p>
        @endif
    </div>

    <div class="card">
        <h3>📊 Kategori Terpopuler</h3>
        @php
            $topCategories = \App\Models\Category::withCount('products')->orderBy('products_count', 'desc')->limit(5)->get();
        @endphp
        @if($topCategories->count() > 0)
            <ul style="list-style: none; padding: 0;">
                @foreach($topCategories as $category)
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #edf2f7;">
                        <strong>{{ $category->name }}</strong>
                        <br>
                        <small style="color: #718096;">{{ $category->products_count }} produk</small>
                    </li>
                @endforeach
            </ul>
        @else
            <p style="color: #718096;">Belum ada kategori</p>
        @endif
    </div>
</div>

<div class="card" style="margin-top: 2rem;">
    <h3>⚡ Aksi Cepat</h3>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="{{ route('categories.create') }}" class="btn btn-success">➕ Tambah Kategori</a>
        <a href="{{ route('products.create') }}" class="btn btn-success">➕ Tambah Produk</a>
        <a href="{{ route('suppliers.create') }}" class="btn btn-success">➕ Tambah Supplier</a>
    </div>
</div>
@endsection
