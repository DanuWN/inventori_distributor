@extends('layouts.app')

@section('title', 'Edit Supplier - Inventory Management')

@section('content')
<div class="page-header">
    <h1>Edit Supplier</h1>
</div>

<form method="POST" action="{{ route('suppliers.update', $supplier->id) }}" style="max-width: 600px;">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name">Nama Supplier</label>
        <input type="text" id="name" name="name" value="{{ old('name', $supplier->name) }}" required>
        @error('name')
            <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="address">Alamat</label>
        <textarea id="address" name="address">{{ old('address', $supplier->address) }}</textarea>
        @error('address')
            <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="phone">Nomor Telepon</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $supplier->phone) }}" placeholder="Contoh: 021-1234567">
        @error('phone')
            <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $supplier->email) }}">
        @error('email')
            <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
        @enderror
    </div>

    <div style="display: flex; gap: 1rem;">
        <button type="submit" class="btn btn-success">Update Supplier</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
