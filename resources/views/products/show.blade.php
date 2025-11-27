@extends('layouts.app')

@section('title', $product->name . ' - Inventory Management')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $product->name }}</h1>
        <p style="color: #718096; margin: 0.5rem 0 0;">Kategori: <strong>{{ $product->category->name }}</strong></p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('products.edit', $product->id) }}" class="btn">Edit</a>
        <form method="POST" action="{{ route('products.destroy', $product->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <div class="card">
        <h3>Informasi Produk</h3>
        <p><strong>ID:</strong> #{{ $product->id }}</p>
        <p><strong>Nama:</strong> {{ $product->name }}</p>
        <p><strong>Deskripsi:</strong> {{ $product->description ?: '-' }}</p>
        <p><strong>Kategori:</strong> {{ $product->category->name }}</p>
        <p><strong>Harga:</strong> <span style="font-size: 1.25rem; font-weight: bold; color: #48bb78;">Rp {{ number_format($product->price, 0, ',', '.') }}</span></p>
        <p><strong>Stok:</strong> 
            <span style="background: {{ $product->quantity > 10 ? '#c6f6d5' : '#fed7d7' }}; color: {{ $product->quantity > 10 ? '#22543d' : '#742a2a' }}; padding: 0.5rem 1rem; border-radius: 4px; font-weight: bold;">
                {{ $product->quantity }} unit
            </span>
        </p>
        <p><strong>Dibuat:</strong> {{ $product->created_at->format('d M Y H:i') }}</p>
        <p><strong>Diperbarui:</strong> {{ $product->updated_at->format('d M Y H:i') }}</p>
    </div>

    <div class="card">
        <h3>Supplier ({{ $product->suppliers->count() }})</h3>
        @if($product->suppliers->count() > 0)
            <table style="margin-top: 1rem;">
                <thead>
                    <tr>
                        <th>Nama Supplier</th>
                        <th>Harga Unit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($product->suppliers as $supplier)
                        <tr>
                            <td><strong>{{ $supplier->name }}</strong></td>
                            <td>Rp {{ number_format($supplier->pivot->unit_cost, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #718096;">Tidak ada supplier terkait.</p>
        @endif
    </div>
</div>
@endsection
