@extends('layouts.app')

@section('title', $supplier->name . ' - Inventory Management')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $supplier->name }}</h1>
        @if($supplier->email)
            <p style="color: #718096; margin: 0.5rem 0 0;">{{ $supplier->email }}</p>
        @endif
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn">Edit</a>
        <form method="POST" action="{{ route('suppliers.destroy', $supplier->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <div class="card">
        <h3>Informasi Supplier</h3>
        <p><strong>ID:</strong> #{{ $supplier->id }}</p>
        <p><strong>Nama:</strong> {{ $supplier->name }}</p>
        <p><strong>Alamat:</strong> {{ $supplier->address ?: '-' }}</p>
        <p><strong>Telepon:</strong> {{ $supplier->phone ?: '-' }}</p>
        <p><strong>Email:</strong> {{ $supplier->email ?: '-' }}</p>
        <p><strong>Dibuat:</strong> {{ $supplier->created_at->format('d M Y H:i') }}</p>
        <p><strong>Diperbarui:</strong> {{ $supplier->updated_at->format('d M Y H:i') }}</p>
    </div>

    <div class="card">
        <h3>Produk Terkait ({{ $supplier->products->count() }})</h3>
        @if($supplier->products->count() > 0)
            <table style="margin-top: 1rem;">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga Unit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supplier->products as $product)
                        <tr>
                            <td><a href="{{ route('products.show', $product->id) }}" style="color: #3182ce; text-decoration: none;"><strong>{{ $product->name }}</strong></a></td>
                            <td>Rp {{ number_format($product->pivot->unit_cost, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #718096;">Tidak ada produk terkait.</p>
        @endif
    </div>
</div>
@endsection
