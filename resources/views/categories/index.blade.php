@extends('layouts.app')

@section('title', 'Kategori - Inventory Management')

@section('content')
<div class="page-header">
    <h1>Daftar Kategori</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-success">Tambah Kategori</a>
</div>

@if($categories->count() > 0)
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>#{{ $category->id }}</td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td>{{ Str::limit($category->description, 50) }}</td>
                    <td><span style="background: #edf2f7; padding: 0.25rem 0.75rem; border-radius: 4px;">{{ $category->products_count }}</span></td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('categories.show', $category->id) }}" class="btn btn-secondary">Lihat</a>
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn">Edit</a>
                            <form method="POST" action="{{ route('categories.destroy', $category->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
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
        {{ $categories->links() }}
    </div>
@else
    <div class="card">
        <p style="text-align: center; color: #718096;">Belum ada kategori. <a href="{{ route('categories.create') }}">Buat yang pertama</a></p>
    </div>
@endif
@endsection
