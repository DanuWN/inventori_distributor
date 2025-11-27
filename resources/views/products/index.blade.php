@extends('layouts.app')

@section('title', 'Produk - Inventory Management')

@section('content')
<div class="page-header">
    <h1>Daftar Produk</h1>
    <a href="{{ route('products.create') }}" class="btn btn-success">Tambah Produk</a>
</div>

@if($products->count() > 0)
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>#{{ $product->id }}</td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>
                        <span style="background: {{ $product->quantity > 10 ? '#c6f6d5' : '#fed7d7' }}; color: {{ $product->quantity > 10 ? '#22543d' : '#742a2a' }}; padding: 0.25rem 0.75rem; border-radius: 4px;">
                            {{ $product->quantity }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-secondary">Lihat</a>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $products->links() }}
    </div>
@else
    <div class="card">
        <p style="text-align: center; color: #718096;">Belum ada produk. <a href="{{ route('products.create') }}">Buat yang pertama</a></p>
    </div>
@endif
@endsection
