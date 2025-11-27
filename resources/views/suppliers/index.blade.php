@extends('layouts.app')

@section('title', 'Supplier - Inventory Management')

@section('content')
<div class="page-header">
    <h1>Daftar Supplier</h1>
    <a href="{{ route('suppliers.create') }}" class="btn btn-success">Tambah Supplier</a>
</div>

@if($suppliers->count() > 0)
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Supplier</th>
                <th>Email</th>
                <th>Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suppliers as $supplier)
                <tr>
                    <td>#{{ $supplier->id }}</td>
                    <td><strong>{{ $supplier->name }}</strong></td>
                    <td>{{ $supplier->email ?: '-' }}</td>
                    <td><span style="background: #edf2f7; padding: 0.25rem 0.75rem; border-radius: 4px;">{{ $supplier->products_count }}</span></td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-secondary">Lihat</a>
                            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn">Edit</a>
                            <form method="POST" action="{{ route('suppliers.destroy', $supplier->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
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
        {{ $suppliers->links() }}
    </div>
@else
    <div class="card">
        <p style="text-align: center; color: #718096;">Belum ada supplier. <a href="{{ route('suppliers.create') }}">Buat yang pertama</a></p>
    </div>
@endif
@endsection
