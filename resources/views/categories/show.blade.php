@extends('layouts.app')

@section('title', $category->name . ' - Inventory Management')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $category->name }}</h1>
        <p style="color: #718096; margin: 0.5rem 0 0;">{{ $category->description }}</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('categories.edit', $category->id) }}" class="btn">Edit</a>
        <form method="POST" action="{{ route('categories.destroy', $category->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="card">
    <h3>Informasi Kategori</h3>
    <p><strong>ID:</strong> #{{ $category->id }}</p>
    <p><strong>Dibuat:</strong> {{ $category->created_at->format('d M Y H:i') }}</p>
    <p><strong>Diperbarui:</strong> {{ $category->updated_at->format('d M Y H:i') }}</p>
</div>

<div class="card">
    <h3>Produk dalam Kategori ({{ $products->total() }})</h3>

    @if($products->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->quantity }} unit</td>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    @else
        <p style="color: #718096;">Tidak ada produk dalam kategori ini.</p>
    @endif
</div>
@endsection
