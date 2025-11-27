@extends('layouts.app')

@section('title', 'Login - Inventory Management')

@section('content')
<div style="max-width: 400px; margin: 50px auto;">
    <h2 style="text-align: center; color: #2d3748; margin-bottom: 2rem;">Login</h2>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <span style="color: #f56565; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn" style="width: 100%;">Login</button>

        <p style="text-align: center; margin-top: 1rem; color: #718096;">
            Belum punya akun? <a href="{{ route('register') }}" style="color: #3182ce;">Daftar di sini</a>
        </p>
    </form>

    <div style="background: #edf2f7; padding: 1rem; margin-top: 2rem; border-radius: 4px; color: #2d3748;">
        <strong>Demo Login:</strong>
        <p>Email: admin@inventory.com</p>
        <p>Password: password</p>
    </div>
</div>
@endsection
