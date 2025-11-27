@extends('layouts.app')

@section('title', 'Tambah Kategori - Inventory Management')

@section('content')
<div class="page-header">
    <h1>Tambah Kategori Baru</h1>
</div>

<form method="POST" action="{{ route('categories.store') }}" style="max-width: 600px;">
    @csrf

    <div class="form-group">
        <label for="name">Nama Kategori</label>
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

    <div style="display: flex; gap: 1rem;">
        <button type="submit" class="btn btn-success">Simpan Kategori</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
